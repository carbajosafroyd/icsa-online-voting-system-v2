<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Load the Master List
        $this->call(ApprovedStudentsSeeder::class);

        // 2. Create the System Admin
        $this->call(AdminUserSeeder::class);

        // 3. Create Hybrid Voter Accounts (from Approved List)
        $this->call(VoterUserSeeder::class);

        // 4. Create Candidate Accounts (from Approved List)
        $this->call(CandidateUserSeeder::class);

        // 5. Create the Election Scenario (Positions & Candidates assigned)
        $this->call(ElectionScenarioSeeder::class);
    }
}
