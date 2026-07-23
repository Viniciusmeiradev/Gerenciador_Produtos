<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Produtos;

class ProdutoApiTest extends TestCase
{
    use RefreshDatabase; // Reseta o banco de testes a cada execução

    /** @test */
    public function deve_criar_um_produto_com_sucesso()
    {
        $dadosProduto = [
            'nome' => 'Teclado Mecânico',
            'descricao' => 'Teclado RGB switch blue',
            'preco' => 199.90,
            'quantidade_estoque' => 15
        ];

        $response = $this->postJson('/api/criarProduto', $dadosProduto);

        // Verifica resposta da API
        $response->assertStatus(201)
                 ->assertJson([
                     'message' => 'Produto cadastrado com sucesso!'
                 ]);

        // Verifica se persistiu no banco
        $this->assertDatabaseHas('tbl_produtos', [
            'nome' => 'Teclado Mecânico',
            'preco' => 199.90
        ]);
    }

    /** @test */
    public function deve_listar_produtos()
    {
        // Cria 3 produtos no banco sintético de testes
        Produtos::factory()->count(3)->create();

        $response = $this->getJson('/api/listarProdutos');

        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }

    /** @test */
    public function deve_filtrar_produtos_via_endpoint()
    {
        // Cria produtos específicos para testar o filtro
        Produtos::create([
            'nome' => 'Mouse Gamer',
            'descricao' => 'Mouse 10000 DPI',
            'preco' => 150.00,
            'quantidade_estoque' => 10
        ]);

        Produtos::create([
            'nome' => 'Cadeira Office',
            'descricao' => 'Cadeira Ergonômica',
            'preco' => 800.00,
            'quantidade_estoque' => 2
        ]);

        // Testa o endpoint de filtro dinâmico
        $response = $this->getJson('/api/products?name=Mouse&max_price=200');

        $response->assertStatus(200)
                 ->assertJsonPath('status', true)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonPath('data.0.nome', 'Mouse Gamer');
    }
}
