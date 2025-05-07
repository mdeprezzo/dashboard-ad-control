<?php

namespace App\Enums;

enum ReportImportStatusesEnum: string
{
    case ACTIVE = 'completed';
    case EXPIRED = 'expired';
}