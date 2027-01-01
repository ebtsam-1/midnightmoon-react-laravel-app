<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Feature;
use App\Models\Project;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/** Sample data for portfolio screenshots. Local use only. Safe to run twice. */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $users = collect([
            'Omar Hassan'   => 'omar@example.com',
            'Nour Adel'     => 'nour@example.com',
            'Youssef Samir' => 'youssef@example.com',
        ])->map(function ($email, $name) {
            $user = User::firstOrCreate(['email' => $email], ['name' => $name, 'password' => Str::random(32)]);
            $user->assignRole('user');
            return $user;
        })->values();

        $admin = User::where('email', 'admin@admin.com')->first();

        // [title, description, project, status, days until deadline]
        $activities = [
            ['Optimize slow queries', 'Add indexes to the orders and users tables', 'Performance Audit', 'active', 5],
            ['Add API rate limiting', 'Limit partner requests per API key', 'Partner API', 'ongoing', 10],
            ['Build email templates', 'Order and password reset emails', 'Notification Center', 'active', 14],
            ['Live map integration', 'Show the driver location to customers', 'Delivery Tracking', 'overdue', -3],
            ['Ticket filters', 'Filter tickets by status and priority', 'Customer Support Portal', 'inactive', 20],
        ];

        foreach ($activities as $i => [$title, $description, $projectTitle, $status, $days]) {
            if (! $project = Project::where('title', $projectTitle)->first()) {
                $this->command->warn("Project not found: {$projectTitle}");
                continue;
            }

            Activity::updateOrCreate(['title' => $title], [
                'description'     => $description,
                'project_id'      => $project->id,
                'user_id'         => $users[$i % 3]->id,
                'status'          => $status,
                'expiration_date' => now()->addDays($days)->toDateString(),
            ]);
        }

        // [title, type, status, project]
        $reports = [
            ['Q4 Performance Summary', 'report', 'approved', 'Performance Audit'],
            ['API Usage Report', 'sheet', 'in review', 'Partner API'],
            ['Delivery Times Analysis', 'report', 'draft', 'Delivery Tracking'],
        ];

        foreach ($reports as $i => [$title, $type, $status, $projectTitle]) {
            if (! $project = Project::where('title', $projectTitle)->first()) {
                continue;
            }

            $data = ['type' => $type, 'status' => $status, 'project_id' => $project->id];

            if (Schema::hasColumn('reports', 'user_id')) {
                $data['user_id'] = $users[$i % 3]->id;
            }
            if (Schema::hasColumn('reports', 'file')) {
                $data['file'] = 'reports/demo.pdf'; // placeholder, no real file
            }

            Report::updateOrCreate(['title' => $title], $data);
        }

        // Assign two projects so the user page shows "Assigned"
        $ids = Project::whereIn('title', ['Performance Audit', 'Partner API'])->pluck('id');
        collect([$admin, $users[0]])->filter()->each(
            fn ($user) => $user->projects()->syncWithoutDetaching($ids)
        );

        // Replace test names
        Feature::where('title', 'Feat one updated')->update([
            'title' => 'Smart Notifications',
            'desc'  => 'Get alerts for deadlines and report approvals.',
        ]);
        Activity::where('title', 'Test activity')->update([
            'title'       => 'Customer onboarding guide',
            'description' => 'Write help articles for new portal users',
        ]);
        Report::where('title', "Laila's project")->update(['title' => 'Monthly Sales Overview']);
    }
}
