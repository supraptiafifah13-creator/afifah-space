<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Competency;
use App\Models\Experience;
use App\Models\PageVisit;
use App\Models\PortfolioProfile;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioAdminController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();
        $tomorrow = $today->copy()->addDay();
        $sevenDaysAgo = now()->subDays(7);

        $profile = PortfolioProfile::firstOrCreate([], [
            'full_name' => 'Nur Afifah Uswatun Khasanah',
            'short_name' => 'Nur Afifah U. K.',
            'headline_role' => 'FULLSTACK DEVELOPER | IT & ADMINISTRATIVE SUPPORT',
            'gpa' => '3.91 / 4.00',
            'education_degree' => 'Sarjana Terapan Teknik Informatika',
            'education_school' => 'Universitas Harkat Negeri',
            'education_years' => '2022–2026',
            'summary' => 'Applied Bachelor graduate in Informatics Engineering (GPA 3.91/4.00) experienced in building web and mobile applications across academic projects, research, and internships.',
            'about_paragraph_1' => 'Sarjana Terapan Teknik Informatika graduate from Universitas Harkat Negeri with GPA 3.91/4.00.',
            'location' => 'Tegal, Central Java, Indonesia',
            'phone' => '087862070973',
            'email' => 'nurafifahuswatunkh@gmail.com',
            'github_url' => 'https://github.com/NURAFIFAHUSWATUNKHASANAH?tab=repositories',
            'linkedin_url' => 'https://www.linkedin.com/in/nur-afifah-uswatun-khasanah-002691362/',
            'languages_text' => "Indonesian (Active)\nEnglish (EPT Score 620)",
        ]);

        return view('admin.dashboard', [
            'profile' => $profile,
            'experiences' => Experience::orderBy('sort_order')->orderByDesc('id')->get(),
            'projects' => Project::orderBy('sort_order')->orderByDesc('id')->get(),
            'competencies' => Competency::orderBy('sort_order')->orderByDesc('id')->get(),
            'achievements' => Achievement::orderBy('sort_order')->orderByDesc('id')->get(),
            'totalVisits' => PageVisit::count(),
            'uniqueVisitorsToday' => PageVisit::where('visited_at', '>=', $today)
                ->where('visited_at', '<', $tomorrow)
                ->distinct()
                ->count('visitor_hash'),
            'visitsLastSevenDays' => PageVisit::where('visited_at', '>=', $sevenDaysAgo)
                ->where('visited_at', '<=', now())
                ->count(),
            'topPages' => PageVisit::query()
                ->select('path')
                ->selectRaw('COUNT(*) as visits')
                ->groupBy('path')
                ->orderByDesc('visits')
                ->limit(10)
                ->get(),
            'topReferrers' => PageVisit::query()
                ->select('referer_host')
                ->selectRaw('COUNT(*) as visits')
                ->whereNotNull('referer_host')
                ->groupBy('referer_host')
                ->orderByDesc('visits')
                ->limit(10)
                ->get(),
            'recentVisits' => PageVisit::latest('visited_at')->limit(20)->get(),
        ]);
    }

    // public function updateProfile(Request $request)
    // {
    //     $data = $request->validate([
    //         'full_name' => 'required|string|max:255',
    //         'short_name' => 'required|string|max:120',
    //         'headline_role' => 'required|string|max:255',
    //         'gpa' => 'required|string|max:50',
    //         'education_degree' => 'required|string|max:255',
    //         'education_school' => 'required|string|max:255',
    //         'summary' => 'required|string',
    //         'about_paragraph_1' => 'required|string',
    //         'location' => 'required|string|max:255',
    //         'phone' => 'required|string|max:50',
    //         'email' => 'required|email|max:255',
    //         'github_url' => 'nullable|url|max:255',
    //         'linkedin_url' => 'nullable|url|max:255',
    //         'languages_text' => 'required|string|max:255',
    //         'photo' => 'nullable|image|max:3072',
    //     ]);

    //     $profile = PortfolioProfile::firstOrFail();

    //     if ($request->hasFile('photo')) {
    //         if ($profile->photo_path && Storage::disk('public')->exists($profile->photo_path)) {
    //             Storage::disk('public')->delete($profile->photo_path);
    //         }
    //         $data['photo_path'] = $request->file('photo')->store('portfolio', 'public');
    //     }

    //     unset($data['photo']);
    //     $profile->update($data);

    //     return back()->with('success', 'Profil & IPK berhasil diperbarui.');
    // }

    public function storeExperience(Request $request)
    {
        $data = $request->validate([
            'role' => 'required|string|max:255',
            'organization' => 'required|string|max:255',
            'period' => 'required|string|max:120',
            'responsibilities' => 'required|string',
            'sort_order' => 'nullable|integer',
        ]);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Experience::create($data);
        return back()->with('success', 'Pengalaman berhasil ditambahkan.');
    }

    public function deleteExperience(Experience $experience)
    {
        $experience->delete();
        return back()->with('success', 'Pengalaman dihapus.');
    }

    public function storeProject(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'role' => 'required|string|max:255',
            'category' => 'required|in:mobile,web,web_only,web_mobile,ai',
            'badge_label' => 'nullable|string|max:80',
            'summary' => 'required|string',
            'tech_stack' => 'required|string',
            'highlights' => 'required|string',
            'sort_order' => 'nullable|integer',
        ]);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Project::create($data);
        return back()->with('success', 'Project Experience berhasil ditambahkan.');
    }

    public function deleteProject(Project $project)
    {
        $project->delete();
        return back()->with('success', 'Project dihapus.');
    }

    public function storeCompetency(Request $request)
    {
        $data = $request->validate([
            'category_title' => 'required|string|max:255',
            'type' => 'required|in:technical,soft',
            'skills' => 'required|string',
            'sort_order' => 'nullable|integer',
        ]);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Competency::create($data);
        return back()->with('success', 'Competency berhasil ditambahkan.');
    }

    public function deleteCompetency(Competency $competency)
    {
        $competency->delete();
        return back()->with('success', 'Competency dihapus.');
    }

    public function storeAchievement(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:achievement,certification',
            'title' => 'required|string|max:255',
            'year_or_tag' => 'nullable|string|max:80',
            'description' => 'required|string',
            'sort_order' => 'nullable|integer',
        ]);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        Achievement::create($data);
        return back()->with('success', 'Achievement / Certification berhasil ditambahkan.');
    }

    public function deleteAchievement(Achievement $achievement)
    {
        $achievement->delete();
        return back()->with('success', 'Item dihapus.');
    }
}