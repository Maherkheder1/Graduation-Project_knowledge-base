<?php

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
Route::resource('/activities', 'KBActivitiesController');
Route::resource('/wikis', 'KBWikisController');
Route::post('/add_comment', 'KBActivitiesController@add_comment');
Route::post('/add_like', 'KBActivitiesController@add_like');
Route::delete('/remove_like', 'KBActivitiesController@remove_like');
Route::get('/view_wiki_category/{cat_id}', 'KBWikisController@view_wiki_category');
Route::get('/wikis/categories/create', 'KBWikisController@create_category');
Route::post('/wikis/categories/store', 'KBWikisController@store_category');
Route::get('/my_wikis', 'KBWikisController@my_wikis');
Route::get('/wiki_categories', 'KBWikisController@wiki_categories');
Route::delete('/wiki_categories/{id}', 'KBWikisController@delete_wiki_categories');
Route::get('/wiki_categories/{id}/edit', 'KBWikisController@edit_wiki_categories');
Route::put('/wiki_categories/{id}/update', 'KBWikisController@update_wiki_categories');

Route::delete('/wikis/delete_attached_file/{id}', 'KBWikisController@delete_attached_file');


