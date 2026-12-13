<?php

namespace App\Enums;

enum TimesheetStatus: string
{
    case Open = 'open';
    case Submitted = 'submitted';
    case Approved = 'approved';
}
