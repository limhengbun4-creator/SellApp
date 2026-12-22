<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $departments = collect(['Engineering', 'HR', 'Finance', 'Marketing'])
            ->map(fn ($name) => Department::create(['name' => $name]));

        foreach ($departments as $i => $department) {
            Staff::create([
                'name'          => fake()->name(),
                'email'         => fake()->unique()->safeEmail(),
                'status'        => $i === 0 ? 'inactive' : 'active',
                'department_id' => $department->id,
            ]);
        }

        // Put one staff member on leave today
        Staff::inRandomOrder()->first()?->leaves()->create([
            'start_date' => now()->subDay(),
            'end_date'   => now()->addDays(3),
            'type'       => 'annual',
        ]);

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );
    }
}
