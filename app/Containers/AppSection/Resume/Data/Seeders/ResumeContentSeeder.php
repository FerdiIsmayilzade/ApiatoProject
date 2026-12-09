<?php

namespace App\Containers\AppSection\Resume\Data\Seeders;

use App\Containers\AppSection\Resume\Models\Resume;
use App\Ship\Parents\Seeders\Seeder;

final class ResumeContentSeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            [
                'title' => "Bachelor's Degree in Computer Engineering",
                'organization' => 'Azerbaijan State Oil and Industry University (ASOIU)',
                'type' => 'education',
                'description' => 'Currently studying — 4th year.',
                'start_date' => null,
                'end_date' => null,
                'is_current' => true,
                'is_published' => true,
                'sort_order' => 10,
            ],
            [
                'title' => 'Backend Development (.NET) / Full Stack Backend-oriented training',
                'organization' => 'Code Academy',
                'type' => 'certification',
                'description' => 'Program period: December 2024 – May 2025. Final score: 83/100. Award: Şərəf Diplomu (Certificate of Honor).',
                'start_date' => '2024-12-01',
                'end_date' => '2025-05-31',
                'is_current' => false,
                'is_published' => true,
                'sort_order' => 20,
            ],
            [
                'title' => 'Backend',
                'organization' => null,
                'type' => 'skill',
                'description' => 'PHP · Laravel · C# · REST API Development · Apiato',
                'start_date' => null,
                'end_date' => null,
                'is_current' => false,
                'is_published' => true,
                'sort_order' => 30,
            ],
            [
                'title' => 'Database',
                'organization' => null,
                'type' => 'skill',
                'description' => 'MySQL · SQL',
                'start_date' => null,
                'end_date' => null,
                'is_current' => false,
                'is_published' => true,
                'sort_order' => 40,
            ],
            [
                'title' => 'Architecture',
                'organization' => null,
                'type' => 'skill',
                'description' => 'Object-Oriented Programming · MVC · Modular Monolith · Clean Architecture · SOLID Principles · Dependency Injection',
                'start_date' => null,
                'end_date' => null,
                'is_current' => false,
                'is_published' => true,
                'sort_order' => 50,
            ],
            [
                'title' => 'Tools',
                'organization' => null,
                'type' => 'skill',
                'description' => 'Git · GitHub · Postman · Composer · PhpStorm',
                'start_date' => null,
                'end_date' => null,
                'is_current' => false,
                'is_published' => true,
                'sort_order' => 60,
            ],
        ];

        foreach ($entries as $entry) {
            Resume::query()->updateOrCreate(
                [
                    'type' => $entry['type'],
                    'title' => $entry['title'],
                    'organization' => $entry['organization'],
                ],
                $entry,
            );
        }
    }
}
