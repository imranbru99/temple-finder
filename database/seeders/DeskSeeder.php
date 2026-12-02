<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\TempleCard::query()->updateOrCreate(
            ['temple_name' => 'Temple 1'],
            [
                'temple_name' => 'Temple 1',
                'deity' => 'Deity 1',
                'city_name' => 'City 1',
                'hours_text' => 'Darshan hours 1',
                'checked_on' => '2026-12-02',
                'visited' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\TempleCard::query()->updateOrCreate(
            ['temple_name' => 'Temple 2'],
            [
                'temple_name' => 'Temple 2',
                'deity' => 'Deity 2',
                'city_name' => 'City 2',
                'hours_text' => 'Darshan hours 2',
                'checked_on' => '2026-12-03',
                'visited' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\TempleCard::query()->updateOrCreate(
            ['temple_name' => 'Temple 3'],
            [
                'temple_name' => 'Temple 3',
                'deity' => 'Deity 3',
                'city_name' => 'City 3',
                'hours_text' => 'Darshan hours 3',
                'checked_on' => '2026-12-04',
                'visited' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Mandirnear Temple',
                'reach' => 'desk1@temple-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Mandirnear Temple',
                'reach' => 'desk2@temple-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Mandirnear Temple',
                'reach' => 'desk3@temple-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
