<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Курсы повышения квалификации', 'Курсы переподготовки', 'Курсы по охране труда'] as $name) {
            Course::firstOrCreate(['name' => $name]);
        }

        User::firstOrCreate(['login' => 'Admin26'], [
            'password' => 'Demo20',
            'full_name' => 'Администратор',
            'phone' => '+7(000)-000-00-00',
            'email' => 'admin@uchus.rf',
            'is_admin' => true,
        ]);
    }
}
