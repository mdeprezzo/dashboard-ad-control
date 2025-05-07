<?php

namespace App\Models;

use Illuminate\Support\Arr;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    protected $fillable = [
        'name',
        'url',
        'country',
    ];

    public function scopeFilters($query, array $filters = [])
    {
        if ($searchQuery = Arr::get($filters, 'searchQuery', null)) {
            $query->where('name', 'LIKE', "%{$searchQuery }%");
        }
    }

    public function items()
    {
        return $this->hasMany(ReportItem::class);
    }
}
