<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiagnosesIllness extends Model {
	use HasFactory;
	protected $fillable = [
		'name',
		'status',
		'type',
		'icd_code',
		'icd_10code'
	];

	protected $table = 'diagnoses_illness';
}
