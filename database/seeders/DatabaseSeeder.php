<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            CourseSeeder::class,
            ParticipantSeeder::class,
            AdminUserSeeder::class,   // admin / Admin#12345 dan operator / Operator#12345
        ]);
    }
}
