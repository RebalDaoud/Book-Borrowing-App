<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::factory()->withGenre('history')->create([
            'id' => '9780140449136',
            'title' => 'History of Ancient Civilizations',
            'author' => 'Tariq Haddad',
            'number_of_copies' => 5,
        ]);

        Book::factory()->withGenre('adventure')->create([
            'id' => '9780307474278',
            'title' => 'Journey to the Unknown',
            'author' => 'Nadia Al-Mansour',
            'number_of_copies' => 3,
        ]);

        Book::factory()->withGenre('comedy')->outOfStock()->create([
            'id' => '9780060935467',
            'title' => 'Lighthearted Tales',
            'author' => 'Rami Khoury',
        ]);

        Book::factory()->withGenre('encyclopedia')->create([
            'id' => '9781565924975',
            'title' => 'Modern Science Encyclopedia',
            'author' => 'Elena Vance',
            'number_of_copies' => 10,
        ]);

        Book::factory()->count(50)->create();
    }
}