<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BookCategory;
use Illuminate\Support\Facades\Validator;

class BookCategoryApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = BookCategory::with(['book', 'category'])->get();
        return response()->json(['data_book_categories' => $data], 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'category_id' => 'required|exists:categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors(),
            ], 422);
        }

        $exists = BookCategory::where('book_id', $request->book_id)->exists();

        if ($exists) {
            return response()->json([
                'status'  => 'error',
                'message' => [
                    'duplicate' => ['This book is already assigned to this category.']
                ]
            ], 409); 
        }

        $bookCategory = BookCategory::create([
            'book_id' => $request->book_id,
            'category_id' => $request->category_id,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Book Category created successfully',
            'data_book_category' => $bookCategory,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'category_id' => 'required|exists:categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors(),
            ], 422);
        }

        $bookCategory = BookCategory::find($id);
        if (!$bookCategory) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Book Category not found',
            ], 404);
        }

        // Cek apakah book_id sudah ada di record lain (bukan ini)
        $exists = BookCategory::where('book_id', $request->book_id)
                    ->where('id', '!=', $id)
                    ->exists();

        if ($exists) {
            return response()->json([
                'status'  => 'error',
                'message' => [
                    'duplicate' => ['This book is already assigned to a category.']
                ]
            ], 409);
        }

        // Kalau lolos cek, update data
        $bookCategory->update([
            'book_id' => $request->book_id,
            'category_id' => $request->category_id,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Book Category updated successfully',
            'data_book_category' => $bookCategory,
        ]);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $bookCategory = BookCategory::find($id);
        if (!$bookCategory) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Book Category not found',
            ], 404);
        }

        $bookCategory->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Book Category deleted successfully',
        ]);
    }
}
