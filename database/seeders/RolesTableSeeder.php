<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::truncate();

        $roles = [
            [
                'id' => 1,
                'team_id' => '3',
                'name' => 'Captain',
                'guard_name' => 'web',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 2,
                'team_id' => '3',
                'name' => 'Crew',
                'guard_name' => 'web',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 3,
                'team_id' => '4',
                'name' => 'First Mate',
                'guard_name' => 'web',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => 4,
                'team_id' => '4',
                'name' => 'Cook',
                'guard_name' => 'web',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
        ];

        foreach ($roles as $key => $role) {
            Role::create($role);
        }
    }
}
