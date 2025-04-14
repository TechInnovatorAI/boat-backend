<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductCategory;
use Spatie\Permission\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //  Permission::truncate();

        $permissions = [
            [
                'id' => '1',
                'name' => 'Create user',
                'guard_name' => 'web',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '2',
                'name' => 'View user',
                'guard_name' => 'web',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '3',
                'name' => 'Edit user',
                'guard_name' => 'web',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '4',
                'name' => 'Delete user',
                'guard_name' => 'web',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '5',
                'name' => 'Assign permissions to role',
                'guard_name' => 'web',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '6',
                'name' => 'Manage requirements',
                'guard_name' => 'web',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '7',
                'name' => 'Delete user again',
                'guard_name' => 'web',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '8',
                'name' => 'Owner Permissions',
                'guard_name' => 'web',
            ],
        ];

        foreach ($permissions as $key => $permission) {
            Permission::create($permission);

        }
    }
}
