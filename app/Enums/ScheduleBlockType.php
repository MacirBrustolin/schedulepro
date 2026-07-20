<?php

namespace App\Enums;

enum ScheduleBlockType: string
{
    case Block = 'block';
    case Vacation = 'vacation';
    case SpecialDay = 'special_day';
}
