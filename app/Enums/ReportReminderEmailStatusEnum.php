<?php

namespace App\Enums;

enum ReportReminderEmailStatusEnum: string
{
    case PENDING = 'pending';
    case EXPIRED = 'expired';
    case PAYED = 'payed';
}