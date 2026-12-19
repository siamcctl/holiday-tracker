<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'comment',
    'start_date',
    'end_date',
    'days',
    'notice_date',
    'document',
    'status',
    'approved_by',
])]

class Holiday extends Model
{

    public function user()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
