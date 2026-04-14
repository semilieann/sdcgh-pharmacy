<?php

namespace Database\Seeders;

use App\Models\Prescriber;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PrescriberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prescribers = [
            [
                'name' => 'Dr. Neil Jackson',
                'license_number' => 'LIC-001',
                'specialization' => 'General Medicine',
                'phone' => '+1 (151) 373-7979',
                'email' => 'neil.jackson@hospital.com',
                'clinic_name' => 'Main Clinic',
                'address' => 'Dhaka, Bangladesh',
                'biography' => 'Dr. Neil Jackson is a highly experienced general practitioner with over 15 years of experience in patient care.',
                'status' => 1,
            ],
            [
                'name' => 'Dr. Sarah Anderson',
                'license_number' => 'LIC-002',
                'specialization' => 'Cardiology',
                'phone' => '+1 (152) 374-7980',
                'email' => 'sarah.anderson@hospital.com',
                'clinic_name' => 'Cardiology Wing',
                'address' => 'Dhaka, Bangladesh',
                'biography' => 'Dr. Sarah Anderson specializes in heart and cardiovascular diseases with 12 years of experience.',
                'status' => 1,
            ],
            [
                'name' => 'Dr. Robert Martinez',
                'license_number' => 'LIC-003',
                'specialization' => 'Pediatrics',
                'phone' => '+1 (153) 375-7981',
                'email' => 'robert.martinez@hospital.com',
                'clinic_name' => 'Pediatric Center',
                'address' => 'Dhaka, Bangladesh',
                'biography' => 'Dr. Robert Martinez is an expert pediatrician dedicated to children\'s health and wellness.',
                'status' => 1,
            ],
            [
                'name' => 'Dr. Emily Wilson',
                'license_number' => 'LIC-004',
                'specialization' => 'Dermatology',
                'phone' => '+1 (154) 376-7982',
                'email' => 'emily.wilson@hospital.com',
                'clinic_name' => 'Skin Care Clinic',
                'address' => 'Dhaka, Bangladesh',
                'biography' => 'Dr. Emily Wilson specializes in skin care and dermatological treatments with 10 years of experience.',
                'status' => 1,
            ],
            [
                'name' => 'Dr. James Thompson',
                'license_number' => 'LIC-005',
                'specialization' => 'Orthopedics',
                'phone' => '+1 (155) 377-7983',
                'email' => 'james.thompson@hospital.com',
                'clinic_name' => 'Orthopedic Clinic',
                'address' => 'Dhaka, Bangladesh',
                'biography' => 'Dr. James Thompson is an experienced orthopedic surgeon specializing in bone and joint care.',
                'status' => 1,
            ],
            [
                'name' => 'Dr. Maria Garcia',
                'license_number' => 'LIC-006',
                'specialization' => 'Neurology',
                'phone' => '+1 (156) 378-7984',
                'email' => 'maria.garcia@hospital.com',
                'clinic_name' => 'Neurology Department',
                'address' => 'Dhaka, Bangladesh',
                'biography' => 'Dr. Maria Garcia specializes in neurological disorders and brain health.',
                'status' => 1,
            ],
        ];

        foreach ($prescribers as $prescriber) {
            Prescriber::create($prescriber);
        }
    }
}
