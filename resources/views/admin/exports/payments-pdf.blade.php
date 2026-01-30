<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Payments Export</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #10b981;
        }

        .header h1 {
            margin: 0 0 5px 0;
            font-size: 18px;
            color: #047857;
        }

        .header p {
            margin: 2px 0;
            font-size: 9px;
            color: #666;
        }

        .summary {
            margin-bottom: 15px;
            padding: 8px;
            background: #f3f4f6;
        }

        .summary-grid {
            width: 100%;
        }

        .summary-row {
            margin-bottom: 5px;
        }

        .summary-label {
            font-weight: bold;
            display: inline-block;
            width: 45%;
            font-size: 9px;
        }

        .summary-value {
            display: inline-block;
            width: 53%;
            font-size: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background: #10b981;
            color: white;
            padding: 6px 4px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
        }

        td {
            padding: 5px 4px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 8px;
        }

        tr:nth-child(even) {
            background: #f9fafb;
        }

        .status {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
        }

        .status-succeeded {
            background: #d1fae5;
            color: #065f46;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Payments Export Report</h1>
        <p>Date Range: {{ $startDate }} - {{ $endDate }}</p>
        <p>Generated: {{ $exportDate }}</p>
    </div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-row">
                <span class="summary-label">Total Payments:</span>
                <span class="summary-value">{{ $totalPayments }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Total Amount:</span>
                <span class="summary-value">${{ number_format($totalAmount, 2) }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Platform Commission:</span>
                <span class="summary-value">${{ number_format($totalCommission, 2) }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Total Refunded:</span>
                <span class="summary-value">${{ number_format($totalRefunded, 2) }}</span>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Booking</th>
                <th>Patient</th>
                <th>Professional</th>
                <th>Amount</th>
                <th>Commission</th>
                <th>Status</th>
                <th>Paid At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payments as $payment)
                <tr>
                    <td>{{ $payment->id }}</td>
                    <td>{{ $payment->booking_id }}</td>
                    <td>{{ $payment->booking->patient->name ?? 'N/A' }}</td>
                    <td>{{ $payment->booking->resourcePerson->name ?? 'N/A' }}</td>
                    <td>{{ $payment->currency }} {{ number_format($payment->amount, 2) }}</td>
                    <td>{{ number_format($payment->platform_commission, 2) }}</td>
                    <td>
                        <span class="status status-{{ $payment->status }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </td>
                    <td>{{ $payment->paid_at ? $payment->paid_at->format('M d, Y H:i') : 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>This is a system-generated report. No signature required.</p>
    </div>
</body>

</html>
