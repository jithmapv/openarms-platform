<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription - {{ $prescription->prescription_code }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #333;
            padding: 40px;
        }

        .header {
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #2c3e50;
            font-size: 28pt;
            margin-bottom: 5px;
        }

        .header .tagline {
            color: #7f8c8d;
            font-size: 11pt;
            margin-bottom: 10px;
        }

        .prescription-code {
            background-color: #ecf0f1;
            padding: 10px 15px;
            border-radius: 5px;
            display: inline-block;
            margin-top: 10px;
            font-weight: bold;
            font-size: 11pt;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            background-color: #34495e;
            color: white;
            padding: 8px 15px;
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }

        .info-row {
            display: table-row;
        }

        .info-label {
            display: table-cell;
            font-weight: bold;
            width: 180px;
            padding: 5px 10px 5px 0;
            color: #2c3e50;
        }

        .info-value {
            display: table-cell;
            padding: 5px 0;
            color: #34495e;
        }

        .medications-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .medications-table th {
            background-color: #34495e;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 11pt;
        }

        .medications-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }

        .medications-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .notes-box {
            background-color: #fff8dc;
            border-left: 4px solid #f39c12;
            padding: 15px;
            margin-top: 10px;
        }

        .doctor-signature {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

        .signature-section {
            display: table;
            width: 100%;
        }

        .signature-left {
            display: table-cell;
            width: 60%;
            vertical-align: top;
        }

        .signature-right {
            display: table-cell;
            width: 40%;
            text-align: right;
            vertical-align: top;
        }

        .signature-image {
            max-width: 150px;
            max-height: 60px;
            margin-bottom: 5px;
        }

        .verification-footer {
            position: fixed;
            bottom: 20px;
            left: 40px;
            right: 40px;
            border-top: 2px solid #2c3e50;
            padding-top: 15px;
            font-size: 9pt;
            color: #7f8c8d;
        }

        .verification-url {
            color: #3498db;
            font-weight: bold;
            text-decoration: none;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 3px;
            font-size: 10pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-issued {
            background-color: #27ae60;
            color: white;
        }

        .status-revoked {
            background-color: #e74c3c;
            color: white;
        }

        .status-expired {
            background-color: #95a5a6;
            color: white;
        }

        @page {
            margin: 100px 50px 80px 50px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>MindCare</h1>
        <div class="tagline">Mental Health & Wellness Platform</div>
        <div class="prescription-code">
            Prescription Code: {{ $prescription->prescription_code }}
        </div>
        <div style="margin-top: 10px;">
            <span class="status-badge status-{{ $prescription->status }}">
                {{ strtoupper($prescription->status) }}
            </span>
        </div>
    </div>

    <!-- Patient Information -->
    <div class="section">
        <div class="section-title">Patient Information</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Patient Name:</div>
                <div class="info-value">{{ $prescription->patient->name }}</div>
            </div>
            @if($prescription->data['patient_dob'] ?? null)
            <div class="info-row">
                <div class="info-label">Date of Birth:</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($prescription->data['patient_dob'])->format('F d, Y') }}</div>
            </div>
            @endif
            <div class="info-row">
                <div class="info-label">Prescription Date:</div>
                <div class="info-value">{{ $prescription->issued_at->format('F d, Y') }}</div>
            </div>
            @if($prescription->expires_at)
            <div class="info-row">
                <div class="info-label">Valid Until:</div>
                <div class="info-value">{{ $prescription->expires_at->format('F d, Y') }}</div>
            </div>
            @endif
        </div>
    </div>

    <!-- Diagnosis (if provided) -->
    @if($prescription->data['diagnosis'] ?? null)
    <div class="section">
        <div class="section-title">Diagnosis</div>
        <div style="padding: 10px 0;">
            {{ $prescription->data['diagnosis'] }}
        </div>
    </div>
    @endif

    <!-- Medications -->
    <div class="section">
        <div class="section-title">Prescribed Medications</div>
        <table class="medications-table">
            <thead>
                <tr>
                    <th style="width: 25%;">Medication</th>
                    <th style="width: 20%;">Dosage</th>
                    <th style="width: 20%;">Frequency</th>
                    <th style="width: 15%;">Duration</th>
                    <th style="width: 20%;">Instructions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prescription->items as $item)
                <tr>
                    <td><strong>{{ $item->drug_name }}</strong></td>
                    <td>{{ $item->dosage }}</td>
                    <td>{{ $item->frequency }}</td>
                    <td>{{ $item->duration }}</td>
                    <td>{{ $item->notes ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Notes and Instructions -->
    @if($prescription->data['notes'] ?? null)
    <div class="section">
        <div class="section-title">Additional Notes</div>
        <div class="notes-box">
            {{ $prescription->data['notes'] }}
        </div>
    </div>
    @endif

    @if($prescription->data['follow_up_instructions'] ?? null)
    <div class="section">
        <div class="section-title">Follow-up Instructions</div>
        <div style="padding: 10px 0;">
            {{ $prescription->data['follow_up_instructions'] }}
        </div>
    </div>
    @endif

    <!-- Doctor Signature -->
    <div class="doctor-signature">
        <div class="signature-section">
            <div class="signature-left">
                <div class="info-grid">
                    <div class="info-row">
                        <div class="info-label">Prescribed By:</div>
                        <div class="info-value"><strong>{{ $prescription->doctor->name }}</strong></div>
                    </div>
                    @if($prescription->doctor->resourcePersonProfile->license_number)
                    <div class="info-row">
                        <div class="info-label">License Number:</div>
                        <div class="info-value">{{ $prescription->doctor->resourcePersonProfile->license_number }}</div>
                    </div>
                    @endif
                    @if($prescription->doctor->resourcePersonProfile->clinic_name)
                    <div class="info-row">
                        <div class="info-label">Clinic/Organization:</div>
                        <div class="info-value">{{ $prescription->doctor->resourcePersonProfile->clinic_name }}</div>
                    </div>
                    @endif
                </div>
            </div>
            <div class="signature-right">
                @if($prescription->doctor->resourcePersonProfile->signature_path && Storage::exists($prescription->doctor->resourcePersonProfile->signature_path))
                <div>
                    <img src="{{ Storage::path($prescription->doctor->resourcePersonProfile->signature_path) }}"
                         alt="Doctor Signature"
                         class="signature-image">
                </div>
                @endif
                <div style="border-top: 1px solid #333; padding-top: 5px; margin-top: 10px;">
                    <strong>Doctor's Signature</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Verification Footer -->
    <div class="verification-footer">
        <div style="text-align: center;">
            <strong>Verify this prescription online:</strong><br>
            <a href="{{ $prescription->verification_url }}" class="verification-url">
                {{ $prescription->verification_url }}
            </a>
        </div>
        <div style="text-align: center; margin-top: 10px; font-size: 8pt;">
            This is a digitally certified prescription from MindCare Platform.
            Verification Code: <strong>{{ $prescription->verification_code }}</strong>
        </div>
    </div>
</body>
</html>
