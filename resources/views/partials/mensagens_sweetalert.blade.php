<script>
    document.addEventListener('DOMContentLoaded', () => {
        const erros = @json($errors->all());
        const erro = @json(session('error'));
        const aviso = @json(session('warning'));
        const sucesso = @json(session('success') ?? session('status'));
        if (!erros.length && !erro && !aviso && !sucesso) return;

        const icon = erros.length || erro ? 'error' : aviso ? 'warning' : 'success';
        const title = erros.length ? 'Precisamos de sua atenção' : erro ? 'Não foi possível concluir' : aviso ? 'Atenção' : 'Tudo certo!';
        const mensagem = erros.length ? erros.join('\n') : erro || aviso || sucesso;

        if (!window.Swal) {
            window.alert(mensagem);
            return;
        }

        const conteudo = document.createElement('div');
        conteudo.className = 'hcp-alert-content';

        if (erros.length > 1) {
            const introducao = document.createElement('p');
            introducao.textContent = 'Confira os itens abaixo e tente novamente:';
            conteudo.appendChild(introducao);

            const lista = document.createElement('ul');
            erros.forEach((mensagemErro) => {
                const item = document.createElement('li');
                item.textContent = mensagemErro;
                lista.appendChild(item);
            });
            conteudo.appendChild(lista);
        } else {
            const texto = document.createElement('p');
            texto.textContent = mensagem;
            conteudo.appendChild(texto);
        }

        window.Swal.fire({
            icon,
            title,
            html: conteudo,
            confirmButtonText: erros.length ? 'Voltar e corrigir' : 'Entendi',
            buttonsStyling: false,
            customClass: {
                popup: `hcp-alert-popup hcp-alert-${icon}`,
                confirmButton: 'hcp-alert-button',
            },
            didClose: () => {
                if (erros.length) document.querySelector('.is-invalid, [aria-invalid="true"]')?.focus();
            },
        });
    });
</script>
