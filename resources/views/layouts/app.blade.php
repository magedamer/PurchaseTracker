<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Household Purchase Tracker') }}</title>

    {!! PwaKit::head() !!}

    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        html, body {
            font-family: 'DM Sans', sans-serif;
            background: #f8fafc;
            margin: 0; padding: 0;
            color: #334155;
            min-height: 100vh;
        }

        /* ─── Navbar ─────────────────────────────────────────────────────── */
        .app-nav {
            position: sticky; top: 0; z-index: 100;
            background: #fff;
            border-bottom: 1px solid #f1f5f9;
            box-shadow: 0 1px 0 0 #f1f5f9, 0 4px 16px -8px rgba(15,23,42,.06);
        }
        .app-nav-inner {
            max-width: 1280px; margin: 0 auto;
            padding: 0 24px;
            display: flex; align-items: center;
            height: 60px; gap: 0;
        }

        /* Brand */
        .app-brand {
            display: flex; align-items: center; gap: 9px;
            text-decoration: none; flex-shrink: 0;
            margin-inline-end: 32px;
        }
        .app-brand-icon {
            width: 34px; height: 34px;
            background: #0f172a;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; line-height: 1;
        }
        .app-brand-text {
            font-size: 15px; font-weight: 700; color: #0f172a;
            letter-spacing: -.01em; white-space: nowrap;
        }

        /* Nav links */
        .app-nav-links {
            display: flex;
            align-items: stretch;
            gap: 2px;
            flex: 1;
            height: 100%;
            flex-direction: row;
        }
        [dir="rtl"] .app-nav-links {
            flex-direction: row;
        }
        .nav-link {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 0 14px; height: 100%;
            font-size: 13.5px; font-weight: 500; color: #64748b;
            text-decoration: none; border-bottom: 2px solid transparent;
            transition: color .15s, border-color .15s;
            white-space: nowrap; position: relative;
        }
        .nav-link:hover { color: #0f172a; border-bottom-color: #e2e8f0; }
        .nav-link.active { color: #0f172a; font-weight: 600; border-bottom-color: #0f172a; }
        .nav-link svg { opacity: .65; }
        .nav-link.active svg, .nav-link:hover svg { opacity: 1; }

        /* Right side */
        .app-nav-right {
            display: flex; align-items: center; gap: 10px;
            margin-inline-start: auto; flex-shrink: 0;
        }

        /* Language switcher */
        .lang-dropdown { position: relative; }
        .lang-btn {
            display: inline-flex; align-items: center; gap: 6px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12.5px; font-weight: 600; color: #475569;
            background: #f8fafc; border: 1px solid #e2e8f0;
            padding: 6px 11px; border-radius: 8px; cursor: pointer;
            transition: background .15s, border-color .15s;
        }
        .lang-btn:hover { background: #f1f5f9; border-color: #cbd5e1; }
        .lang-menu {
            position: absolute; top: calc(100% + 8px);
            inset-inline-end: 0;
            min-width: 148px;
            background: #fff; border: 1px solid #f1f5f9;
            border-radius: 11px;
            box-shadow: 0 8px 24px -6px rgba(15,23,42,.12), 0 2px 8px -4px rgba(15,23,42,.06);
            overflow: hidden; z-index: 200;
        }
        .lang-item {
            display: flex; align-items: center; gap: 9px;
            padding: 9px 14px;
            font-size: 13px; font-weight: 500; color: #334155;
            text-decoration: none; transition: background .1s;
        }
        .lang-item:hover { background: #f8fafc; }
        .lang-item-flag { font-size: 16px; line-height: 1; }

        /* User chip */
        .user-chip {
            display: flex; align-items: center; gap: 9px;
            padding: 5px 5px 5px 12px;
            background: #f8fafc; border: 1px solid #f1f5f9;
            border-radius: 40px;
        }
        .user-chip-info { line-height: 1.25; }
        .user-chip-name { font-size: 12.5px; font-weight: 600; color: #0f172a; }
        .user-chip-role { font-size: 11px; font-weight: 500; }
        .user-chip-role.admin { color: #7c3aed; }
        .user-chip-role.user  { color: #2563eb; }
        .user-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: #0f172a;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; color: #fff; flex-shrink: 0;
            letter-spacing: -.01em;
        }

        /* Logout */
        .logout-btn {
            display: inline-flex; align-items: center; gap: 5px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12.5px; font-weight: 600;
            color: #ef4444; background: #fef2f2;
            border: 1px solid #fecaca;
            padding: 7px 13px; border-radius: 8px; cursor: pointer;
            transition: background .15s, border-color .15s;
        }
        .logout-btn:hover { background: #fee2e2; border-color: #fca5a5; }

        /* Install PWA Button */
        .install-pwa-btn {
            display: inline-flex; align-items: center; gap: 6px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12.5px; font-weight: 600;
            color: #0f172a; background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 7px 13px; border-radius: 8px; cursor: pointer;
            transition: background .15s, border-color .15s;
        }
        .install-pwa-btn:hover { background: #e2e8f0; border-color: #cbd5e1; }
        .install-pwa-btn svg { stroke: currentColor; }

        /* ─── Page header slot ───────────────────────────────────────────── */
        .app-page-header {
            background: #fff;
            border-bottom: 1px solid #f1f5f9;
            padding: 16px 24px;
        }
        .app-page-header-inner { max-width: 1280px; margin: 0 auto; }

        /* ─── Main ───────────────────────────────────────────────────────── */
        .app-main { padding: 0; }
        .app-main-inner { max-width: 1280px; margin: 0 auto; padding: 0 24px; }

        /* ─── Flash messages ─────────────────────────────────────────────── */
        .flash-wrap { max-width: 1280px; margin: 0 auto; padding: 18px 24px 0; }
        .flash {
            display: flex; align-items: flex-start; gap: 12px;
            padding: 13px 16px; border-radius: 12px;
            border: 1px solid transparent;
            font-size: 13.5px; font-weight: 500;
            animation: flashIn .3s ease;
        }
        @keyframes flashIn {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .flash-success { background: #f0fdf4; border-color: #bbf7d0; color: #15803d; }
        .flash-error   { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
        .flash-icon { flex-shrink: 0; width: 20px; height: 20px; margin-top: 1px; }
        .flash-dismiss {
            margin-inline-start: auto; flex-shrink: 0;
            background: none; border: none; cursor: pointer;
            color: inherit; opacity: .5; padding: 0; line-height: 1;
            font-size: 16px; transition: opacity .15s;
        }
        .flash-dismiss:hover { opacity: 1; }

        /* ─── Mobile nav toggle ──────────────────────────────────────────── */
        .mobile-menu-btn {
            display: none;
            background: none; border: none; cursor: pointer; padding: 6px;
            color: #64748b; border-radius: 7px; transition: background .15s;
        }
        .mobile-menu-btn:hover { background: #f1f5f9; }
        .mobile-nav {
            display: none;
            border-top: 1px solid #f1f5f9; background: #fff;
            padding: 10px 16px 14px;
        }
        .mobile-nav-link {
            display: flex; align-items: center; gap: 9px;
            padding: 10px 12px; border-radius: 9px;
            font-size: 14px; font-weight: 500; color: #475569;
            text-decoration: none; transition: background .12s, color .12s;
        }
        .mobile-nav-link:hover, .mobile-nav-link.active { background: #f8fafc; color: #0f172a; font-weight: 600; }
        .mobile-nav-sep { height: 1px; background: #f1f5f9; margin: 8px 0; }

        /* For RTL, the mobile nav links should also appear in same visual order (no reversal) */
        [dir="rtl"] .mobile-nav-link {
            justify-content: flex-start;
        }

        /* ─── RTL overrides for consistent ordering ──────────────────────── */
        [dir="rtl"] .app-nav-right {
            margin-inline-start: auto;
            margin-inline-end: 0;
        }
        [dir="rtl"] .app-brand {
            margin-inline-end: 0;
            margin-inline-start: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .app-nav-links { display: none; }
            .user-chip-info { display: none; }
            .mobile-menu-btn { display: flex; }
            .mobile-nav.open { display: block; }
            .app-nav-inner { gap: 12px; }
        }
    </style>
</head>

<body>

    <!-- ── Navbar ──────────────────────────────────────────────────────────── -->
    <nav class="app-nav">
        <div class="app-nav-inner">

            <!-- Brand -->
            <a href="{{ route('dashboard') }}" class="app-brand">
                <div class="app-brand-icon">🏠</div>
                <span class="app-brand-text">{{ __('Household Tracker') }}</span>
            </a>

            <!-- Desktop Links -->
            <div class="app-nav-links">
                <a href="{{ route('dashboard') }}"
                    class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    {{ __('Dashboard') }}
                </a>

                <a href="{{ route('purchases.index') }}"
                    class="nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    {{ __('Purchases') }}
                </a>

                @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('categories.index') }}"
                       class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        {{ __('Categories') }}
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                       class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        {{ __('Users') }}
                    </a>
                @endif
            </div>

            <!-- Right Side -->
            <div class="app-nav-right">

                <!-- Language Switcher -->
                <div class="lang-dropdown" x-data="{ open: false }">
                    <button class="lang-btn" @click="open = !open" @click.outside="open = false">
                        <span>{{ app()->getLocale() == 'ar' ? '🇸🇦' : '🇬🇧' }}</span>
                        <span>{{ app()->getLocale() == 'ar' ? 'العربية' : 'English' }}</span>
                        <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                             style="transition:transform .2s;" :style="open ? 'transform:rotate(180deg)' : ''">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div class="lang-menu" x-show="open" x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                         style="display:none;">
                        <a href="{{ route('lang.switch', 'en') }}" class="lang-item">
                            <span class="lang-item-flag">🇬🇧</span> English
                        </a>
                        <a href="{{ route('lang.switch', 'ar') }}" class="lang-item">
                            <span class="lang-item-flag">🇸🇦</span> العربية
                        </a>
                    </div>
                </div>

                <!-- User Chip -->
                <div class="user-chip">
                    <div class="user-chip-info">
                        <div class="user-chip-name">{{ auth()->user()->name }}</div>
                        <div class="user-chip-role {{ auth()->user()->hasRole('admin') ? 'admin' : 'user' }}">
                            {{ auth()->user()->hasRole('admin') ? __('Admin') : __('User') }}
                        </div>
                    </div>
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>

                <!-- PWA Install Button (Desktop) -->
                <button class="force-install-pwa-app install-pwa-btn">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    {{ __('Install App') }}
                </button>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        {{ __('Logout') }}
                    </button>
                </form>

                <!-- Mobile menu toggle -->
                <button class="mobile-menu-btn" onclick="toggleMobileMenu()" aria-label="Menu">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Nav -->
        <div class="mobile-nav" id="mobile-nav">
            @if(auth()->user()->hasRole('admin'))
                <a href="{{ route('dashboard') }}"
                   class="mobile-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    {{ __('Dashboard') }}
                </a>
            @endif

            <a href="{{ route('purchases.index') }}"
               class="mobile-nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                {{ __('Purchases') }}
            </a>

            @if(auth()->user()->hasRole('admin'))
                <a href="{{ route('categories.index') }}"
                   class="mobile-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    {{ __('Categories') }}
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="mobile-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    {{ __('Users') }}
                </a>
            @endif

            <div class="mobile-nav-sep"></div>

            <!-- PWA Install Button (Mobile) -->
            <button class="force-install-pwa-app mobile-nav-link" style="width:100%; border:none; background:none; cursor:pointer; font-family:inherit; text-align:start; color:#0f172a;">
                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                {{ __('Install App') }}
            </button>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="mobile-nav-link" style="width:100%;border:none;background:none;cursor:pointer;color:#ef4444;font-family:inherit;text-align:start;">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    {{ __('Logout') }}
                </button>
            </form>
        </div>
    </nav>

    <!-- ── Page header (slot from child views) ─────────────────────────────── -->
    @isset($header)
        <div class="app-page-header">
            <div class="app-page-header-inner">
                {{ $header }}
            </div>
        </div>
    @endisset

    <!-- ── Flash messages ──────────────────────────────────────────────────── -->
    @if(session('success') || session('error'))
        <div class="flash-wrap">
            @if(session('success'))
                <div class="flash flash-success" id="flash-success">
                    <svg class="flash-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                    <button class="flash-dismiss" onclick="this.closest('.flash').remove()" aria-label="Dismiss">✕</button>
                </div>
            @endif
            @if(session('error'))
                <div class="flash flash-error" id="flash-error">
                    <svg class="flash-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                    <button class="flash-dismiss" onclick="this.closest('.flash').remove()" aria-label="Dismiss">✕</button>
                </div>
            @endif
        </div>
    @endif

    <!-- ── Main content ────────────────────────────────────────────────────── -->
    <main class="app-main">
        {{ $slot }}
    </main>

    <script>
        // PWA Install - Using package's existing functionality
        // The package already provides triggerPWAInstall function
        // We just need to attach it to our buttons
        
        // Make sure our buttons work with the package's function
        document.addEventListener('DOMContentLoaded', function() {
            // Small delay to ensure package scripts load
            setTimeout(function() {
                if (typeof triggerPWAInstall === 'function') {
                    {{--  console.log('✅ Package triggerPWAInstall found');  --}}
                    document.querySelectorAll(".force-install-pwa-app").forEach((btn) => {
                        btn.onclick = function(e) {
                            e.preventDefault();
                            triggerPWAInstall();
                        };
                    });
                } else {
                    console.log('⚠️ triggerPWAInstall not found, using fallback');
                    // Fallback implementation
                    let deferredPrompt = null;
                    
                    window.addEventListener('beforeinstallprompt', (e) => {
                        e.preventDefault();
                        deferredPrompt = e;
                        console.log('✅ PWA install prompt available (fallback)');
                    });
                    
                    window.triggerPWAInstall = function() {
                        if (deferredPrompt) {
                            deferredPrompt.prompt();
                            deferredPrompt.userChoice.then((choiceResult) => {
                                if (choiceResult.outcome === 'accepted') {
                                    console.log('✅ User accepted install');
                                } else {
                                    console.log('❌ User dismissed install');
                                }
                                deferredPrompt = null;
                            });
                        } else {
                            alert('To install this app:\n1. Look for the install icon in the address bar\n2. Or click the menu (three dots) → "Install App"');
                        }
                    };
                    
                    document.querySelectorAll(".force-install-pwa-app").forEach((btn) => {
                        btn.onclick = function(e) {
                            e.preventDefault();
                            window.triggerPWAInstall();
                        };
                    });
                }
            }, 500);
        });

        // Mobile menu toggle
        function toggleMobileMenu() {
            document.getElementById('mobile-nav').classList.toggle('open');
        }

        // Auto-dismiss flash messages after 5 seconds
        setTimeout(() => {
            ['flash-success', 'flash-error'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.style.transition = 'opacity .4s';
                    el.style.opacity = '0';
                    setTimeout(() => el.remove(), 400);
                }
            });
        }, 5000);
    </script>
    {!! PwaKit::scripts() !!}
</body>
</html>