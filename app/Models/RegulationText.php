<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegulationText extends Model
{
    protected $fillable = [
        'regulation_id',
        'language_id',
        'source_id',
        'parent_id',
        'sort_order',
        'reference',
        'text',
    ];

    /** @use HasFactory<\Database\Factories\ClausesTextFactory> */
    use HasFactory;

    // call Regulation title by callent root/top of heirarchy text where parent_id = null
    public static function title($regulationId, $languageId)
    {
        return self::whereNull('parent_id')
            ->where('regulation_id', $regulationId)
            ->where('language_id', $languageId)
            ->orderBy('sort_order') // Optional, if you want to preserve order
            ->get();
    }

    // create parent / child relationships in table
    public function children()
    {
        return $this->hasMany(RegulationText::class, 'parent_id')->orderBy('sort_order');
    }

    public function parent()
    {
        return $this->belongsTo(RegulationText::class, 'parent_id');
    }

    public function clauseFor($regulationId, $languageId) // returns unique combination of reg clause & language and avoid indexing issues in document node.
    {
        return $this->hasOne(RegulationText::class, 'id')
            ->where('regulation_id', $regulationId)
            ->where('language_id', $languageId);
    }

    public function regulation()
    {
        return $this->belongsTo(Regulation::class, 'regulation_id');
    }

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }

    public function translations()
    {
        return $this->hasMany(RegulationText::class, 'source_id');
    }

    public function original()
    {
        return $this->belongsTo(RegulationText::class, 'source_id');
    }

}
