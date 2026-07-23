$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});


$('#cadProduto').on('submit', function(e){
    e.preventDefault();

    const data = {
        nome: $('#nome').val(),
        descricao: $('#descricao').val(),
        preco: $('#preco').val(),
        quantidade_estoque: $('#quantidade_estoque').val()
    };

    $.ajax({
        url: window.location.origin + '/api/criarProduto', 
        method: 'POST', 
        data: data,
        success: function () {
            Swal.fire({
                icon: 'success',
                title: 'Sucesso!',
                text: 'Produto cadastrado com sucesso!',
                showConfirmButton: false,
                timer: 2000
            });

            setTimeout(() => {
                window.location.href = '/listar_produtos';
            }, 2000);
        },
        error: function (xhr) {
            console.error(xhr);
            const mensagemErro = xhr.responseJSON?.message || 'Erro ao cadastrar Produto.';
            
            Swal.fire({
                icon: 'error',
                title: 'Erro!',
                text: mensagemErro
            });
        }
    });
});


$('#editProduto').on('submit', function(e){
    e.preventDefault();

    const data = {
        produto_id: window.produto?.produto_id, 
        nome: $('#nome').val(),
        descricao: $('#descricao').val(),
        preco: $('#preco').val(),
        quantidade_estoque: $('#quantidade_estoque').val()
    };

    $.ajax({
        url: window.location.origin + '/api/atualizarProduto', 
        method: 'POST', 
        data: data,
        success: function () {
            Swal.fire({
                icon: 'success',
                title: 'Sucesso!',
                text: 'Produto atualizado com sucesso!',
                showConfirmButton: false,
                timer: 2000
            });

            setTimeout(() => {
                window.location.href = '/listar_produtos';
            }, 2000);
        },
        error: function (xhr) {
            console.error(xhr);
            const mensagemErro = xhr.responseJSON?.message || 'Erro ao atualizar produto.';

            Swal.fire({
                icon: 'error',
                title: 'Erro!',
                text: mensagemErro
            });
        }
    });
});

function voltarLista(){
    window.location.href = '/listar_produtos';
}

$(document).ready(function(){
    if (window.produto) {
        $('#nome').val(window.produto.nome);
        $('#descricao').val(window.produto.descricao);
        $('#preco').val(window.produto.preco);
        $('#quantidade_estoque').val(window.produto.quantidade_estoque);
    }
});