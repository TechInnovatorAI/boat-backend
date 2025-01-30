<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result extends Model {
	use HasFactory;

	protected $table = 'results';

	public function resultMasterAssays() {
		return $this->hasMany('App\Models\ResultMasterAssay', 'result_id');
	}

	public function resultImages() {
		return $this->hasMany('App\Models\ResultImage', 'result_id')->with('image');
	}

	public function product() {
		return $this->belongsTo('App\Models\Product', 'product_id')->with('brand', 'product_category');
	}

	public function user() {
		return $this->belongsTo('App\Models\User', 'user_id');
	}
}
