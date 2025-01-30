<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultImage extends Model {
	use HasFactory;

	protected $table = 'results_image';

	public function result() {
		return $this->belongsTo('App\Models\Result', 'result_id')->with('product', 'user');
	}

	public function image() {
		return $this->belongsTo(Image::class, 'image_id');
	}
}
