<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Department;
use App\Models\EmpSalary;
use App\Models\Employee;
use App\Models\JobTitle;
use App\Models\SalaryMonth;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Two users
        User::updateOrCreate(['username' => 'admin'], [
            'name' => 'System Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);
        User::updateOrCreate(['username' => 'editor'], [
            'name' => 'Salary Editor',
            'email' => 'editor@example.com',
            'password' => Hash::make('editor123'),
            'role' => 'salaryEditor',
        ]);

        if (Employee::count() > 0) {
            return; // sample data already there
        }

        $branches = collect(['Cairo', 'Alexandria', 'Mansoura'])->map(fn ($n) => Branch::create(['name' => $n]));
        $jobs = collect(['Accountant', 'Engineer', 'Sales Representative'])->map(fn ($n) => JobTitle::create(['name' => $n]));
        $deps = collect(['Finance', 'IT', 'Sales'])->map(fn ($n) => Department::create(['name' => $n]));

        $people = [
            ['Ahmed Hassan', 'ahmed.hassan'], ['Mohamed Ali', 'mohamed.ali'], ['Mahmoud Saeed', 'mahmoud.saeed'],
            ['Omar Khaled', 'omar.khaled'], ['Youssef Adel', 'youssef.adel'], ['Mostafa Ibrahim', 'mostafa.ibrahim'],
            ['Sara Mohamed', 'sara.mohamed'], ['Mona Samir', 'mona.samir'], ['Nour El-Din', 'nour.eldin'],
            ['Hana Mostafa', 'hana.mostafa'], ['Karim Fathy', 'karim.fathy'], ['Dina Tarek', 'dina.tarek'],
            ['Ali Mahmoud', 'ali.mahmoud'], ['Laila Hossam', 'laila.hossam'], ['Tamer Nabil', 'tamer.nabil'],
        ];

        $month = SalaryMonth::create(['monthName' => 'nov-2026', 'openned' => true]);

        foreach ($people as $i => [$name, $mail]) {
            $employee = Employee::create([
                'full_name' => $name,
                'email' => $mail . '@example.com',
                'branch_id' => $branches[$i % 3]->id,
                'job_title_id' => $jobs[$i % 3]->id,
                'department_id' => $deps[$i % 3]->id,
            ]);
            EmpSalary::create([
                'empID' => $employee->id,
                'salaryMonthID' => $month->id,
                'salaryAmount' => 8000 + ($i * 650) % 7000,
            ]);
        }
    }
}
