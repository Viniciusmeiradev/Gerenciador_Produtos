$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});


function listarProdutos() {
    const tbody = $('#tabelaProdutos tbody');
    if (tbody.length === 0) return; // Se não estiver na tela de listagem padrão, encerra

    tbody.html('<tr><td colspan="6" class="text-center">Carregando produtos...</td></tr>');

    $.ajax({
        url: window.location.origin + '/api/listarProdutos',
        method: 'GET',
        dataType: 'json',
        success: function (response) {
            tbody.empty();
            const produtos = response.data ? response.data : response;

            if (!produtos || produtos.length === 0) {
                tbody.append('<tr><td colspan="6" class="text-center">Nenhum produto cadastrado.</td></tr>');
            } else {
                renderizarLinhasTabela(produtos, tbody);
            }
        },
        error: function (xhr) {
            console.error("Erro ao listar:", xhr);
            tbody.html('<tr><td colspan="6" class="text-center text-danger">Erro ao carregar produtos.</td></tr>');
        }
    });
}


function realizarBuscaComFiltros() {
    const tbody = $('#corpoTabelaBusca');
    if (tbody.length === 0) return; // Se não estiver na tela de busca, encerra

    const params = {
        name: $('#filtroNome').val(),
        min_price: $('#filtroPrecoMin').val(),
        max_price: $('#filtroPrecoMax').val(),
        min_stock: $('#filtroEstoqueMin').val()
    };

    tbody.html('<tr><td colspan="6" class="text-center">Buscando produtos...</td></tr>');

    $.ajax({
        url: window.location.origin + '/api/products',
        method: 'GET',
        data: params,
        dataType: 'json',
        success: function (response) {
            tbody.empty();
            const produtos = response.data ? response.data : response;

            if (!produtos || produtos.length === 0) {
                tbody.append('<tr><td colspan="6" class="text-center">Nenhum produto encontrado com os filtros selecionados.</td></tr>');
            } else {
                renderizarLinhasTabela(produtos, tbody);
            }
        },
        error: function (xhr) {
            console.error("Erro na filtragem:", xhr);
            tbody.html('<tr><td colspan="6" class="text-center text-danger">Erro ao realizar a busca de produtos.</td></tr>');
        }
    });
}

function renderizarLinhasTabela(produtos, elementoTbody) {
    produtos.forEach(function (produto) {
        const id = produto.id || produto.produto_id;
        const linha = `
            <tr>
                <td>${id}</td>
                <td>${produto.nome}</td>
                <td>${produto.descricao}</td>
                <td>R$ ${parseFloat(produto.preco).toFixed(2).replace('.', ',')}</td>
                <td>${produto.quantidade_estoque}</td>
                <td class="text-center">
                    <a href="/editar_produtos/${id}" class="btn btn-sm btn-primary me-1">
                        <i class="fa fa-edit"></i>
                    </a>
                    <button class="btn btn-sm btn-danger" onclick="deletarProduto(${id})">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>`;
        elementoTbody.append(linha);
    });
}

function editarProduto(id) {
    window.location.href = '/editar_produtos/' + id;
}

function deletarProduto(id) {
    Swal.fire({
        title: 'Tem certeza?',
        text: "O produto será removido permanentemente!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sim, deletar!',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: window.location.origin + '/api/deletarProduto/' + id,
                method: 'DELETE',
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deletado!',
                        text: response.message || 'Produto removido com sucesso.',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    // Atualiza a tabela correta dependendo da tela atual
                    if ($('#tabelaProdutos').length > 0) {
                        listarProdutos();
                    } else if ($('#formFiltrosProdutos').length > 0) {
                        realizarBuscaComFiltros();
                    }
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro!',
                        text: xhr.responseJSON?.message || 'Erro ao deletar o produto.'
                    });
                }
            });
        }
    });
}


$(document).ready(function() {

    if ($('#tabelaProdutos').length > 0) {
        listarProdutos();
    }

    if ($('#formFiltrosProdutos').length > 0) {
        
        // 1. Envio do formulário de filtros
        $('#formFiltrosProdutos').on('submit', function(e) {
            e.preventDefault();
            realizarBuscaComFiltros();
        });

        // 2. Busca em tempo real ao digitar o nome (Debounce de 300ms)
        let timer;
        $('#filtroNome').on('keyup', function() {
            clearTimeout(timer);
            timer = setTimeout(function() {
                realizarBuscaComFiltros();
            }, 300);
        });

        // 3. Botão para resetar os filtros
        $('#btnLimparFiltros').on('click', function() {
            $('#formFiltrosProdutos')[0].reset();
            realizarBuscaComFiltros();
        });

        // 4. Lê parâmetros passados via Query String na URL (ex: ?name=mouse&min_price=50)
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('name')) $('#filtroNome').val(urlParams.get('name'));
        if (urlParams.get('min_price')) $('#filtroPrecoMin').val(urlParams.get('min_price'));
        if (urlParams.get('max_price')) $('#filtroPrecoMax').val(urlParams.get('max_price'));
        if (urlParams.get('min_stock')) $('#filtroEstoqueMin').val(urlParams.get('min_stock'));

        realizarBuscaComFiltros();
    }
});