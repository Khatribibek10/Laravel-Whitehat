<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Portfolio;
use App\Models\Project;
use App\Models\TeamMember;
use App\Models\ClientTestinomial;

class HomeController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::take(4)->get();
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
        if (!session('access_token')) {
            return redirect('/')->with('error', 'Please Login to access this page.');
        }
        $portfolios = Portfolio::all();
        return view('project', compact('portfolios'))->with('pageTitle', 'Projects');
    }

    public function projectDetail($id)
    {
        if (!session('access_token')) {
            return redirect('/')->with('error', 'Please Login to access this page.');
        }
        $portfolio = Portfolio::findOrFail($id);
        $projects = Project::where('portfolio_id', $id)->get();
        return view('projectDetail', compact('portfolio', 'projects'))->with('pageTitle', $portfolio->portfolio_name);
    }
}
