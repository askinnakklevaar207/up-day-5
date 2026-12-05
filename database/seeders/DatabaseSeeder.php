<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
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
            'password'=>Hash::make('Demo20'),
            'role'=>'admin',
        ]);

        $rooms = [
            ['name'=>'Аудитория №1', 'type'=> 'Аудитория', 'capacity'=> 50,'price_per_hour'=> 2500, 'description'=>'Просторная аудитория с проектором и звуковой системой для лекций и практик.'],
            ['name'=>'Аудитория №2', 'type'=> 'Аудитория', 'capacity'=> 30,'price_per_hour'=> 1500, 'description'=>'Компактная аудитория для нбольших мероприятий и вечеринок.'],
            ['name'=> 'Коворкинг "Открытое пространство"', 'type'=> 'Коворкинг', 'capacity'=>20, 'price_per_hour'=> 1000, 'description'=> 'Современное пространство для работы и нетворкинга.'],
            ['name'=> 'Коворкинг "Переговорная"', 'type'=> 'Коворкинг', 'capacity'=>8, 'price_per_hour'=> 800, 'description'=> 'Место для деловых встреч и переговоров.'],
            ['name'=> 'Кинозал "Сила"', 'type'=> 'Кинозал', 'capacity'=>84, 'price_per_hour'=> 500, 'description'=> 'Кинозал с большой вместимостью гостей и IMAX камерой'],
            ['name'=> 'Кинозал "Родина"', 'type'=> 'Кинозал', 'capacity'=>50, 'price_per_hour'=> 450, 'description'=> 'Кинозал для идеального просмотра фильмов для всей семьи'],
        ];

        foreach ($rooms as $r) {
            Room::create($r);
        }
    }
}
