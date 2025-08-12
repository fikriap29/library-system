<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookCategory;

class BookCategoryController extends Controller
{
    public function index()
    {
        $data = BookCategory::all();
        return view('book_categories.index', compact('data'));
    }
}
