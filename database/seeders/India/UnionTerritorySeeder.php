<?php

namespace Database\Seeders\India;

use Illuminate\Database\Seeder;

class UnionTerritorySeeder extends Seeder
{
    use SeedsStateGKSubjects;

    public function run(): void
    {
        /** @var array<int, array<string, mixed>> $uts */
        $uts = require database_path('seeders/Data/India/union_territories.php');

        $stats = $this->seedSubjectsUnderStateGk($uts);

        $this->command?->info(sprintf(
            'UnionTerritorySeeder: %d created, %d filled missing fields, %d preserved unchanged.',
            $stats['created'],
            $stats['filled'],
            $stats['skipped'],
        ));
    }
}
