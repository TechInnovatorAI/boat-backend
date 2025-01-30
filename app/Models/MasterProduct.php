<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterProduct extends Model {
	use HasFactory;

	protected $table = 'master_products';

	public function product() {
		return $this->belongsTo(Product::class, 'current_version_id')->with('brand', 'product_category');
	}
}
