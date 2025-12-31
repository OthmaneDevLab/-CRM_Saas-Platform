<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\CustomerController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'service' => 'CRM SaaS API'
    ]);
});

/*
|--------------------------------------------------------------------------
| API V1
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->group(function () {

    /*
    | Authenticated user info
    */
    Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
});
    /*
    | Verified users only
    | Create Company (Onboarding)
    */
    Route::middleware(['auth:sanctum', 'verified'])->group(function () {
        Route::post('/companies', [CompanyController::class, 'store']);
    });

    /*
    | Fully onboarded users (Company required)
    */
    Route::middleware(['auth:sanctum', 'verified', 'company'])->group(function () {

        Route::get('/dashboard', function () {
            return response()->json([
                'message' => 'Welcome to your company dashboard'
            ]);
        });

        /*
        | Admin only
        */
        Route::middleware('role:admin')->group(function () {
            Route::get('/admin-test', function () {
                return response()->json([
                    'message' => 'Welcome Admin'
                ]);
            });
        });

    });

    Route::middleware(['auth:sanctum','permission:view_customer'])->get('/customers', [CustomerController::class,'index']);
    Route::middleware(['auth:sanctum','permission:create_customer'])->post('/customers', [CustomerController::class,'store']);
    Route::middleware(['auth:sanctum','permission:update_customer'])->put('/customers/{customer}', [CustomerController::class,'update']);
    Route::middleware(['auth:sanctum','permission:delete_customer'])->delete('/customers/{customer}', [CustomerController::class,'destroy']);


});
