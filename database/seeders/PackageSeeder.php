<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Package;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Basic',
                'description' => 'Perfect for beginners',
                'price' => 29.00,
                'duration' => 'monthly',
                'features' => [
                    'Access to gym equipment',
                    'Basic group classes (2x/week)',
                    'Locker room access',
                    'Free parking'
                ],
                'is_popular' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Premium',
                'description' => 'Most popular choice',
                'price' => 59.00,
                'duration' => 'monthly',
                'features' => [
                    'All Basic features',
                    'Unlimited group classes',
                    '2 Personal training sessions/month',
                    'Access to swimming pool',
                    'Sauna & steam room',
                    'Fitness assessment'
                ],
                'is_popular' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Elite',
                'description' => 'Ultimate fitness experience',
                'price' => 99.00,
                'duration' => 'monthly',
                'features' => [
                    'All Premium features',
                    '24/7 facility access',
                    '4 Personal training sessions/month',
                    'Nutrition consultation',
                    'Priority booking for classes',
                    'Guest passes (2/month)'
                ],
                'is_popular' => false,
                'is_active' => true,
            ],
        ];

        foreach ($packages as $package) {
            Package::create($package);
        }
    }
}
