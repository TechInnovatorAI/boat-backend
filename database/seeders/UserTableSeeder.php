<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\User::query()->delete();

        $users = [
            [
                'email' => 'user1@gmail.com',
                'password' => bcrypt('user1'),
                'current_team_id' => 2,
                'first_name' => 'Sergii',
                'last_name' => 'Kalinchuk',
                'dob' => '1994/08/30',
                'country_id' => 233,
                'signin_method' => 'basic',
                'verify_token' => base64_encode(Str::random(40)),
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
                'language_id' => 3,
                'email_verified_at' => '2018-03-28 18:30:00'
            ],
            [
                'email' => 'user2@gmail.com',
                'password' => bcrypt('user2'),
                'current_team_id' => 2,
                'first_name' => 'Ashish',
                'last_name' => 'Choudhary',
                'dob' => '1994/08/30',
                'country_id' => 103,
                'signin_method' => 'basic',
                'verify_token' => base64_encode(Str::random(40)),
                'created_at' => '2018-08-08 06:36:43',
                'updated_at' => '2019-01-14 05:40:44',
                'language_id' => 2,
                'email_verified_at' => '2018-03-28 18:30:00'
            ],
            [

                'email' => 'admin@gmail.com',
                'current_team_id' => 1,
                'password' => bcrypt('admin'),
                'first_name' => 'Johnny',
                'last_name' => 'Vaibhav',
                'dob' => '1994/08/30',
                'country_id' => 103,
                'signin_method' => 'basic',
                'verify_token' => base64_encode(Str::random(40)),
                'created_at' => '2018-10-04 10:13:35',
                'updated_at' => '2018-12-21 09:13:37',
                'language_id' => 1,
                'email_verified_at' => '2018-03-28 18:30:00'
            ],
        ];

        foreach ($users as $key => $user) {
            User::create($user);
        }
    }
}
