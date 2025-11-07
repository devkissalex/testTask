<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test users
        $user1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
        ]);

        $user2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create test projects
        $project1 = Project::create([
            'name' => 'Website Redesign',
            'description' => 'Complete redesign of company website',
            'user_id' => $user1->id,
        ]);

        $project2 = Project::create([
            'name' => 'Mobile App Development',
            'description' => 'Develop new mobile application for iOS and Android',
            'user_id' => $user1->id,
        ]);

        // Create test tasks
        Task::create([
            'project_id' => $project1->id,
            'title' => 'Design homepage mockup',
            'description' => 'Create initial design mockup for the homepage',
            'status' => 'done',
            'completion_date' => now()->addDays(7),
            'assignee_id' => $user1->id,
        ]);

        Task::create([
            'project_id' => $project1->id,
            'title' => 'Implement responsive layout',
            'description' => 'Code the responsive layout for all pages',
            'status' => 'in_progress',
            'completion_date' => now()->addDays(14),
            'assignee_id' => $user2->id,
        ]);

        Task::create([
            'project_id' => $project1->id,
            'title' => 'Setup hosting environment',
            'description' => 'Configure production server and deploy',
            'status' => 'planned',
            'completion_date' => now()->addDays(21),
            'assignee_id' => $user1->id,
        ]);

        Task::create([
            'project_id' => $project2->id,
            'title' => 'Create wireframes',
            'description' => 'Design wireframes for all app screens',
            'status' => 'in_progress',
            'completion_date' => now()->addDays(10),
            'assignee_id' => $user2->id,
        ]);
    }
}
