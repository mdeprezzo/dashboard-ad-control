<?php

namespace App\Models;

use App\Enums\CompliantStatusEnum;
use Illuminate\Database\Eloquent\Model;

class ReportItem extends Model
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
        'items_sold',
        'status',
    ];

    protected $casts = [
        'status' => CompliantStatusEnum::class,
    ];

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function reminders()
    {
        return $this->hasMany(ReportReminderEmail::class);
    }
}
