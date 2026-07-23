<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('home.head')
</head>
<body>
    @include('home.nav')

    <div class="container mt-4">
        <h4 class="mb-3">Filtrar e Buscar Produtos</h4>
        
        <!-- Painel de Filtros Combinados -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form id="formFiltrosProdutos">
                    <div class="row g-3">
                        <!-- Filtro por Nome -->
                        <div class="col-md-4">
                            <label for="filtroNome" class="form-label">Nome do Produto</label>
                            <input type="text" class="form-control" id="filtroNome" placeholder="Ex: Mouse, Computador...">
                        </div>

                        <!-- Filtro por Preço Mínimo -->
                        <div class="col-md-2">
                            <label for="filtroPrecoMin" class="form-label">Preço Mínimo</label>
                            <input type="number" step="0.01" class="form-control" id="filtroPrecoMin" placeholder="0.00">
                        </div>

                        <!-- Filtro por Preço Máximo -->
                        <div class="col-md-2">
                            <label for="filtroPrecoMax" class="form-label">Preço Máximo</label>
                            <input type="number" step="0.01" class="form-control" id="filtroPrecoMax" placeholder="200.00">
                        </div>

                        <!-- Filtro por Estoque Mínimo -->
                        <div class="col-md-2">
                            <label for="filtroEstoqueMin" class="form-label">Estoque Mínimo</label>
                            <input type="number" class="form-control" id="filtroEstoqueMin" placeholder="Ex: 5">
                        </div>

                        <!-- Botões de Ação -->
                        <div class="col-md-2 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fa fa-filter"></i> Filtrar
                            </button>
                            <button type="button" id="btnLimparFiltros" class="btn btn-outline-secondary">
                                <i class="fa fa-eraser"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabela de Resultados -->
        <table class="table table-hover table-striped shadow-sm" id="tabelaBusca">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Preço</th>
                    <th>Estoque</th>
                    <th class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody id="corpoTabelaBusca">
                <tr><td colspan="6" class="text-center">Use o painel acima para aplicar os filtros de busca.</td></tr>
            </tbody>
        </table>
    </div>

    @include('home.footerjs')
    <script src="{{ asset('assets/js/gestao_produtos.js') }}"></script>
</body>
</html>