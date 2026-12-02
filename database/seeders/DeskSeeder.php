<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ServeShift::query()->updateOrCreate(
            ['volunteer' => 'Person 1'],
            [
                'volunteer' => 'Person 1',
                'serves_on' => '2026-12-02',
                'ministry' => 'welcome',
                'confirmed' => true,
                'slot' => 'Service time 1',
                'backup' => 'Backup 1',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\ServeShift::query()->updateOrCreate(
            ['volunteer' => 'Person 2'],
            [
                'volunteer' => 'Person 2',
                'serves_on' => '2026-12-03',
                'ministry' => 'reading',
                'confirmed' => false,
                'slot' => 'Service time 2',
                'backup' => 'Backup 2',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\ServeShift::query()->updateOrCreate(
            ['volunteer' => 'Person 3'],
            [
                'volunteer' => 'Person 3',
                'serves_on' => '2026-12-04',
                'ministry' => 'music',
                'confirmed' => true,
                'slot' => 'Service time 3',
                'backup' => 'Backup 3',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Servebench Ministry',
                'reach' => 'desk1@church-volunteer-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Servebench Ministry',
                'reach' => 'desk2@church-volunteer-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Servebench Ministry',
                'reach' => 'desk3@church-volunteer-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
