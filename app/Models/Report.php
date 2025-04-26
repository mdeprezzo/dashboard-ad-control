<?php

namespace App\Models;

use App\Models\ReportItem;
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
        'status' => ReportImportStatusesEnum::class,
    ];
 
    public function items()
    {
        return $this->hasMany(ReportItem::class);
    }
}
