<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdutosController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/products', [ProdutosController::class, 'listarComFiltros']);
Route::post('criarProduto',[ProdutosController::class,'criarProduto']) -> name('criarProduto');
Route::get('listarProdutos',[ProdutosController::class,'listarProdutos']) -> name('listarProdutos');
Route::get('buscarProduto',[ProdutosController::class,'buscarProduto']) -> name('buscarProduto');
Route::post('atualizarProduto',[ProdutosController::class,'atualizarProduto']) -> name('atualizarProduto');
Route::delete('deletarProduto/{id}',[ProdutosController::class,'deletarProduto']) -> name('deletarProduto');