<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequirementTextNode extends Model
{
    protected $fillable = [
        'requirement_source_id',
        'parent_id',
        'node',
        'sort_order',
    ];

    public static function title($requirementId)
    {
        return self::whereNull('parent_id')
            ->where('requirement_source_id', $requirementId)
            ->get();
    }

    public static function titles()
    {
        return self::whereNull('parent_id')->get();
    }

    // create parent / child relationships in table
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function siblings()
    {
        return $this->hasMany(self::class, 'parent_id')
            ->where('id', '!=', $this->id);
    }

    public function requirementSource()
    {
        return $this->belongsTo(RequirementSource::class, 'requirement_source_id');
    }

    public function texts()
    {
        return $this->hasMany(RequirementText::class, 'node_id', 'id');
    }

    // In RequirementTextNode
    public function textForLanguage($languageId)
    {
        return $this->texts()->where('language_id', $languageId)->get();
    }


}
