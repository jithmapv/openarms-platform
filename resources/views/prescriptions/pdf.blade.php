<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription - {{ $prescription->prescription_code }}</title>
    <style>
        /* NOTE:
      This view is designed for PDF rendering (DomPDF/snappy/etc).
      Tailwind/Flowbite classes usually won't apply in PDF engines,
      so we use compact, print-safe CSS here.
    */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            color: #0f172a;
            /* slate-900 */
            background: #ffffff;
            padding: 40px;
            line-height: 1.35;
        }

        .card {
            border: 1px solid #e2e8f0;
            /* slate-200 */
            border-radius: 12px;
            overflow: hidden;
        }

        .header {
            padding: 26px 28px;
            background: #064e3b;
            /* emerald-900 */
            color: #ffffff;
        }

        .header h1 {
            font-size: 22pt;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .header p {
            font-size: 10.5pt;
            opacity: 0.9;
        }

        .meta-row {
            margin-top: 12px;
            font-size: 10pt;
            opacity: 0.95;
        }

        .pill {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 9.5pt;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .content {
            padding: 26px 28px;
        }

        .section {
            margin-bottom: 18px;
        }

        .section-title {
            font-size: 12pt;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e2e8f0;
        }

        .info-grid {
            width: 100%;
        }

        .info-row {
            margin-bottom: 8px;
        }

        .info-label {
            font-weight: 700;
            color: #334155;
            /* slate-700 */
            display: inline-block;
            width: 32%;
            vertical-align: top;
        }

        .info-value {
            display: inline-block;
            width: 66%;
            color: #0f172a;
            vertical-align: top;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }

        .table th {
            background: #0f172a;
            /* slate-900 */
            color: #ffffff;
            padding: 10px;
            font-size: 10pt;
            text-align: left;
        }

        .table td {
            padding: 10px;
            border-top: 1px solid #e2e8f0;
            font-size: 10pt;
            vertical-align: top;
        }

        .table tr:nth-child(even) {
            background: #f8fafc;
            /* slate-50 */
        }

        .note {
            background: #fffbeb;
            /* amber-50 */
            border-left: 4px solid #f59e0b;
            /* amber-500 */
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 10.5pt;
            color: #92400e;
            /* amber-800 */
        }

        .signature-wrap {
            margin-top: 26px;
            width: 100%;
        }

        .sig-left {
            width: 48%;
            display: inline-block;
            vertical-align: top;
        }

        .sig-right {
            width: 48%;
            display: inline-block;
            text-align: right;
            vertical-align: top;
        }

        .signature-image {
            max-width: 160px;
            max-height: 70px;
            margin-bottom: 6px;
        }

        .sig-line {
            display: inline-block;
            min-width: 220px;
            border-top: 1px solid #0f172a;
            padding-top: 6px;
            font-weight: 700;
            font-size: 10pt;
            color: #0f172a;
        }

        .footer {
            position: fixed;
            bottom: 18px;
            left: 40px;
            right: 40px;
            border-top: 1px solid #e2e8f0;
            padding-top: 12px;
            font-size: 9pt;
            color: #475569;
            /* slate-600 */
            text-align: center;
        }

        .footer a {
            color: #047857;
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>

<body>
    <div class="card">
        {{-- Header --}}
        <div class="header">
            <h1>Prescription</h1>
            <p>OpenArms Platform • Secure Digital Prescription</p>

            <div class="meta-row">
                Prescription Code: <strong>{{ $prescription->prescription_code }}</strong>
                &nbsp;&nbsp;•&nbsp;&nbsp;
                Issued: <strong>{{ $prescription->issued_at->format('F d, Y') }}</strong>

                <div style="margin-top: 10px;">
                    <span class="pill">{{ strtoupper($prescription->status) }}</span>
                </div>
            </div>
        </div>

        <div class="content">
            {{-- Patient Information --}}
            <div class="section">
                <div class="section-title">Patient Information</div>
                <div class="info-grid">
                    <div class="info-row">
                        <div class="info-label">Patient Name</div>
                        <div class="info-value">{{ $prescription->patient->name }}</div>
                    </div>

                    @if ($prescription->data['patient_dob'] ?? null)
                        <div class="info-row">
                            <div class="info-label">Date of Birth</div>
                            <div class="info-value">
                                {{ \Carbon\Carbon::parse($prescription->data['patient_dob'])->format('F d, Y') }}</div>
                        </div>
                    @endif

                    <div class="info-row">
                        <div class="info-label">Prescription Date</div>
                        <div class="info-value">{{ $prescription->issued_at->format('F d, Y') }}</div>
                    </div>

                    @if ($prescription->expires_at)
                        <div class="info-row">
                            <div class="info-label">Valid Until</div>
                            <div class="info-value">{{ $prescription->expires_at->format('F d, Y') }}</div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Prescriber Information --}}
            <div class="section">
                <div class="section-title">Prescriber</div>
                <div class="info-grid">
                    <div class="info-row">
                        <div class="info-label">Prescribed By</div>
                        <div class="info-value"><strong>{{ $prescription->doctor->name }}</strong></div>
                    </div>

                    @if ($prescription->doctor->resourcePersonProfile->license_number)
                        <div class="info-row">
                            <div class="info-label">License Number</div>
                            <div class="info-value">{{ $prescription->doctor->resourcePersonProfile->license_number }}
                            </div>
                        </div>
                    @endif

                    @if ($prescription->doctor->resourcePersonProfile->clinic_name)
                        <div class="info-row">
                            <div class="info-label">Clinic / Organization</div>
                            <div class="info-value">{{ $prescription->doctor->resourcePersonProfile->clinic_name }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Medications --}}
            <div class="section">
                <div class="section-title">Prescribed Medications</div>
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 26%;">Medication</th>
                            <th style="width: 18%;">Dosage</th>
                            <th style="width: 18%;">Frequency</th>
                            <th style="width: 14%;">Duration</th>
                            <th style="width: 24%;">Instructions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($prescription->items as $item)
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

            {{-- Notes --}}
            @if ($prescription->data['notes'] ?? null)
                <div class="section">
                    <div class="section-title">Notes</div>
                    <div class="note">{!! nl2br(e($prescription->data['notes'])) !!}</div>
                </div>
            @endif

            {{-- Signature --}}
            <div class="signature-wrap">
                <div class="sig-left">
                    <div class="info-grid">
                        <div class="info-row">
                            <div class="info-label">Verification Code</div>
                            <div class="info-value"><strong>{{ $prescription->verification_code }}</strong></div>
                        </div>
                    </div>
                </div>

                <div class="sig-right">
                    @if (
                        $prescription->doctor->resourcePersonProfile->signature_path &&
                            \Illuminate\Support\Facades\Storage::disk('public')->exists(
                                $prescription->doctor->resourcePersonProfile->signature_path))
                        <img class="signature-image"
                            src="{{ public_path('storage/' . $prescription->doctor->resourcePersonProfile->signature_path) }}"
                            alt="Doctor Signature">
                    @endif
                    <div class="sig-line">Doctor's Signature</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="footer">
        Verify online:
        <a href="{{ $prescription->verification_url }}">{{ $prescription->verification_url }}</a>
        <div style="margin-top: 6px;">
            This is a digitally certified prescription from OpenArms Platform.
        </div>
    </div>
</body>

</html>
