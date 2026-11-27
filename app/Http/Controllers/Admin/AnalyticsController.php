<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageVisit;

class AnalyticsController extends Controller
{
    public function index()
    {
        $today = now()->startOfDay();
        $tomorrow = $today->copy()->addDay();
        $sevenDaysAgo = now()->subDays(7);

        return view('admin.Analytics.index', [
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
}
