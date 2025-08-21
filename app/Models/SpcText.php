<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpcText extends Model
{
    protected $fillable = [
        'spc_node_id',
        'language_id',
        'identifier',
        'text',
        'is_translation',
    ];

    public function clauseFor($specificationId, $languageId)
    {
        return $this->hasOne(SpcText::class, 'id')
            ->where('specification_id', $specificationId)
            ->where('language_id', $languageId);
    }

    public function node()
    {
        return $this->belongsTo(SpcNode::class, 'node_id');
    }

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }

    public function text()
    {
        return $this->hasOne(SpcText::class)->where('language_id', 1);
    }
}