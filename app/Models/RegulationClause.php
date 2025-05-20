<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegulationClause extends Model
{
    protected $fillable = [
        'text',
        'language_id',
        'clause_id'
    ];

    /** @use HasFactory<\Database\Factories\ClausesTextFactory> */
    use HasFactory;

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id');
    }

    public function clause()
    {
        return $this->belongsTo(Clause::class, 'clause_id');
    }

    /* remove
    public function regulationStructures()
    {
        return $this->belongsTo(RegulationStructure::class);
    }
*/
    public function documentNode()
    {
        return $this->belongsTo(DocumentNode::class, 'document_node_id');
    }

    public function documentNodes()
    {
        return $this->morphMany(DocumentNode::class, 'documentable');
    }


}
