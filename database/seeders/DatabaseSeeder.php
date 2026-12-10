<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $departments = [
            'it',
            'admin',
            'warehouse'
        ];

        foreach ($departments as $department) {

        User::factory()->create([
            'name'=> $department,
            'department' => $department,
            'email'=> $department .'@mail.com',
            'email_verified_at' => Carbon::now(),
            'password' => $department . '_password'
        ]);
        }
    }
}
