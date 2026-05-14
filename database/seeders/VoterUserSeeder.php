<?php

namespace Database\Seeders;

use App\Models\ApprovedStudent;
use App\Models\User;
use App\Models\VoterProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class VoterUserSeeder extends Seeder
{
    public function run(): void
    {
        // Pick students from index 0 to 4 (5 voters)
        $students = ApprovedStudent::offset(0)->limit(5)->get();

        foreach ($students as $student) {
            $user = User::create([
                'name' => $student->name,
                'email' => $student->email,
                'password' => Hash::make('password'),
                'role' => 'voter',
            ]);

            // Create the VoterProfile to link the Student ID and other required info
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
