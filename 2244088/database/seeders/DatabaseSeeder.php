<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Article;
use App\Models\SeoSetting;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Technology', 'description' => 'Latest tech news and updates'],
            ['name' => 'Business', 'description' => 'Business insights and trends'],
            ['name' => 'Lifestyle', 'description' => 'Life, culture, and entertainment'],
            ['name' => 'Health', 'description' => 'Health and wellness tips'],
            ['name' => 'Travel', 'description' => 'Travel guides and destinations'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'is_active' => true,
            ]);
        }

        // Create Articles
        $titles = [
            'The Future of Artificial Intelligence in 2025',
            '10 Best Practices for Remote Work',
            'How to Build a Successful Startup',
            'Healthy Eating Habits for Busy Professionals',
            'Top 10 Travel Destinations This Year',
            'Understanding Cryptocurrency and Blockchain',
            'Mental Health in the Digital Age',
            'Sustainable Living: Small Changes, Big Impact',
            'The Rise of Electric Vehicles',
            'Digital Marketing Trends You Need to Know',
        ];

        foreach ($titles as $index => $title) {
            Article::create([
                'category_id' => rand(1, 5),
                'user_id' => $admin->id,
                'title' => $title,
                'slug' => Str::slug($title),
                'excerpt' => 'This is a brief excerpt of the article that provides a summary of what readers can expect from the full content.',
                'content' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p><p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p><h2>Key Points</h2><p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p><blockquote>This is an important quote that highlights a key aspect of the article.</blockquote><p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>',
                'is_published' => true,
                'published_at' => now()->subDays(rand(1, 30)),
                'views' => rand(50, 5000),
                'meta_title' => $title,
                'meta_description' => 'Read this comprehensive guide about ' . strtolower($title),
                'meta_keywords' => 'blog, article, ' . strtolower($title),
            ]);
        }

        // Create SEO Setting for Home
        SeoSetting::create([
            'page' => 'home',
            'meta_title' => 'MyBlog - Latest News & Articles',
            'meta_description' => 'Stay updated with the latest news, articles, and insights from our blog.',
            'meta_keywords' => 'blog, news, articles, insights',
            'meta_author' => 'MyBlog Team',
            'og_title' => 'MyBlog - Your Source for Quality Content',
            'og_description' => 'Discover interesting articles and stay informed with MyBlog.',
        ]);
    }
}