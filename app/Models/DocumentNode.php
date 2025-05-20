<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentNode extends Model
{
    protected $fillable = [
        'name',
        'level',
    ];

    /** @use HasFactory<\Database\Factories\RegulationStructureFactory> */
    use HasFactory;


    /* Delete as polymorph.
    public function regulationClauses()
    {
        return $this->hasMany(RegulationClause::class);
    }
*/
    // references parent_id within the same table
    public function children()
    {
        return $this->hasMany(DocumentNode::class, 'parent_id')->orderBy('sort_order');
    }

    // references parent_id within the same table
    public function parent()
    {
        return $this->belongsTo(DocumentNode::class, 'parent_id');
    }

    public function documentable()
    {
        return $this->morphTo();
    }

    public function clauseFor($regulationId, $languageId) // returns unique combination of reg clause & language and
        // avoid indexing issues in document node.
    {
        return $this->hasOne(RegulationClause::class, 'document_node_id')
            ->where('regulation_id', $regulationId)
            ->where('language_id', $languageId);
    }
}