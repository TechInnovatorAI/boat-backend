<?php

namespace Database\Seeders;

use App\Models\CatalogStatus;
use App\Models\UserContact;
use Illuminate\Database\Seeder;

class UserContactSeeder extends Seeder
{

    public function run(): void
    {
        $contacts = [
            [
                'user_id' => 1,
                'contactable_id' => 1,
                'contactable_type' => 'App\\Models\\CatalogCompany',
                'label' => 'Preferred Supplier',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'contactable_id' => 1,
                'contactable_type' => 'App\\Models\\User',
                'label' => 'Crew',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($contacts as $contact) {
            UserContact::create($contact);
        }
    }
}
