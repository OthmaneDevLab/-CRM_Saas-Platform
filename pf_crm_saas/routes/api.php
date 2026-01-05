<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\LeadNoteController;
use App\Http\Controllers\PublicLeadController;
use App\Http\Controllers\LeadConvertController;
use App\Http\Controllers\Api\CustomerTagController;
use App\Http\Controllers\CustomerNoteController;
use App\Http\Controllers\Api\CustomerTimelineController;
use App\Http\Controllers\Api\CustomerAttachmentController;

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

    // Route::middleware(['auth:sanctum','permission:view_customer'])->get('/customers', [CustomerController::class,'index']);
    // Route::middleware(['auth:sanctum','permission:create_customer'])->post('/customers', [CustomerController::class,'store']);
    // Route::middleware(['auth:sanctum','permission:update_customer'])->put('/customers/{customer}', [CustomerController::class,'update']);
    // Route::middleware(['auth:sanctum','permission:delete_customer'])->delete('/customers/{customer}', [CustomerController::class,'destroy']);
    // Route::middleware(['auth:sanctum'])->group(function () {
    // Route::middleware(['auth:sanctum','permission:note_customer'])->post('/customers/{customer}/notes', [CustomerNoteController::class,'store']);
    // Route::middleware(['auth:sanctum','permission:note_customer'])->post('/customers/{customer}/tags', [TagController::class,'attach']);
    // Route::middleware(['auth:sanctum','permission:note_customer'])->post('/customers/{customer}/attachments', [CustomerAttachmentController::class,'upload']);


    /* Customers CRUD*/
     Route::middleware('auth:sanctum')->group(function () {

    Route::get('/customers', [CustomerController::class, 'index'])
        ->middleware('permission:view_customer');

    Route::post('/customers', [CustomerController::class, 'store'])
        ->middleware('permission:create_customer');

    Route::get('/customers/{customer}', [CustomerController::class, 'show'])
        ->middleware('permission:view_customer');

    Route::put('/customers/{customer}', [CustomerController::class, 'update'])
        ->middleware('permission:update_customer');

    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
        ->middleware('permission:delete_customer');


    /* Customer Notes (Day 11) */

    Route::get('/customers/{customer}/notes', [CustomerNoteController::class, 'index'])
        ->middleware('permission:view_customer');

    Route::post('/customers/{customer}/notes', [CustomerNoteController::class, 'store'])
        ->middleware('permission:note_customer');

    Route::delete('/customers/{customer}/notes/{note}', [CustomerNoteController::class, 'destroy'])
        ->middleware('permission:note_customer');


    /*Customer Tags*/

    Route::post('/customers/{customer}/tags', [CustomerTagController::class, 'attach'])
        ->middleware('permission:add_customer_tag');

    Route::delete('/customers/{customer}/tags/{tag}', [CustomerTagController::class, 'detach'])
        ->middleware('permission:add_customer_tag');


    /* Customer Attachments */

    Route::post('/customers/{customer}/attachments', [CustomerAttachmentController::class, 'store'])
        ->middleware('permission:upload_customer_attachment');

    Route::delete('/customers/{customer}/attachments/{attachment}', [CustomerAttachmentController::class, 'destroy'])
        ->middleware('permission:upload_customer_attachment');


    /* Customer Timeline (Read Only) */

    Route::get('/customers/{customer}/timeline', [CustomerTimelineController::class, 'index'])
        ->middleware('permission:view_customer');



        /*Leads */

    Route::post('/public/leads', [PublicLeadController::class, 'store']);



        Route::apiResource('leads', LeadController::class);

        Route::post('leads/{lead}/notes', [LeadNoteController::class,'store']);

        Route::post('leads/{lead}/convert', [LeadConvertController::class,'convert']);
});









});
