<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\WargaController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return 'hello, nadya aurora' ;
});

Route::get('/user/{nama}', function ($name){
    return "nama saya $name";
});

Route::get('/greet/{nama?}', function ($name = 'guest'){
    return "nama $name";
});

Route::get('/about', function (){
    return view ('about', ['name' => 'nadya aurora']);
});

Route::get('/home', function (){
    return 'halo, ini adalah halaman Home';
}) ->name('home.page');

Route::get('/form', [DataController::class, 'form']);
Route::POST('/proses', [DataController::class, 'proses']);

Route::get('/students', [StudentController::class, 'index'])->name('students.index');

Route::get('/formm', [MahasiswaController::class, 'form']);
Route::post('/simpan',[MahasiswaController::class, 'simpan']);
Route::get('/daftar-mahasiswa',[MahasiswaController::class, 'daftar']);

Route::get('/formwarga', [WargaController::class, 'form']);
Route::post('/simpan',[WargaController::class, 'simpan']);
Route::get('/daftar-warga',[WargaController::class, 'daftar']);

