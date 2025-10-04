<?php

use App\Http\Controllers\Api\BottleController;
use App\Http\Controllers\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/
Route::post('/transactions/bottle-detected', [TransactionController::class, 'bottleDetected']);
Route::get('/session-status', [BottleController::class, 'getSessionStatus']);
// Bottle recycling API routes
Route::get('/check-login', function() {
    // For simplicity, check the first user marked as logged in
    $user = User::where('is_logged_in', true)->first();

    if ($user) {
        return response()->json([
            'logged_in' => true,
            'total_points' => $user->total_points,
            'current_transaction_bottles' => $user->current_transaction_bottles ?? 0,
        ]);
    }

    return response()->json([
        'logged_in' => false,
        'total_points' => 0,
        'current_transaction_bottles' => 0,
    ]);
});
// Bottle recycling API routes
Route::get('/check-login', [BottleController::class, 'checkLogin']);
Route::post('/bottle-inserted', [BottleController::class, 'bottleInserted']);
Route::get('/session-status', [BottleController::class, 'getSessionStatus']);
Route::post('/add-bottle', [BottleController::class, 'addBottle']);

// New route to get current points
Route::get('/current-points', function() {
    $user = Auth::user(); // uses web session
    if ($user) {
        return response()->json([
            'logged_in' => true,
            'total_points' => $user->total_points,
        ]);
    }
    return response()->json(['logged_in' => false]);
});