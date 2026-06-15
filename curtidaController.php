$(document).ready(function() {
    function atualizarCurtida(botao, postId) {
        $.post('index.php?rota=curtir', { post_id: postId })
            .done(function(res) {
                if (res.curtiu !== undefined && res.total !== undefined) {
                    let contador = botao.closest('.d-flex').find('.curtidas-count');
                    if (contador.length === 0) contador = botao.closest('.post').find('.curtidas-count');
                    contador.text(res.total);
                    let icone = botao.find('i');
                    if (res.curtiu) {
                        icone.removeClass('bi-heart').addClass('bi-heart-fill text-danger');
                    } else {
                        icone.removeClass('bi-heart-fill text-danger').addClass('bi-heart');
                    }
                }
            })
            .fail(() => alert('Erro ao curtir'));
    }

    $(document).on('click', '.btn-curtir', function(e) {
        e.preventDefault();
        atualizarCurtida($(this), $(this).data('post'));
    });

    $(document).on('click', '.btn-seguir, #btnSeguirPerfil', function(e) {
        e.preventDefault();
        let btn = $(this);
        let usuarioId = btn.data('usuario');
        if (!usuarioId) return;
        $.post('index.php?rota=seguir', { seguindo_id: usuarioId })
            .done(function(res) {
                if (res.segue === true) {
                    btn.text('Seguindo');
                    btn.removeClass('btn-outline-red').addClass('btn-red');
                } else if (res.segue === false) {
                    btn.text('Seguir');
                    btn.removeClass('btn-red').addClass('btn-outline-red');
                }
            })
            .fail(() => alert('Erro ao seguir'));
    });
});