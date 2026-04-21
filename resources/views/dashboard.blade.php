<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    
    <div class="py-6">
        <!-- Welcome Banner -->
        <div class="bg-gradient-to-r from-purple-500 to-blue-600 rounded-xl shadow-lg p-6 mb-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold mb-2">
                        {{ __('Welcome') }}, {{ auth()->user()->name }}!
                    </h3>
                    <p class="opacity-90">{{ __('Here is your spending summary for') }} {{ now()->translatedFormat('F Y') }}</p>
                </div>
                <div class="text-6xl animate-bounce">
                    📊
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">{{ __('Total Spent') }}</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($totalSpent ?? 0, 2) }} {{ __('EGP') }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ __('All time') }}</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">{{ __('This Month') }}</p>
                        <p class="text-2xl font-bold text-gray-800">{{ number_format($monthlyTotal ?? 0, 2) }} {{ __('EGP') }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ now()->translatedFormat('F Y') }}</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">{{ __('Items Purchased') }}</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $totalItems ?? 0 }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ __('This month') }}</p>
                    </div>
                    <div class="bg-purple-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('Spending by Category') }}</h3>
                <canvas id="categoryChart" height="250"></canvas>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ __('Daily Spending') }} ({{ now()->translatedFormat('F Y') }})</h3>
                <canvas id="dailyChart" height="250"></canvas>
            </div>
        </div>
        
        <!-- Recent Purchases -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">{{ __('Recent Purchases') }}</h3>
                <a href="{{ route('purchases.index') }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium transition">
                    {{ __('View All') }} ←
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Item Name') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Category') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Amount') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recentPurchases ?? [] as $purchase)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $purchase->item_name }}</div>
                                @if($purchase->store_name)
                                    <div class="text-xs text-gray-500">{{ $purchase->store_name }}</div>
                                @endif
                             </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs rounded-full" style="background-color: {{ $purchase->category->color ?? '#6366f1' }}20; color: {{ $purchase->category->color ?? '#6366f1' }}">
                                    {{ $purchase->category->name ?? __('Uncategorized') }}
                                </span>
                             </td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                {{ number_format($purchase->total_amount, 2) }} {{ __('EGP') }}
                             </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $purchase->purchase_date->translatedFormat('d M Y') }}
                             </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                </svg>
                                <p class="mt-2">{{ __('No purchases found') }}</p>
                                <a href="{{ route('purchases.create') }}" class="mt-4 inline-block text-purple-600 hover:text-purple-800">
                                    {{ __('Add your first purchase') }} ←
                                </a>
                             </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script>
        // Helper function to get translated text for charts
        const currencySymbol = '{{ app()->getLocale() == "ar" ? "ج.م" : "EGP" }}';
        const noDataText = '{{ __("No data") }}';
        
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: @json($categoryLabels ?? [__('No data')]),
                datasets: [{
                    data: @json($categoryData ?? [0]),
                    backgroundColor: ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#06b6d4', '#84cc16']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return `${label}: ${value.toFixed(2)} ${currencySymbol} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
        
        const dailyCtx = document.getElementById('dailyChart').getContext('2d');
        new Chart(dailyCtx, {
            type: 'line',
            data: {
                labels: @json($dailyLabels ?? []),
                datasets: [{
                    label: '{{ __("Daily Spending") }}',
                    data: @json($dailyData ?? []),
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toFixed(2) + ' ' + currencySymbol;
                            }
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y.toFixed(2) + ' ' + currencySymbol;
                            }
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>