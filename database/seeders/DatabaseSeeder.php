<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\PersonalInformation;
use App\Models\Projects;
use App\Models\Skills;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('12345678'),
            ]
        );

        // 2. Personal Information
        if (!PersonalInformation::exists()) {
            PersonalInformation::create([
                'name' => 'Younis Tallan',
                'job_title' => 'Full Stack & Flutter Developer',
                'email' => 'younistallan@gmail.com',
                'phone_number' => '+967 777 000 000',
                'address' => 'Sana\'a, Yemen',
                'city' => "Sana'a",
                'country' => 'Yemen',
                'age' => 24,
                'birthdate' => '2000-01-01',
                'about_me' => "Building efficient and scalable web applications is not just my profession—it's my passion. I believe in continuous learning, writing clean code, and developing solutions that make a real impact.",
                'image' => '1747936105.jpg',
                'x_url' => 'https://twitter.com',
                'github_url' => 'https://github.com/EngYouniss',
                'linkedin' => 'https://www.linkedin.com/in/younis-m-tallan',
            ]);
        }

        // 3. Education
        if (!Education::exists()) {
            Education::create([
                'degree' => 'Bachelor',
                'field' => 'Computer Science & Software Engineering',
                'university' => 'Sana\'a University',
                'start_date' => '2019',
                'end_date' => '2023',
                'description' => 'Studied core computer science principles, web technologies, software architecture, and modern application development.',
                'focus_study' => 'Software Engineering, Web and Mobile Application Development',
                'location' => 'Yemen',
                'grade' => 'Excellent',
            ]);
        }

        // 4. Skills
        if (!Skills::exists()) {
            Skills::create(['skill_name' => 'PHP / Laravel', 'skill_level' => '90', 'skill_icon' => 'fab fa-laravel', 'skill_priority' => '1']);
            Skills::create(['skill_name' => 'MySQL / Database Design', 'skill_level' => '85', 'skill_icon' => 'fas fa-database', 'skill_priority' => '2']);
            Skills::create(['skill_name' => 'Flutter / Dart', 'skill_level' => '80', 'skill_icon' => 'fas fa-mobile-alt', 'skill_priority' => '3']);
            Skills::create(['skill_name' => 'JavaScript / Bootstrap 5', 'skill_level' => '85', 'skill_icon' => 'fab fa-js', 'skill_priority' => '4']);
            Skills::create(['skill_name' => 'Docker / Git', 'skill_level' => '75', 'skill_icon' => 'fab fa-docker', 'skill_priority' => '5']);
        }

        // 5. Sample Projects
        if (!Projects::exists()) {
            Projects::create([
                'project_name' => 'Personal Portfolio Website',
                'project_description' => 'A dynamic responsive portfolio built with Laravel and Bootstrap with a full admin dashboard.',
                'project_type' => 'Web Application',
                'project_features' => 'Dynamic portfolio sections, admin dashboard, CV download, contact messaging',
                'project_technics' => 'Laravel, MySQL, Bootstrap 5, Docker',
                'project_status' => 'Completed',
                'project_url' => 'http://localhost:8080',
                'project_start_date' => '2025-01-01',
                'project_end_date' => '2025-05-01',
            ]);
        }
    }
}
