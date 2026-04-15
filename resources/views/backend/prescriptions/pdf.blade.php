<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>E-PRESCRIPTION #{{ $prescription->prescription_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.4;
            color: #333;
        }
        
        .container {
            max-width: 850px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #2c5aa0;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        
        .header-left h1 {
            font-size: 24px;
            color: #2c5aa0;
            margin: 0;
            font-weight: bold;
        }
        
        .header-left p {
            font-size: 11px;
            margin: 3px 0;
            color: #666;
        }
        
        .header-right {
            text-align: right;
        }
        
        .header-right p {
            font-size: 11px;
            margin: 2px 0;
        }
        
        .e-prescription-badge {
            display: inline-block;
            background-color: #2c5aa0;
            color: white;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .consultation-info {
            background-color: #f0f4f8;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 4px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .info-item {
            font-size: 11px;
        }
        
        .info-label {
            font-weight: bold;
            color: #2c5aa0;
            margin-bottom: 2px;
        }
        
        .info-value {
            color: #333;
        }
        
        .patient-prescriber-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .patient-box, .prescriber-box {
            border: 1px solid #ddd;
            padding: 12px;
            border-radius: 4px;
        }
        
        .patient-box h3, .prescriber-box h3 {
            font-size: 12px;
            color: #2c5aa0;
            margin-bottom: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .patient-info, .prescriber-info {
            font-size: 11px;
            line-height: 1.6;
        }
        
        .patient-info p, .prescriber-info p {
            margin: 4px 0;
        }
        
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #2c5aa0;
            margin-top: 15px;
            margin-bottom: 10px;
            text-transform: uppercase;
            padding-bottom: 5px;
            border-bottom: 2px solid #2c5aa0;
        }
        
        .prescription-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 10px;
        }
        
        .prescription-table thead {
            background-color: #2c5aa0;
            color: white;
        }
        
        .prescription-table th {
            padding: 10px;
            text-align: left;
            font-weight: bold;
            font-size: 10px;
        }
        
        .prescription-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        
        .prescription-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .medicine-name {
            font-weight: bold;
            color: #2c5aa0;
        }
        
        .notes-section {
            background-color: #fff3cd;
            padding: 10px;
            border-left: 4px solid #ffc107;
            margin-top: 15px;
            font-size: 10px;
        }
        
        .notes-section p {
            margin: 5px 0;
        }
        
        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 40px;
            border-top: 1px solid #ddd;
            padding-top: 30px;
        }
        
        .signature-box {
            text-align: center;
            font-size: 10px;
        }
        
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 30px;
            margin-bottom: 5px;
            height: 50px;
        }
        
        .signature-label {
            font-weight: bold;
            color: #333;
            margin-top: 5px;
        }
        
        .prescriber-credentials {
            font-size: 9px;
            color: #666;
            margin-top: 3px;
        }
        
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 9px;
            color: #999;
            text-align: center;
        }
        
        .validity-info {
            background-color: #e7f3ff;
            padding: 8px;
            border-left: 3px solid #0066cc;
            margin-top: 15px;
            font-size: 10px;
        }
        
        .validity-info p {
            margin: 3px 0;
        }
        
        .refill-info {
            display: inline-block;
            background-color: #d4edda;
            padding: 8px 12px;
            border-radius: 3px;
            font-size: 10px;
            margin-left: 10px;
            border: 1px solid #28a745;
        }
        
        .diagnosis-section {
            background-color: #f0f4f8;
            padding: 12px;
            border-left: 4px solid #2c5aa0;
            margin-bottom: 15px;
            font-size: 11px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <h1>E-PRESCRIPTION</h1>
                <p><strong>Clinic / Hospital Name</strong></p>
                <p>Address: (To be filled from clinic details)</p>
                <p>Email: (To be filled from clinic details)</p>
            </div>
            <div class="header-right">
                <div class="e-prescription-badge">E-PRESCRIPTION</div>
                <p><strong>Generated at: {{ now()->format('d M Y, h:i A') }}</strong></p>
                <p><strong>RxID: {{ $prescription->prescription_number }}</strong></p>
            </div>
        </div>

        <!-- Consultation Information -->
        <div class="consultation-info">
            <div class="info-item">
                <div class="info-label">Consultation ID:</div>
                <div class="info-value">{{ $prescription->prescription_number }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Date of Consultation:</div>
                <div class="info-value">{{ $prescription->issue_date->format('d M Y') }}</div>
            </div>
        </div>

        <!-- Patient & Prescriber Information -->
        <div class="patient-prescriber-section">
            <div class="patient-box">
                <h3>Patient Information</h3>
                <div class="patient-info">
                    <p>
                        <strong>Name:</strong> {{ $prescription->customer->name }}
                    </p>
                    <p>
                        <strong>Contact No:</strong> {{ $prescription->customer->phone ?? 'N/A' }}
                    </p>
                    <p>
                        <strong>Email:</strong> {{ $prescription->customer->email ?? 'N/A' }}
                    </p>
                    <p>
                        <strong>Address:</strong> {{ $prescription->customer->address ?? 'N/A' }}
                    </p>
                    <p>
                        <strong>Type:</strong> <span style="text-transform: capitalize;">{{ $prescription->customer->customer_type }}</span>
                    </p>
                </div>
            </div>

            <div class="prescriber-box">
                <h3>Prescriber Information</h3>
                <div class="prescriber-info">
                    <p>
                        <strong>Doctor:</strong> {{ $prescription->prescriber->name }}
                    </p>
                    <p>
                        <strong>Clinic/Hospital:</strong> {{ $prescription->prescriber->clinic_name ?? 'N/A' }}
                    </p>
                    <p>
                        <strong>License No:</strong> {{ $prescription->prescriber->license_number ?? 'N/A' }}
                    </p>
                    <p>
                        <strong>Specialization:</strong> {{ $prescription->prescriber->specialization ?? 'N/A' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Rx (Prescription) Section -->
        <div class="section-title">Rx - Medicines Prescribed</div>
        <table class="prescription-table">
            <thead>
                <tr>
                    <th style="width: 35%;">Generic Name (Brand Name)</th>
                    <th style="width: 15%;">Dosage</th>
                    <th style="width: 15%;">Frequency</th>
                    <th style="width: 10%;">Quantity</th>
                    <th style="width: 25%;">Sig (Instructions)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prescription->items as $item)
                <tr>
                    <td>
                        <span class="medicine-name">{{ $item->medicine->name }}</span>
                        @if($item->medicine->sku)
                            <br><small style="color: #999;">SKU: {{ $item->medicine->sku }}</small>
                        @endif
                    </td>
                    <td>{{ $item->dosage }}</td>
                    <td>{{ $item->frequency ?? '-' }}</td>
                    <td style="text-align: center; font-weight: bold;">{{ $item->quantity }}</td>
                    <td>
                        @if($item->instructions)
                            {{ $item->instructions }}
                        @else
                            <em>-</em>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Diagnosis Section (if available) -->
        @if($prescription->diagnosis)
        <div class="section-title">Diagnosis / Medical Condition</div>
        <div style="background-color: #f8f9fa; padding: 12px; border-left: 4px solid #2c5aa0; margin-bottom: 15px; font-size: 11px; line-height: 1.6;">
            {{ $prescription->diagnosis }}
        </div>
        @endif

        <!-- Notes Section -->
        @if($prescription->notes)
        <div class="notes-section">
            <strong>Prescriber Notes:</strong>
            <p>{{ $prescription->notes }}</p>
        </div>
        @endif

        <!-- Prescription Validity and Refills -->
        <div class="validity-info" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; align-items: center;">
            <div>
                <p><strong>Issue Date:</strong> {{ $prescription->issue_date->format('d M Y') }}</p>
                <p><strong>Expiry Date:</strong> {{ $prescription->expiry_date->format('d M Y') }}</p>
            </div>
            <div style="text-align: right;">
                <p><strong>Total Refills:</strong> {{ $prescription->total_refills }}</p>
                <p>
                    <span class="refill-info">{{ $prescription->getRemainingRefills() }} refills remaining</span>
                </p>
            </div>
        </div>

        <!-- Signature Section -->
        <div class="signature-section" style="margin-top: 50px; border-top: 2px solid #333; padding-top: 40px;">
            <div class="signature-box">
                <div class="signature-line" style="height: 60px;"></div>
                <div class="signature-label">Prescriber's Signature</div>
                <div class="prescriber-credentials">
                    {{ $prescription->prescriber->name }}<br>
                    {{ $prescription->prescriber->license_number ?? 'Authorised Medical Professional' }}
                </div>
            </div>
            <div class="signature-box">
                <div class="signature-line" style="height: 60px;"></div>
                <div class="signature-label">Patient / Guardian Signature</div>
                <div class="prescriber-credentials">
                    I acknowledge receipt of this prescription
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer" style="margin-top: 30px; padding-top: 15px;">
            <p style="font-size: 9px;">This is an electronically generated prescription and is valid as per medical regulations.</p>
            <p style="font-size: 8px; color: #ccc;">Prescription ID: {{ $prescription->id }} | Generated: {{ now()->format('d M Y H:i') }}</p>
        </div>
    </div>
</body>
</html>
