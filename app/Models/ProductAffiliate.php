<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAffiliate extends Model {
	use HasFactory;

	protected $table = 'products_affiliates';

	public function affiliate() {
		return $this->belongsTo('App\Models\Affiliate', 'affiliate_id');
	}
}
