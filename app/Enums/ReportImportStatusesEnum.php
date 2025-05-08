<?php

namespace App\Enums;

enum ReportImportStatusesEnum: string
{
    case ACTIVE = 'completed';
    case PENDING = 'pending';
    case EXPIRED = 'expired';
}