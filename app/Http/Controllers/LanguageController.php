<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch($locale)
    {
        // Available languages
        $availableLocales = ['en', 'ar'];
        
        if (in_array($locale, $availableLocales)) {
            Session::put('locale', $locale);
            App::setLocale($locale);
            
            // Store in cookie for 1 year
            cookie()->queue('locale', $locale, 60 * 24 * 365);
        }
        
        return redirect()->back();
    }
}