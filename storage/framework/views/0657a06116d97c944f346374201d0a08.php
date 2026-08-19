<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>E-PRESCRIPTION #<?php echo e($prescription->prescription_number); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.1;
            color: #333;
        }
        
        .container {
            max-width: 100%;
            padding: 10px;
            page-break-after: avoid;
        }

        .header {
            display: grid;
            grid-template-columns: 70px 1fr auto;
            gap: 10px;
            align-items: flex-start;
            margin-bottom: 8px;
            border-bottom: 2px solid #333;
            padding-bottom: 8px;
        }

        .logo img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        .hospital-info h1 {
            font-size: 13px;
            font-weight: bold;
            color: #2c5aa0;
            margin: 0 0 2px 0;
        }

        .hospital-info p {
            margin: 1px 0;
            font-size: 11px;
        }

        .generated-info {
            text-align: right;
            font-size: 11px;
        }

        .generated-info p {
            margin: 2px 0;
            font-weight: bold;
        }

        .title {
            font-size: 16px;
            font-weight: bold;
            color: #2c5aa0;
            margin: 8px 0 6px 0;
        }

        .info-row {
            margin-bottom: 4px;
            font-size: 11px;
        }

        .info-row strong {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
            font-size: 10px;
        }

        table td {
            border: 1px solid #333;
            padding: 3px 4px;
            font-size: 10px;
        }

        table .label {
            background-color: #f0f0f0;
            font-weight: bold;
            width: 20%;
        }

        .section-title {
            font-size: 10px;
            font-weight: bold;
            color: #2c5aa0;
            margin: 6px 0 3px 0;
        }

        .rx-table th {
            background-color: #e8e8e8;
            font-weight: bold;
        }

        .rx-table td {
            padding: 3px 4px;
            font-size: 10px;
        }

        .diagnosis-box {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            padding: 4px;
            margin-bottom: 4px;
            font-size: 10px;
            line-height: 1.2;
        }

        .validity-box {
            background-color: #f0f4f8;
            border: 1px solid #999;
            padding: 4px;
            margin-bottom: 4px;
            font-size: 10px;
        }

        .notes-box {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 4px;
            margin-bottom: 4px;
            font-size: 10px;
        }

        .signature {
            margin-top: 8px;
            font-size: 10px;
        }

        .sig-line {
            border-top: 1px solid #333;
            height: 20px;
            margin-bottom: 2px;
        }

        .footer {
            text-align: center;
            font-size: 9px;
            color: #999;
            margin-top: 6px;
            border-top: 1px solid #ddd;
            padding-top: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header with Logo and Hospital Info -->
        <div class="header">
            <div class="logo">
                <img src="<?php echo e(public_path(config('system.site_logo'))); ?>" alt="Logo">
            </div>
            <div class="hospital-info">
                <h1><?php echo e(config('system.meta_description')); ?></h1>
                <p><?php echo e(config('system.contact_address')); ?></p>
                <p><?php echo e(config('system.contact_email')); ?></p>
            </div>
            <div class="generated-info">
                <p>Generated at: <?php echo e(now()->format('d M Y, H:i A')); ?></p>
                <p>PHT</p>
            </div>
        </div>

        <!-- Title -->
        <div class="title">E-PRESCRIPTION</div>

        <!-- Consultation Info -->
        <div class="info-row">
            <strong>Consultation Id:</strong> <?php echo e($prescription->prescription_number); ?> | <strong>Date of Consultation:</strong> <?php echo e($prescription->issue_date->format('d M Y H:i:s')); ?>

        </div>

        <!-- Patient Information Table -->
        <table>
            <tr>
                <td class="label"><strong>Patient Name:</strong></td>
                <td><?php echo e($prescription->customer->name); ?></td>
                <td class="label"><strong>Contact No:</strong></td>
                <td><?php echo e($prescription->customer->phone ?? 'N/A'); ?></td>
            </tr>
            <tr>
                <td class="label"><strong>DOB / Age:</strong></td>
                <td><?php echo e($prescription->customer->date_of_birth ?? 'N/A'); ?> / <?php echo e($prescription->customer->customer_type); ?></td>
                <td class="label"><strong>Email:</strong></td>
                <td><?php echo e($prescription->customer->email ?? 'N/A'); ?></td>
            </tr>
            <tr>
                <td class="label"><strong>Address:</strong></td>
                <td colspan="3"><?php echo e($prescription->customer->address ?? 'N/A'); ?></td>
            </tr>
        </table>

        <!-- Diagnosis -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prescription->diagnosis): ?>
        <div class="diagnosis-box">
            <strong>Diagnosis / Medical Condition:</strong><br>
            <?php echo e($prescription->diagnosis); ?>

        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Rx Medicines -->
        <div class="section-title">Rx</div>
        <table class="rx-table">
            <thead>
                <tr>
                    <th style="width: 6%;">No</th>
                    <th style="width: 42%;">Generic Name (Brand Name)</th>
                    <th style="width: 6%;">Qty</th>
                    <th style="width: 46%;">Sig (Instructions)</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $prescription->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($index + 1); ?></td>
                    <td>
                        <strong><?php echo e($item->medicine->name); ?></strong>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->dosage): ?><br>Dosage: <?php echo e($item->dosage); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->frequency): ?><br>Frequency: <?php echo e($item->frequency); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    <td><?php echo e($item->quantity); ?></td>
                    <td><?php echo e($item->instructions ?? '-'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4">No medicines prescribed</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>

        <!-- Validity Info -->
        <div class="validity-box">
            <strong>Issue Date:</strong> <?php echo e($prescription->issue_date->format('d M Y')); ?> | <strong>Expiry Date:</strong> <?php echo e($prescription->expiry_date->format('d M Y')); ?><br>
            <strong>Total Refills:</strong> <?php echo e($prescription->total_refills); ?> | <strong>Refills Remaining:</strong> <?php echo e($prescription->getRemainingRefills()); ?>

        </div>

        <!-- Notes -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prescription->notes): ?>
        <div class="notes-box">
            <strong>Notes:</strong> <?php echo e($prescription->notes); ?>

        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Signature Section -->
        <div class="signature">
            <strong>Certified By:</strong>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prescription->e_signature): ?>
            <div style="margin-top: 4px; margin-bottom: 6px;">
                <img src="<?php echo e($prescription->e_signature); ?>" alt="Signature" style="max-height: 50px; border-bottom: 1px solid #333;">
            </div>
            <?php else: ?>
            <div class="sig-line"></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div>
                <strong><?php echo e($prescription->prescriber->name); ?></strong><br>
                License No: <?php echo e($prescription->prescriber->license_number ?? 'N/A'); ?><br>
                <?php echo e($prescription->prescriber->clinic_name ?? 'SDCGH'); ?>

            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This is an electronically generated prescription and is valid as per medical regulations.</p>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>E-PRESCRIPTION #<?php echo e($prescription->prescription_number); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.2;
            color: #333;
            font-size: 10px;
        }
        
        .container {
            max-width: 850px;
            margin: 0 auto;
            padding: 12px;
            page-break-after: avoid;
        }

        .header-top {
            display: grid;
            grid-template-columns: 70px 1fr auto;
            gap: 12px;
            align-items: flex-start;
            margin-bottom: 12px;
            border-bottom: 2px solid #333;
            padding-bottom: 8px;
        }

        .logo {
            width: 70px;
            height: 70px;
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .clinic-info {
            font-size: 10px;
            line-height: 1.3;
        }

        .clinic-info h2 {
            font-size: 13px;
            font-weight: bold;
            margin: 0 0 2px 0;
            color: #2c5aa0;
        }

        .clinic-info p {
            margin: 1px 0;
            font-size: 9px;
        }

        .generated-at {
            text-align: right;
            font-size: 9px;
        }

        .generated-at p {
            margin: 2px 0;
            font-weight: bold;
        }

        .title {
            font-size: 16px;
            font-weight: bold;
            margin: 10px 0;
            color: #2c5aa0;
        }

        .info-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 6px;
            font-size: 9px;
        }

        .info-row strong {
            font-weight: bold;
        }

        .patient-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            font-size: 9px;
        }

        .patient-table td {
            border: 1px solid #333;
            padding: 4px;
            font-size: 8px;
        }

        .patient-table td strong {
            font-weight: bold;
        }

        .patient-table .label {
            font-weight: bold;
            width: 20%;
            background-color: #f0f0f0;
        }

        .rx-title {
            font-size: 11px;
            font-weight: bold;
            margin: 8px 0 4px 0;
            color: #2c5aa0;
        }

        .rx-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            font-size: 9px;
        }

        .rx-table thead {
            background-color: #e8e8e8;
        }

        .rx-table th, .rx-table td {
            border: 1px solid #333;
            padding: 5px;
            text-align: left;
        }

        .rx-table th {
            font-weight: bold;
        }

        .rx-table td:nth-child(1) {
            width: 6%;
            text-align: center;
        }

        .rx-table td:nth-child(2) {
            width: 42%;
            font-size: 8px;
            line-height: 1.2;
        }

        .rx-table td:nth-child(3) {
            width: 6%;
            text-align: center;
        }

        .rx-table td:nth-child(4) {
            width: 46%;
            font-size: 8px;
            line-height: 1.2;
        }

        .diagnosis-section {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            padding: 6px;
            margin-bottom: 8px;
            font-size: 9px;
            line-height: 1.3;
        }

        .validity-section {
            background-color: #f0f4f8;
            border: 1px solid #999;
            padding: 6px;
            margin-bottom: 8px;
            font-size: 9px;
        }

        .validity-section p {
            margin: 2px 0;
        }

        .certified-by {
            margin-top: 10px;
            font-size: 9px;
        }

        .certified-by p {
            margin: 1px 0;
        }

        .signature-area {
            height: 25px;
            margin-bottom: 2px;
        }

        .doctor-credentials {
            font-weight: bold;
            margin-top: 3px;
            font-size: 8px;
        }

        .footer {
            text-align: center;
            font-size: 7px;
            color: #999;
            margin-top: 8px;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header with Clinic Info -->
        <div class="header-top">
            <div class="logo">
                <img src="<?php echo e(public_path(config('system.site_logo'))); ?>" alt="Hospital Logo">
            </div>
            <div class="clinic-info">
                <h2><?php echo e(config('system.meta_description')); ?></h2>
                <p><?php echo e(config('system.contact_address')); ?></p>
                <p><?php echo e(config('system.contact_email')); ?></p>
            </div>
            <div class="generated-at">
                <p>Generated at: <?php echo e(now()->format('d M Y, H:i A')); ?></p>
                <p>PHT</p>
            </div>
        </div>

        <!-- E-PRESCRIPTION Title -->
        <div class="title">E-PRESCRIPTION</div>

        <!-- Consultation ID and Date -->
        <div class="info-row">
            <div><strong>Consultation Id:</strong> <?php echo e($prescription->prescription_number); ?></div>
            <div><strong>Date of Consultation:</strong> <?php echo e($prescription->issue_date->format('d M Y H:i:s')); ?></div>
        </div>

        <!-- Patient Information Table -->
        <table class="patient-table">
            <tr>
                <td class="label"><strong>Patient Name:</strong></td>
                <td><?php echo e($prescription->customer->name); ?></td>
                <td class="label"><strong>Contact No:</strong></td>
                <td><?php echo e($prescription->customer->phone ?? 'N/A'); ?></td>
            </tr>
            <tr>
                <td class="label"><strong>DOB / Age:</strong></td>
                <td><?php echo e($prescription->customer->date_of_birth ?? 'N/A'); ?> / <?php echo e($prescription->customer->customer_type); ?></td>
                <td class="label"><strong>Email:</strong></td>
                <td><?php echo e($prescription->customer->email ?? 'N/A'); ?></td>
            </tr>
            <tr>
                <td class="label"><strong>Address:</strong></td>
                <td colspan="3"><?php echo e($prescription->customer->address ?? 'N/A'); ?></td>
            </tr>
        </table>

        <!-- Diagnosis Section -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prescription->diagnosis): ?>
        <div class="diagnosis-section">
            <strong>Diagnosis / Medical Condition:</strong><br>
            <?php echo e($prescription->diagnosis); ?>

        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Rx (Medicines) Section -->
        <div class="rx-title">Rx</div>
        <table class="rx-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Generic Name (Brand Name)</th>
                    <th>Qty</th>
                    <th>Sig (Instructions)</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $prescription->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($index + 1); ?></td>
                    <td>
                        <strong><?php echo e($item->medicine->name); ?></strong>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->dosage): ?>
                            <br><small>Dosage: <?php echo e($item->dosage); ?></small>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->frequency): ?>
                            <br><small>Frequency: <?php echo e($item->frequency); ?></small>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    <td style="text-align: center;"><?php echo e($item->quantity); ?></td>
                    <td><?php echo e($item->instructions ?? '-'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 10px;">No medicines prescribed</td>
                </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>

        <!-- Validity Information -->
        <div class="validity-section">
            <p><strong>Issue Date:</strong> <?php echo e($prescription->issue_date->format('d M Y')); ?> | <strong>Expiry Date:</strong> <?php echo e($prescription->expiry_date->format('d M Y')); ?></p>
            <p><strong>Total Refills:</strong> <?php echo e($prescription->total_refills); ?> | <strong>Refills Remaining:</strong> <?php echo e($prescription->getRemainingRefills()); ?></p>
        </div>

        <!-- Notes (if any) -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prescription->notes): ?>
        <div style="background-color: #fff3cd; border: 1px solid #ffc107; padding: 8px; margin-bottom: 12px; font-size: 10px;">
            <strong>Notes:</strong> <?php echo e($prescription->notes); ?>

        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Certified By / Signature -->
        <div class="certified-by">
            <p style="margin-bottom: 8px;"><strong>Certified By:</strong></p>
            <div class="signature-area"></div>
            <div class="doctor-credentials">
                <p><?php echo e($prescription->prescriber->name); ?></p>
                <p>License No: <?php echo e($prescription->prescriber->license_number ?? 'N/A'); ?></p>
                <p><?php echo e($prescription->prescriber->clinic_name ?? 'SDCGH'); ?></p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This is an electronically generated prescription and is valid as per medical regulations.</p>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>E-PRESCRIPTION #<?php echo e($prescription->prescription_number); ?></title>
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
                <p><strong>Generated at: <?php echo e(now()->format('d M Y, h:i A')); ?></strong></p>
                <p><strong>RxID: <?php echo e($prescription->prescription_number); ?></strong></p>
            </div>
        </div>

        <!-- Consultation Information -->
        <div class="consultation-info">
            <div class="info-item">
                <div class="info-label">Consultation ID:</div>
                <div class="info-value"><?php echo e($prescription->prescription_number); ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Date of Consultation:</div>
                <div class="info-value"><?php echo e($prescription->issue_date->format('d M Y')); ?></div>
            </div>
        </div>

        <!-- Patient & Prescriber Information -->
        <div class="patient-prescriber-section">
            <div class="patient-box">
                <h3>Patient Information</h3>
                <div class="patient-info">
                    <p>
                        <strong>Name:</strong> <?php echo e($prescription->customer->name); ?>

                    </p>
                    <p>
                        <strong>Contact No:</strong> <?php echo e($prescription->customer->phone ?? 'N/A'); ?>

                    </p>
                    <p>
                        <strong>Email:</strong> <?php echo e($prescription->customer->email ?? 'N/A'); ?>

                    </p>
                    <p>
                        <strong>Address:</strong> <?php echo e($prescription->customer->address ?? 'N/A'); ?>

                    </p>
                    <p>
                        <strong>Type:</strong> <span style="text-transform: capitalize;"><?php echo e($prescription->customer->customer_type); ?></span>
                    </p>
                </div>
            </div>

            <div class="prescriber-box">
                <h3>Prescriber Information</h3>
                <div class="prescriber-info">
                    <p>
                        <strong>Doctor:</strong> <?php echo e($prescription->prescriber->name); ?>

                    </p>
                    <p>
                        <strong>Clinic/Hospital:</strong> <?php echo e($prescription->prescriber->clinic_name ?? 'N/A'); ?>

                    </p>
                    <p>
                        <strong>License No:</strong> <?php echo e($prescription->prescriber->license_number ?? 'N/A'); ?>

                    </p>
                    <p>
                        <strong>Specialization:</strong> <?php echo e($prescription->prescriber->specialization ?? 'N/A'); ?>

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
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $prescription->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>
                        <span class="medicine-name"><?php echo e($item->medicine->name); ?></span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->medicine->sku): ?>
                            <br><small style="color: #999;">SKU: <?php echo e($item->medicine->sku); ?></small>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    <td><?php echo e($item->dosage); ?></td>
                    <td><?php echo e($item->frequency ?? '-'); ?></td>
                    <td style="text-align: center; font-weight: bold;"><?php echo e($item->quantity); ?></td>
                    <td>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->instructions): ?>
                            <?php echo e($item->instructions); ?>

                        <?php else: ?>
                            <em>-</em>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>

        <!-- Diagnosis Section (if available) -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prescription->diagnosis): ?>
        <div class="section-title">Diagnosis / Medical Condition</div>
        <div style="background-color: #f8f9fa; padding: 12px; border-left: 4px solid #2c5aa0; margin-bottom: 15px; font-size: 11px; line-height: 1.6;">
            <?php echo e($prescription->diagnosis); ?>

        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Notes Section -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($prescription->notes): ?>
        <div class="notes-section">
            <strong>Prescriber Notes:</strong>
            <p><?php echo e($prescription->notes); ?></p>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Prescription Validity and Refills -->
        <div class="validity-info" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; align-items: center;">
            <div>
                <p><strong>Issue Date:</strong> <?php echo e($prescription->issue_date->format('d M Y')); ?></p>
                <p><strong>Expiry Date:</strong> <?php echo e($prescription->expiry_date->format('d M Y')); ?></p>
            </div>
            <div style="text-align: right;">
                <p><strong>Total Refills:</strong> <?php echo e($prescription->total_refills); ?></p>
                <p>
                    <span class="refill-info"><?php echo e($prescription->getRemainingRefills()); ?> refills remaining</span>
                </p>
            </div>
        </div>

        <!-- Signature Section -->
        <div class="signature-section" style="margin-top: 50px; border-top: 2px solid #333; padding-top: 40px;">
            <div class="signature-box">
                <div class="signature-line" style="height: 60px;"></div>
                <div class="signature-label">Prescriber's Signature</div>
                <div class="prescriber-credentials">
                    <?php echo e($prescription->prescriber->name); ?><br>
                    <?php echo e($prescription->prescriber->license_number ?? 'Authorised Medical Professional'); ?>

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
            <p style="font-size: 8px; color: #ccc;">Prescription ID: <?php echo e($prescription->id); ?> | Generated: <?php echo e(now()->format('d M Y H:i')); ?></p>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\sdcgh-pharmacy\resources\views\backend\prescriptions\pdf.blade.php ENDPATH**/ ?>