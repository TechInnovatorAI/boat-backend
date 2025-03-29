<?php

namespace Database\Seeders;


use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Contracts\Role;

class TeamsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::query()->delete();

        $teams = [
            [
                'id' => 1,
                'name' => 'Administration',
                'description' => 'CAT0 Administration Team',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 2,
                'name' => 'Llanreath',
                'description' => 'The second best team',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
        ];

        foreach ($teams as $key => $team) {
            Team::create($team);
        }
    }
}
