<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController; // Controller namespace add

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
    return view('home');
});

Route::get('/order', function () {
    return view('order');
});
Route::get('/set-menu', function () {
    return view('set-menu');
});
Route::get('/pizza', function () {
    return view('pizza');
});
Route::get('/burger', function () {
    return view('burger');
});
Route::get('/drinks', function () {
    return view('drinks');
});

Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login']);
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->middleware('admin.auth');

Route::middleware('admin.auth')->group(function () {
    Route::get('/admin/items/create', [AdminController::class, 'createItem']);
    Route::get('/admin/items', [AdminController::class, 'listItems']);
    Route::get('/admin/manage', [AdminController::class, 'manageAdmins']);
});
