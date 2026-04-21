<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📈 Monthly Report - {{ date('F', mktime(0, 0, 0, $month, 1)) }} {{ $year }}
            </h2>
            <a href="{{ route('export.monthly', ['month' => $month, 'year' => $year]) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg shadow transition">
                📥 Export PDF
            </a>
        </div>
    </x-slot>
    
    <div class="py-6">
        <!-- Summary -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-lg p-6 mb-6 text-white">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <p class="text-sm opacity-90">Total Spent</p>
                    <p class="text-3xl font-bold">${{ number_format($totalAmount, 2) }}</p>
                </div>
                <div>
                    <p class="text-sm opacity-90">Total Purchases</p>
                    <p class="text-3xl font-bold">{{ $purchases->count() }}</p>
                </div>
                <div>
                    <p class="text-sm opacity-90">Average per Purchase</p>
                    <p class="text-3xl font-bold">${{ number_format($purchases->avg('total_amount') ?? 0, 2) }}</p>
                </div>
            </div>
        </div>
        
        <!-- Category Breakdown -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Spending by Category</h3>
            <div class="space-y-4">
                @foreach($categoryTotals as $category => $data)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-medium">{{ $category }}</span>
                        <span class="text-gray-600">${{ number_format($data['total'], 2) }} ({{ $data['count'] }} items)</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        @php
                            $percentage = ($data['total'] / $totalAmount) * 100;
                        @endphp
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
        <!-- Daily Breakdown -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-800">Daily Spending Details</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Spent</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($dailyTotals as $date => $total)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ \Carbon\Carbon::parse($date)->format('l, F j, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                ${{ number_format($total, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $purchases->where('purchase_date', $date)->count() }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                @foreach($purchases->where('purchase_date', $date) as $purchase)
                                    <div class="mb-1">
                                        • {{ $purchase->item_name }} 
                                        (x{{ $purchase->quantity }}) - 
                                        ${{ number_format($purchase->total_amount, 2) }}
                                    </div>
                                @endforeach
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>