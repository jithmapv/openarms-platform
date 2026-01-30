<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Bookings Export</title>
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
            border-bottom: 2px solid #3b82f6;
        }

        .header h1 {
            margin: 0 0 5px 0;
            font-size: 18px;
            color: #1e40af;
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

        .summary p {
            margin: 3px 0;
            font-size: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background: #3b82f6;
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

        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-confirmed {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-cancelled {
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
        <h1>Bookings Export Report</h1>
        <p>Date Range: {{ $startDate }} - {{ $endDate }}</p>
        <p>Generated: {{ $exportDate }}</p>
    </div>

    <div class="summary">
        <p><strong>Total Bookings:</strong> {{ $totalBookings }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Professional</th>
                <th>Service</th>
                <th>Scheduled</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>
                    <td>{{ $booking->patient->name }}</td>
                    <td>{{ $booking->resourcePerson->name }}</td>
                    <td>{{ Str::limit($booking->serviceProgram->title, 25) }}</td>
                    <td>{{ $booking->scheduled_at->format('M d, Y H:i') }}</td>
                    <td>
                        <span class="status status-{{ $booking->status->value }}">
                            {{ ucfirst($booking->status->value) }}
                        </span>
                    </td>
                    <td>{{ $booking->payment ? ucfirst($booking->payment->status) : 'N/A' }}</td>
                    <td>{{ $booking->payment ? $booking->payment->currency . ' ' . number_format($booking->payment->amount, 2) : 'N/A' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>This is a system-generated report. No signature required.</p>
    </div>
</body>

</html>
