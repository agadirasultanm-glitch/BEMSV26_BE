<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// 1. Route Health Check (Buat ngilangin peringatan kuning di Next.js)
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'server_time' => now()->toDateTimeString()
    ]);
});

// 2. Route Login
Route::post('/login', function (Request $request) {
    try {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            // Hapus token lama biar nggak numpuk (optional tapi bagus)
            $user->tokens()->delete(); 
            
            $token = $user->createToken('auth_token')->plainTextToken;
            
            return response()->json([
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user
            ], 200);
        }

        return response()->json(['message' => 'Email atau password salah su!'], 401);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Ada masalah di server su!',
            'error_detail' => $e->getMessage()
        ], 500);
    }
});

// 3. Route Articles (Public/Daftar Artikel)
Route::get('/articles', function () {
    $filePath = storage_path('app/articles.json');
    $articles = file_exists($filePath) ? json_decode(file_get_contents($filePath), true) : [];
    return response()->json([
        'success' => true, 
        'articles' => $articles
    ]);
});

// 4. Route Private (Harus Login / Pake Token)
Route::middleware('auth:sanctum')->group(function () {
    
    // Route Dashboard Stats (Sekarang URL-nya: /api/dashboard-stats)
    Route::get('/dashboard-stats', function () {
        // Ambil data artikel buat itung jumlah real
        $filePath = storage_path('app/articles.json');
        $articles = file_exists($filePath) ? json_decode(file_get_contents($filePath), true) : [];
        
        return response()->json([
            'success' => true,
            'message' => 'Stats jalan su!',
            'totalArticles' => count($articles),
            'last_updated' => now()->diffForHumans()
        ]);
    });

    // Route Get Profile User yang lagi login
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});