<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Details - {{ $application->reference_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .header h1 { margin: 0; color: #1a56db; }
        .header p { margin: 5px 0; color: #666; }
        .section { margin-bottom: 25px; }
        .section-title { background: #f3f4f6; padding: 10px 15px; font-weight: bold; border-left: 4px solid #1a56db; margin-bottom: 15px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .info-item { padding: 8px 0; border-bottom: 1px solid #e5e7eb; }
        .info-label { font-weight: 600; color: #374151; font-size: 12px; text-transform: uppercase; }
        .info-value { color: #111827; margin-top: 2px; }
        .status-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .status-completed { background: #d1fae5; color: #065f46; }
        .footer { margin-top: 40px; text-align: center; font-size: 12px; color: #666; border-top: 1px solid #e5e7eb; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>RTO Tool - Application Details</h1>
        <p>Reference Number: <strong>{{ $application->reference_number }}</strong></p>
        <p>Generated on: {{ now()->format('d M Y, h:i A') }}</p>
    </div>

    <div class="section">
        <div class="section-title">Application Status</div>
        <p><span class="status-badge status-completed">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span></p>
        @if($application->completed_at)
        <p>Completed on: {{ $application->completed_at->format('d M Y, h:i A') }}</p>
        @endif
    </div>

    <div class="section">
        <div class="section-title">Basic Information</div>
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Vehicle RC Number</div>
                <div class="info-value">{{ $application->vehicleDetail?->vehicle_rc ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Insurance Policy</div>
                <div class="info-value">{{ $application->vehicleDetail?->insurance_policy ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Insurance Expiry</div>
                <div class="info-value">{{ $application->vehicleDetail?->insurance_expiry?->format('d M Y') ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">PUCC Number</div>
                <div class="info-value">{{ $application->vehicleDetail?->pucc_number ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">PUCC Expiry</div>
                <div class="info-value">{{ $application->vehicleDetail?->pucc_expiry?->format('d M Y') ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Aadhar Number</div>
                <div class="info-value">{{ $application->vehicleDetail?->aadhar_number ?? '-' }}</div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Ownership Details</div>
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Owner Name</div>
                <div class="info-value">{{ $application->vehicleDetail?->owner_name ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Driver Name</div>
                <div class="info-value">{{ $application->vehicleDetail?->driver_name ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Co-owner Name</div>
                <div class="info-value">{{ $application->vehicleDetail?->co_owner_name ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Mobile Number</div>
                <div class="info-value">{{ $application->vehicleDetail?->mobile_number ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Email</div>
                <div class="info-value">{{ $application->vehicleDetail?->email ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Location</div>
                <div class="info-value">{{ $application->vehicleDetail?->location ?? '-' }}</div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Vehicle Details</div>
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Vehicle Number</div>
                <div class="info-value">{{ $application->vehicleDetail?->vehicle_number ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Chassis Number</div>
                <div class="info-value">{{ $application->vehicleDetail?->chassis_number ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Engine Number</div>
                <div class="info-value">{{ $application->vehicleDetail?->engine_number ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">State</div>
                <div class="info-value">{{ $application->vehicleDetail?->state ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">City/District</div>
                <div class="info-value">{{ $application->vehicleDetail?->city ?? '-' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Tax Receipt Number</div>
                <div class="info-value">{{ $application->vehicleDetail?->tax_receipt_number ?? '-' }}</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>This is a computer-generated document from RTO Tool.</p>
        <p>Application ID: {{ $application->id }} | Reference: {{ $application->reference_number }}</p>
    </div>
</body>
</html>
