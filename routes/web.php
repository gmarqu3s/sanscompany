<?php

    use Illuminate\Support\Facades\Route;
    use Illuminate\Http\Request;

    Route::get('/', function () {
        return view('welcome.index');
    })->name('home');;

    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/cadastro_itens', function () {
        return view('cadastro_itens.index'); 
    })->name('itens.create');

    // // Rotas de Vendedores
    // Route::get('/vendedores/create', function () {
    //     return view('vendedores.create');
    // })->name('vendedores.create');

    // Route::get('/vendedores', function () {
    //     return view('vendedores.index');
    // })->name('vendedores.index');