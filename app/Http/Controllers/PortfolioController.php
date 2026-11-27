<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Activity;
use App\Models\Competency;
use App\Models\Experience;
use App\Models\PortfolioProfile;
use App\Models\Project;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = PortfolioProfile::first();
        $experiences = Experience::orderBy('sort_order')->orderByDesc('id')->get();
        $activities = Activity::orderBy('sort_order')->orderByDesc('id')->get();
        $projects = Project::orderBy('sort_order')->orderByDesc('id')->get();
        $categoryOptions = Project::CATEGORY_LABELS;
        $categoryLabels = $categoryOptions;
        $projectCards = $projects->values()->map(function (Project $project, int $index) use ($categoryLabels) {
            $tech = array_values(array_filter(array_map('trim', explode(',', (string) $project->tech_stack))));
            $points = preg_split('/\r\n|\r|\n/u', trim((string) $project->highlights), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $categories = $project->categories ?? [];
            $categoryCaption = implode(' & ', array_map(
                fn ($category) => $categoryLabels[$category] ?? $category,
                $categories
            ));

            return [
                'num' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'title' => $project->title,
                'subtitle' => $project->subtitle ?: ($categoryCaption ?: 'Project'),
                'year' => $project->badge_label ?: ($categoryCaption ?: 'Project'),
                'categories' => $categories,
                'role' => $project->role,
                'tech' => $tech,
                'summary' => $project->summary,
                'points' => $points,
                'image' => $project->image_path ? asset('storage/' . $project->image_path) : null,
            ];
        });
        $projectCategoryCounts = array_fill_keys(array_keys($categoryLabels), 0);
        foreach ($projects as $project) {
            foreach ($project->categories ?? [] as $category) {
                if (array_key_exists($category, $projectCategoryCounts)) {
                    $projectCategoryCounts[$category]++;
                }
            }
        }
        $technicalCompetencies = Competency::where('type', 'technical')->orderBy('sort_order')->get();
        $softCompetencies = Competency::where('type', 'soft')->orderBy('sort_order')->get();
        $achievements = Achievement::where('type', 'achievement')->orderBy('sort_order')->get();
        $certifications = Achievement::where('type', 'certification')->orderBy('sort_order')->get();
        $trainings = Achievement::where('type', 'training')->orderBy('sort_order')->get();

        return view('welcome', compact(
            'profile',
            'experiences',
            'activities',
            'projects',
            'projectCards',
            'projectCategoryCounts',
            'categoryOptions',
            'technicalCompetencies',
            'softCompetencies',
            'achievements',
            'certifications',
            'trainings'
        ));
    }
}