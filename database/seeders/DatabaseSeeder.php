<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $maria = User::create([
            'username' => 'maria_wander',
            'email' => 'maria@travel.local',
            'password' => Hash::make('maria-password'),
            'role' => UserRole::User,
        ]);

        $oleg = User::create([
            'username' => 'oleg_paths',
            'email' => 'oleg@travel.local',
            'password' => Hash::make('oleg-password'),
            'role' => UserRole::User,
        ]);

        $this->tripsFor($maria, [
            [
                'title' => 'Камчатка: вулканы и долина гейзеров',
                'description' => "Неделя на краю света: восхождение на Авачинский вулкан, вертолётная экскурсия в Долину гейзеров и купание в горячих источниках. Дорого, далеко, но абсолютно незабываемо.",
                'location_name' => 'Петропавловск-Камчатский',
                'latitude' => 53.0452,
                'longitude' => 158.6483,
                'cost_rub' => 120000,
                'ratings' => [2, 4, 2, 4],
            ],
            [
                'title' => 'Соловецкие острова',
                'description' => "Древний монастырь-крепость на Белом море, каменные лабиринты и суровая северная природа. Добираться небыстро — теплоходом или маленьким самолётом, но атмосфера того стоит.",
                'location_name' => 'Соловецкие острова, Архангельская область',
                'latitude' => 65.0245,
                'longitude' => 35.7096,
                'cost_rub' => 40000,
                'ratings' => [2, 4, 2, 4],
            ],
            [
                'title' => 'Куршская коса',
                'description' => "Танцующий лес, дюна Эфа и Балтийское море с двух сторон косы. Спокойный маршрут для неспешных прогулок.",
                'location_name' => 'Куршская коса, Калининградская область',
                'latitude' => 55.0833,
                'longitude' => 20.7500,
                'cost_rub' => 30000,
                'ratings' => [3, 5, 3, 5],
            ],
        ]);

        $this->tripsFor($oleg, [
            [
                'title' => 'Чуйский тракт по Алтаю',
                'description' => "Автопутешествие от Бийска до границы с Монголией: перевал Чике-Таман, слияние Чуи и Катуни, марсианские пейзажи Кызыл-Чина.",
                'location_name' => 'Республика Алтай',
                'latitude' => 50.7167,
                'longitude' => 86.3167,
                'cost_rub' => 45000,
                'ratings' => [3, 4, 2, 4],
            ],
            [
                'title' => 'Сулакский каньон и бархан Сарыкум',
                'description' => "Один из самых глубоких каньонов мира, катер по бирюзовой воде и песчаный бархан посреди степи. Дагестан удивляет контрастами.",
                'location_name' => 'Сулакский каньон, Дагестан',
                'latitude' => 43.0186,
                'longitude' => 46.8228,
                'cost_rub' => null,
                'ratings' => [2, 3, 3, 3],
            ],
            [
                'title' => 'Выборг и парк Монрепо',
                'description' => "Средневековый замок, брусчатые улочки и скальный пейзажный парк на берегу залива. Атмосфера северной Европы в паре часов от Петербурга.",
                'location_name' => 'Выборг, Ленинградская область',
                'latitude' => 60.7076,
                'longitude' => 28.7528,
                'cost_rub' => 12000,
                'ratings' => [4, 4, 4, 4],
            ],
        ]);
    }

    private function tripsFor(User $author, array $trips): void
    {
        foreach ($trips as $trip) {
            Trip::create([
                'user_id' => $author->id,
                'title' => $trip['title'],
                'description' => $trip['description'],
                'location_name' => $trip['location_name'],
                'latitude' => $trip['latitude'],
                'longitude' => $trip['longitude'],
                'cost_rub' => $trip['cost_rub'],
                'rating_transport' => $trip['ratings'][0],
                'rating_safety' => $trip['ratings'][1],
                'rating_population' => $trip['ratings'][2],
                'rating_vegetation' => $trip['ratings'][3],
            ]);
        }
    }
}
