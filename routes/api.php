<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\TranslationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});




Route::prefix('translations')->group(function () {

    Route::get('/search', [TranslationController::class, 'search']); // Search
    Route::get('/export/json', [TranslationController::class, 'export']); // Export

    Route::get('/', [TranslationController::class, 'index']);     // List
    Route::post('/', [TranslationController::class, 'store']);    // Create
    Route::get('/{translation}', [TranslationController::class, 'show']); // Show
    Route::put('/{translation}', [TranslationController::class, 'update']); // Update
    Route::delete('/{translation}', [TranslationController::class, 'destroy']); // Delete

});
