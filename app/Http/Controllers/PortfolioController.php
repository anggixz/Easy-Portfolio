<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Experience;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\Setting;
use App\Models\SkillCategory;
use App\Services\MailConfigService;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $featuredProjects = Project::with(['category', 'skills'])
            ->where('is_published', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->get();

        $allProjects = Project::with(['category', 'skills'])
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->get();

        $categories = Category::withCount(['projects' => function ($query) {
            $query->where('is_published', true);
        }])->orderBy('sort_order')->get();

        $skillCategories = SkillCategory::with(['skills' => function ($query) {
            $query->orderBy('sort_order');
        }])->orderBy('sort_order')->get();

        $experiences = Experience::orderBy('sort_order')
            ->orderByDesc('start_date')
            ->get();

        $settings = Setting::pluck('value', 'key');

        return view('portfolio.index', compact(
            'featuredProjects',
            'allProjects',
            'categories',
            'skillCategories',
            'experiences',
            'settings'
        ));
    }

    public function show(string $slug)
    {
        $project = Project::with(['category', 'skills', 'images'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $relatedProjects = Project::where('category_id', $project->category_id)
            ->where('id', '!=', $project->id)
            ->where('is_published', true)
            ->limit(2)
            ->get();

        $settings = Setting::pluck('value', 'key');

        return view('portfolio.show', compact('project', 'relatedProjects', 'settings'));
    }

    public function contact(Request $request)
    {
        // Honeypot spam check
        if ($request->filled('website_url')) {
            return redirect()->back()->with('error', 'Spam detected.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|min:10|max:5000',
        ]);

        // Sanitize CRLF characters to prevent header injection
        $sanitizedName = trim(str_replace(["\r", "\n"], ' ', $validated['name']));
        $sanitizedSubject = trim(str_replace(["\r", "\n"], ' ', $validated['subject']));

        $inquiry = Inquiry::create([
            'name' => $sanitizedName,
            'email' => $validated['email'],
            'subject' => $sanitizedSubject,
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
        ]);

        // Fail-safe email dispatch (records are always preserved in DB)
        MailConfigService::sendInquiry($inquiry);

        return redirect()->back()->with('success', 'Thank you. Your message has been sent successfully.');
    }
}
