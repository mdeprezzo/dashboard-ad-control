<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    protected $fillable = [
        'name',
        'url',
        'country',
    ];

    public function items()
    {
        return $this->hasMany(ReportItem::class);
    }
}
