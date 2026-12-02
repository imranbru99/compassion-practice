<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\KarunaSit::query()->updateOrCreate(
            ['practice_name' => 'Practice 1'],
            [
                'practice_name' => 'Practice 1',
                'sat_on' => '2026-12-02',
                'held_who' => 'Held in mind 1',
                'minutes' => 3,
                'metta' => true,
                'place_name' => 'Place 1',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\KarunaSit::query()->updateOrCreate(
            ['practice_name' => 'Practice 2'],
            [
                'practice_name' => 'Practice 2',
                'sat_on' => '2026-12-03',
                'held_who' => 'Held in mind 2',
                'minutes' => 7,
                'metta' => false,
                'place_name' => 'Place 2',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\KarunaSit::query()->updateOrCreate(
            ['practice_name' => 'Practice 3'],
            [
                'practice_name' => 'Practice 3',
                'sat_on' => '2026-12-04',
                'held_who' => 'Held in mind 3',
                'minutes' => 11,
                'metta' => true,
                'place_name' => 'Place 3',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Tenderhour Center',
                'reach' => 'desk1@compassion-practice.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Tenderhour Center',
                'reach' => 'desk2@compassion-practice.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Tenderhour Center',
                'reach' => 'desk3@compassion-practice.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
