<!-- ============================================================
     Chatbot Assistant ANP Legal — Widget Blade
     Version corrigée : positionnement ne cache plus le header
     ============================================================ -->

<div class="chatbot-container">

    <!-- Bouton flottant -->
    <button class="chatbot-toggle" id="chatbotToggle" title="Assistant ANP Legal">
        <i class="fas fa-comment-dots" id="chatbotIcon"></i>
    </button>

    <!-- Fenêtre de chat -->
    <div class="chatbot-window" id="chatbotWindow">

        <!-- En-tête -->
        <div class="chatbot-header">
            <div class="chatbot-header-info">
                <div class="chatbot-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div>
                    <div class="chatbot-title">Assistant ANP Legal</div>
                    <div class="chatbot-status">
                        <span class="status-dot"></span> 
                        <span id="statusText">En ligne</span>
                    </div>
                </div>
            </div>
            <button class="chatbot-close" id="chatbotClose" title="Fermer">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Zone messages -->
        <div class="chatbot-messages" id="chatbotMessages">
            <div class="message bot">
                <div class="message-avatar"><i class="fas fa-robot"></i></div>
                <div class="message-content">
                    Bonjour ! Je suis votre assistant juridique ANP Legal.<br><br>
                    Je peux vous aider à consulter vos dossiers, honoraires, audiences et documents.
                    <div class="suggestions-grid" id="initialSuggestions">
                        <button class="suggestion-chip" onclick="useSuggestion('Combien de dossiers sont en cours ?')"> Dossiers en cours</button>
                        <button class="suggestion-chip" onclick="useSuggestion('Audiences à venir')"> Audiences à venir</button>
                        <button class="suggestion-chip" onclick="useSuggestion('Honoraires impayés')"> Honoraires impayés</button>
                        <button class="suggestion-chip" onclick="useSuggestion('Tableau de bord')"> Tableau de bord</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Zone de saisie -->
        <div class="chatbot-input-area">
            <div class="chatbot-input-wrapper">
                <input
                    type="text"
                    id="chatbotInput"
                    placeholder="Posez votre question..."
                    autocomplete="off"
                    onkeypress="handleChatKeyPress(event)"
                    maxlength="500"
                >
                <button onclick="sendMessage()" id="sendBtn" title="Envoyer">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════ STYLES ══ --}}
<style>
/* ── Conteneur principal ─────────────────────────────────── */
.chatbot-container {
    position: fixed;
    bottom: 20px;           /* ← Réduit pour éviter le header */
    right: 20px;            /* ← Réduit pour éviter le header */
    z-index: 9999;
    font-family: 'Segoe UI', -apple-system, sans-serif;
}

/* ── Bouton flottant ─────────────────────────────────────── */
.chatbot-toggle {
    width: 56px;            /* ← Légèrement réduit */
    height: 56px;           /* ← Légèrement réduit */
    background: linear-gradient(135deg, #1e3a6e, #2952a3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 20px rgba(30, 58, 110, 0.35);
    transition: all 0.3s ease;
    border: none;
    color: white;
    font-size: 1.3rem;      /* ← Légèrement réduit */
}
.chatbot-toggle:hover {
    transform: scale(1.06);
    box-shadow: 0 6px 28px rgba(30, 58, 110, 0.45);
}

/* ── Fenêtre ─────────────────────────────────────────────── */
.chatbot-window {
    position: absolute;
    bottom: 70px;           /* ← Ajusté */
    right: 0;
    width: 460px;           /* ← Légèrement réduit */
    max-height: 550px;      /* ← Limité pour ne pas cacher le header */
    height: auto;           /* ← Auto pour s'adapter */
    min-height: 400px;      /* ← Hauteur minimale */
    background: white;
    border-radius: 18px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    display: none;
    flex-direction: column;
    overflow: hidden;
    animation: slideUp 0.3s cubic-bezier(.16,.78,.4,1);
    border: 1px solid rgba(0,0,0,0.04);
}
.chatbot-window.open { display: flex; }

@keyframes slideUp {
    from { opacity: 0; transform: translateY(16px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0)    scale(1); }
}

/* ── En-tête ─────────────────────────────────────────────── */
.chatbot-header {
    background: linear-gradient(135deg, #1e3a6e, #2952a3);
    color: white;
    padding: 14px 18px;     /* ← Réduit */
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-shrink: 0;
}
.chatbot-header-info {
    display: flex;
    align-items: center;
    gap: 10px;
}
.chatbot-avatar {
    width: 34px;
    height: 34px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
}
.chatbot-title {
    font-weight: 700;
    font-size: 0.9rem;
}
.chatbot-status {
    font-size: 0.68rem;
    opacity: 0.85;
    display: flex;
    align-items: center;
    gap: 5px;
    margin-top: 1px;
}
.status-dot {
    width: 6px;
    height: 6px;
    background: #4ade80;
    border-radius: 50%;
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0.4; }
}
.chatbot-close {
    background: rgba(255,255,255,0.12);
    border: none;
    color: white;
    cursor: pointer;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s;
    font-size: 0.8rem;
}
.chatbot-close:hover { background: rgba(255,255,255,0.25); }

/* ── Zone messages ───────────────────────────────────────── */
.chatbot-messages {
    flex: 1;
    padding: 16px 14px;
    overflow-y: auto;
    background: #f8fafc;
    display: flex;
    flex-direction: column;
    gap: 12px;
    scroll-behavior: smooth;
    max-height: 380px;      /* ← Limité pour ne pas dépasser */
}
.chatbot-messages::-webkit-scrollbar { width: 4px; }
.chatbot-messages::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 2px;
}

/* ── Messages ────────────────────────────────────────────── */
.message {
    display: flex;
    gap: 8px;
    animation: msgIn 0.25s ease;
}
@keyframes msgIn {
    from { opacity: 0; transform: translateY(6px); }
    to   { opacity: 1; transform: translateY(0); }
}
.message.bot  { justify-content: flex-start; }
.message.user { justify-content: flex-end; }

.message-avatar {
    width: 28px;
    height: 28px;
    background: linear-gradient(135deg, #1e3a6e, #2952a3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.65rem;
    flex-shrink: 0;
    align-self: flex-end;
}

.message-content {
    max-width: 78%;
    padding: 10px 14px;
    border-radius: 16px;
    font-size: 0.85rem;
    line-height: 1.5;
}
.message.bot .message-content {
    background: white;
    color: #1e293b;
    border-bottom-left-radius: 4px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.06);
}
.message.user .message-content {
    background: linear-gradient(135deg, #1e3a6e, #2952a3);
    color: white;
    border-bottom-right-radius: 4px;
}

/* ── Sources ─────────────────────────────────────────────── */
.sources-block {
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px solid #e2e8f0;
    font-size: 0.72rem;
    color: #64748b;
}
.sources-block strong {
    color: #475569;
    display: block;
    margin-bottom: 3px;
}
.source-item {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 2px;
    background: #f1f5f9;
    padding: 3px 8px;
    border-radius: 5px;
    font-size: 0.7rem;
}

/* ── Suggestions grille ──────────────────────────────────── */
.suggestions-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 5px;
    margin-top: 10px;
}
.suggestion-chip {
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 6px 9px;
    font-size: 0.72rem;
    cursor: pointer;
    color: #334155;
    text-align: left;
    transition: all 0.2s;
    font-family: inherit;
}
.suggestion-chip:hover {
    background: #e2e8f0;
    border-color: #1e3a6e;
    color: #1e3a6e;
}

/* ── Suggestions inline ─────────────────────────────────── */
.suggestions-inline {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    margin-top: 8px;
}
.suggestion-inline-chip {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 18px;
    padding: 3px 10px;
    font-size: 0.7rem;
    cursor: pointer;
    color: #1e40af;
    transition: all 0.2s;
    font-family: inherit;
}
.suggestion-inline-chip:hover {
    background: #dbeafe;
}

/* ── Typing dots ─────────────────────────────────────────── */
.typing-dots {
    display: flex;
    gap: 4px;
    align-items: center;
    padding: 3px 0;
}
.typing-dot {
    width: 7px; height: 7px;
    background: #94a3b8;
    border-radius: 50%;
    animation: bounce 1.2s infinite;
}
.typing-dot:nth-child(2) { animation-delay: 0.2s; }
.typing-dot:nth-child(3) { animation-delay: 0.4s; }
@keyframes bounce {
    0%, 60%, 100% { transform: translateY(0); }
    30%           { transform: translateY(-6px); }
}

/* ── Zone de saisie ──────────────────────────────────────── */
.chatbot-input-area {
    padding: 10px 14px;
    border-top: 1px solid #e2e8f0;
    background: white;
    flex-shrink: 0;
}
.chatbot-input-wrapper {
    display: flex;
    gap: 6px;
    align-items: center;
}
.chatbot-input-wrapper input {
    flex: 1;
    padding: 9px 14px;
    border: 1.5px solid #e2e8f0;
    border-radius: 22px;
    outline: none;
    font-family: inherit;
    font-size: 0.85rem;
    color: #1e293b;
    transition: border 0.2s;
    background: #f8fafc;
}
.chatbot-input-wrapper input:focus {
    border-color: #2952a3;
    background: white;
    box-shadow: 0 0 0 3px rgba(41,82,163,0.08);
}
.chatbot-input-wrapper input:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.chatbot-input-wrapper button {
    width: 38px;
    height: 38px;
    background: linear-gradient(135deg, #1e3a6e, #2952a3);
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    transition: all 0.2s;
    flex-shrink: 0;
}
.chatbot-input-wrapper button:hover:not(:disabled) { 
    transform: scale(1.04);
    box-shadow: 0 3px 12px rgba(30,58,110,0.3);
}
.chatbot-input-wrapper button:disabled {
    opacity: 0.4;
    cursor: not-allowed;
    transform: none;
}

/* ── Responsive ──────────────────────────────────────────── */
@media (max-width: 540px) {
    .chatbot-window {
        width: calc(100vw - 24px);
        max-height: 70vh;
        right: 12px;
        bottom: 65px;
        min-height: 300px;
    }
    
    .chatbot-toggle {
        width: 48px;
        height: 48px;
        font-size: 1.1rem;
    }
    
    .chatbot-container {
        bottom: 12px;
        right: 12px;
    }
}

/* ── Dark mode support ───────────────────────────────────── */
@media (prefers-color-scheme: dark) {
    .chatbot-window {
        background: #1e293b;
        border-color: #334155;
    }
    .chatbot-messages {
        background: #0f172a;
    }
    .message.bot .message-content {
        background: #1e293b;
        color: #e2e8f0;
    }
    .message.user .message-content {
        background: linear-gradient(135deg, #2a4f8a, #3b82f6);
    }
    .chatbot-input-area {
        background: #1e293b;
        border-top-color: #334155;
    }
    .chatbot-input-wrapper input {
        background: #0f172a;
        border-color: #334155;
        color: #e2e8f0;
    }
    .chatbot-input-wrapper input:focus {
        border-color: #3b82f6;
    }
    .suggestion-chip {
        background: #334155;
        border-color: #475569;
        color: #e2e8f0;
    }
    .suggestion-chip:hover {
        background: #475569;
        border-color: #3b82f6;
    }
    .source-item {
        background: #334155;
        color: #94a3b8;
    }
    .suggestion-inline-chip {
        background: #1e3a5f;
        border-color: #2952a3;
        color: #93c5fd;
    }
}
</style>

{{-- ══════════════════════════════════════════════ SCRIPT ══ --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const toggle   = document.getElementById('chatbotToggle');
    const window_  = document.getElementById('chatbotWindow');
    const closeBtn = document.getElementById('chatbotClose');
    const messages = document.getElementById('chatbotMessages');
    const input    = document.getElementById('chatbotInput');
    const sendBtn  = document.getElementById('sendBtn');
    const statusText = document.getElementById('statusText');

    // ── Remplacements séance → audience (affichage uniquement) ──
    const REMPLACEMENTS = {
        'seance': 'audience',
        'séance': 'audience',
        'Seance': 'Audience',
        'Séance': 'Audience',
    };

    function adapterTexte(texte) {
        if (!texte) return texte;
        let resultat = String(texte);
        Object.keys(REMPLACEMENTS).forEach(cle => {
            resultat = resultat.split(cle).join(REMPLACEMENTS[cle]);
        });
        return resultat;
    }

    // ── Vérifier la santé du service ─────────────────────────
    async function checkHealth() {
        try {
            const response = await fetch('/chatbot/health');
            const data = await response.json();
            if (data.available) {
                statusText.textContent = 'En ligne';
                document.querySelector('.status-dot').style.background = '#4ade80';
            } else {
                statusText.textContent = 'Hors ligne';
                document.querySelector('.status-dot').style.background = '#f87171';
            }
        } catch {
            statusText.textContent = 'Hors ligne';
            document.querySelector('.status-dot').style.background = '#f87171';
        }
    }

    // ── Ouvrir / Fermer ───────────────────────────────────────
    toggle?.addEventListener('click', () => {
        window_.classList.toggle('open');
        if (window_.classList.contains('open')) {
            input.focus();
            checkHealth();
        }
    });
    
    closeBtn?.addEventListener('click', () => {
        window_.classList.remove('open');
    });

    // ── Envoi message ─────────────────────────────────────────
    window.sendMessage = async function () {
        const question = input.value.trim();
        if (!question) return;
        if (sendBtn.disabled) return;

        appendUserMessage(question);
        input.value = '';
        setSending(true);

        const typingEl = appendTyping();

        try {
            const response = await fetch('{{ route("chatbot.message") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept':       'application/json',
                },
                body: JSON.stringify({ question }),
            });

            typingEl.remove();

            const data = await response.json();

            if (!response.ok || !data.success) {
                appendBotMessage('Désolé, une erreur est survenue. Veuillez réessayer.');
                return;
            }

            appendBotResponse(data);

        } catch (err) {
            typingEl?.remove();
            appendBotMessage('Je ne suis pas disponible pour le moment. Veuillez réessayer dans quelques instants.');
            console.error('Chatbot error:', err);
        } finally {
            setSending(false);
        }
    };

    window.handleChatKeyPress = function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    };

    window.useSuggestion = function (text) {
        input.value = text;
        sendMessage();
    };

    // ── Helpers DOM ───────────────────────────────────────────

    function setSending(state) {
        sendBtn.disabled  = state;
        input.disabled    = state;
        if (state) {
            sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        } else {
            sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i>';
        }
    }

    function appendUserMessage(text) {
        const div = document.createElement('div');
        div.className = 'message user';
        div.innerHTML = `<div class="message-content">${escHtml(text)}</div>`;
        messages.appendChild(div);
        scrollBottom();
    }

    function appendBotMessage(text) {
        const div = document.createElement('div');
        div.className = 'message bot';
        div.innerHTML = `
            <div class="message-avatar"><i class="fas fa-robot"></i></div>
            <div class="message-content">${escHtml(text)}</div>`;
        messages.appendChild(div);
        scrollBottom();
    }

    function appendBotResponse(data) {
        const div = document.createElement('div');
        div.className = 'message bot';

        // ✅ Appliquer le remplacement séance → audience sur la réponse
        const reponseAdaptee = adapterTexte(data.answer);

        let html = `
            <div class="message-avatar"><i class="fas fa-robot"></i></div>
            <div class="message-content">
                <div>${escHtml(reponseAdaptee).replace(/\n/g, '<br>')}</div>`;

        // Sources documentaires
        const docSources = (data.sources || []).filter(s => s.type === 'document' && s.nom_fichier);
        if (docSources.length > 0) {
            const unique = [...new Map(docSources.map(s => [s.nom_fichier, s])).values()];
            html += `<div class="sources-block">
                <strong>📎 Documents consultés :</strong>`;
            unique.slice(0, 4).forEach(src => {
                const name = src.nom_fichier.replace(/^\d+_\d+_/, '').replace('.pdf', '');
                html += `<div class="source-item">📄 ${escHtml(name)}</div>`;
            });
            if (unique.length > 4) {
                html += `<div style="font-size:0.7rem;color:#94a3b8;margin-top:2px;">+ ${unique.length - 4} autre(s)</div>`;
            }
            html += `</div>`;
        }

        // Suggestions de suivi
        const suggestions = data.suggestions || [];
        if (suggestions.length > 0) {
            html += `<div class="suggestions-inline">`;
            suggestions.slice(0, 3).forEach(s => {
                const suggestionAdaptee = adapterTexte(s);
                html += `<button class="suggestion-inline-chip"
                    onclick="useSuggestion('${escAttr(suggestionAdaptee)}')">${escHtml(suggestionAdaptee)}</button>`;
            });
            html += `</div>`;
        }

        html += `</div>`;
        div.innerHTML = html;
        messages.appendChild(div);
        scrollBottom();
    }

    function appendTyping() {
        const div = document.createElement('div');
        div.className = 'message bot';
        div.innerHTML = `
            <div class="message-avatar"><i class="fas fa-robot"></i></div>
            <div class="message-content">
                <div class="typing-dots">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            </div>`;
        messages.appendChild(div);
        scrollBottom();
        return div;
    }

    function scrollBottom() {
        messages.scrollTop = messages.scrollHeight;
    }

    function escHtml(text) {
        if (!text) return '';
        const d = document.createElement('div');
        d.textContent = String(text);
        return d.innerHTML;
    }

    function escAttr(text) {
        return String(text).replace(/'/g, "\\'").replace(/"/g, '&quot;');
    }

    // ── Raccourci clavier ─────────────────────────────────────
    document.addEventListener('keydown', (e) => {
        if ((e.altKey || e.ctrlKey) && e.key === 'c') {
            e.preventDefault();
            window_.classList.toggle('open');
            if (window_.classList.contains('open')) {
                input.focus();
                checkHealth();
            }
        }
        if (e.key === 'Escape' && window_.classList.contains('open')) {
            window_.classList.remove('open');
        }
    });

    // Vérification périodique
    setInterval(checkHealth, 30000);
    checkHealth();

    console.log(' Chatbot ANP Legal initialisé');
});
</script>