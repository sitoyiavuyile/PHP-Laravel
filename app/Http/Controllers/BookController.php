<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Sample books data (replaces a database for this exercise).
     */
    private array $books = [
        1 => [
            'id'       => 1,
            'title'    => 'The Great Gatsby',
            'author'   => 'F. Scott Fitzgerald',
            'category' => 'Fiction',
            'price'    => 149.99,
            'description' => 'A story of the fabulously wealthy Jay Gatsby and his love for Daisy Buchanan.',
        ],
        2 => [
            'id'       => 2,
            'title'    => 'To Kill a Mockingbird',
            'author'   => 'Harper Lee',
            'category' => 'Fiction',
            'price'    => 179.99,
            'description' => 'The story of racial injustice and the loss of innocence in the American South.',
        ],
        3 => [
            'id'       => 3,
            'title'    => 'A Brief History of Time',
            'author'   => 'Stephen Hawking',
            'category' => 'Science',
            'price'    => 169.99,
            'description' => 'An exploration of cosmology, black holes, and the nature of time.',
        ],
        4 => [
            'id'       => 4,
            'title'    => 'Clean Code',
            'author'   => 'Robert C. Martin',
            'category' => 'Technology',
            'price'    => 299.99,
            'description' => 'A handbook of agile software craftsmanship.',
        ],
    ];

    /**
     * Task 4: index() — Display a list of all books.
     */
    public function index()
    {
        $books = $this->books;

        return view('books', compact('books'));
    }

    /**
     * Task 4: show($id) — Display details for a specific book.
     * Task 2: Accepts optional $category parameter.
     */
    public function show($id, $category = null)
    {
        $book = $this->books[$id] ?? null;

        if (!$book) {
            abort(404, 'Book not found.');
        }

        return view('book-details', compact('book', 'category'));
    }
}
