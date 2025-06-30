<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultMasterAssay extends Model
{
    use HasFactory;

    protected $table = 'results_master_assay';

    public function uom()
    {
        return $this->belongsTo('App\Models\CatalogUom', 'uom_id');
    }

    public function result()
    {
        return $this->belongsTo('App\Models\Result', 'result_id')->with('product', 'user');
    }

    public function resultData()
    {
        return $this->belongsTo('App\Models\Result', 'result_id');
    }

    public function master_assay()
    {
        return $this->belongsTo('App\Models\MasterAssay', 'master_assay_id');
    }

    public function description()
    {
        return $this->belongsTo(LanguageText::class, 'description_id');
    }
}
