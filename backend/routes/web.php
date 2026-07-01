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

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::get('/delete{id}', 'HomeController@delete');

Route::get('/adduser', 'HomeController@adduser');
Route::post('/save', 'HomeController@save');

Route::post('/sahaar', 'HomeController@sahaar');




Route::get('/edit{id}', 'HomeController@edit');
Route::post('/saveedit{id}', 'HomeController@saveedit');

Route::get('/yangiliklar', 'HomeController@yangiliklar');
Route::get('/addnews', 'HomeController@addnews');
Route::post('/savenews', 'HomeController@savenews');

Route::get('/table', 'HomeController@table');

Route::get('/sahaar', [HomeController::class, 'sahaar']);