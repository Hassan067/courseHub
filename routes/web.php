<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/faq', 'faq')->name('faq');

Route::get('/courses/category/{name}', [CourseController::class, 'category'])
    ->whereIn('name', ['web', 'mobile', 'design'])
    ->name('courses.category');

Route::resource('courses', CourseController::class)->only(['index', 'show']);

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
})->name('fallback');
