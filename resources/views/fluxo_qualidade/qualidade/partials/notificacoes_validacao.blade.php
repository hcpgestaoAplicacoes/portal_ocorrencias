@php
    $notificacoesGestor = request()->routeIs('listagemOcorrencias');
    $rotaListagem = $notificacoesGestor ? 'listagemOcorrencias' : 'listagemOcorrenciasQualidadeValidar';
@endphp
<div class="validation-notifications" id="validationNotifications"
     data-list-url="{{ route($rotaListagem) }}"
     data-notification-label="{{ $notificacoesGestor ? 'para acompanhamento' : 'para validação' }}"
     data-empty-label="{{ $notificacoesGestor ? 'Notificações do gestor' : 'Notificações de validação' }}"
     data-pending-label="{{ $notificacoesGestor ? 'Aguardando acompanhamento' : 'Aguardando validação' }}"
     data-storage-key="{{ $notificacoesGestor ? 'manager' : 'validation' }}-notifications-{{ Auth::id() }}-{{ Auth::user()->unidade_id }}">
    <button type="button" class="hcp-btn hcp-btn-outline validation-notifications-toggle" id="validationNotificationsToggle"
            aria-label="{{ $notificacoesGestor ? 'Notificações do gestor' : 'Notificações de validação' }}" aria-expanded="false"
            aria-controls="validationNotificationsMenu">
        <i class="bi bi-bell" aria-hidden="true"></i>
        <span class="validation-notifications-label">Notificações</span>
        <span class="validation-notifications-badge" id="validationNotificationsBadge" hidden>0</span>
    </button>
    <div class="validation-notifications-menu" id="validationNotificationsMenu" hidden>
        <div class="validation-notifications-header">
            <strong>Novas ocorrências</strong>
            <button type="button" id="validationNotificationsClear" hidden>Marcar como lidas</button>
        </div>
        <div class="validation-notifications-list" id="validationNotificationsList" aria-live="polite">
            <p class="validation-notifications-empty">Nenhuma ocorrência nova.</p>
        </div>
        <div class="validation-notifications-footer">
            <div class="validation-notifications-sound-controls">
                <button type="button" class="validation-notifications-sound" id="validationNotificationsSound" aria-pressed="false">
                    <i class="bi bi-volume-up" aria-hidden="true"></i>
                    <span>Ativar som</span>
                </button>
                <button type="button" id="validationNotificationsSoundOff" hidden>Desativar</button>
            </div>
            <a href="{{ route($rotaListagem) }}">{{ $notificacoesGestor ? 'Ver ocorrências' : 'Ver validações' }}</a>
        </div>
    </div>
</div>
