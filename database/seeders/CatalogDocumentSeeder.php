<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CatalogDocument;

class CatalogDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $documents = [
            [
                'title' => 'Company Brochure',
                'original_name' => 'brochure.pdf',
                'mime_type' => 'application/pdf',
                's3_path' => 'documents/brochure.pdf',
                'description' => 'PDF brochure with company details',
                'documentable_id' => 1,
                'documentable_type' => 'App\\Models\\CatalogCompany',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Insurance Certificate',
                'original_name' => 'insurance_2025.jpg',
                'mime_type' => 'image/jpeg',
                's3_path' => 'uploads/insurance_2025.jpg',
                'description' => 'Scanned copy of insurance certificate',
                'documentable_id' => 1,
                'documentable_type' => 'App\\Models\\User',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Yacht Manual',
                'original_name' => 'manual.pdf',
                'mime_type' => 'application/pdf',
                's3_path' => 'manuals/yacht/manual.pdf',
                'description' => 'Owner’s manual for model XYZ',
                'documentable_id' => 3,
                'documentable_type' => 'App\\Models\\Yacht',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        CatalogDocument::insert($documents);
    }
}
