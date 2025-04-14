<?php

namespace Database\Seeders;

use App\Models\DocumentStructure;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentStructureTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $documentStructures = [
            [
                'id' => '1',
                'level' => '1',
                'name' => 'Title',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '2',
                'level' => '2',
                'name' => 'Section',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '3',
                'level' => '3',
                'name' => 'Article',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ],
            [
                'id' => '4',
                'level' => '4',
                'name' => 'Clause',
                'created_at' => '2018-03-28 18:30:00',
                'updated_at' => '2020-04-08 09:12:42',
            ]
        ];

        foreach ($documentStructures as $key => $documentStructure) {
            DocumentStructure::create($documentStructure);

        }
    }
}
