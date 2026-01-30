<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Analytics Summary</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            line-height: 1.6;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid #6366f1;
        }

        .header h1 {
            margin: 0 0 10px 0;
            font-size: 22px;
            color: #4338ca;
        }

        .header p {
            margin: 3px 0;
            font-size: 10px;
            color: #666;
        }

        .stats-grid {
            width: 100%;
            margin-top: 20px;
        }

        .stat-card {
            width: 48%;
            display: inline-block;
            vertical-align: top;
            margin-bottom: 15px;
            padding: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            background: #f9fafb;
        }

        .stat-card:nth-child(odd) {
            margin-right: 3%;
        }

        .stat-label {
            font-size: 9px;
            color: #6b7280;
            margin-bottom: 5px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .stat-value {
            font-size: 18px;
            color: #1f2937;
            font-weight: bold;
        }

        .section-title {
            font-size: 14px;
            color: #4338ca;
            margin: 25px 0 10px 0;
            padding-bottom: 5px;
            border-bottom: 2px solid #e5e7eb;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 9px;
            color: #666;
            padding-top: 15px;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Analytics Summary Report</h1>
        <p>Date Range: {{ $startDate }} - {{ $endDate }}</p>
        <p>Generated: {{ $exportDate }}</p>
    </div>

    <h2 class="section-title">User Statistics</h2>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Users</div>
            <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Patients</div>
            <div class="stat-value">{{ number_format($stats['total_patients']) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Professionals</div>
            <div class="stat-value">{{ number_format($stats['total_resource_persons']) }}</div>
        </div>
    </div>

    <h2 class="section-title">Booking Statistics</h2>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Bookings</div>
            <div class="stat-value">{{ number_format($stats['total_bookings']) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Completed Bookings</div>
            <div class="stat-value">{{ number_format($stats['completed_bookings']) }}</div>
        </div>
    </div>

    <h2 class="section-title">Revenue Statistics</h2>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value">${{ number_format($stats['total_revenue'], 2) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Platform Commission</div>
            <div class="stat-value">${{ number_format($stats['total_commission'], 2) }}</div>
        </div>
    </div>

    <div class="footer">
        <p>This is a confidential system-generated report.</p>
        <p>For internal use only. Do not distribute without authorization.</p>
    </div>
</body>

</html>
