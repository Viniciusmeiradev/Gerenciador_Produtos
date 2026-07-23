<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @include('home.head')
</head>
<body>
    @include('home.nav')
    <div class="container mt-3 col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Lista de Produtos</h4>
            <a href="{{ route('cadastrar_produtos') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> Novo Produto
            </a>
        </div>

        <table class="table table-hover" id="tabelaProdutos">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Preço</th>
                    <th>Quantidade</th>
                </tr>
            </thead>
            <tbody id="corpoTabela">
            </tbody>
        </table>
    </div>

    @include('home.footerjs')
    <script src="{{ asset('assets/js/gestao_produtos.js') }}"></script>
</body>
</html>