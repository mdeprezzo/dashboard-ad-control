<?php

namespace App\Enums;

enum CompliantStatusEnum: string
{
    case ACTIVE = 'active';
    case PENDING = 'pending';
    case REMOVED = 'removed';
}