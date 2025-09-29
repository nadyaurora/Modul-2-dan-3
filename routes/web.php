<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;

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