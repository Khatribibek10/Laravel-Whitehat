<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_page_redirects_to_google_login_when_not_authenticated(): void
    {
        $response = $this->get(route('project'));

        $response->assertRedirect(route('google.login'));
    }

    public function test_authenticated_user_can_open_project_detail_by_slug(): void
    {
        $portfolio = Portfolio::create([
            'portfolio_name' => 'Wedding Stories',
            'portfolio_logo' => 'default.png',
            'portfolio_excerpt' => 'A private collection of wedding visuals.',
        ]);

        Project::create([
            'portfolio_id' => $portfolio->id,
            'project_title' => 'Sam and Jane',
            'project_category' => 'image',
            'img_name' => 'sample.jpg',
            'project_details' => 'Detailed wedding coverage.',
            'project_status' => 'published',
        ]);

        $response = $this
            ->withSession(['access_token' => 'token'])
            ->get(route('projectDetail', $portfolio->slug));

        $response->assertOk();
        $response->assertSee('Wedding Stories');
        $response->assertSee('Detailed wedding coverage.');
        $response->assertSee($portfolio->slug);
    }
}
