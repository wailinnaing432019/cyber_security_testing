 
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/login-insecure', [AuthController::class, 'insecureLogin']);

Route::get('/test', function () {
    return response()->json(['message' => 'API is working']);
});
Route::middleware('auth:sanctum')->get('/profile', function () {
    return auth()->user();
});