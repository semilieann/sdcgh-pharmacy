<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Prescriber;
use Illuminate\Support\Facades\File;

try {
    // Seed prescribers
    $prescribers = [
        [
            'name' => 'Dr. Neil Jackson',
            'license_number' => 'LIC-001',
            'specialization' => 'General Medicine',
            'phone' => '+63 (075) 542-6611',
            'email' => 'neil.jackson@sdcgh.com',
            'clinic_name' => 'Main Clinic',
            'address' => 'Sto. Niño De Casipit Hospital',
            'biography' => 'Dr. Neil Jackson is a highly experienced general practitioner with over 15 years of experience in patient care.',
            'status' => 1,
        ],
        [
            'name' => 'Dr. Sarah Anderson',
            'license_number' => 'LIC-002',
            'specialization' => 'Cardiology',
            'phone' => '+63 (075) 542-6612',
            'email' => 'sarah.anderson@sdcgh.com',
            'clinic_name' => 'Cardiology Wing',
            'address' => 'Sto. Niño De Casipit Hospital',
            'biography' => 'Dr. Sarah Anderson specializes in heart and cardiovascular diseases with 12 years of experience.',
            'status' => 1,
        ],
        [
            'name' => 'Dr. Robert Martinez',
            'license_number' => 'LIC-003',
            'specialization' => 'Pediatrics',
            'phone' => '+63 (075) 542-6613',
            'email' => 'robert.martinez@sdcgh.com',
            'clinic_name' => 'Pediatric Center',
            'address' => 'Sto. Niño De Casipit Hospital',
            'biography' => 'Dr. Robert Martinez is an expert pediatrician dedicated to children\'s health and wellness.',
            'status' => 1,
        ],
        [
            'name' => 'Dr. Emily Wilson',
            'license_number' => 'LIC-004',
            'specialization' => 'Dermatology',
            'phone' => '+63 (075) 542-6614',
            'email' => 'emily.wilson@sdcgh.com',
            'clinic_name' => 'Skin Care Clinic',
            'address' => 'Sto. Niño De Casipit Hospital',
            'biography' => 'Dr. Emily Wilson specializes in skin care and dermatological treatments with 10 years of experience.',
            'status' => 1,
        ],
        [
            'name' => 'Dr. James Thompson',
            'license_number' => 'LIC-005',
            'specialization' => 'Orthopedics',
            'phone' => '+63 (075) 542-6615',
            'email' => 'james.thompson@sdcgh.com',
            'clinic_name' => 'Orthopedic Clinic',
            'address' => 'Sto. Niño De Casipit Hospital',
            'biography' => 'Dr. James Thompson is an experienced orthopedic surgeon specializing in bone and joint care.',
            'status' => 1,
        ],
        [
            'name' => 'Dr. Maria Garcia',
            'license_number' => 'LIC-006',
            'specialization' => 'Neurology',
            'phone' => '+63 (075) 542-6616',
            'email' => 'maria.garcia@sdcgh.com',
            'clinic_name' => 'Neurology Department',
            'address' => 'Sto. Niño De Casipit Hospital',
            'biography' => 'Dr. Maria Garcia specializes in neurological disorders and brain health.',
            'status' => 1,
        ],
    ];

    // Team images to use as doctor placeholders
    $teamImages = ['team_1.jpg', 'team_2.jpg', 'team_3.jpg', 'team_4.jpg'];
    $srcDir = public_path('frontend/assets/images');
    $destDir = public_path('storage/doctors');

    // Ensure doctors directory exists
    if (!File::isDirectory($destDir)) {
        File::makeDirectory($destDir, 0755, true);
    }

    $count = 0;
    foreach ($prescribers as $i => $data) {
        // Copy team image to doctors folder
        $srcImage = $teamImages[$i % count($teamImages)];
        $destImage = 'doctor_' . ($i + 1) . '.jpg';
        $srcPath = $srcDir . '/' . $srcImage;
        $destPath = $destDir . '/' . $destImage;

        if (File::exists($srcPath)) {
            File::copy($srcPath, $destPath);
            $data['image'] = 'doctors/' . $destImage;
        }

        Prescriber::updateOrCreate(
            ['license_number' => $data['license_number']],
            $data
        );
        $count++;
        echo "Created: {$data['name']} (image: " . ($data['image'] ?? 'none') . ")\n";
    }

    echo "\nTotal prescribers: " . Prescriber::count() . "\n";
    echo "DONE\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getFile() . ":" . $e->getLine() . "\n";
}
