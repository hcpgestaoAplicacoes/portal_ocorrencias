(() => {
    const root = document.getElementById('validationNotifications');
    if (!root) return;

    const toggle = document.getElementById('validationNotificationsToggle');
    const menu = document.getElementById('validationNotificationsMenu');
    const badge = document.getElementById('validationNotificationsBadge');
    const list = document.getElementById('validationNotificationsList');
    const clear = document.getElementById('validationNotificationsClear');
    const soundButton = document.getElementById('validationNotificationsSound');
    const soundOffButton = document.getElementById('validationNotificationsSoundOff');
    const soundLabel = soundButton.querySelector('span');
    const storageKey = root.dataset.storageKey;
    const notificationLabel = root.dataset.notificationLabel || 'para validação';
    const emptyLabel = root.dataset.emptyLabel || 'Notificações de validação';
    const pendingLabel = root.dataset.pendingLabel || 'Aguardando validação';
    const soundStorageKey = `${storageKey}-sound-enabled`;
    let state = { ids: null, unread: [] };
    let audioContext;
    let soundEnabled = false;
    let polling = false;

    try {
        const saved = JSON.parse(sessionStorage.getItem(storageKey));
        if (saved && Array.isArray(saved.ids) && Array.isArray(saved.unread)) {
            state = saved;
        }
    } catch (_) {
        // A consulta continua funcionando quando o armazenamento está indisponível.
    }

    try { soundEnabled = localStorage.getItem(soundStorageKey) === '1'; } catch (_) {}

    function save() {
        try { sessionStorage.setItem(storageKey, JSON.stringify(state)); } catch (_) {}
    }

    function render() {
        const unread = state.unread;
        badge.hidden = unread.length === 0;
        badge.textContent = unread.length > 30 ? '30+' : String(unread.length);
        toggle.setAttribute('aria-label', unread.length
            ? `${unread.length} novas ocorrências ${notificationLabel}`
            : emptyLabel);
        clear.hidden = unread.length === 0;
        list.replaceChildren();

        if (!unread.length) {
            const empty = document.createElement('p');
            empty.className = 'validation-notifications-empty';
            empty.textContent = 'Nenhuma ocorrência nova.';
            list.append(empty);
        } else {
            unread.forEach(item => {
                const link = document.createElement('a');
                link.className = 'validation-notifications-item';
                link.href = item.url;
                const title = document.createElement('strong');
                title.textContent = `Ocorrência ${item.numero}`;
                const date = document.createElement('small');
                date.textContent = item.criada_em ? `Recebida em ${item.criada_em}` : pendingLabel;
                link.append(title, date);
                link.addEventListener('click', () => {
                    state.unread = state.unread.filter(entry => entry.id !== item.id);
                    save();
                    render();
                });
                list.append(link);
            });
        }

        const heading = document.querySelector('.ocorrencias-validacao-page .ov-page-heading');
        if (heading) {
            let banner = document.getElementById('validationNewBanner');
            if (unread.length && !banner) {
                banner = document.createElement('div');
                banner.id = 'validationNewBanner';
                banner.className = 'validation-new-banner';
                banner.setAttribute('role', 'status');
                const message = document.createElement('span');
                message.id = 'validationNewMessage';
                const link = document.createElement('a');
                link.href = root.dataset.listUrl;
                link.textContent = 'Atualizar lista';
                link.addEventListener('click', () => {
                    state.unread = [];
                    save();
                    render();
                });
                banner.append(message, link);
                heading.after(banner);
            }
            if (banner) {
                if (unread.length) {
                    document.getElementById('validationNewMessage').textContent =
                        `${unread.length} nova${unread.length === 1 ? '' : 's'} ocorrência${unread.length === 1 ? '' : 's'} ${notificationLabel}.`;
                } else {
                    banner.remove();
                }
            }
        }
    }

    function saveSoundPreference() {
        try { localStorage.setItem(soundStorageKey, soundEnabled ? '1' : '0'); } catch (_) {}
    }

    function renderSoundStatus() {
        const ready = soundEnabled && audioContext?.state === 'running';
        soundLabel.textContent = ready ? 'Som ativado · testar' : soundEnabled ? 'Liberar som' : 'Ativar som';
        soundButton.dataset.enabled = String(soundEnabled);
        soundButton.setAttribute('aria-pressed', String(soundEnabled));
        soundOffButton.hidden = !soundEnabled;
    }

    async function enableSound(preview = false) {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass) {
            soundLabel.textContent = 'Som indisponível';
            soundButton.disabled = true;
            return;
        }
        soundEnabled = true;
        saveSoundPreference();
        renderSoundStatus();
        try {
            audioContext ||= new AudioContextClass();
            const context = audioContext;
            context.onstatechange = renderSoundStatus;
            await context.resume();
            if (!soundEnabled || context !== audioContext) return;
            renderSoundStatus();
            if (preview && context.state === 'running') playSound();
        } catch (_) {
            renderSoundStatus();
        }
    }

    function disableSound() {
        soundEnabled = false;
        saveSoundPreference();
        const oldContext = audioContext;
        audioContext = undefined;
        if (oldContext) oldContext.close().catch(() => {});
        renderSoundStatus();
    }

    async function playSound() {
        if (!soundEnabled || !audioContext) return;
        try {
            if (audioContext.state !== 'running') {
                await audioContext.resume();
            }
            if (audioContext.state !== 'running') return;
            const start = audioContext.currentTime;
            [
                { offset: 0, duration: 0.32, frequency: 660 },
                { offset: 0.36, duration: 0.45, frequency: 880 }
            ].forEach(note => {
                const oscillator = audioContext.createOscillator();
                const gain = audioContext.createGain();
                const noteStart = start + note.offset;
                oscillator.type = 'triangle';
                oscillator.frequency.value = note.frequency;
                gain.gain.setValueAtTime(0.0001, noteStart);
                gain.gain.exponentialRampToValueAtTime(0.35, noteStart + 0.03);
                gain.gain.setValueAtTime(0.35, noteStart + note.duration - 0.12);
                gain.gain.exponentialRampToValueAtTime(0.0001, noteStart + note.duration);
                oscillator.connect(gain).connect(audioContext.destination);
                oscillator.start(noteStart);
                oscillator.stop(noteStart + note.duration);
            });
        } catch (error) {
            console.warn('Não foi possível reproduzir o alerta sonoro.', error);
        }
    }

    async function poll() {
        if (polling) return;
        polling = true;
        try {
            const response = await fetch(root.dataset.endpoint, {
                credentials: 'same-origin',
                cache: 'no-store',
                headers: { Accept: 'application/json' }
            });
            if (!response.ok) throw new Error('Falha ao consultar ocorrências');
            const payload = await response.json();
            if (!Array.isArray(payload.ocorrencias)) throw new Error('Resposta inválida');

            const currentIds = payload.ocorrencias.map(item => item.id);
            if (state.ids !== null) {
                const previous = new Set(state.ids);
                const unreadIds = new Set(state.unread.map(item => item.id));
                const arrivals = payload.ocorrencias.filter(item => !previous.has(item.id) && !unreadIds.has(item.id));
                if (arrivals.length) {
                    state.unread = [...arrivals.reverse(), ...state.unread].slice(0, 30);
                    playSound();
                }
            }
            state.ids = currentIds;
            save();
            render();
        } catch (error) {
            console.warn('Não foi possível consultar as novas ocorrências.', error);
        } finally {
            polling = false;
        }
    }

    toggle.addEventListener('click', () => {
        menu.hidden = !menu.hidden;
        toggle.setAttribute('aria-expanded', String(!menu.hidden));
    });
    document.addEventListener('click', event => {
        if (!root.contains(event.target)) {
            menu.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            menu.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
    clear.addEventListener('click', () => {
        state.unread = [];
        save();
        render();
    });
    soundButton.addEventListener('click', () => enableSound(true));
    soundOffButton.addEventListener('click', disableSound);
    document.addEventListener('pointerdown', event => {
        if (soundEnabled && audioContext?.state !== 'running' && !soundButton.contains(event.target)) {
            enableSound();
        }
    });
    document.addEventListener('keydown', event => {
        if (soundEnabled && audioContext?.state !== 'running' && !soundButton.contains(event.target)) {
            enableSound();
        }
    });
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) poll();
    });

    renderSoundStatus();
    if (soundEnabled) enableSound();
    render();
    poll();
    setInterval(poll, 30000);
})();
