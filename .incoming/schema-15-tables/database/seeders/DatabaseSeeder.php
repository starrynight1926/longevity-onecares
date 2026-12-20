<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            GeneCatalogSeeder::class,
            CancerCatalogSeeder::class,
            LabCatalogSeeder::class,
            SectionCatalogSeeder::class,
            SampleReportSeeder::class,
        ]);
    }
}
