<?php

namespace App\Enums;

enum CompliantStatusEnum: string
{
    case ACTIVE = 'active';
    case PENDING = 'pending';
    case REMOVED = 'removed';
    case EXPIRED = 'expired';
    case PAYED = 'payed';
}