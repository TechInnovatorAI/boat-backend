<?php

namespace Database\Seeders;

use App\Models\CatalogItem;
use App\Models\CatalogLang;
use App\Models\RequirementSource;
use App\Models\YachtSystemItem;
use Database\Seeders\LanguageTableSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\AppConfigurationTableSeeder;
use Database\Seeders\CatalogCompanySeeder;
use Database\Seeders\ConsentTextTableSeeder;
use Database\Seeders\CountryTableSeeder;
use Database\Seeders\CatalogUomSeeder;
use Database\Seeders\MasterProductTableSeeder;
use Database\Seeders\UserTableSeeder;
use Database\Seeders\ResultTableSeeder;
use Database\Seeders\ResultImageTableSeeder;
use Database\Seeders\ImageTableSeeder;
use Database\Seeders\ResultMasterAssayTableSeeder1;
use Database\Seeders\ResultMasterAssayTableSeeder2;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([

            AppConfigurationTableSeeder::class,
            // Master data
            CatalogEmailSeeder::class,
            CatalogCompanySeeder::class,
            CatalogDocumentSeeder::class,
            CountryTableSeeder::class,
            ConsentTextTableSeeder::class,
            LanguageTableSeeder::class,
            LanguageTextTableSeeder::class,
            CatalogLangSeeder::class,
            CatalogUomSeeder::class,
            // Requirements
            RequirementCategoriesSeeder::class,
            RequirementSourceSeeder::class, // has foreign key dependency on Language
            RequirementTextNodeSeeder::class,
            RequirementTextSeeder::class, // has foreign key dependency on Language & Clause
            // Specifications
            SpecificationCategoriesSeeder::class,
            SpecificationSourceSeeder::class,
            SpecificationDomainSeeder::class,
            SpecificationNodeSeeder::class,
            //RequirementTextNodeSeeder::class,
            //RequirementTextSeeder::class, // has foreign key dependency on Language & Clause
            //Status table
            StatusTableSeeder::class, // must be loaded before User Requirements as have foreign key dependency
            // --- SPATIE PERMISSIONS ---
            // + load core spatie tables
            TeamsTableSeeder::class,
            RolesTableSeeder::class,
            PermissionsTableSeeder::class,
            // + load pivot tables for teams/roles/permissions
            RoleHasPermissionsTableSeeder::class,
            // seed Users AFTER foreign kex dependecnceis (team) AND before model_has_tables
            UserTableSeeder::class,
            UserContactSeeder::class,
            // + load pivot tables for models (users)
            ModelHasRolesTableSeeder::class,
            ModelHasTeamsSeeder::class,
            ModelHasPermissions::class,

            // Catalog Master Data
            CatalogTypeTableSeeder::class,
            CatalogMakeSeeder::class,
            CatalogModelSeeder::class,
            CatalogSystemTableSeeder::class,
            CatalogItemSeeder::class,

            // --- PRODUCT TEMPLATES ---
            MasterProductTableSeeder::class,

            // --- Yachts ---
            YachtsSeeder::class,
            YachtSystemsSeeder::class,
            YachtSystemItemSeeder::class,

            // --- Crews ---
            YachtUserSeeder::class,
            YachtCrewsSeeder::class,
            YachtTripsSeeder::class,

            // --- User Specification Data ---
            UserSystemNodeSeeder::class,
        ]);

//		$this->call(ResultTableSeeder::class);
//		$this->call(ResultImageTableSeeder::class);
//		$this->call(ImageTableSeeder::class);
//		$this->call(ResultMasterAssayTableSeeder1::class);
//		$this->call(ResultMasterAssayTableSeeder2::class);

    }
}
