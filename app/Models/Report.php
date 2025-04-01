<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'item_id',
        'product_detailed_category_model',
        'listing_url',
        'seller_id',
        'price',
        'price_eur',
        'price_converted',
        'revenues_eur',
        'revenues_converted',
        'fiscal_year',
        'retrieval_method',
        'platform',
        'platform_online_environment',
        'platform_country',
        'platform_market',
        'platform_type',
        'items_sold'
    ];

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }
}
