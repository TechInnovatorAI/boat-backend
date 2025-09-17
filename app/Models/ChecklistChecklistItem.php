<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChecklistChecklistItem extends Model
{
    protected $fillable = [
        'checklist_id',
        'item_id',
    ];

}
