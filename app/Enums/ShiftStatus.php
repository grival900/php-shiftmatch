<?php

namespace App\Enums;

enum ShiftStatus: string
{
    case Open = 'open';
    case Filled = 'filled';
    case Cancelled = 'cancelled';
}
