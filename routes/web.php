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

Route::get('/', function () {
    return view('welcome');
});

//Auth::routes();

Route::prefix('admin')->middleware(['auth'])->group(function(){


    Route::get('/posts', [App\Http\Controllers\Admin\PostsController::class, 'index']);
    Route::get('/add-post', [App\Http\Controllers\Admin\PostsController::class, 'create']);
    Route::post('/save-post', [App\Http\Controllers\Admin\PostsController::class, 'store']);
    Route::get('/delete-post/{id}', [App\Http\Controllers\Admin\PostsController::class, 'destroy'])->name('delete-post');
    Route::get('/edit-post/{id}', [App\Http\Controllers\Admin\PostsController::class, 'edit']);
    Route::put('/update-post/{id}', [App\Http\Controllers\Admin\PostsController::class, 'update']);


    Route::get('/tags', [App\Http\Controllers\Admin\TagsController::class, 'index']);
    Route::get('/add-tag', [App\Http\Controllers\Admin\TagsController::class, 'create']);
    Route::post('/save-tag', [App\Http\Controllers\Admin\TagsController::class, 'store'])->name('save-tag');
    Route::get('/delete-tag/{id}', [App\Http\Controllers\Admin\TagsController::class, 'destroy'])->name('delete-tag');
    Route::get('/edit-tag/{id}', [App\Http\Controllers\Admin\TagsController::class, 'edit']);
    Route::put('/update-tag/{id}', [App\Http\Controllers\Admin\TagsController::class, 'update']);


    Route::get('/users', [App\Http\Controllers\Admin\UsersController::class, 'index']);
    Route::get('/add-user', [App\Http\Controllers\Admin\UsersController::class, 'create']);
    Route::post('/save-user', [App\Http\Controllers\Admin\UsersController::class, 'store']);
    Route::get('/delete-user/{id}', [App\Http\Controllers\Admin\UsersController::class, 'destroy']);


    Route::get('/categories', [App\Http\Controllers\Admin\CategoriesController::class, 'index']);
    Route::get('/add-category', [App\Http\Controllers\Admin\CategoriesController::class, 'create']);
    Route::post('/save-category', [App\Http\Controllers\Admin\CategoriesController::class, 'store'])->name('save-category');
    Route::get('/delete-category/{id}', [App\Http\Controllers\Admin\CategoriesController::class, 'destroy'])->name('delete-category');
    Route::get('/edit-category/{id}', [App\Http\Controllers\Admin\CategoriesController::class, 'edit']);
    Route::put('/update-category/{id}', [App\Http\Controllers\Admin\CategoriesController::class, 'update']);

    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index']);

    

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

});


