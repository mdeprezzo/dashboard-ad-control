<?php

namespace App\Models;

use App\Models\Report;
use App\Models\ReminderEmailTemplate;
use Illuminate\Database\Eloquent\Model;
use App\Enums\ReportReminderEmailStatusEnum;

class ReportReminderEmail extends Model
{
    protected $fillable = [
        'reminder_email_template_id',
        'status',
        'subject',
        'body',
        'expired_at'
    ];

    protected $casts = [
        'status' => ReportReminderEmailStatusEnum::class,
        'expired_at' => 'date'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            $model->setExpiredAt();
        });
    }

    public function template()
    {
        return $this->belongsTo(ReminderEmailTemplate::class, 'reminder_email_template_id');
    }

    public function reportItem()
    {
        return $this->belongsTo(ReportItem::class);
    }

    public function setExpiredAt()
    {
        $this->expired_at = now()->addDays(value: (int) config('under-armor.reminder.expires_in'));
    }
}
