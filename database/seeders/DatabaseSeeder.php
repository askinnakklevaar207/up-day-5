<?php

namespace Database\Seeders;

use App\Models\User;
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
        User::create([
            'login'=>'Admin26',
            'fio'=>'Администратор приложения',
            'email'=>'admin_conferences@mail.com',
            'phone'=>'+7(900)000-00-00',
            'role'=>'admin',
        ]);
    }
}
