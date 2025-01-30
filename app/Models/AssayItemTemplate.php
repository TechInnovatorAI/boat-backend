<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssayItemTemplate extends Model {
	use HasFactory;

	protected $table = 'assay_item_templates';

	protected $fillable = [
		'assay_template_id',
		'name',
		'description_id',
		'positionNo',
		'text_color',
		'background_color',
		'background_color_second',
		'background_color_third',
		'image_id',
		'visible',
		'read_only'
	];

	public function template_units() {
		return $this->belongsToMany(AssayTemplateUnit::class, 'assay_item_template_units', 'assay_item_template_id');
	}

	public function unitValue() {
		return $this->hasMany(AssayItemTemplateUnit::class, 'assay_item_template_id');
	}

	public function description() {
		return $this->belongsTo(LanguageText::class, 'description_id');
	}
}
