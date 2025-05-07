<?php

namespace App\Models;

use App\Models\ReportItem;
use App\Enums\CompliantStatusEnum;
use App\Enums\ReportImportStatusesEnum;
use Illuminate\Database\Eloquent\Model;
use App\Enums\ReportReminderEmailStatusEnum;

class Report extends Model
{
    protected $fillable = [
        'code',
        'status'
    ];

    protected $casts = [
        'status' => CompliantStatusEnum::class,
    ];
 
    public function items()
    {
        return $this->hasMany(ReportItem::class);
    }

    public function pending()
    {
        return $this->items()->whereIn('status', [
            CompliantStatusEnum::PENDING,
            CompliantStatusEnum::EXPIRED,
            CompliantStatusEnum::ACTIVE,
        ]);
    }    

    public function closed()
    {
        return $this->items()->whereIn('status', [
            CompliantStatusEnum::REMOVED,
            CompliantStatusEnum::PAYED,
        ]);
    }
}
