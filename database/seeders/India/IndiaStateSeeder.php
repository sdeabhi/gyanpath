<?php

namespace Database\Seeders\India;

use Illuminate\Database\Seeder;

class IndiaStateSeeder extends Seeder
{
    use SeedsStateGKSubjects;

    public function run(): void
    {
        /** @var array<int, array<string, mixed>> $states */
        $states = require database_path('seeders/Data/India/states.php');

        $stats = $this->seedSubjectsUnderStateGk($states);

        $this->command?->info(sprintf(
            'IndiaStateSeeder: %d created, %d filled missing fields, %d preserved unchanged.',
            $stats['created'],
            $stats['filled'],
            $stats['skipped'],
        ));
    }
}
