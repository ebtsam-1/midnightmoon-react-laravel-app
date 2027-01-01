<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = Project::all();
        
        $statuses = ['active', 'inactive', 'ongoing','overdue'];
        $activities = [
            ['title' => 'Reading', 'description' => 'Enjoy a book or article to learn something new.'],
            ['title' => 'Swimming', 'description' => 'Work your whole body with a refreshing swim.'],
            ['title' => 'Running', 'description' => 'Build stamina with a run outdoors or on a treadmill.'],
            ['title' => 'Cycling', 'description' => 'Explore your area while strengthening your legs.'],
            ['title' => 'Cooking', 'description' => 'Try new recipes and prepare tasty meals.'],
            ['title' => 'Painting', 'description' => 'Express your creativity with colors and brushes.'],
            ['title' => 'Photography', 'description' => 'Capture memorable moments and interesting details.'],
            ['title' => 'Hiking', 'description' => 'Walk scenic trails and enjoy nature.'],
            ['title' => 'Yoga', 'description' => 'Improve flexibility and relax your mind.'],
            ['title' => 'Gardening', 'description' => 'Grow and care for plants, flowers, or herbs.'],
            ['title' => 'Drawing', 'description' => 'Sketch ideas, people, or the things around you.'],
            ['title' => 'Dancing', 'description' => 'Move to music and have fun while staying active.'],
        ];
        foreach ($activities as $activity) {
            Activity::firstOrCreate([
                'title' => $activity['title'],
                'description' => $activity['description'],
                'expiration_date' => now()->addDays(rand(1, 30)),
                'status' => $statuses[array_rand($statuses)],
                'project_id' => $projects->random()->id,
                'user_id' => $user->id,
            ]);
        }
    }
}
