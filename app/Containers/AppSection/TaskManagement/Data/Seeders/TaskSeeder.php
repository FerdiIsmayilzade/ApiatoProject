<?php

namespace App\Containers\AppSection\TaskManagement\Data\Seeders;

use Illuminate\Database\Seeder;
use App\Containers\AppSection\User\Models\User;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        // First user
        $user1 = User::firstOrCreate(
            ['email' => 'user1@example.com'],
            [
                'name' => 'User One',
                'password' => 'password123',
            ]
        );

        // Second user
        $user2 = User::firstOrCreate(
            ['email' => 'user2@example.com'],
            [
                'name' => 'User Two',
                'password' => 'password123',
            ]
        );

        // First user's tasks
        $user1->tasks()->firstOrCreate(
            ['title' => 'Laravel oyrenmek'],
            [
                'description' => 'Laravel frameworkunu oyrenmek',
                'is_completed' => false,
            ]
        );

        $user1->tasks()->firstOrCreate(
            ['title' => 'API hazirlamaq'],
            [
                'description' => 'Task Manager API yaratmaq',
                'is_completed' => false,
            ]
        );

        // Second user's tasks
        $user2->tasks()->firstOrCreate(
            ['title' => 'JavaScript oyrenmek'],
            [
                'description' => 'Fetch API ve async await oyrenmek',
                'is_completed' => false,
            ]
        );

        $user2->tasks()->firstOrCreate(
            ['title' => 'Passport test etmek'],
            [
                'description' => 'Password Grant ile token almaq',
                'is_completed' => true,
            ]
        );
    }
}
