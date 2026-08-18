<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Rota para carregar o seu formulário visual (acessando via localhost:8080/)
Route::get('/', function () {
    return view('cadastro_estoque');
});

// Rota que o formulário está procurando ao clicar em "Cadastrar Peça ⚡"
Route::post('/produtos', function (Request $request) {
    // 'dd' significa Dump and Die: ele vai parar a execução e mostrar 
    // na tela tudo o que veio do formulário (nome, preço, tamanhos, etc.)
    dd($request->all());
})->name('products.store');
