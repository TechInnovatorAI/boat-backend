<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReqText extends Model
{
    protected $fillable = [
        'req_node_id',
        'language_id',
        'text',
        'is_translation',
        'source_id',
        'text',
    ];

    public function clauseFor($requirementId, $languageId)
    {
        return $this->hasOne(ReqText::class, 'id')
            ->where('requirement_id', $requirementId)
            ->where('language_id', $languageId);
    }

    public function node()
    {
        return $this->belongsTo(ReqNode::class, 'node_id');
    }

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }

    public function translations()
    {
        return $this->hasMany(ReqText::class, 'source_id');
    }

    public function original()
    {
        return $this->belongsTo(ReqText::class, 'source_id');
    }

    public function text()
    {
        return $this->hasOne(ReqText::class)->where('language_id', 1);
    }


}
