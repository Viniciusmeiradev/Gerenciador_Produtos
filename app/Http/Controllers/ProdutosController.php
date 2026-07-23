<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produtos;
use Illuminate\Database\QueryException;
use Exception;

class ProdutosController extends Controller
{
    public function listarComFiltros(Request $request) 
    {
        try {
            $filtros = $request->only([
                'name', 
                'min_price', 
                'max_price', 
                'min_stock'
            ]);

            $produtos = Produtos::filtrar($filtros)->get();

            return response()->json([
                'status' => true,
                'data' => $produtos
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Erro ao realizar a busca de produtos.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function criarProduto(Request $request) {
        try{
            $request->validate([
                'nome' => 'required|string|max:50',
                'descricao' => 'required|string|max:100',
                'preco' => 'required|numeric|min:0',
                'quantidade_estoque' => 'required|integer',
            ]);

            $produto = Produtos::create($request->all());
            return response()->json(['message' => 'Produto cadastrado com sucesso!', 'data' => $produto], 201);

        }catch(Exception $e){
            return response()->json(['message' => "Erro ao cadastrar o produto.", 'error' => $e->getMessage()], 500);
        }
    }

    public function listarProdutos() {
        try{
            $produtos = Produtos::all();
            return response()->json($produtos, 200);
        }catch(Exception $e){
            return response()->json(['message' => "Erro ao listar os produtos.", 'error' => $e->getMessage()], 500);
        }
    }

    public function buscarProduto(Request $request) {
        try {
            $termo = trim($request->input('termo') ?? $request->query('termo'));

            if (empty($termo)) {
                return response()->json([], 200);
            }

            $produtos = Produtos::where(function($query) use ($termo) {
                if (is_numeric($termo)) {
                    $query->where('produto_id', $termo)
                          ->orWhere('nome', 'LIKE', '%' . $termo . '%');
                } else {
                    $query->where('nome', 'LIKE', '%' . $termo . '%');
                }
            })->get();

            return response()->json($produtos, 200);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Erro ao buscar produtos.', 
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function atualizarProduto(Request $request) {
        $id = $request->input('produto_id');

        try{
            $produto = Produtos::find($id);
            if (!$produto){
                return response()->json(['message' => "Produto não encontrado!"], 404);
            }

            $request->validate([
                'nome' => 'required|string|max:50',
                'descricao' => 'required|string|max:100',
                'preco' => 'required|numeric|min:0',
                'quantidade_estoque' => 'required|integer',
            ]);

            $produto->update($request->all());
            return response()->json(['message' => 'Produto atualizado com sucesso!', 'data' => $produto], 200);

        }catch(Exception $e){
            return response()->json(['message' => "Erro ao atualizar o produto.", 'error' => $e->getMessage()], 500);
        }
    }

    public function deletarProduto($id) {
        try{
            $produto = Produtos::find($id);
            if (!$produto){
                return response()->json(['message' => "Produto não encontrado!"], 404);
            }
            $produto->delete();
            return response()->json(['message' => 'Produto deletado com sucesso!', 'data' => $produto], 200);
            
        }catch(Exception $e){
            return response()->json(['message' => "Erro ao deletar o produto.", 'error' => $e->getMessage()], 500);
        }
    }
}
