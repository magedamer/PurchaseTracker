<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class Localization
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check session first, then cookie
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        } elseif ($request->hasCookie('locale')) {
            $locale = $request->cookie('locale');
            if (in_array($locale, ['en', 'ar'])) {
                App::setLocale($locale);
                Session::put('locale', $locale);
            }
        } else {
            // Default to Arabic
            App::setLocale('ar');
            Session::put('locale', 'ar');
        }
        
        return $next($request);
    }
}