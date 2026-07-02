<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\GalleryImageController;
use App\Http\Controllers\ActivitiesController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\TitleController;
use App\Http\Controllers\StaffController;

Route::get('/', function () {
    return view('welcome');
});

// ✅ Route สำหรับ Tag
Route::get('/tag', [TagController::class, 'index']);

// ✅ Route สำหรับ GalleryImage
Route::get('/gallery_image', [GalleryImageController::class, 'index']);

Route::get('/activities', [ActivitiesController::class,'index']);

Route::get('/organizations', [OrganizationController::class,'index']);

Route::get('/communities', [CommunityController::class,'index']);

Route::get('/titles', [TitleController::class,'index']);

Route::get('/staff', [StaffController::class,'index']);
