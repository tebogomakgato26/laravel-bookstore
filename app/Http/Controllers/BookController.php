<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
{
    $books = ["Book 1", "Book 2", "Book 3"];
    return view('books', compact('books'));
}

public function show($id, $category = null)
{
    $book = "Book " . $id;
    return view('book-details', compact('book', 'category'));
}
}
