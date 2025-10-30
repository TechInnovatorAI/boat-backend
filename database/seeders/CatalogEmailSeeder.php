<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CatalogEmail;

class CatalogEmailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Disable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        CatalogEmail::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $emails = [
            [
                'id' => '1',
                'email' => 'wickham14@hotmail.co.uk',
                'label' => 'Company',
                'primary' => true,
                'emailable_type' => 'App\models\\CatalogCompany',
                'emailable_id' => 8,
            ],
            [
                'id' => '2',
                'email' => 'dummy@hotmail.co.uk',
                'label' => 'Company',
                'primary' => true,
                'emailable_type' => 'App\models\\CatalogCompany',
                'emailable_id' => 1,
            ],
        ];

        foreach ($emails as $key => $value) {
            CatalogEmail::create($value);
        }

        // Re-enable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
