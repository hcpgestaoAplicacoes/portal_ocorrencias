@push('styles')
    <link rel="stylesheet" href="{{ asset('vendor/sweetalert2/sweetalert2.min.css') }}?v=11.26.25">
    <link rel="stylesheet" href="{{ asset('css/sweetalert-hcp.css') }}?v={{ filemtime(public_path('css/sweetalert-hcp.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('vendor/sweetalert2/sweetalert2.min.js') }}?v=11.26.25"></script>
    @include('partials.mensagens_sweetalert')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tituloExclusao = @json($tituloExclusao ?? 'Excluir classificação?');
            const formularioExclusao = document.querySelector('[data-confirmar-exclusao]');
            if (!formularioExclusao) return;

            function enviarExclusao() {
                formularioExclusao.dataset.confirmado = 'true';
                if (typeof formularioExclusao.requestSubmit === 'function') {
                    formularioExclusao.requestSubmit();
                } else {
                    formularioExclusao.submit();
                }
            }

            formularioExclusao.addEventListener('submit', async (event) => {
                if (formularioExclusao.dataset.confirmado === 'true') return;

                event.preventDefault();
                const descricao = formularioExclusao.dataset.descricao || 'esta classificação';

                if (!window.Swal) {
                    if (window.confirm(`Tem certeza de que deseja excluir ${descricao}?`)) {
                        enviarExclusao();
                    }
                    return;
                }

                const resultado = await window.Swal.fire({
                    icon: 'warning',
                    title: tituloExclusao,
                    text: `Deseja excluir ${descricao}? Esta ação não pode ser desfeita.`,
                    showCancelButton: true,
                    confirmButtonText: 'Sim, excluir',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true,
                    focusCancel: true,
                    buttonsStyling: false,
                    customClass: {
                        popup: 'hcp-alert-popup hcp-alert-warning',
                        confirmButton: 'hcp-alert-button hcp-alert-button-danger',
                        cancelButton: 'hcp-alert-button hcp-alert-button-secondary',
                    },
                });

                if (resultado.isConfirmed) {
                    enviarExclusao();
                }
            });
        });
    </script>
@endpush
