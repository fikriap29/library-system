<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\UserApiController;
use App\Http\Controllers\API\CategoryApiController;
use App\Http\Controllers\API\BookApiController;
use App\Http\Controllers\API\BookCategoryApiController;
use App\Http\Controllers\API\LoanApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return response()->json($request->user());
});

Route::prefix('users')->group(function () {
    Route::get('/', [UserApiController::class, 'index'])->name('index');
    Route::post('/', [UserApiController::class, 'store'])->name('store');
    Route::put('/{id}', [UserApiController::class, 'update'])->name('update');
    Route::delete('/{id}', [UserApiController::class, 'destroy'])->name('destroy');
});

Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryApiController::class, 'index'])->name('index');
    Route::post('/', [CategoryApiController::class, 'store'])->name('store');
    Route::put('/{id}', [CategoryApiController::class, 'update'])->name('update');
    Route::delete('/{id}', [CategoryApiController::class, 'destroy'])->name('destroy');
});

Route::prefix('books')->group(function () {
    Route::get('/', [BookApiController::class, 'index'])->name('index');
    Route::post('/', [BookApiController::class, 'store'])->name('store');
    Route::put('/{id}', [BookApiController::class, 'update'])->name('update');
    Route::delete('/{id}', [BookApiController::class, 'destroy'])->name('destroy');
});

Route::prefix('book-categories')->group(function () {
    Route::get('/', [BookCategoryApiController::class, 'index'])->name('index');
    Route::post('/', [BookCategoryApiController::class, 'store'])->name('store');
    Route::put('/{id}', [BookCategoryApiController::class, 'update'])->name('update');
    Route::delete('/{id}', [BookCategoryApiController::class, 'destroy'])->name('destroy');
});

Route::prefix('loans')->group(function () {
    Route::get('/', [LoanApiController::class, 'index'])->name('index');
    Route::post('/', [LoanApiController::class, 'store'])->name('store');
    Route::put('/return/{id}', [LoanApiController::class, 'updateReturnedAt'])->name('updateReturnedAt');
    Route::put('/{id}', [LoanApiController::class, 'update'])->name('update');
    Route::delete('/{id}', [LoanApiController::class, 'destroy'])->name('destroy');
});