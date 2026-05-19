<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Carbon\CarbonPeriod;
use Illuminate\View\View;

class StatsController extends Controller
{
    public function index(): View
    {
        $start = now()->startOfHour()->subHours(23);

        $hourlyRows = Visit::query()
            ->selectRaw("strftime('%Y-%m-%d %H:00', visited_at) as hour")
            ->selectRaw('COUNT(DISTINCT visitor_uid) as unique_visits')
            ->where('visited_at', '>=', $start)
            ->groupBy('hour')
            ->orderBy('hour')
            ->pluck('unique_visits', 'hour');

        $hourlyStats = collect(CarbonPeriod::create($start, '1 hour', now()->startOfHour()))
            ->map(function ($date) use ($hourlyRows) {
                $hour = $date->format('Y-m-d H:00');

                return [
                    'label' => $date->format('H:00'),
                    'count' => (int) ($hourlyRows[$hour] ?? 0),
                ];
            });

        $cityStats = Visit::query()
            ->selectRaw("COALESCE(NULLIF(city, ''), 'Unknown') as city")
            ->selectRaw('COUNT(DISTINCT visitor_uid) as unique_visits')
            ->groupBy('city')
            ->orderByDesc('unique_visits')
            ->limit(12)
            ->get();

        $totalUniqueVisitors = Visit::query()->distinct('visitor_uid')->count('visitor_uid');
        $totalPageViews = Visit::query()->count();
        $maxHourlyCount = max(1, $hourlyStats->max('count'));

        return view('stats.index', [
            'hourlyStats' => $hourlyStats,
            'cityStats' => $cityStats,
            'totalUniqueVisitors' => $totalUniqueVisitors,
            'totalPageViews' => $totalPageViews,
            'maxHourlyCount' => $maxHourlyCount,
            'pieGradient' => $this->buildPieGradient($cityStats),
        ]);
    }

    private function buildPieGradient($cityStats): string
    {
        $colors = ['#2563eb', '#16a34a', '#dc2626', '#ca8a04', '#7c3aed', '#0891b2', '#db2777', '#4b5563'];
        $total = max(1, (int) $cityStats->sum('unique_visits'));
        $cursor = 0;

        return $cityStats
            ->values()
            ->map(function ($row, int $index) use (&$cursor, $colors, $total) {
                $start = $cursor;
                $cursor += ((int) $row->unique_visits / $total) * 360;
                $color = $colors[$index % count($colors)];

                return "{$color} {$start}deg {$cursor}deg";
            })
            ->implode(', ');
    }
}
