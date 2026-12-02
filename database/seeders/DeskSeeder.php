<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SeferBook::query()->updateOrCreate(
            ['book_title' => 'Title 1'],
            [
                'book_title' => 'Title 1',
                'author_name' => 'Author 1',
                'subject_name' => 'tanakh',
                'borrowed_on' => '2026-12-02',
                'borrower' => 'Borrower 1',
                'returned' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\SeferBook::query()->updateOrCreate(
            ['book_title' => 'Title 2'],
            [
                'book_title' => 'Title 2',
                'author_name' => 'Author 2',
                'subject_name' => 'talmud',
                'borrowed_on' => '2026-12-03',
                'borrower' => 'Borrower 2',
                'returned' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\SeferBook::query()->updateOrCreate(
            ['book_title' => 'Title 3'],
            [
                'book_title' => 'Title 3',
                'author_name' => 'Author 3',
                'subject_name' => 'halakha',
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
                'role' => 'member',
                'place_name' => 'Sefarimshelf Shul',
                'reach' => 'desk1@jewish-book-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Sefarimshelf Shul',
                'reach' => 'desk2@jewish-book-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Sefarimshelf Shul',
                'reach' => 'desk3@jewish-book-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
