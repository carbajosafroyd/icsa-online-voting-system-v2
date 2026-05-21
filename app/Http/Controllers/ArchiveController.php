<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\VoteHistory;
use App\Models\Position;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Response;

class ArchiveController extends Controller
{
    /**
     * Display a listing of archived elections.
     */
    public function index()
    {
        $elections = Election::where('is_archived', true)
            ->withCount(['positions', 'candidates'])
            ->orderBy('end_datetime', 'desc')
            ->get()
            ->map(function ($election) {
                // Get total votes from history table
                $totalVotes = VoteHistory::where('election_id', $election->id)->count();
                // Get unique voters from history table
                $uniqueVoters = VoteHistory::where('election_id', $election->id)
                    ->distinct('user_id')
                    ->count('user_id');

                return [
                    'id' => $election->id,
                    'title' => $election->title,
                    'description' => $election->description,
                    'start_datetime' => $election->start_datetime,
                    'end_datetime' => $election->end_datetime,
                    'positions_count' => $election->positions_count,
                    'candidates_count' => $election->candidates_count,
                    'total_votes' => $totalVotes,
                    'unique_voters' => $uniqueVoters,
                ];
            });

        return Inertia::render('admin/archive/Index', [
            'elections' => $elections
        ]);
    }

    /**
     * Display the details of a specific archived election.
     */
    public function show(Request $request, Election $election)
    {
        if (!$election->is_archived) {
            return redirect()->route('admin.archive.index')
                ->with('error', 'This election has not been archived yet.');
        }

        // Query historical votes with pagination
        $votesQuery = VoteHistory::where('election_id', $election->id)
            ->with(['user.voterProfile', 'candidate.user', 'position'])
            ->orderBy('voted_at', 'desc');

        // Apply filters if any
        if ($request->filled('search')) {
            $search = $request->search;
            $votesQuery->whereHas('user.voterProfile', function($q) use ($search) {
                $q->where('student_id', 'like', "%{$search}%");
            });
        }

        $votes = $votesQuery->paginate(50)->withQueryString();

        // Get Final Standings (Aggregated from History)
        $standings = $this->getArchivedStandings($election->id);

        // Get all archived elections for the election selector
        $archivedElections = Election::where('is_archived', true)
            ->orderBy('end_datetime', 'desc')
            ->get(['id', 'title', 'end_datetime']);

        return Inertia::render('admin/archive/Show', [
            'election' => $election,
            'votes' => $votes,
            'standings' => $standings,
            'filters' => $request->only(['search']),
            'archivedElections' => $archivedElections,
        ]);
    }

    /**
     * Export archived election data to CSV (Excel compatible).
     */
    public function export(Election $election)
    {
        if (!$election->is_archived) {
            return redirect()->back()->with('error', 'Cannot export active data.');
        }

        $votes = VoteHistory::where('election_id', $election->id)
            ->with(['user.voterProfile', 'candidate.user', 'position'])
            ->get();

        $filename = "Election_Archive_" . str_replace(' ', '_', $election->title) . ".csv";
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($votes) {
            $file = fopen('php://output', 'w');
            // CSV Header
            fputcsv($file, ['Archive ID', 'Original Vote ID', 'Student ID', 'Position', 'Candidate Voted For', 'Voted At']);

            foreach ($votes as $vote) {
                fputcsv($file, [
                    $vote->id,
                    $vote->vote_id,
                    $vote->user->voterProfile->student_id ?? 'N/A',
                    $vote->position->name ?? 'N/A',
                    $vote->candidate->user->name ?? 'N/A',
                    $vote->voted_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Helper to calculate standings from historical data
     */
    private function getArchivedStandings($electionId)
    {
        $positions = Position::where('election_id', $electionId)->get();
        $results = [];

        foreach ($positions as $position) {
            $candidates = Candidate::where('position_id', $position->id)
                ->where('election_id', $electionId)
                ->with('user')
                ->get()
                ->map(function ($candidate) use ($electionId) {
                    $voteCount = VoteHistory::where('candidate_id', $candidate->id)
                        ->where('election_id', $electionId)
                        ->count();

                    return [
                        'name' => $candidate->user->name,
                        'votes' => $voteCount,
                    ];
                })
                ->sortByDesc('votes')
                ->values();

            $results[] = [
                'position' => $position->name,
                'candidates' => $candidates
            ];
        }

        return $results;
    }
}
