<?php

namespace App\Enums;

enum CompliantStatusEnum: string
{
    case PENDING = 'pending';
    case REMOVED = 'removed';
}