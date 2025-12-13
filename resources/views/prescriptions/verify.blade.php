<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription Verification - MindCare</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            width: 100%;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .header p {
            opacity: 0.9;
        }

        .content {
            padding: 40px;
        }

        .status {
            text-align: center;
            margin-bottom: 30px;
        }

        .status-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }

        .status-icon.valid {
            background-color: #d4edda;
            color: #155724;
        }

        .status-icon.invalid {
            background-color: #f8d7da;
            color: #721c24;
        }

        .status-icon.not-found {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .status-title.valid {
            color: #28a745;
        }

        .status-title.invalid {
            color: #dc3545;
        }

        .status-title.not-found {
            color: #ffc107;
        }

        .info-box {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #dee2e6;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #495057;
        }

        .info-value {
            color: #212529;
            text-align: right;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .badge-danger {
            background-color: #dc3545;
            color: white;
        }

        .badge-secondary {
            background-color: #6c757d;
            color: white;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .alert-warning {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
        }

        .alert-info {
            background-color: #d1ecf1;
            border: 1px solid #17a2b8;
            color: #0c5460;
        }

        .footer {
            text-align: center;
            padding: 20px;
            background-color: #f8f9fa;
            color: #6c757d;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>MindCare</h1>
            <p>Prescription Verification System</p>
        </div>

        <div class="content">
            @if(!$found)
                <div class="status">
                    <div class="status-icon not-found">⚠️</div>
                    <div class="status-title not-found">Prescription Not Found</div>
                    <p style="color: #6c757d; margin-top: 10px;">{{ $message }}</p>
                </div>

                <div class="alert alert-warning">
                    <strong>Note:</strong> If you believe this is an error, please contact MindCare support or verify the code with the prescribing doctor.
                </div>
            @else
                @if($isValid)
                    <div class="status">
                        <div class="status-icon valid">✓</div>
                        <div class="status-title valid">Valid Prescription</div>
                        <p style="color: #6c757d; margin-top: 10px;">This prescription is authentic and has not been altered.</p>
                    </div>
                @else
                    <div class="status">
                        <div class="status-icon invalid">✗</div>
                        <div class="status-title invalid">Invalid Prescription</div>
                        <p style="color: #6c757d; margin-top: 10px;">
                            This prescription is no longer valid.
                            @if($prescription->status === 'revoked')
                                It has been revoked by the prescribing doctor.
                            @elseif($prescription->status === 'expired')
                                It has expired.
                            @endif
                        </p>
                    </div>
                @endif

                <div class="info-box">
                    <div class="info-row">
                        <div class="info-label">Prescription Code:</div>
                        <div class="info-value"><strong>{{ $prescription->prescription_code }}</strong></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Patient Name:</div>
                        <div class="info-value">{{ $prescription->patient->name }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Prescribed By:</div>
                        <div class="info-value">{{ $prescription->doctor->name }}</div>
                    </div>
                    @if($prescription->doctor->resourcePersonProfile->license_number)
                    <div class="info-row">
                        <div class="info-label">Doctor's License:</div>
                        <div class="info-value">{{ $prescription->doctor->resourcePersonProfile->license_number }}</div>
                    </div>
                    @endif
                    <div class="info-row">
                        <div class="info-label">Issue Date:</div>
                        <div class="info-value">{{ $prescription->issued_at->format('F d, Y') }}</div>
                    </div>
                    @if($prescription->expires_at)
                    <div class="info-row">
                        <div class="info-label">Expiry Date:</div>
                        <div class="info-value">{{ $prescription->expires_at->format('F d, Y') }}</div>
                    </div>
                    @endif
                    <div class="info-row">
                        <div class="info-label">Status:</div>
                        <div class="info-value">
                            @if($prescription->status === 'issued')
                                <span class="badge badge-success">{{ strtoupper($prescription->status) }}</span>
                            @elseif($prescription->status === 'revoked')
                                <span class="badge badge-danger">{{ strtoupper($prescription->status) }}</span>
                            @else
                                <span class="badge badge-secondary">{{ strtoupper($prescription->status) }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="alert alert-info">
                    <strong>Privacy Notice:</strong> This verification only shows limited information for security purposes. Full prescription details are only accessible to the patient and prescribing doctor.
                </div>
            @endif
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} MindCare Platform. All rights reserved.</p>
            <p style="margin-top: 5px;">For support, contact: support@mindcare.com</p>
        </div>
    </div>
</body>
</html>
