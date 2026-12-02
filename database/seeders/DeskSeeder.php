<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\NewsClip::query()->updateOrCreate(
            ['headline' => 'Headline 1'],
            [
                'headline' => 'Headline 1',
                'source_name' => 'Source 1',
                'region_name' => 'Region 1',
                'filed_on' => '2026-12-02',
                'scholar_note' => true,
                'topic' => 'relief',
                'clip' => 'Notes for what you will remember on record 1.'
            ]
        );
        \App\Models\NewsClip::query()->updateOrCreate(
            ['headline' => 'Headline 2'],
            [
                'headline' => 'Headline 2',
                'source_name' => 'Source 2',
                'region_name' => 'Region 2',
                'filed_on' => '2026-12-03',
                'scholar_note' => false,
                'topic' => 'worship',
                'clip' => 'Notes for what you will remember on record 2.'
            ]
        );
        \App\Models\NewsClip::query()->updateOrCreate(
            ['headline' => 'Headline 3'],
            [
                'headline' => 'Headline 3',
                'source_name' => 'Source 3',
                'region_name' => 'Region 3',
                'filed_on' => '2026-12-04',
                'scholar_note' => true,
                'topic' => 'community',
                'clip' => 'Notes for what you will remember on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Ummahbrief Masjid',
                'reach' => 'desk1@islamic-news-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Ummahbrief Masjid',
                'reach' => 'desk2@islamic-news-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Ummahbrief Masjid',
                'reach' => 'desk3@islamic-news-reader.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
