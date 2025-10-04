<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;
use App\Models\User;


class BottleController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        // Mark this user as active
        $user = auth()->user();
        $user->is_logged_in = true;
        $user->save();

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    public function checkLogin()
    {
        $user = User::where('is_logged_in', true)->first();

        if ($user) {
            // Just get latest transaction (since no "status" column exists)
            $transaction = $user->transactions()->latest()->first();

            $currentBottles = $transaction ? $transaction->total_bottles : 0;
            $totalPoints = $user->total_points;

            return response()->json([
                'logged_in' => true,
                'total_points' => $totalPoints,
                'current_transaction_bottles' => $currentBottles,
                'user_id' => $user->id,
                'user_name' => trim("{$user->fname} {$user->mname} {$user->lname}"),
            ]);
        }

        return response()->json([
            'logged_in' => false,
            'total_points' => 0,
            'user_id' => null, // ✅ Prevent null property error
            'current_transaction_bottles' => 0,
            'user_name' => null
        ]);
    }



    public function bottleInserted(Request $request)
    {
        $user = User::where('is_logged_in', true)->first();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No active user']);
        }

        $pointsPerBottle = Cache::get('points_per_bottle', 10);

        // Use cache for live bottle count
        $key = "session_bottles_user_{$user->id}";
        $current = Cache::get($key, 0) + 1;
        Cache::put($key, $current, now()->addMinutes(10));

        return response()->json([
            'success' => true,
            'current_bottles' => $current,
            'points' => $current * $pointsPerBottle,
            'points_per_bottle' => $pointsPerBottle,
        ]);
    }

    public function getSessionStatus()
    {
        $user = User::where('is_logged_in', true)->first();
        if (!$user) {
            return response()->json([
                'logged_in' => false,
                'current_bottles' => 0,
                'points' => 0,
            ]);
        }

        $pointsPerBottle = Cache::get('points_per_bottle', 10);

        // ✅ Get current bottles from cache, default to 0 if cache was cleared
        $key = "session_bottles_user_{$user->id}";
        $current = Cache::get($key, 0);

        return response()->json([
            'logged_in' => true,
            'user_name' => trim("{$user->fname} {$user->mname} {$user->lname}"),
            'current_bottles' => $current,
            'points' => $current * $pointsPerBottle,
        ]);
    }


    // Add bottle manually (same as bottleInserted)


    public function destroy(Request $request): RedirectResponse
    {
        $user = auth()->user();
        if ($user) {
            $user->is_logged_in = false;
            $user->save();
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function addBottle(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No active user',
            ]);
        }

        // Get current points per bottle (from cache or DB)
        $pointsPerBottle = Cache::get('points_per_bottle', 10);

        // Create a transaction item automatically
        $transaction = $user->transactions()->create([
            'total_bottles' => 1,
            'total_points' => $pointsPerBottle,
        ]);

        $transaction->items()->create([
            'quantity' => 1,
            'points_per_bottle' => $pointsPerBottle,
        ]);

        // Update user's total points
        $user->increment('total_points', $pointsPerBottle);

        return response()->json([
            'success' => true,
            'total_points' => $user->total_points,
            'points_per_bottle' => $pointsPerBottle,
        ]);
    }
}
