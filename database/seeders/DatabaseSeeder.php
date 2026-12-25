<?php

namespace Database\Seeders;

use Database\Seeders\India\StateGKSubjectSeeder;
use Database\Seeders\Reasoning\ReasoningChapterSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            SubjectSeeder::class,
            StateGKSubjectSeeder::class,
            ReasoningChapterSeeder::class,
            PageSeeder::class,
            SiteSettingSeeder::class,
        ]);
    }
}
