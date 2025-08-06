<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Trainer;

class TrainerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $trainers = [
            [
                'name' => 'Sarah Johnson',
                'specialization' => 'Yoga & Pilates Specialist',
                'bio' => 'Certified yoga instructor with 8+ years of experience. Specializes in Vinyasa, Hatha, and Power Yoga.',
                'certifications' => [
                    'RYT-500 Yoga Alliance',
                    'Pilates Mat & Reformer',
                    'Mindfulness Meditation'
                ],
                'specializations' => [
                    'Yoga',
                    'Pilates',
                    'Meditation'
                ],
                'hourly_rate' => 60.00,
                'rating' => 4.9,
                'review_count' => 127,
                'experience_level' => 'Expert',
                'is_active' => true,
            ],
            [
                'name' => 'Mike Rodriguez',
                'specialization' => 'Combat Sports Trainer',
                'bio' => 'Former professional boxer with 15+ years of training experience. Expert in boxing and Muay Thai techniques.',
                'certifications' => [
                    'Professional Boxing License',
                    'Muay Thai Instructor',
                    'Strength & Conditioning'
                ],
                'specializations' => [
                    'Boxing',
                    'Muay Thai',
                    'Self Defense'
                ],
                'hourly_rate' => 75.00,
                'rating' => 4.8,
                'review_count' => 89,
                'experience_level' => 'Pro',
                'is_active' => true,
            ],
            [
                'name' => 'Alex Thompson',
                'specialization' => 'CrossFit & HIIT Specialist',
                'bio' => 'CrossFit Level 2 trainer with expertise in high-intensity functional training and strength development.',
                'certifications' => [
                    'CrossFit Level 2',
                    'USA Weightlifting',
                    'Nutrition Coach'
                ],
                'specializations' => [
                    'CrossFit',
                    'HIIT',
                    'Strength'
                ],
                'hourly_rate' => 70.00,
                'rating' => 4.9,
                'review_count' => 156,
                'experience_level' => 'Elite',
                'is_active' => true,
            ],
            [
                'name' => 'Maria Garcia',
                'specialization' => 'Dance Fitness Instructor',
                'bio' => 'Professional dancer turned fitness instructor. Creates energetic and fun dance fitness experiences.',
                'certifications' => [
                    'Zumba Fitness Instructor',
                    'Latin Dance Specialist',
                    'Group Fitness'
                ],
                'specializations' => [
                    'Zumba',
                    'Dance Fitness',
                    'Cardio Dance'
                ],
                'hourly_rate' => 55.00,
                'rating' => 4.7,
                'review_count' => 94,
                'experience_level' => 'Expert',
                'is_active' => true,
            ],
            [
                'name' => 'David Chen',
                'specialization' => 'Strength & Bodybuilding Coach',
                'bio' => 'Certified strength coach with expertise in bodybuilding, powerlifting, and functional strength training.',
                'certifications' => [
                    'NSCA Certified Strength Coach',
                    'ISSA Master Trainer',
                    'Sports Nutrition'
                ],
                'specializations' => [
                    'Strength',
                    'Bodybuilding',
                    'Powerlifting'
                ],
                'hourly_rate' => 65.00,
                'rating' => 4.8,
                'review_count' => 112,
                'experience_level' => 'Pro',
                'is_active' => true,
            ],
            [
                'name' => 'Lisa Park',
                'specialization' => 'Cardio & Cycling Specialist',
                'bio' => 'Certified cycling instructor with passion for cardiovascular fitness and endurance training.',
                'certifications' => [
                    'Schwinn Cycling Instructor',
                    'ACE Group Fitness',
                    'Endurance Training'
                ],
                'specializations' => [
                    'Spinning',
                    'Cardio',
                    'Endurance'
                ],
                'hourly_rate' => 50.00,
                'rating' => 4.6,
                'review_count' => 78,
                'experience_level' => 'Expert',
                'is_active' => true,
            ],
        ];

        foreach ($trainers as $trainer) {
            Trainer::create($trainer);
        }
    }
}
