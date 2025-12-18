<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return view('welcome');
});

Route::get('/user/{id}', [App\Http\Controllers\UserController::class, 'getUser']);

Route::get('/course', [App\Http\Controllers\CourseController::class, 'getCourse']);

Route::get('/course/{id}', [App\Http\Controllers\CourseController::class, 'getCourseById']);

Route::middleware(['auth'])->group(function () {
    Route::prefix('table')->group(function () {
        Route::get('/{number?}', [App\Http\Controllers\TableController::class, 'create'])->where('number', '[0-9]+')->name('table');
        Route::get('/info/{number?}', [App\Http\Controllers\TableController::class, 'info'])->where('number', '[0-9]+')->name('table.info');
    });
});

/*    Route::get('/table/{number?}', function ($number = 2) {
        // Pass the 'number' to the view
        return view('table', ['number' => $number]);
    })->where('number', '[0-9]+');

    */

Route::resource('teacher', App\Http\Controllers\TeacherController::class);
