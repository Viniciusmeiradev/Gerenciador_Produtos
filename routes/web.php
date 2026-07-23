<?php

use Illuminate\Support\Facades\Route;
use App\Models\Produtos;

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::get('/', function(){
    return view('home.home');
}) -> name('home');

Route::get('listar_produtos', function(){
    return view('Produtos.listar_produtos');
}) -> name('listar_produtos');

Route::get('cadastrar_produtos', function(){
    return view('Produtos.cadastrar_produtos');
}) -> name('cadastrar_produtos');

Route::get('editar_produtos/{id}', function($id){
    $produto = Produtos::find($id);
    return view('Produtos.editar_produtos', ['produto' => $produto]);
}) -> name('editar_produtos');

Route::get('buscar_produtos', function () {
    return view('Produtos.buscar_produtos');
})->name('buscar_produtos');

