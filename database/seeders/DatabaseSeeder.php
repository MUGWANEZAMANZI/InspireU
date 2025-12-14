<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Course;
use App\Models\Module;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@inspireu.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create Teacher Users
        $teacher1 = User::create([
            'name' => 'Dr. Eleanor Vance',
            'email' => 'teacher1@inspireu.com',
            'password' => bcrypt('password'),
            'role' => 'teacher',
            'bio' => 'Expert in Leadership and Management with 15+ years of experience.',
            'is_active' => true,
        ]);

        $teacher2 = User::create([
            'name' => 'Prof. Marcus Chen',
            'email' => 'teacher2@inspireu.com',
            'password' => bcrypt('password'),
            'role' => 'teacher',
            'bio' => 'Computer Science professor specializing in Data Structures and Algorithms.',
            'is_active' => true,
        ]);

        // Create Student Users
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => "Student $i",
                'email' => "student$i@inspireu.com",
                'password' => bcrypt('password'),
                'role' => 'student',
                'is_active' => true,
            ]);
        }

        // Create Categories
        $categories = [
            ['name' => 'Leadership', 'slug' => 'leadership', 'icon' => '👔'],
            ['name' => 'Entrepreneurship', 'slug' => 'entrepreneurship', 'icon' => '🚀'],
            ['name' => 'Programming', 'slug' => 'programming', 'icon' => '💻'],
            ['name' => 'Data Science', 'slug' => 'data-science', 'icon' => '📊'],
            ['name' => 'Business', 'slug' => 'business', 'icon' => '💼'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => $cat['slug'],
                'icon' => $cat['icon'],
                'is_active' => true,
            ]);
        }

        // Create Sample Courses
        $leadershipCategory = Category::where('slug', 'leadership')->first();
        $programmingCategory = Category::where('slug', 'programming')->first();

        // Course 1: Leadership Course
        $course1 = Course::create([
            'teacher_id' => $teacher1->id,
            'category_id' => $leadershipCategory->id,
            'title' => 'Authentic Leadership: Building Trust & Influence',
            'slug' => 'authentic-leadership',
            'description' => 'Learn the fundamentals of authentic leadership and how to build trust within your team.',
            'objectives' => 'Understand leadership principles, Build effective teams, Develop communication skills',
            'level' => 'beginner',
            'status' => 'published',
            'price' => 49.99,
            'is_free' => false,
            'duration_hours' => 20,
        ]);

        $module1 = Module::create([
            'course_id' => $course1->id,
            'title' => 'Introduction to Leadership',
            'description' => 'Understanding the basics of leadership',
            'order' => 1,
            'is_published' => true,
        ]);

        Lesson::create([
            'module_id' => $module1->id,
            'title' => 'What is Leadership?',
            'description' => 'Introduction to leadership concepts',
            'content_type' => 'video',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'duration_minutes' => 15,
            'order' => 1,
            'is_free_preview' => true,
            'is_published' => true,
        ]);

        // Course 2: Programming Course (Free)
        $course2 = Course::create([
            'teacher_id' => $teacher2->id,
            'category_id' => $programmingCategory->id,
            'title' => 'Introduction to Python Programming',
            'slug' => 'python-programming',
            'description' => 'Learn Python from scratch with hands-on examples and projects.',
            'objectives' => 'Master Python basics, Write clean code, Build real projects',
            'level' => 'beginner',
            'status' => 'published',
            'price' => 0,
            'is_free' => true,
            'duration_hours' => 40,
        ]);

        $module2 = Module::create([
            'course_id' => $course2->id,
            'title' => 'Python Fundamentals',
            'description' => 'Getting started with Python',
            'order' => 1,
            'is_published' => true,
        ]);

        Lesson::create([
            'module_id' => $module2->id,
            'title' => 'Installing Python',
            'description' => 'Set up your development environment',
            'content_type' => 'video',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'duration_minutes' => 10,
            'order' => 1,
            'is_free_preview' => true,
            'is_published' => true,
            'is_downloadable' => true,
        ]);
    }
}
