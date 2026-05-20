<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use App\Models\SiteSetting;
use App\Models\Menu;
use App\Models\Portfolio;
use App\Models\Project;
use App\Models\TeamMember;
use App\Models\ClientTestinomial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'username' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        foreach ([
            ['title' => 'Home', 'banner_title' => 'We\'ll be the ones to bring out the best in you.', 'url' => '/', 'image' => '', 'description' => 'Story-driven event coverage, photography, and video crafted to elevate your brand and your moments.'],
            ['title' => 'About Us', 'banner_title' => 'Know About WhiteHat', 'url' => '/aboutpage', 'image' => '', 'description' => 'Learn who we are, how we work, and what makes our creative process different.'],
            ['title' => 'Services', 'banner_title' => 'Services', 'url' => '/servicepage', 'image' => '', 'description' => 'Photography, videography, printing, and design built for real business and event needs.'],
            ['title' => 'Project', 'banner_title' => 'Project', 'url' => '/projectpage', 'image' => '', 'description' => 'A curated collection of selected work across events, campaigns, and visual storytelling.'],
            ['title' => 'Our Team', 'banner_title' => 'Meet Our Team', 'url' => '/teampage', 'image' => '', 'description' => 'The people behind WhiteHat\'s planning, production, and visual execution.'],
            ['title' => 'Contact', 'banner_title' => 'Contact Us', 'url' => '/contactpage', 'image' => '', 'description' => 'Tell us what you need and our team will get back to you shortly.'],
        ] as $menu) {
            Menu::updateOrCreate(
                ['url' => $menu['url']],
                $menu,
            );
        }

        SiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'site_name' => 'WhiteHat',
                'location' => 'Jyoti Bhawan, Kanti Path, Kathmandu 44600',
                'contact_email' => 'whitehateventsandphotography@gmail.com',
                'working_teams_count' => TeamMember::count(),
                'completed_projects_count' => Portfolio::count(),
                'happy_clients_count' => ClientTestinomial::count(),
                'total_portfolio_count' => Portfolio::count(),
            ]
        );

        Portfolio::create([
            'portfolio_name' => 'Wedding',
            'portfolio_logo' => 'default.png',
            'portfolio_excerpt' => 'Cinematic wedding storytelling with a polished editorial feel.',
            'portfolio_details' => 'A curated mix of still photography, teaser films, and complete event coverage.',
        ]);

        Portfolio::create([
            'portfolio_name' => 'Corporate',
            'portfolio_logo' => 'default.png',
            'portfolio_excerpt' => 'Brand-focused event coverage for launches, conferences, and internal campaigns.',
            'portfolio_details' => 'Built for teams that need consistent coverage, fast turnaround, and premium presentation.',
        ]);

        Project::create([
            'portfolio_id' => 1,
            'project_title' => 'Sam & Jane',
            'project_category' => 'image',
            'project_details' => 'A destination wedding set designed around warm tones, candid frames, and a short highlight film.',
            'project_status' => 'published',
        ]);
    }
}
