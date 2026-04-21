<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>
    
    <div class="py-6 px-4 sm:px-6 lg:px-8 w-full max-w-full overflow-x-hidden">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6">
            <div class="bg-white rounded-xl shadow-lg p-4 md:p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">{{ __('Total Users') }}</p>
                        <p class="text-2xl font-bold">{{ $totalUsers ?? 0 }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $totalRegularUsers ?? 0 }} {{ __('regular') }}, {{ $totalAdmins ?? 0 }} {{ __('admin') }}</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3 flex-shrink-0">
                        <svg class="w-6 h-6 md:w-8 md:h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-4 md:p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">{{ __('Total Purchases') }}</p>
                        <p class="text-2xl font-bold">{{ number_format($totalPurchases ?? 0) }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ __('All time') }}</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-3 flex-shrink-0">
                        <svg class="w-6 h-6 md:w-8 md:h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-4 md:p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">{{ __('Total Spent') }}</p>
                        <p class="text-2xl font-bold">${{ number_format($totalSpent ?? 0, 2) }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ __('Across all users') }}</p>
                    </div>
                    <div class="bg-purple-100 rounded-full p-3 flex-shrink-0">
                        <svg class="w-6 h-6 md:w-8 md:h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-4 md:p-6 hover:shadow-xl transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">{{ __('Average per User') }}</p>
                        <p class="text-2xl font-bold">${{ number_format(($totalSpent ?? 0) / max($totalRegularUsers ?? 1, 1), 2) }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ __('Per regular user') }}</p>
                    </div>
                    <div class="bg-yellow-100 rounded-full p-3 flex-shrink-0">
                        <svg class="w-6 h-6 md:w-8 md:h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Top Users & Categories -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 mb-6">
            <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
                <h3 class="text-lg font-semibold mb-4">{{ __('Top Spending Users') }}</h3>
                <div class="space-y-4">
                    @forelse(($topUsers ?? []) as $user)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium truncate">{{ $user->user->name ?? __('Unknown') }}</span>
                            <span class="ml-2 flex-shrink-0">${{ number_format($user->total ?? 0, 2) }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            @php
                                $maxTotal = ($topUsers && $topUsers->first()) ? ($topUsers->first()->total ?? 1) : 1;
                                $percentage = ($maxTotal > 0) ? (($user->total ?? 0) / $maxTotal) * 100 : 0;
                            @endphp
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                    @empty
                        <p class="text-gray-500 text-center">{{ __('No purchases yet') }}</p>
                    @endforelse
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
                <h3 class="text-lg font-semibold mb-4">{{ __('Category Distribution') }}</h3>
                <div class="space-y-4">
                    @forelse(($categoryStats ?? []) as $stat)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium truncate">{{ $stat->category->name ?? __('Unknown') }}</span>
                            <span class="ml-2 flex-shrink-0">${{ number_format($stat->total ?? 0, 2) }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            @php
                                $maxTotalCat = ($categoryStats && $categoryStats->first()) ? ($categoryStats->first()->total ?? 1) : 1;
                                $percentageCat = ($maxTotalCat > 0) ? (($stat->total ?? 0) / $maxTotalCat) * 100 : 0;
                            @endphp
                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ $percentageCat }}%"></div>
                        </div>
                    </div>
                    @empty
                        <p class="text-gray-500 text-center">{{ __('No category data') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
        
        <!-- Recent Purchases -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-4 md:px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold">{{ __('Recent Purchases') }}</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('User') }}</th>
                            <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Item') }}</th>
                            <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Category') }}</th>
                            <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Amount') }}</th>
                            <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse(($recentPurchases ?? []) as $purchase)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 md:px-6 py-4 text-sm">{{ $purchase->user->name ?? __('Unknown') }}</td>
                            <td class="px-4 md:px-6 py-4 text-sm font-medium">{{ $purchase->item_name ?? __('N/A') }}</td>
                            <td class="px-4 md:px-6 py-4 text-sm">{{ $purchase->category->name ?? __('Unknown') }}</td>
                            <td class="px-4 md:px-6 py-4 text-sm font-semibold">${{ number_format($purchase->total_amount ?? 0, 2) }}</td>
                            <td class="px-4 md:px-6 py-4 text-sm">{{ isset($purchase->purchase_date) ? $purchase->purchase_date->format('d/m/Y') : __('N/A') }}</td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 md:px-6 py-12 text-center text-gray-500">
                                    {{ __('No purchases found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>