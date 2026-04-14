<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Professional Doctors',
                'description' => 'Our team of highly qualified and experienced doctors are dedicated to providing the best medical care and treatment to our patients.',
                'icon' => 'fa-stethoscope',
                'order' => 1,
                'is_active' => true
            ],
            [
                'name' => 'Modern Facilities',
                'description' => 'We are equipped with modern medical equipment and technology to provide comprehensive healthcare services to our patients.',
                'icon' => 'fa-hospital-o',
                'order' => 2,
                'is_active' => true
            ],
            [
                'name' => '24/7 Support',
                'description' => 'Our medical staff is available round the clock to provide emergency care and support to patients in need of immediate medical attention.',
                'icon' => 'fa-heart',
                'order' => 3,
                'is_active' => true
            ],
            [
                'name' => 'Pharmacy Services',
                'description' => 'We offer comprehensive pharmacy services with a wide range of medications and professional pharmaceutical advice.',
                'icon' => 'fa-prescription-bottle',
                'order' => 4,
                'is_active' => true
            ],
            [
                'name' => 'Laboratory Testing',
                'description' => 'We provide accurate and reliable laboratory tests using state-of-the-art equipment and skilled technologists.',
                'icon' => 'fa-flask',
                'order' => 5,
                'is_active' => true
            ],
            [
                'name' => 'Dental Care',
                'description' => 'Complete dental care services including preventive care, cosmetic dentistry, and emergency treatment.',
                'icon' => 'fa-teeth',
                'order' => 6,
                'is_active' => true
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
