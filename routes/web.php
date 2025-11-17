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
    return redirect()->route('login');
});

// Auth
Route::get('login','AuthController@login')->middleware('guest')->name('login');
Route::post('login', 'AuthController@postLogin')->middleware('guest')->name('post-login');
Route::get('edit-password','AuthController@editPassword')->middleware('auth')->name('edit-password');
Route::put('update-password','AuthController@updatePassword')->middleware('auth')->name('update-password');
Route::get('profile','AuthController@profile')->middleware('auth')->name('profile');
Route::get('edit-profile','AuthController@editProfile')->middleware('auth')->name('edit-profile');
Route::put('update-profile', 'AuthController@updateProfile')->middleware('auth')->name('update-profile');
Route::get('hapus-foto', 'AuthController@hapusFoto')->middleware('auth')->name('hapus-foto');

Route::get('/logout','AuthController@logout')->middleware('auth')->name('logout');

Route::get('dashboard','PageController@dashboard')->middleware('auth')->name('dashboard');

//user
Route::get('/users','UserController@index')->middleware('auth')->name('users.index');
Route::get('/users/create','UserController@create')->middleware('auth')->name('users.create');
Route::post('/users','UserController@store')->middleware('auth')->name('users.store');
Route::get('/users/{id}','UserController@show')->middleware('auth')->name('users.show');
Route::get('/users/{id}/edit','UserController@edit')->middleware('auth')->name('users.edit');
Route::put('/users/{id}', 'UserController@update')->middleware('auth')->name('users.update');
Route::get('/user/{id}/hapus-foto', 'UserController@hapusFoto')->middleware('auth')->name('user.hapus-foto');
Route::get('/users/{user}/reset-password','UserController@resetPassword')->middleware('auth')->name('users.reset-password');
Route::put('/users/{user}/update-password','UserController@updatePassword')->middleware('auth')->name('users.update-password');
Route::get('/user/{id}/restore', 'UserController@restore')->middleware('auth')->name('users.restore');
Route::delete('/users/{id}','UserController@destroy')->middleware('auth')->name('users.destroy');


//instansi
Route::get('/instansi','InstansiController@index')->name('instansi.index');
Route::get('/instansi/{id}/edit','InstansiController@edit')->middleware('auth')->name('instansi.edit');
Route::put('/instansi/{id}','InstansiController@update')->middleware('auth')->name('instansi.update');

//jenis surat
Route::get('/jenis','JenisController@index')->middleware('auth')->name('jenis.index');
Route::get('/jenis/create','JenisController@create')->middleware('auth')->name('jenis.create');
Route::post('/jenis','JenisController@store')->middleware('auth')->name('jenis.store');
Route::get('/jenis/{id}','JenisController@show')->middleware('auth')->name('jenis.show');
Route::get('/jenis/{id}/edit','JenisController@edit')->middleware('auth')->name('jenis.edit');
Route::put('/jenis/{id}', 'JenisController@update')->middleware('auth')->name('jenis.update');
Route::get('/jenis/{id}/restore', 'JenisController@restore')->middleware('auth')->name('jenis.restore');
Route::delete('/jenis/{id}','JenisController@destroy')->middleware('auth')->name('jenis.destroy');

//status surat
Route::get('/status','StatusController@index')->middleware('auth')->name('status.index');
Route::get('/status/create','StatusController@create')->middleware('auth')->name('status.create');
Route::post('/status','StatusController@store')->middleware('auth')->name('status.store');
Route::get('/status/{id}','StatusController@show')->middleware('auth')->name('status.show');
Route::get('/status/{id}/edit','StatusController@edit')->middleware('auth')->name('status.edit');
Route::put('/status/{id}', 'StatusController@update')->middleware('auth')->name('status.update');
Route::get('/status/{id}/restore', 'StatusController@restore')->middleware('auth')->name('status.restore');
Route::delete('/status/{id}','StatusController@destroy')->middleware('auth')->name('status.destroy');

//sifat surat
Route::get('/sifat','SifatController@index')->middleware('auth')->name('sifat.index');
Route::get('/sifat/create','SifatController@create')->middleware('auth')->name('sifat.create');
Route::post('/sifat','SifatController@store')->middleware('auth')->name('sifat.store');
Route::get('/sifat/{id}','SifatController@show')->middleware('auth')->name('sifat.show');
Route::get('/sifat/{id}/edit','SifatController@edit')->middleware('auth')->name('sifat.edit');
Route::put('/sifat/{id}', 'SifatController@update')->middleware('auth')->name('sifat.update');
Route::get('/sifat/{id}/restore', 'SifatController@restore')->middleware('auth')->name('sifat.restore');
Route::delete('/sifat/{id}','SifatController@destroy')->middleware('auth')->name('sifat.destroy');



//surat
Route::get('/surat/masuk','SuratController@indexMasuk')->middleware('auth')->name('surat.masuk.index');
Route::get('/surat/keluar','SuratController@indexKeluar')->middleware('auth')->name('surat.keluar.index');
Route::get('/surat/trash','SuratController@trash')->middleware('auth')->name('surat.trash');
Route::get('surat/empty-trash','SuratController@emptyTrash')->middleware('auth')->name('surat.empty-trash');
Route::get('/surat/create','SuratController@create')->middleware('auth')->name('surat.create');
Route::post('/surat','SuratController@store')->middleware('auth')->name('surat.store');
Route::get('/surat/{id}','SuratController@show')->middleware('auth')->name('surat.show');
Route::get('/surat/{id}/show-pdf','SuratController@showPDF')->middleware('auth')->name('surat.show-pdf');
Route::get('/surat/{id}/download','SuratController@download')->middleware('auth')->name('surat.download');
Route::get('/surat/{id}/edit','SuratController@edit')->middleware('auth')->name('surat.edit');
Route::put('/surat/{id}', 'SuratController@update')->middleware('auth')->name('surat.update');
Route::get('/surat/{id}/restore', 'SuratController@restore')->middleware('auth')->name('surat.restore');
Route::delete('/surat/{id}','SuratController@destroy')->middleware('auth')->name('surat.destroy');


//korelasi
Route::post('/korelasi/store','KorelasiController@store')->middleware('auth')->name('korelasi.store');
Route::delete('/korelasi/{id}','KorelasiController@destroy')->middleware('auth')->name('korelasi.destroy');

//disposisi
Route::get('/disposisi/{id}','DisposisiController@index')->middleware('auth')->name('disposisi.index');
Route::get('/disposisi/{id}/edit','DisposisiController@edit')->middleware('auth')->name('disposisi.edit');
Route::post('/disposisi/store','DisposisiController@store')->middleware('auth')->name('disposisi.store');
Route::put('/disposisi/{id}', 'DisposisiController@update')->middleware('auth')->name('disposisi.update');
Route::delete('/disposisi/{id}','DisposisiController@destroy')->middleware('auth')->name('disposisi.destroy');

Route::get('/log','ActivityLogController@index')->name('activitylog.index');


