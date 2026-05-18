<?php

namespace Database\Seeders;

use App\Models\ApprovedStudent;
use App\Models\User;
use App\Models\VoterProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CandidateUserSeeder extends Seeder
{
    public function run(): void
    {
        // Pick students starting from index 5 (to avoid overlapping with VoterUserSeeder)
        $students = ApprovedStudent::offset(5)->limit(3)->get();

        foreach ($students as $student) {
            $user = User::create([
                'name' => $student->name,
                'email' => $student->email,
                'password' => Hash::make('password'),
                'role' => 'candidate',
            ]);

            // Candidates are also voters, so they need a VoterProfile
            VoterProfile::create([
                'user_id' => $user->id,
                'student_id' => $student->student_id,
                'course' => $student->course,
                'year_level' => $student->year_level,
                'section' => $student->section,
            ]);
        }
    }
}
