<?php

namespace App\Http\Controllers;

use App\Models\ClientTestinomial;
use App\Models\ContactInquiry;
use App\Models\Portfolio;
use App\Models\Project;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::withCount(['projects' => function ($query) {
            $query->where('project_status', 'published');
        }])->latest()->take(6)->get();
        $team_members = TeamMember::take(3)->get();
        $client_testinomials = ClientTestinomial::all();
        $total_team = TeamMember::count();
        $total_portfolio = Portfolio::count();
        $total_clients = ClientTestinomial::count();

        return view('index', compact('portfolios', 'team_members', 'client_testinomials', 'total_team', 'total_portfolio', 'total_clients'));
    }

    public function about()
    {
        return view('about', ['pageTitle' => 'About Us']);
    }

    public function contact()
    {
        return view('contact', ['pageTitle' => 'Contact Us']);
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'firstName' => 'nullable|string|max:255',
            'lastName' => 'nullable|string|max:255',
            'fullName' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'number' => 'nullable|string|max:50',
            'message' => 'required|string',
        ]);

        ContactInquiry::create([
            'first_name' => $validated['firstName'] ?? null,
            'last_name' => $validated['lastName'] ?? null,
            'full_name' => $validated['fullName'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['number'] ?? null,
            'message' => $validated['message'],
        ]);

        return redirect()->back()->with('success', 'We have received your mail. We will contact you shortly.');
    }

    public function service()
    {
        return view('service', ['pageTitle' => 'Services']);
    }

    public function team()
    {
        $team_members = TeamMember::paginate(8);

        return view('team', compact('team_members'))->with('pageTitle', 'Our Team');
    }

    public function project()
    {
        if (! session('access_token')) {
            return redirect()->route('google.login');
        }

        $projects = Project::with('portfolio')
            ->where('project_status', 'published')
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        return view('project', compact('projects'))->with('pageTitle', 'Project');
    }

    public function projectDetail(Portfolio $portfolio)
    {
        if (! session('access_token')) {
            return redirect()->route('google.login');
        }

        $portfolio->load([
            'projects' => fn ($query) => $query
                ->where('project_status', 'published')
                ->orderBy('sort_order')
                ->orderByDesc('created_at'),
        ]);

        $projects = $portfolio->projects;

        return view('projectDetail', compact('portfolio', 'projects'))->with('pageTitle', $portfolio->portfolio_name);
    }

    public function singleProject(Project $project)
    {
        if (! session('access_token')) {
            return redirect()->route('google.login');
        }

        if ($project->project_status !== 'published') {
            abort(404);
        }

        return view('singleProject', compact('project'))->with('pageTitle', $project->project_title);
    }
}
