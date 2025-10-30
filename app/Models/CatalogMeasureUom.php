<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatalogMeasureUom extends Model
{
    protected $table = 'catalog_measure_uoms';

    protected $fillable = [
        'catalog_measure_id',
        'catalog_uom_id',
        'is_default_for_measure',
    ];

    protected $casts = [
        'is_default_for_measure' => 'boolean',
    ];

    /* ------------------------- Relationships ------------------------- */

    public function measure(): BelongsTo
    {
        return $this->belongsTo(CatalogMeasure::class, 'catalog_measure_id');
    }

    public function uom(): BelongsTo
    {
        return $this->belongsTo(CatalogUom::class, 'catalog_uom_id');
    }

    /* ---------------------------- Scopes ----------------------------- */

    /** Only rows for a given measure (id or model). */
    public function scopeForMeasure(Builder $q, CatalogMeasure|int $measure): Builder
    {
        $id = $measure instanceof CatalogMeasure ? $measure->getKey() : $measure;
        return $q->where('catalog_measure_id', $id);
    }

    /** Only the default UOM rows. */
    public function scopeDefault(Builder $q): Builder
    {
        return $q->where('is_default_for_measure', true);
    }

    /** Join UOMs to order nicely by symbol (or description). */
    public function scopeOrdered(Builder $q): Builder
    {
        return $q->select('catalog_measure_uoms.*')
            ->leftJoin('catalog_uoms as u', 'u.id', '=', 'catalog_measure_uoms.catalog_uom_id')
            ->orderBy('u.symbol');
    }

    /* ---------------------------- Helpers ---------------------------- */

    /** Convenience label like "kg — kilogram". */
    public function getLabelAttribute(): string
    {
        $u = $this->uom;
        return $u ? ($u->symbol . ($u->description ? ' — ' . $u->description : '')) : '';
    }

    /**
     * Set the default UOM for a measure (ensures it's the ONLY one).
     */
    public static function setDefault(int $measureId, int $uomId): void
    {
        DB::transaction(function () use ($measureId, $uomId) {
            static::where('catalog_measure_id', $measureId)
                ->update(['is_default_for_measure' => false]);

            static::updateOrCreate(
                ['catalog_measure_id' => $measureId, 'catalog_uom_id' => $uomId],
                ['is_default_for_measure' => true]
            );
        });
    }

    /**
     * Sync all UOMs of the base kind as allowed for this measure.
     * Returns number of attached UOMs.
     */
    public static function syncKindForMeasure(int $measureId): int
    {
        $measure = CatalogMeasure::with('baseUom')->findOrFail($measureId);
        $kindId = optional($measure->baseUom)->uom_quantity_kind_id;
        if (!$kindId) return 0;

        $uomIds = CatalogUom::where('uom_quantity_kind_id', $kindId)->pluck('id')->all();

        $measure->allowedUoms()->syncWithoutDetaching($uomIds);

        return count($uomIds);
    }

    /* ----------------------- Data Integrity Guard -------------------- */

    protected static function booted(): void
    {
        // Enforce: only one default per measure
        static::saving(function (self $row) {
            if ($row->is_default_for_measure) {
                static::where('catalog_measure_id', $row->catalog_measure_id)
                    ->where('id', '!=', $row->id ?? 0)
                    ->update(['is_default_for_measure' => false]);
            }
            /*
            // Enforce: UOM kind must match measure's base UOM kind (when available)
            $row->loadMissing('measure.baseUom', 'uom');
            $mKind = $row->measure?->baseUom?->uom_quantity_kind_id;
            $uKind = $row->uom?->uom_quantity_kind_id;
            if ($mKind && $uKind && $mKind !== $uKind) {
                throw new \InvalidArgumentException('Selected UOM kind does not match the measure’s base UOM kind.');
            } */
        });
    }

}