<x-app-layout>
    @push('head')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
        <style>
            .ph-wrap * { font-family: 'DM Sans', sans-serif; box-sizing: border-box; }

            /* ── Layout ── */
            .ph-wrap { max-width: 1400px; margin: 0 auto; padding: 28px 24px; display: flex; flex-direction: column; gap: 24px; }

            /* ── Stat Cards Modern ── */
            .ph-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; }
            .ph-stat {
                background: linear-gradient(135deg, #fff 0%, #fefefe 100%);
                border: 1px solid rgba(226, 232, 240, 0.8);
                border-radius: 24px;
                padding: 20px 24px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: 0 1px 3px rgba(0,0,0,0.02), 0 1px 2px rgba(0,0,0,0.03);
            }
            .ph-stat:hover {
                transform: translateY(-2px);
                box-shadow: 0 12px 24px -12px rgba(0, 0, 0, 0.12);
                border-color: #cbd5e1;
            }
            .ph-stat-left { flex: 1; }
            .ph-stat-icon {
                width: 52px;
                height: 52px;
                border-radius: 18px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: transform 0.2s ease;
            }
            .ph-stat:hover .ph-stat-icon { transform: scale(1.05); }
            .ph-label {
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: #64748b;
                margin: 0 0 6px;
            }
            .ph-value {
                font-size: 28px;
                font-weight: 800;
                color: #0f172a;
                margin: 0;
                line-height: 1.2;
                letter-spacing: -0.02em;
            }
            .ph-value span {
                font-size: 14px;
                font-weight: 600;
                color: #94a3b8;
                margin-left: 4px;
            }
            .ph-sub {
                font-size: 11px;
                color: #94a3b8;
                margin: 6px 0 0;
                font-weight: 500;
            }

            /* ── Filter Panel Modern ── */
            .ph-filter {
                background: #fff;
                border: 1px solid #eef2ff;
                border-radius: 24px;
                overflow: hidden;
                box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            }
            .ph-filter-head {
                padding: 16px 24px;
                background: linear-gradient(135deg, #fafcff 0%, #ffffff 100%);
                border-bottom: 1px solid #f1f5f9;
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .ph-filter-head-title {
                font-size: 13px;
                font-weight: 700;
                color: #334155;
                margin: 0;
                letter-spacing: -0.01em;
            }
            .ph-badge-active {
                margin-left: auto;
                font-size: 11px;
                font-weight: 700;
                color: #b45309;
                background: #fffbeb;
                border: 1px solid #fde68a;
                padding: 4px 12px;
                border-radius: 40px;
                display: inline-flex;
                align-items: center;
                gap: 6px;
            }
            .ph-filter-body { padding: 20px 24px; background: #fff; }
            .ph-filter-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                gap: 16px;
                margin-bottom: 20px;
            }
            .ph-select {
                width: 100%;
                border: 1.5px solid #e2e8f0;
                border-radius: 14px;
                background: #ffffff;
                font-size: 13px;
                font-family: inherit;
                font-weight: 500;
                padding: 10px 32px 10px 14px;
                color: #1e293b;
                outline: none;
                appearance: none;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 12px center;
                transition: all 0.2s ease;
                cursor: pointer;
            }
            .ph-select:hover { border-color: #cbd5e1; background-color: #fefefe; }
            .ph-select:focus {
                border-color: #6366f1;
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
                background-color: #fff;
            }
            .filter-label {
                display: block;
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                color: #64748b;
                margin-bottom: 8px;
            }
            .ph-filter-actions {
                display: flex;
                align-items: center;
                gap: 12px;
                padding-top: 16px;
                border-top: 1px solid #f1f5f9;
            }

            /* ── Modern Buttons ── */
            .ph-btn-dark {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
                color: #fff;
                font-family: inherit;
                font-size: 12px;
                font-weight: 700;
                padding: 9px 20px;
                border-radius: 40px;
                border: none;
                cursor: pointer;
                text-decoration: none;
                transition: all 0.2s ease;
                letter-spacing: -0.01em;
            }
            .ph-btn-dark:hover {
                background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
                transform: translateY(-1px);
                box-shadow: 0 6px 14px -6px rgba(15, 23, 42, 0.3);
            }
            .ph-btn-ghost {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                background: #fff;
                color: #64748b;
                font-family: inherit;
                font-size: 12px;
                font-weight: 700;
                padding: 9px 20px;
                border-radius: 40px;
                border: 1.5px solid #e2e8f0;
                cursor: pointer;
                text-decoration: none;
                transition: all 0.2s ease;
            }
            .ph-btn-ghost:hover {
                background: #fef2f2;
                color: #dc2626;
                border-color: #fecaca;
            }
            .ph-btn-green {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                background: #ecfdf5;
                color: #059669;
                font-size: 12px;
                font-weight: 700;
                padding: 8px 16px;
                border-radius: 40px;
                border: 1px solid #a7f3d0;
                text-decoration: none;
                transition: all 0.2s ease;
            }
            .ph-btn-green:hover {
                background: #d1fae5;
                transform: translateY(-1px);
            }
            .ph-btn-header {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
                color: #fff;
                font-size: 13px;
                font-weight: 700;
                padding: 10px 22px;
                border-radius: 40px;
                text-decoration: none;
                transition: all 0.2s ease;
                letter-spacing: -0.01em;
            }
            .ph-btn-header:hover {
                transform: translateY(-1px);
                box-shadow: 0 6px 14px -6px rgba(15, 23, 42, 0.3);
                background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            }

            /* ── Enhanced Table ── */
            .ph-table-wrap {
                background: #fff;
                border-radius: 24px;
                overflow: hidden;
                box-shadow: 0 1px 3px rgba(0,0,0,0.02), 0 4px 12px rgba(0,0,0,0.03);
                border: 1px solid #f1f5f9;
            }
            .ph-toolbar {
                padding: 16px 24px;
                background: #fafcff;
                border-bottom: 1px solid #f1f5f9;
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 12px;
            }
            .ph-toolbar-text {
                font-size: 12px;
                color: #64748b;
                font-weight: 600;
                margin: 0;
            }
            .ph-toolbar-text strong { color: #0f172a; font-weight: 800; }

            /* Table Container with proper overflow */
            .ph-table-container {
                overflow-x: auto;
                width: 100%;
                -webkit-overflow-scrolling: touch;
            }
            table.ph-table {
                width: 100%;
                border-collapse: separate;
                border-spacing: 0;
                min-width: 800px;
            }
            table.ph-table thead th {
                padding: 16px 20px;
                text-align: left;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 0.05em;
                text-transform: uppercase;
                color: #64748b;
                background: #f8fafc;
                border-bottom: 1px solid #e2e8f0;
                white-space: nowrap;
            }
            table.ph-table thead th:first-child { border-top-left-radius: 12px; padding-left: 24px; }
            table.ph-table thead th:last-child { border-top-right-radius: 12px; text-align: right; padding-right: 24px; }
            table.ph-table tbody tr {
                transition: all 0.15s ease;
                border-bottom: 1px solid #f1f5f9;
            }
            table.ph-table tbody tr:hover {
                background: linear-gradient(90deg, #fafcff 0%, #ffffff 100%);
            }
            table.ph-table tbody td {
                padding: 16px 20px;
                vertical-align: middle;
                border-bottom: 1px solid #f1f5f9;
                font-size: 13px;
            }
            table.ph-table tbody td:first-child { padding-left: 24px; }
            table.ph-table tbody td:last-child { padding-right: 24px; text-align: right; }

            /* Cell content styling */
            .ph-item-name {
                font-size: 14px;
                font-weight: 700;
                color: #0f172a;
                margin: 0 0 4px;
                letter-spacing: -0.01em;
            }
            .ph-item-store {
                font-size: 11px;
                color: #94a3b8;
                margin: 0;
                display: flex;
                align-items: center;
                gap: 4px;
            }
            .ph-item-desc {
                font-size: 11px;
                color: #94a3b8;
                margin: 4px 0 0;
                max-width: 240px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .ph-user-badge {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                margin-top: 6px;
                font-size: 10px;
                font-weight: 700;
                color: #475569;
                background: #f1f5f9;
                padding: 3px 10px;
                border-radius: 20px;
                width: fit-content;
            }
            .ph-cat {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 11px;
                font-weight: 700;
                padding: 5px 12px;
                border-radius: 30px;
                white-space: nowrap;
            }
            .ph-qty {
                font-size: 14px;
                font-weight: 700;
                color: #334155;
            }
            .ph-price {
                font-size: 13px;
                font-weight: 600;
                color: #475569;
            }
            .ph-price-unit {
                font-size: 10px;
                font-weight: 600;
                color: #94a3b8;
                margin-left: 2px;
            }
            .ph-total {
                font-size: 14px;
                font-weight: 800;
                color: #0f172a;
            }
            .ph-date-chip {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 11px;
                font-weight: 600;
                color: #64748b;
                background: #f8fafc;
                padding: 5px 12px;
                border-radius: 30px;
                white-space: nowrap;
                border: 1px solid #e2e8f0;
            }
            .ph-actions {
                display: flex;
                justify-content: flex-end;
                align-items: center;
                gap: 8px;
                opacity: 0;
                transition: opacity 0.2s ease;
            }
            table.ph-table tbody tr:hover .ph-actions {
                opacity: 1;
            }
            .ph-action-edit, .ph-action-del {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                font-size: 11px;
                font-weight: 700;
                padding: 5px 12px;
                border-radius: 30px;
                text-decoration: none;
                transition: all 0.15s ease;
                cursor: pointer;
                font-family: inherit;
                border: none;
            }
            .ph-action-edit {
                color: #3b82f6;
                background: #eff6ff;
                border: 1px solid #bfdbfe;
            }
            .ph-action-edit:hover {
                background: #dbeafe;
                transform: translateY(-1px);
            }
            .ph-action-del {
                color: #ef4444;
                background: #fef2f2;
                border: 1px solid #fecaca;
            }
            .ph-action-del:hover {
                background: #fee2e2;
                transform: translateY(-1px);
            }

            /* Empty State */
            .ph-empty {
                padding: 64px 32px;
                text-align: center;
            }
            .ph-empty-icon {
                width: 64px;
                height: 64px;
                margin: 0 auto 20px;
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 20px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .ph-empty h3 {
                font-size: 16px;
                font-weight: 700;
                color: #1e293b;
                margin: 0 0 8px;
            }
            .ph-empty p {
                font-size: 13px;
                color: #94a3b8;
                margin: 0 0 20px;
            }
            .ph-empty-btns {
                display: flex;
                justify-content: center;
                gap: 12px;
                flex-wrap: wrap;
            }

            /* Pagination styling */
            .ph-pagination {
                padding: 16px 24px;
                border-top: 1px solid #f1f5f9;
                background: #fafcff;
            }
            .ph-pagination nav {
                display: flex;
                justify-content: center;
            }
            .ph-pagination .pagination {
                display: flex;
                gap: 6px;
                flex-wrap: wrap;
                margin: 0;
                padding: 0;
            }
            .ph-pagination .page-item {
                list-style: none;
            }
            .ph-pagination .page-link {
                display: flex;
                align-items: center;
                justify-content: center;
                min-width: 36px;
                height: 36px;
                padding: 0 12px;
                font-size: 12px;
                font-weight: 600;
                color: #64748b;
                background: #fff;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                text-decoration: none;
                transition: all 0.15s ease;
            }
            .ph-pagination .page-link:hover {
                background: #f1f5f9;
                border-color: #cbd5e1;
                color: #0f172a;
            }
            .ph-pagination .active .page-link {
                background: #0f172a;
                border-color: #0f172a;
                color: #fff;
            }
            .ph-pagination .disabled .page-link {
                opacity: 0.5;
                cursor: not-allowed;
            }

            /* Header badge */
            .ph-header-badge {
                font-size: 12px;
                font-weight: 700;
                color: #475569;
                background: #f1f5f9;
                padding: 4px 14px;
                border-radius: 30px;
                border: 1px solid #e2e8f0;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .ph-wrap { padding: 20px 16px; gap: 16px; }
                .ph-stat { padding: 16px; }
                .ph-value { font-size: 22px; }
                .ph-stat-icon { width: 44px; height: 44px; }
                .ph-filter-body { padding: 16px; }
                .ph-filter-grid { grid-template-columns: 1fr; gap: 12px; }
                .ph-toolbar { flex-direction: column; align-items: flex-start; }
                .ph-actions { opacity: 1; }
                table.ph-table tbody td { padding: 12px 16px; }
                table.ph-table thead th { padding: 12px 16px; }
            }
        </style>
    @endpush

    <x-slot name="header">
        <div class="ph-wrap" style="padding: 0; flex-direction: row; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; max-width: none;">
            <div style="display: flex; align-items: center; gap: 14px;">
                <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); padding: 10px; border-radius: 16px; display: flex; box-shadow: 0 4px 8px rgba(0,0,0,0.05);">
                    <svg width="20" height="20" fill="none" stroke="#fff" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <h2 style="font-family:'DM Sans',sans-serif;font-size:22px;font-weight:800;color:#0f172a;margin:0;letter-spacing:-0.02em;">
                    {{ __('Purchase History') }}
                </h2>
                <span class="ph-header-badge">{{ $purchases->total() }} {{ __('records') }}</span>
            </div>
            @if (!auth()->user()->hasRole('admin'))
                <a href="{{ route('purchases.create') }}" class="ph-btn-header">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    {{ __('New Purchase') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="ph-wrap">
        @php
            $currencySymbol = app()->getLocale() == 'ar' ? 'ج.م' : 'EGP';
        @endphp

        {{-- Stats Cards --}}
        <div class="ph-stats">
            <div class="ph-stat">
                <div class="ph-stat-left">
                    <p class="ph-label">{{ __('Total Spent') }}</p>
                    <p class="ph-value">{{ number_format($totalSpent ?? 0, 2) }}<span>{{ $currencySymbol }}</span></p>
                    <p class="ph-sub">{{ __('Filtered results') }}</p>
                </div>
                <div class="ph-stat-icon" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);">
                    <svg width="22" height="22" fill="none" stroke="#3b82f6" stroke-width="1.8" viewBox="0 0 24 24">
                        <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="ph-stat">
                <div class="ph-stat-left">
                    <p class="ph-label">{{ __('This Month') }}</p>
                    <p class="ph-value">{{ number_format($monthlyTotal ?? 0, 2) }}<span>{{ $currencySymbol }}</span></p>
                    <p class="ph-sub">{{ now()->translatedFormat('F Y') }}</p>
                </div>
                <div class="ph-stat-icon" style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);">
                    <svg width="22" height="22" fill="none" stroke="#10b981" stroke-width="1.8" viewBox="0 0 24 24">
                        <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
            <div class="ph-stat">
                <div class="ph-stat-left">
                    <p class="ph-label">{{ __('Avg. per Purchase') }}</p>
                    <p class="ph-value">{{ number_format($purchases->avg('total_amount') ?? 0, 2) }}<span>{{ $currencySymbol }}</span></p>
                    <p class="ph-sub">{{ $purchases->count() }} {{ __('purchases this page') }}</p>
                </div>
                <div class="ph-stat-icon" style="background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%);">
                    <svg width="22" height="22" fill="none" stroke="#8b5cf6" stroke-width="1.8" viewBox="0 0 24 24">
                        <path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="ph-filter">
            <div class="ph-filter-head">
                <svg width="14" height="14" fill="none" stroke="#64748b" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                <p class="ph-filter-head-title">{{ __('Filters') }}</p>
                @if (request()->hasAny(['user_id', 'month', 'year', 'category']))
                    <span class="ph-badge-active">
                        <span style="width:6px;height:6px;background:#f59e0b;border-radius:50%;display:inline-block;"></span>
                        {{ __('Filters active') }}
                    </span>
                @endif
            </div>
            <div class="ph-filter-body">
                <form method="GET" action="{{ route('purchases.index') }}" id="filter-form">
                    <div class="ph-filter-grid">
                        @if (auth()->user()->hasRole('admin'))
                            <div>
                                <label class="filter-label">{{ __('User') }}</label>
                                <select name="user_id" class="ph-select">
                                    <option value="">{{ __('All Users') }}</option>
                                    @foreach ($users ?? [] as $user)
                                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div>
                            <label class="filter-label">{{ __('Month') }}</label>
                            <select name="month" class="ph-select">
                                <option value="">{{ __('All Months') }}</option>
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>{{ now()->month($i)->translatedFormat('F') }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="filter-label">{{ __('Year') }}</label>
                            <select name="year" class="ph-select">
                                <option value="">{{ __('All Years') }}</option>
                                @for ($i = date('Y'); $i >= date('Y') - 5; $i--)
                                    <option value="{{ $i }}" {{ request('year') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="filter-label">{{ __('Category') }}</label>
                            <select name="category" class="ph-select">
                                <option value="">{{ __('All Categories') }}</option>
                                @foreach ($categories ?? [] as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->icon ?? '📦' }} {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="ph-filter-actions">
                        <button type="submit" class="ph-btn-dark">
                            <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            {{ __('Apply Filters') }}
                        </button>
                        <a href="{{ route('purchases.index') }}" class="ph-btn-ghost">
                            <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            {{ __('Reset Filters') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Table --}}
        <div class="ph-table-wrap">
            <div class="ph-toolbar">
                <p class="ph-toolbar-text">
                    {{ __('Showing') }} <strong>{{ $purchases->firstItem() ?? 0 }}</strong> – <strong>{{ $purchases->lastItem() ?? 0 }}</strong>
                    {{ __('of') }} <strong>{{ $purchases->total() }}</strong> {{ __('purchases') }}
                </p>
                @if (!auth()->user()->hasRole('admin'))
                    <a href="{{ route('purchases.create') }}" class="ph-btn-green">
                        <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        {{ __('Add Purchase') }}
                    </a>
                @endif
            </div>

            <div class="ph-table-container">
                <table class="ph-table">
                    <thead>
                        <tr>
                            <th>{{ __('Item') }}</th>
                            <th>{{ __('Category') }}</th>
                            <th>{{ __('Qty') }}</th>
                            <th>{{ __('Unit Price') }}</th>
                            <th>{{ __('Total') }}</th>
                            <th>{{ __('Date') }}</th>
                            @if (!auth()->user()->hasRole('admin'))
                                <th>{{ __('Actions') }}</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($purchases ?? [] as $purchase)
                            <tr>
                                <td>
                                    <p class="ph-item-name">{{ $purchase->item_name }}</p>
                                    @if ($purchase->store_name)
                                        <p class="ph-item-store">
                                            <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                            {{ $purchase->store_name }}
                                        </p>
                                    @endif
                                    @if ($purchase->description)
                                        <p class="ph-item-desc" title="{{ $purchase->description }}">{{ \Illuminate\Support\Str::limit($purchase->description, 50) }}</p>
                                    @endif
                                    @if (auth()->user()->hasRole('admin') && isset($purchase->user))
                                        <span class="ph-user-badge">
                                            <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            {{ $purchase->user->name }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @php $c = $purchase->category->color ?? '#6366f1'; @endphp
                                    <span class="ph-cat" style="background:{{ $c }}12;color:{{ $c }};border:1px solid {{ $c }}25;">
                                        {{ $purchase->category->icon ?? '📦' }}
                                        {{ $purchase->category->name ?? __('Uncategorized') }}
                                    </span>
                                </td>
                                <td><span class="ph-qty">{{ number_format($purchase->quantity) }}</span></td>
                                <td>
                                    <span class="ph-price">{{ number_format($purchase->amount, 2) }}</span>
                                    <span class="ph-price-unit">{{ $currencySymbol }}</span>
                                </td>
                                <td>
                                    <span class="ph-total">{{ number_format($purchase->total_amount, 2) }}</span>
                                    <span class="ph-price-unit">{{ $currencySymbol }}</span>
                                </td>
                                <td>
                                    <span class="ph-date-chip">
                                        <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ $purchase->purchase_date->translatedFormat('d M Y') }}
                                    </span>
                                </td>
                                @if (!auth()->user()->hasRole('admin'))
                                    <td>
                                        <div class="ph-actions">
                                            <a href="{{ route('purchases.edit', $purchase) }}" class="ph-action-edit">
                                                <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                {{ __('Edit') }}
                                            </a>
                                            <form method="POST" action="{{ route('purchases.destroy', $purchase) }}" style="display:inline;"
                                                onsubmit="return confirm('{{ __('Are you sure you want to delete this purchase? This action cannot be undone.') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="ph-action-del">
                                                    <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->hasRole('admin') ? '6' : '7' }}" style="text-align: center;">
                                    <div class="ph-empty">
                                        <div class="ph-empty-icon">
                                            <svg width="26" height="26" fill="none" stroke="#cbd5e1" stroke-width="1.5" viewBox="0 0 24 24">
                                                <path d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                            </svg>
                                        </div>
                                        <h3>{{ __('No purchases found') }}</h3>
                                        <p>{{ __('Try adjusting your filters or add a new purchase.') }}</p>
                                        <div class="ph-empty-btns">
                                            @if (request()->hasAny(['user_id', 'month', 'year', 'category']))
                                                <a href="{{ route('purchases.index') }}" class="ph-btn-ghost">
                                                    {{ __('Clear Filters') }}
                                                </a>
                                            @endif
                                            @if (!auth()->user()->hasRole('admin'))
                                                <a href="{{ route('purchases.create') }}" class="ph-btn-dark">
                                                    {{ __('Add your first purchase') }}
                                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($purchases->hasPages())
                <div class="ph-pagination">
                    {{ $purchases->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>