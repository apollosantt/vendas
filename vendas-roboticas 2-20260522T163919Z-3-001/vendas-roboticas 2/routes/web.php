<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/sobre', function () {
    return view('sobre');
});

Route::get('/contato', function () {
    return view('contato');
});

Route::get('/roboticas', function () {
    return view('roboticas');
});

Route::get('/cadastro', function () {
    return view('cadastro');
});

Route::get('/pagina', function () {
    return view('pagina');
});
Route::get('/proteses', function () {
    return view('proteses');
});

Route::get('/modo-IA', function () {
    return view('modo-IA');
});

Route::get('/robo-humanoide', function () {
    return view('robo-humanoide');
});

Route::get('/vendas', function () {
    return view('vendas');
});