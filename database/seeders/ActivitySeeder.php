<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Activity;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $activities = [
            [
                'name' => 'Yoga',
                'description' => 'Improve flexibility, strength, and mental wellness with our yoga classes. Perfect for all skill levels.',
                'category' => 'mind_body',
                'duration' => '60 minutes',
                'difficulty' => 'All Levels',
                'schedule' => 'Mon, Wed, Fri',
                'icon' => 'bx-yoga',
                'color' => 'blue',
                'is_active' => true,
            ],
            [
                'name' => 'Pilates',
                'description' => 'Strengthen your core, improve posture, and enhance body awareness with pilates exercises.',
                'category' => 'mind_body',
                'duration' => '45 minutes',
                'difficulty' => 'Beginner - Advanced',
                'schedule' => 'Tue, Thu, Sat',
                'icon' => 'bx-body',
                'color' => 'green',
                'is_active' => true,
            ],
            [
                'name' => 'Zumba',
                'description' => 'Dance your way to fitness with energetic Latin-inspired moves and upbeat music.',
                'category' => 'dance_fitness',
                'duration' => '50 minutes',
                'difficulty' => 'All Levels',
                'schedule' => 'Mon, Wed, Fri',
                'icon' => 'bx-music',
                'color' => 'red',
                'is_active' => true,
            ],
            [
                'name' => 'Muay Thai',
                'description' => 'Learn the art of Muay Thai for strength, discipline, and self-defense skills.',
                'category' => 'combat_sports',
                'duration' => '90 minutes',
                'difficulty' => 'Intermediate - Advanced',
                'schedule' => 'Tue, Thu, Sat',
                'icon' => 'bx-fist',
                'color' => 'purple',
                'is_active' => true,
            ],
            [
                'name' => 'Boxing',
                'description' => 'Master the fundamentals of boxing with technique training and conditioning workouts.',
                'category' => 'combat_sports',
                'duration' => '75 minutes',
                'difficulty' => 'All Levels',
                'schedule' => 'Mon, Wed, Fri',
                'icon' => 'bx-box',
                'color' => 'orange',
                'is_active' => true,
            ],
            [
                'name' => 'CrossFit',
                'description' => 'High-intensity functional movements to build strength, endurance, and overall fitness.',
                'category' => 'strength_fitness',
                'duration' => '60 minutes',
                'difficulty' => 'Intermediate - Advanced',
                'schedule' => 'Daily',
                'icon' => 'bx-dumbbell',
                'color' => 'gray',
                'is_active' => true,
            ],
            [
                'name' => 'Spinning',
                'description' => 'High-energy indoor cycling classes to burn calories and improve cardiovascular fitness.',
                'category' => 'cardio',
                'duration' => '45 minutes',
                'difficulty' => 'All Levels',
                'schedule' => 'Tue, Thu, Sat',
                'icon' => 'bx-cycling',
                'color' => 'pink',
                'is_active' => true,
            ],
            [
                'name' => 'HIIT',
                'description' => 'Maximum results in minimum time with high-intensity interval training workouts.',
                'category' => 'strength_fitness',
                'duration' => '30 minutes',
                'difficulty' => 'Advanced',
                'schedule' => 'Mon, Wed, Fri',
                'icon' => 'bx-timer',
                'color' => 'teal',
                'is_active' => true,
            ],
            [
                'name' => 'Strength Training',
                'description' => 'Build strength and muscle mass with structured weight training programs.',
                'category' => 'strength_fitness',
                'duration' => '60 minutes',
                'difficulty' => 'All Levels',
                'schedule' => 'Daily',
                'icon' => 'bx-barbell',
                'color' => 'indigo',
                'is_active' => true,
            ],
        ];

        foreach ($activities as $activity) {
            Activity::create($activity);
        }
    }
}
