<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Household Purchase Tracker') }} - {{ __('Login') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        [dir="rtl"] .text-left { text-align: right; }
        [dir="rtl"] .ml-2 { margin-right: 0.5rem; margin-left: 0; }
        [dir="rtl"] .mr-2 { margin-left: 0.5rem; margin-right: 0; }
    </style>
</head>
<body class="gradient-bg min-h-screen">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full bg-white rounded-lg shadow-2xl p-8">
            <div class="text-center mb-8">
                <div class="text-5xl mb-4">🏠💰</div>
                <h1 class="text-2xl font-bold text-gray-800">{{ __('Household Purchase Tracker') }}</h1>
                <p class="text-gray-600 mt-2">{{ __('Sign in to your account') }}</p>
            </div>

            <!-- Language Switcher -->
            <div class="flex justify-center mb-6">
                <div class="flex space-x-2">
                    <a href="{{ route('lang.switch', 'en') }}" class="px-4 py-2 rounded-lg {{ app()->getLocale() == 'en' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700' }} transition">
                        🇬🇧 English
                    </a>
                    <a href="{{ route('lang.switch', 'ar') }}" class="px-4 py-2 rounded-lg {{ app()->getLocale() == 'ar' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700' }} transition">
                        🇸🇦 العربية
                    </a>
                </div>
            </div>

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">{{ __('Email Address') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500"
                           required autofocus>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">{{ __('Password') }}</label>
                    <input type="password" name="password"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500"
                           required>
                </div>

                <div class="mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-purple-600">
                        <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:opacity-90 transition transform hover:scale-105">
                    {{ __('Login') }}
                </button>
            </form>

            {{--  <div class="mt-6 pt-4 border-t text-center">
                <p class="text-sm text-gray-600">{{ __('Demo Credentials') }}:</p>
                <p class="text-xs text-gray-500 mt-1">{{ __('Admin') }}: admin@example.com / password</p>
                <p class="text-xs text-gray-500">{{ __('User') }}: user1@example.com / user123</p>
            </div>  --}}
        </div>
    </div>
</body>
</html>
