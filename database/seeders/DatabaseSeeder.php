<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WorkHour;
use App\Models\Comment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@firmaxyz.pl',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '+48 123 456 789',
            'position' => 'Administrator systemu',
            'is_active' => true,
        ]);

        // Create Manager
        $manager = User::create([
            'name' => 'Jan Kowalski',
            'email' => 'manager@firmaxyz.pl',
            'password' => Hash::make('manager123'),
            'role' => 'manager',
            'phone' => '+48 234 567 890',
            'position' => 'Manager',
            'is_active' => true,
        ]);

        // Create Employees
        $employee1 = User::create([
            'name' => 'Anna Nowak',
            'email' => 'anna.nowak@firmaxyz.pl',
            'password' => Hash::make('employee123'),
            'role' => 'employee',
            'phone' => '+48 345 678 901',
            'position' => 'Programista PHP',
            'is_active' => true,
        ]);

        $employee2 = User::create([
            'name' => 'Piotr Wiśniewski',
            'email' => 'piotr.wisniewski@firmaxyz.pl',
            'password' => Hash::make('employee123'),
            'role' => 'employee',
            'phone' => '+48 456 789 012',
            'position' => 'Frontend Developer',
            'is_active' => true,
        ]);

        $employee3 = User::create([
            'name' => 'Maria Wójcik',
            'email' => 'maria.wojcik@firmaxyz.pl',
            'password' => Hash::make('employee123'),
            'role' => 'employee',
            'phone' => '+48 567 890 123',
            'position' => 'Tester',
            'is_active' => true,
        ]);

        // Create sample work hours
        for ($i = 1; $i <= 10; $i++) {
            $workHour1 = WorkHour::create([
                'user_id' => $employee1->id,
                'added_by' => $manager->id,
                'work_date' => now()->subDays($i),
                'hours' => rand(6, 9) + (rand(0, 1) * 0.5),
                'description' => 'Praca nad projektem XYZ',
                'status' => 'approved',
            ]);

            // Add comment
            Comment::create([
                'work_hour_id' => $workHour1->id,
                'user_id' => $manager->id,
                'comment' => 'Świetna robota!',
            ]);
        }

        for ($i = 1; $i <= 8; $i++) {
            WorkHour::create([
                'user_id' => $employee2->id,
                'added_by' => $manager->id,
                'work_date' => now()->subDays($i),
                'hours' => rand(7, 8) + (rand(0, 1) * 0.5),
                'description' => 'Rozwój interfejsu użytkownika',
                'status' => 'approved',
            ]);
        }

        for ($i = 1; $i <= 5; $i++) {
            WorkHour::create([
                'user_id' => $employee3->id,
                'added_by' => $manager->id,
                'work_date' => now()->subDays($i),
                'hours' => rand(6, 8),
                'description' => 'Testowanie aplikacji',
                'status' => 'approved',
            ]);
        }

        $this->command->info('Seeder zakończony pomyślnie!');
        $this->command->info('');
        $this->command->info('Konta testowe:');
        $this->command->info('Admin: admin@firmaxyz.pl / admin123');
        $this->command->info('Manager: manager@firmaxyz.pl / manager123');
        $this->command->info('Pracownik: anna.nowak@firmaxyz.pl / employee123');
    }
}

