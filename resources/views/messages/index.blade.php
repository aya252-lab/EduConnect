@extends('layouts.app')

@section('content')
<style>
    body { background: #f4f4f8 !important; }
    .msg-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #2d1b69 60%, #4c1d95 100%);
        padding: 2rem;
        color: white;
        border-radius: 0 0 12px 12px;
    }
    .msg-hero-title { font-size: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; margin-bottom: 4px; }
    .msg-hero-sub { font-size: 13px; opacity: 0.7; margin: 0; }
    .chat-wrapper { max-width: 800px; margin: 2rem auto; padding: 0 1rem; }
    .chat-box { background: white; border-radius: 16px; border: 1px solid #e5e7eb; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }

    /* Header */
    .chat-header { background: #f3f0ff; border-bottom: 1px solid #e5e7eb; padding: 1rem 1.5rem; display: flex; align-items: center; gap: 12px; }
    .chat-avatar { width: 42px; height: 42px; border-radius: 50%; background: #7c3aed; display: flex; align-items: center; justify-content: center; color: white; font-size: 18px; flex-shrink: 0; position: relative; }
    .online-dot { width: 11px; height: 11px; background: #22c55e; border-radius: 50%; border: 2px solid #f3f0ff; position: absolute; bottom: 1px; right: 1px; }
    .chat-admin-name { font-weight: 700; font-size: 15px; color: #1a1a2e; }
    .chat-admin-role { font-size: 12px; color: #6b7280; }
    .online-badge { margin-left: auto; font-size: 11px; font-weight: 600; background: #dcfce7; color: #16a34a; padding: 4px 10px; border-radius: 99px; }

    /* Messages */
    .chat-messages { padding: 1.5rem; min-height: 400px; max-height: 500px; overflow-y: auto; display: flex; flex-direction: column; gap: 12px; }
    .chat-messages::-webkit-scrollbar { width: 4px; }
    .chat-messages::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 4px; }
    .msg-bubble-wrap { display: flex; flex-direction: column; }
    .msg-bubble-wrap.sent { align-items: flex-end; }
    .msg-bubble-wrap.received { align-items: flex-start; }
    .msg-row { display: flex; align-items: flex-end; gap: 8px; }
    .msg-row.sent { flex-direction: row-reverse; }
    .mini-avatar { width: 26px; height: 26px; border-radius: 50%; background: #7c3aed; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; flex-shrink: 0; }
    .msg-bubble { max-width: 70%; padding: 10px 16px; border-radius: 18px; font-size: 14px; line-height: 1.6; }
    .msg-bubble-wrap.sent .msg-bubble { background: #7c3aed; color: white; border-bottom-right-radius: 4px; }
    .msg-bubble-wrap.received .msg-bubble { background: #f4f4f8; color: #1a1a2e; border-bottom-left-radius: 4px; border: 1px solid #e5e7eb; }
    .msg-meta { display: flex; align-items: center; gap: 5px; margin-top: 4px; padding: 0 4px; }
    .msg-time { font-size: 11px; color: #9ca3af; }
    .msg-checks { font-size: 11px; color: #7c3aed; }

    /* Typing indicator */
    .typing-wrap { display: flex; align-items: flex-end; gap: 8px; }
    .typing-bubble { background: #f4f4f8; border: 1px solid #e5e7eb; border-radius: 18px; border-bottom-left-radius: 4px; padding: 12px 16px; display: flex; gap: 5px; align-items: center; }
    .typing-dot { width: 7px; height: 7px; border-radius: 50%; background: #9ca3af; animation: typingBounce 1.2s infinite; }
    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }
    @keyframes typingBounce { 0%,80%,100%{transform:translateY(0);opacity:0.5} 40%{transform:translateY(-5px);opacity:1} }

    /* Quick replies */
    .quick-replies { display: flex; gap: 8px; flex-wrap: wrap; padding: 0 1.5rem 1rem; }
    .qr-btn { font-size: 12px; padding: 6px 14px; border: 1px solid #e5e7eb; border-radius: 99px; background: white; color: #6b7280; cursor: pointer; transition: all 0.15s; }
    .qr-btn:hover { border-color: #7c3aed; color: #7c3aed; background: #f3f0ff; }

    /* Empty state */
    .empty-chat { text-align: center; padding: 3rem 1rem; color: #6b7280; flex: 1; }
    .empty-chat i { font-size: 3rem; color: #ede9fe; display: block; margin-bottom: 1rem; }

    /* Input area */
    .chat-input-area { border-top: 1px solid #e5e7eb; padding: 1rem 1.5rem; display: flex; gap: 10px; align-items: flex-end; }
    .attach-btn { width: 38px; height: 38px; border-radius: 50%; border: 1px solid #e5e7eb; background: white; display: flex; align-items: center; justify-content: center; color: #9ca3af; cursor: pointer; flex-shrink: 0; transition: all 0.15s; }
    .attach-btn:hover { border-color: #7c3aed; color: #7c3aed; background: #f3f0ff; }
    .chat-input { flex: 1; border: 1px solid #e5e7eb; border-radius: 24px; padding: 10px 18px; font-size: 14px; outline: none; resize: none; font-family: inherit; transition: border-color 0.15s; max-height: 120px; }
    .chat-input:focus { border-color: #7c3aed; box-shadow: 0 0 0 3px rgba(124,58,237,0.1); }
    .btn-send { background: #7c3aed; color: white; border: none; border-radius: 50%; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 16px; cursor: pointer; flex-shrink: 0; transition: background 0.15s, transform 0.1s; }
    .btn-send:hover { background: #6d28d9; }
    .btn-send:active { transform: scale(0.92); }

    /* Alert */
    .alert-success-msg { background: #d1fae5; border: 1px solid #6ee7b7; color: #059669; border-radius: 10px; padding: 10px 16px; font-size: 14px; font-weight: 500; margin-bottom: 1rem; display: flex; align-items: center; gap: 8px; }
</style>

<div class="msg-hero">
    <div class="msg-hero-title"><i class="fas fa-comments"></i> Messagerie</div>
    <p class="msg-hero-sub">Contactez directement l'équipe EduConnect</p>
</div>

<div class="chat-wrapper">
    @if(session('success'))
        <div class="alert-success-msg"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    <div class="chat-box">
        {{-- Header --}}
        <div class="chat-header">
            <div class="chat-avatar">
                <i class="fas fa-headset"></i>
                <span class="online-dot"></span>
            </div>
            <div>
                <div class="chat-admin-name">Support EduConnect</div>
                <div class="chat-admin-role">Équipe administrative</div>
            </div>
            <span class="online-badge">En ligne</span>
        </div>

        {{-- Messages --}}
        <div class="chat-messages" id="chatMessages">
            @if($messages->isEmpty())
                <div class="empty-chat" id="emptyState">
                    <i class="fas fa-comments"></i>
                    <p>Aucun message pour le moment.<br>Envoyez votre premier message à l'équipe EduConnect !</p>
                </div>
            @else
                @foreach($messages as $msg)
                    @php $isSent = $msg->from_user_id === Auth::id(); @endphp
                    <div class="msg-bubble-wrap {{ $isSent ? 'sent' : 'received' }}">
                        <div class="msg-row {{ $isSent ? 'sent' : '' }}">
                            @if(!$isSent)
                                <div class="mini-avatar"><i class="fas fa-headset" style="font-size:11px;"></i></div>
                            @endif
                            <div class="msg-bubble">{{ $msg->contenu }}</div>
                        </div>
                        <div class="msg-meta">
                            <span class="msg-time">{{ $msg->created_at->format('d/m H:i') }}</span>
                            @if($isSent)
                                <span class="msg-checks"><i class="fas fa-check-double"></i></span>
                            @endif
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        {{-- Quick replies: always rendered, JS controls visibility --}}
        <div class="quick-replies" id="quickReplies" style="display:none;">
            <button class="qr-btn" onclick="fillInput('Comment soumettre ma candidature ?')">📋 Soumettre une candidature</button>
            <button class="qr-btn" onclick="fillInput('Quels sont les délais de réponse ?')">⏱ Délais de réponse</button>
            <button class="qr-btn" onclick="fillInput('J\'ai besoin d\'aide avec mon dossier.')">📁 Aide avec mon dossier</button>
        </div>

        {{-- Input --}}
        <div class="chat-input-area">
            <button class="attach-btn" type="button" title="Joindre un fichier">
                <i class="fas fa-paperclip"></i>
            </button>
            <form action="{{ route('messages.envoyer') }}" method="POST" style="display:flex; gap:10px; flex:1; align-items:flex-end;" id="msgForm">
                @csrf
                <textarea
                    name="contenu"
                    id="msgInput"
                    class="chat-input"
                    placeholder="Écrivez votre message..."
                    rows="1"
                    required
                    onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();this.form.submit();}"
                    oninput="autoResize(this)"
                ></textarea>
                <button type="submit" class="btn-send"><i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </div>
</div>

<script>
    const chatBox = document.getElementById('chatMessages');
    const quickReplies = document.getElementById('quickReplies');

    // Scroll to bottom
    chatBox.scrollTop = chatBox.scrollHeight;

    // Show quick replies only if no messages exist
    const hasMessages = chatBox.querySelectorAll('.msg-bubble-wrap').length > 0;
    if (!hasMessages) quickReplies.style.display = 'flex';

    // Auto-resize textarea
    function autoResize(el) {
        el.style.height = 'auto';
        el.style.height = Math.min(el.scrollHeight, 120) + 'px';
    }

    // Fill input from quick reply
    function fillInput(text) {
        const input = document.getElementById('msgInput');
        input.value = text;
        input.focus();
        quickReplies.style.display = 'none';
    }
</script>
@endsection