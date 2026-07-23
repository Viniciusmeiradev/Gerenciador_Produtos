# Respostas

### Qual é o objetivo de utilizar API Resources:
Tem o objetivo de servir como uma camada de transformação entre o Banco de Dados (Models/Eloquent) e a resposta JSON entregue ao cliente. Permitindo formatar, filtrar e estruturar os dados que a API expõe.

### Em quais situações eles são úteis no desenvolvimento de APIs:
*Ocultação de Dados Sensíveis, respostas padronizadas e versionamento, alteração de campos e tratamento de tabelas.

### Organização de Validação em Laravel
*As vantagens de utilizar classes específicas de validação é na organização do código, atendendo o Princípio da Responsabilidade Única,
na manutenção onde a alteração é feita na classe de validação isolada, sem o risco de quebrar a lógica de fluxo do controller, e na reutilização onde pode ser aplicada em diferentes rotas ou fluxos


### Testes Automatizados no Laravel
Os testes automatizados servem para garantir a qualidade, estabilidade e o correto funcionamento do código de forma contínua, atuando 
na prevenção e segurança, e criando uma documentação estável, tendo rotas, regras de negócio e banco de dados definidos. Atua também na velocidade de desenvolvimento.


### Caso você precise testar um endpoint da API, explique como você implementaria esse teste utilizando PHPUnit no Laravel, incluindo:
**Onde o teste seria criado:**
Os testes de API são testes do tipo *Feature* e devem ser criados na pasta `tests/Feature/`.
  
*Comando de criação no terminal:
    php artisan make:test ProdutoApiTest


**Como o endpoint seria testado:**
O teste faz uma chamada HTTP simulada ao endpoint da aplicação e valida o código de status HTTP e a estrutura da resposta JSON


**Exemplo do teste**

<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Produtos;

class ProdutoApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function deve_listar_produtos_com_sucesso()
    {
        Produtos::factory()->create([
            'nome' => 'Teclado Gamer',
            'preco' => 150.00
        ]);

        $response =$this->getJson('/api/listarProdutos');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     '*' => ['produto_id', 'nome', 'descricao', 'preco', 'quantidade_estoque']
                 ]);
    }
}



**Como executar os testes no projeto:**
* Pelo terminal na raiz do projeto, você pode usar os comandos nativos do Laravel.

*Rodar todos os testes da aplicação
    php artisan test

*Rodar apenas a classe de testes da API
    php artisan test --filter=ProdutoApiTest