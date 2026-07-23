<!DOCTYPE html>
<html lang="pt-BR">
<head>
    
    @include('home.head')
</head>
<body>
    @include('home.nav')
    <div class="container mt-3 col-md-6">
        <h4 class="mb-3">Editar Produto</h4>

        <form id="editProduto">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome do Produto</label>
                <input type="text" class="form-control" id="nome" name="nome" required>
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <input type="text" class="form-control" id="descricao" name="descricao" required>
            </div>

            <div class="mb-3">
                <label for="preco" class="form-label">Preço</label>
                <input type="number" step="0.01" class="form-control" id="preco" name="preco" required>
            </div>

            <div class="mb-3">
                <label for="quantidade_estoque" class="form-label">Quantidade</label>
                <input type="number" class="form-control" id="quantidade_estoque" name="quantidade_estoque" required>
            </div>

            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Cadastrar</button>
            <a href="#" class="btn btn-secondary" onClick="voltarLista()"><i class="fa fa-arrow-left"></i>Voltar</a>
        </form>
    </div>
  
    @include('home.footerjs')
    <script>window.produto = @json($produto);</script>
    <script src="{{asset('assets/js/formulario_produto.js')}}"></script>
</body>
</html>