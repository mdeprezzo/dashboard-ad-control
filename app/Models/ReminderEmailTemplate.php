<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReminderEmailTemplate extends Model
{
    protected $fillable = [
        'title',
        'body',
        'order',
        'price'
    ];

    protected $casts = [
        'price' => 'float'
    ];
}
