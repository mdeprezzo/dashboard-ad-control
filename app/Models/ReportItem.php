<?php

namespace App\Models;

use Illuminate\Support\Arr;
use PhpParser\Node\Stmt\Switch_;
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

    public function scopeFilters($query, array $filters = [])
    {
        if ($searchQuery = Arr::get($filters, 'searchQuery', null)) {
            $query->where('item_id', 'LIKE', "%{$searchQuery}%");
        }

        foreach ($filters as $filter => $value) {
            switch ($filter) {
                case 'platform_type':
                case 'platform_market':
                case 'platform_country':
                case 'platform':
                case 'status':
                case 'product_detailed_category_model':
                case 'fiscal_year':
                case 'seller_id':
                    $query->where($filter, $value);
                    break;
            }
        }
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function reminders()
    {
        return $this->hasMany(ReportReminderEmail::class);
    }
}
