<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequirementText extends Model
{
    protected $fillable = [
        'node_id',
        'language_id',
        'source_id',
        'text',
    ];

    /** @use HasFactory<\Database\Factories\ClausesTextFactory> */
    use HasFactory;

    // returns unique combination of reg clause & language and avoid indexing issues in document node.
    public function clauseFor($requirementId, $languageId)
    {
        return $this->hasOne(RequirementText::class, 'id')
            ->where('requirement_id', $requirementId)
            ->where('language_id', $languageId);
    }

    public function node()
    {
        return $this->belongsTo(RequirementTextNode::class, 'node_id');
    }

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }

    public function translations()
    {
        return $this->hasMany(RequirementText::class, 'source_id');
    }

    public function original()
    {
        return $this->belongsTo(RequirementText::class, 'source_id');
    }

    public function text()
    {
        return $this->hasOne(RequirementText::class)->where('language_id', 1);
    }


}
