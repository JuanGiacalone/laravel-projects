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

/* Route::pattern('id', '[0-9]+'); This validates that every route that uses the 'id' parameter will only accept numbers. */

Route::get('/home', function () {
  return view('pages.home', ['name' => 'John']);
});

Route::get('/contact', function () {
  return view('pages.contact');
});

Route::fallback(function () {
  return response()->view('errors.404', [], 404);
});

Route::get('/', function () {
  return view('welcome');
});

Route::get('/hello', function () {
  return view('welcome');
});
Route::controller(App\Http\Controllers\BookController::class)->group(function () {
  Route::post('/books', 'store')->middleware('checkYear');
  Route::put('/books/{book}', 'update')->middleware('checkYear');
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

Route::resource('room', App\Http\Controllers\RoomController::class, ['only' => ['index', 'show']]);

// - here is how to exclude routes

// Route::resource('room', App\Http\Controllers\RoomController::class, ['except' => ['create', 'store', 'edit', 'update', 'destroy']]);

//simple redirect

Route::redirect('/redirect', '/hello', 305);

Route::redirect('/class', '/myClass');

// redirect with 301 permament redirect
Route::permanentRedirect('/home', '/');

// redirects to view
Route::view('/myClass', 'class', ['name' => 'John']);

/*
    Sometimes you might need to capture segments of the URI with the route, like a user ID or token. We can do this by defining a route parameter, which is always encased within curly braces ({}) and should only consist of alphabetic characters.

If our routes have dependencies inside their callbacks, the Laravel service container will automatically inject them:

Route::post('/dashboard/{id}, function (Request $request, string $id) {
  return 'User:' . $id;
}
Route::get('/dashboard/{id}, DashboardController.php);

*/

/*
A route can take any numbers of parameters. They are injected in the route callbacks/controllers based on the order in which they’re listed:
 // api.php
Route::post('/gdpr/{userId}/{userName}/{userAge}', GetGdprDataController.php);
// GetGdprDataController.php
public function __invoke(int $userId, string $userName, int $userAge) {
  // Use the parameters…
}
*/

/*
In a situation where we want to do something on a route when only a parameter is present and nothing else, 
all without affecting the entire application, we can add an optional parameter. These optional parameters are denoted by the ? appended to them:


Route::get('/user/{age?}', function (int $age = null) {
  if (!$age) Log::info("User doesn't have age set");
  else Log::info("User's age is " . $age);
}
Route::get('/user/{name?}', function (int $name = "John Doe") {
  Log::info("User's name is " . $name);
}
*/

/*
Use of REGEX

Route::get('/user/{age}/{name}', function (int $age, string $name) {
  //
}->where(['age' => '[0-9]+', 'name' => '[a-z][A-z]+');
*/

/* 
A subdomain name is a piece of additional information added to the beginning of a website’s domain name. 
This allows websites to separate and organize their content for specific functions, such as online stores, blogs, presentations, 
and so on from the rest of the website.
Our routes can be used to handle subdomain routing. We can catch the domain and a portion 
of the subdomain for usage in our controller and route. With the help of the domain method on the Route facade, 
we can group our routes under a single domain:

Route::domain('{store}.enterprise.com')->group(function() {
  Route::get('order/{id}', function (Account $account, string $id) {
    // Your Code
  }
});*/

/* 
prefixes

Now the URIs for these routes will be admin/get, admin/put, admin/post, and the names admin.get, admin.put, and admin.post.

Route::name('admin.")->group(function() {
  Route::prefix("admin")->group(function() {
    Route::get('/get')->name('get');
    Route::put('/put')->name(put');
    Route::post('/post')->name('post');
  });
});*/