<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReminderEmailTemplate extends Model
{
    protected $fillable = [
        'title',
        'subject',
        'body',
        'order',
        'price'
    ];

    protected $casts = [
        'price' => 'float'
    ];
}
