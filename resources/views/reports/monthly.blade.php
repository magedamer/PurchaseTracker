<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monthly Report - {{ $month }}/{{ $year }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #333;
        }
        .summary {
            margin-bottom: 30px;
            padding: 15px;
            background: #f0f0f0;
            border-radius: 5px;
        }
        .summary table {
            width: 100%;
        }
        .summary td {
            padding: 5px;
        }
        .category-section {
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Household Purchase Report</h1>
        <h2>{{ date('F', mktime(0, 0, 0, $month, 1)) }} {{ $year }}</h2>
    </div>
    
    <div class="summary">
        <h3>Summary</h3>
        <table>
            <tr>
                <td><strong>Total Spent:</strong></td>
                <td>${{ number_format($totalAmount, 2) }}</td>
            </tr>
            <tr>
                <td><strong>Total Purchases:</strong></td>
                <td>{{ $purchases->count() }}</td>
            </tr>
            <tr>
                <td><strong>Average per Purchase:</strong></td>
                <td>${{ number_format($purchases->avg('total_amount') ?? 0, 2) }}</td>
            </tr>
        </table>
    </div>
    
    <div class="category-section">
        <h3>Spending by Category</h3>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Total Spent</th>
                    <th>Items Count</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categoryTotals as $category => $total)
                <tr>
                    <td>{{ $category }}</td>
                    <td>${{ number_format($total, 2) }}</td>
                    <td>{{ $purchases->where('category.name', $category)->count() }}</td>
                    <td>{{ number_format(($total / $totalAmount) * 100, 1) }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="details-section">
        <h3>Purchase Details</h3>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchases as $purchase)
                <tr>
                    <td>{{ $purchase->purchase_date->format('M d, Y') }}</td>
                    <td>{{ $purchase->item_name }}</td>
                    <td>{{ $purchase->category->name }}</td>
                    <td>{{ $purchase->quantity }}</td>
                    <td>${{ number_format($purchase->amount, 2) }}</td>
                    <td>${{ number_format($purchase->total_amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="footer">
        <p>Generated on {{ now()->format('F j, Y g:i A') }}</p>
    </div>
</body>
</html>