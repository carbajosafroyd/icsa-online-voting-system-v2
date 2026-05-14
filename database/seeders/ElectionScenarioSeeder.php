<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Election;
use App\Models\Position;
use App\Models\Candidate;
use App\Models\User;
use Carbon\Carbon;

class ElectionScenarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * This seeder creates a realistic election scenario for demo purposes.
     */
    public function run(): void
    {
        // 1. Create a Primary Election
        $election = Election::create([
            'title' => 'ICSA Student Council Elections ' . date('Y'),
            'description' => 'The annual election for the Institute of Computing Student Association officers.',
            'start_datetime' => Carbon::now()->subDay(), // Started yesterday
            'end_datetime' => Carbon::now()->addDays(7), // Ends in a week
            'is_active' => true,
        ]);

        // 2. Create Positions
        $president = Position::create([
            'election_id' => $election->id,
            'name' => 'President',
            'max_selection' => 1,
        ]);

        $vicePresident = Position::create([
            'election_id' => $election->id,
            'name' => 'Vice President',
            'max_selection' => 1,
        ]);

        // 3. Get the Users created by CandidateUserSeeder with their profiles
        $candidateUsers = User::where('role', 'candidate')->with('voterProfile')->get();

        if ($candidateUsers->count() >= 3) {
            // Assign Candidate 1 to President
            Candidate::create([
                'user_id' => $candidateUsers[0]->id,
                'election_id' => $election->id,
                'position_id' => $president->id,
                'photo' => 'pfp1.jpg',
                'course' => $candidateUsers[0]->voterProfile->course,
                'year_level' => $candidateUsers[0]->voterProfile->year_level,
                'section' => $candidateUsers[0]->voterProfile->section,
                'platform' => 'Digital Transformation for all ICSA students. Let\'s build the future together!',
            ]);

            // Assign Candidate 2 to President (The Rival)
            Candidate::create([
                'user_id' => $candidateUsers[1]->id,
                'election_id' => $election->id,
                'position_id' => $president->id,
                'photo' => 'pfp2.jpg',
                'course' => $candidateUsers[1]->voterProfile->course,
                'year_level' => $candidateUsers[1]->voterProfile->year_level,
                'section' => $candidateUsers[1]->voterProfile->section,
                'platform' => 'Transparency and Accountability. Your voice, my commitment.',
            ]);

            // Assign Candidate 3 to Vice President
            Candidate::create([
                'user_id' => $candidateUsers[2]->id,
                'election_id' => $election->id,
                'position_id' => $vicePresident->id,
                'photo' => 'pfp3.jpg',
                'course' => $candidateUsers[2]->voterProfile->course,
                'year_level' => $candidateUsers[2]->voterProfile->year_level,
                'section' => $candidateUsers[2]->voterProfile->section,
                'platform' => 'Fostering a culture of innovation and collaboration within the Institute.',
            ]);
        }
    }
}
