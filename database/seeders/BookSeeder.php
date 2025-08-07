<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

final class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'isbn' => '9780743273565',
                'price' => 15.99,
                'stock_quantity' => 25,
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'isbn' => '9780061120084',
                'price' => 14.99,
                'stock_quantity' => 30,
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'isbn' => '9780451524935',
                'price' => 13.99,
                'stock_quantity' => 20,
            ],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'isbn' => '9780141439518',
                'price' => 12.99,
                'stock_quantity' => 15,
            ],
            [
                'title' => 'The Catcher in the Rye',
                'author' => 'J.D. Salinger',
                'isbn' => '9780316769174',
                'price' => 16.99,
                'stock_quantity' => 18,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        // Create additional random books
        Book::factory(20)->create();
    }
}
