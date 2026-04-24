<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::factory()->createMany([
            [
                'name' => 'Home Cleaning',
                'description' => 'General cleaning service for homes and apartments.',
                'price' => 75.00,
                'status' => Service::STATUS_PUBLISHED,
            ],
            [
                'name' => 'Plumbing Inspection',
                'description' => 'Basic plumbing inspection and leak diagnosis.',
                'price' => 120.00,
                'status' => Service::STATUS_DRAFT,
            ],
            [
                'name' => 'AC Maintenance',
                'description' => 'Air conditioning unit maintenance and filter replacement.',
                'price' => 95.00,
                'status' => Service::STATUS_ARCHIVED,
            ],
        ]);
    }
}
