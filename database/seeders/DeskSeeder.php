<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\PitakaBook::query()->updateOrCreate(
            ['book_title' => 'Title 1'],
            [
                'book_title' => 'Title 1',
                'tradition' => 'theravada',
                'translator' => 'Translator 1',
                'borrowed_on' => '2026-12-02',
                'borrower' => 'Borrower 1',
                'returned' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\PitakaBook::query()->updateOrCreate(
            ['book_title' => 'Title 2'],
            [
                'book_title' => 'Title 2',
                'tradition' => 'mahayana',
                'translator' => 'Translator 2',
                'borrowed_on' => '2026-12-03',
                'borrower' => 'Borrower 2',
                'returned' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\PitakaBook::query()->updateOrCreate(
            ['book_title' => 'Title 3'],
            [
                'book_title' => 'Title 3',
                'tradition' => 'vajrayana',
                'translator' => 'Translator 3',
                'borrowed_on' => '2026-12-04',
                'borrower' => 'Borrower 3',
                'returned' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Pitakalib Center',
                'reach' => 'desk1@buddhist-book-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Pitakalib Center',
                'reach' => 'desk2@buddhist-book-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Pitakalib Center',
                'reach' => 'desk3@buddhist-book-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
