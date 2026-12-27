<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create the single authorized Portfolio Owner account
        User::updateOrCreate(
            ['email' => config('portfolio.owner_email', 'owner@portfolio.test')],
            [
                'name' => 'Portfolio Owner',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Create a non-owner account for testing owner-only access restrictions
        User::updateOrCreate(
            ['email' => 'visitor@portfolio.test'],
            [
                'name' => 'Regular Visitor',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Seed initial portfolio projects
        $projects = [
            [
                'title' => 'University Store Finder',
                'description' => 'A full-stack campus directory and store locator web application built with Laravel, Inertia.js, Vue 3, and FormKit.',
                'category' => 'Full-Stack Web App',
                'project_url' => 'https://github.com/example/university-store-finder',
                'tech_stack' => 'Laravel, Vue 3, Inertia, Tailwind CSS',
                'featured' => true,
            ],
            [
                'title' => 'Student Records REST API',
                'description' => 'A secure RESTful backend service supporting JWT authentication, role-based access control, and full CRUD operations.',
                'category' => 'Backend & API',
                'project_url' => 'https://github.com/example/student-records-api',
                'tech_stack' => 'Node.js, Express, MongoDB, JWT',
                'featured' => true,
            ],
            [
                'title' => 'Responsive Personal Portfolio',
                'description' => 'A modern, mobile-first portfolio website with an integrated admin dashboard for dynamic project management.',
                'category' => 'Frontend & UI',
                'project_url' => 'https://github.com/example/it110-portfolio',
                'tech_stack' => 'Vue 3, FormKit, Tailwind CSS',
                'featured' => false,
            ],
        ];

        foreach ($projects as $project) {
            Project::firstOrCreate(['title' => $project['title']], $project);
        }

        // Seed one sample inbox message for the bonus module
        ContactMessage::firstOrCreate(
            ['email' => 'recruiter@example.com'],
            [
                'name' => 'Alex Rivera',
                'message' => 'Hi! I reviewed your IT 110 portfolio and would love to discuss a web developer internship opportunity.',
                'is_read' => false,
            ]
        );
    }
}
