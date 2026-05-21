<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use App\Models\Election;
use App\Models\VoterProfile;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $elections = Election::select('id', 'title')->orderBy('created_at', 'desc')->get();
        
        // Use the first election as default if none selected
        $selectedElectionId = $request->input('election_id', $elections->first()?->id);
        
        // Get unique filter values from voter_profiles
        $programs = VoterProfile::distinct()->pluck('course')->sort()->values();
        $yearLevels = VoterProfile::distinct()->pluck('year_level')->sort()->values();
        $sections = VoterProfile::distinct()->pluck('section')->sort()->values();
        
        // Query the view
        $query = DB::table('vw_voter_turnout')
            ->where('election_id', $selectedElectionId);
            
        if ($request->filled('program')) {
            $query->where('program', $request->program);
        }
        
        if ($request->filled('year_level')) {
            $query->where('year_level', $request->year_level);
        }
        
        if ($request->filled('section')) {
            $query->where('section', $request->section);
        }
        
        $turnoutData = $query->get();
        
        // Aggregate totals for the selected filters
        $totalEligible = $turnoutData->sum('total_eligible');
        $totalVoted = $turnoutData->sum('total_voted');
        $overallTurnout = $totalEligible > 0 ? round(($totalVoted / $totalEligible) * 100, 2) : 0;
        
        // Prepare chart data (Turnout by Program)
        $chartData = [
            'labels' => $turnoutData->pluck('program')->unique()->values()->toArray(),
            'datasets' => [
                [
                    'label' => 'Participation %',
                    'data' => $turnoutData->groupBy('program')->map(function ($group) {
                        $eligible = $group->sum('total_eligible');
                        $voted = $group->sum('total_voted');
                        return $eligible > 0 ? round(($voted / $eligible) * 100, 2) : 0;
                    })->values()->toArray(),
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                    'borderColor' => 'rgb(59, 130, 246)',
                    'borderWidth' => 1
                ]
            ]
        ];

        return Inertia::render('admin/Analytics', [
            'elections' => $elections,
            'filters' => [
                'programs' => $programs,
                'yearLevels' => $yearLevels,
                'sections' => $sections,
            ],
            'selectedFilters' => [
                'election_id' => $selectedElectionId,
                'program' => $request->program,
                'year_level' => $request->year_level,
                'section' => $request->section,
            ],
            'stats' => [
                'totalEligible' => $totalEligible,
                'totalVoted' => $totalVoted,
                'overallTurnout' => $overallTurnout,
            ],
            'turnoutData' => $turnoutData,
            'chartData' => $chartData,
        ]);
    }
}
