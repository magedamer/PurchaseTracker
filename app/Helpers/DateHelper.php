<?php

namespace App\Helpers;

use Carbon\Carbon;

class DateHelper
{
    public static function formatDate($date)
    {
        if (app()->getLocale() == 'ar') {
            return Carbon::parse($date)->translatedFormat('d F Y');
        }
        return Carbon::parse($date)->format('M d, Y');
    }
}