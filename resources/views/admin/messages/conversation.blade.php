@extends('layouts.app')

@section('content')

<style>
    :root {
        --edu-violet: #7c3aed;
        --edu-violet-light: #f3f0ff;
        --edu-violet-dark: #6d28d9;
        --edu-border: #e5e7eb;
        --edu-bg: #f4f4f8;
        --edu-text: #1a1a2e;
        --edu-muted: #6b7280;
    }
    body { background: var(--edu-bg) !important; }
    .admin-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #2d1b69 60%, #4c1d95 100%);
        padding: 1.5rem 2rem; color: white;
        display: flex; align-items: center; gap: 1rem;
    }
    .chat-container {
        max-width: 750px; margin: 2rem auto;
        background: white; border-radius: 16px;
        border: 1px solid var(--edu-border);
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        overflow: hidden;
    }
    .chat-messages {
        padding: 1.5rem; height: 450px;
        overflow-y: auto; display: flex;
        flex-direction: column; gap: 12px;
    }
    .msg-bubble {
        max-width: 70%; padding: 10px 14px;
        border-radius: 16px; font-size: 14px; line-height: 1.5;
    }
    .msg-admin {
        background: var(--edu-violet); color: white;
        border-bottom-right-radius: 4px;
        align-self: flex-end;
    }
    .msg-etudiant {
        background: var(--edu-violet-light); color: var(--edu-text);
        border-bottom-left-radius: 4px;
        align-self: flex-start;
    }
    .msg-time {
        font-size: 11px; opacity: 0.6; margin-top: 4px;
    }
    .chat-input {
        border-top: 1px solid var(--edu-border);
        padding: 1rem 1.5rem;
        display: flex; gap: 10px; align-items: flex-end;
    }
    .chat-input textarea {
        flex: 1; border: 2px solid var(--edu-border);
        border-radius: 12px; padding: 10px 14px;
        font-size: 14px; resize: none;
        transition: border-color 0.15s;
    }
    .chat-input textarea:focus {
        border-color: var(--edu-violet);
        box-shadow: 0 0 0 3px rgba(124,58,237,0.1);
        outline: none;
    }
    .btn-send {
        background: var(--edu-violet); color: white;
        border: none; border-radius: 12px;
        padding: 10px 20px; font-size: 14px;
        font-weight: 600; cursor: pointer;
        transition: background 0.15s;
        white-space: nowrap;
    }
    .btn-send:hover { background: var(--edu-violet-dark); }
    .btn-retour {
        background: rgba(255,255,255,0.15); color: white;
        border: none; border-radius: 20px;
        padding: 6px 16px; font-size: 13px;
        text-decoration: none; transition: 0.15s;
    }
    .btn-retour:hover { background: rgba(255,255,255,0.25); color: white; }
    .empty-chat {
        text-align: center; color: var(--edu-muted);
        font-size: 13px; margin: auto;
    }
</style>

{{-- Hero --}}
<div class="admin-hero">
    <a href="{{ route('admin.messages.index') }}" class="btn-retour">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div class="avatar" style="width:40px; height:40px; border-radius:50%;
         background:rgba(255,255,255,0.2); display:flex; align-items:center;
         justify-content:center; font-size:16px;">
        <i class="fas fa-user"></i>
    </div>
    <div>
        <div style="font-weight:700; font-size:16px;">{{ $user->name }}</div>
        <div style="font-size:12px; opacity:0.7;">{{ $user->email }}</div>
    </div>
</div>

<div class="container py-3">
    <div class="chat-container">

        {{-- Messages --}}
        <div class="chat-messages" id="chatMessages">
            @if($messages->isEmpty())
            <div class="empty-chat">
                <i class="fas fa-comment-dots fa-2x mb-2 d-block" style="opacity:0.3;"></i>
                Commencez la conversation avec {{ $user->name }}
            </div>
            @else
            @foreach($messages as $msg)
            <div class="d-flex flex-column {{ $msg->from_user_id === Auth::id() ? 'align-items-end' : 'align-items-start' }}">
                <div class="msg-bubble {{ $msg->from_user_id === Auth::id() ? 'msg-admin' : 'msg-etudiant' }}">
                    {{ $msg->contenu }}
                </div>
                <div class="msg-time px-1">
                    {{ $msg->created_at->format('d/m/Y H:i') }}
                </div>
            </div>
            @endforeach
            @endif
        </div>

        {{-- Input --}}
        <div class="chat-input">
            <form action="{{ route('admin.messages.envoyer', $user->id) }}"
                  method="POST" style="display:contents;">
                @csrf
                <textarea name="contenu" rows="2"
                          placeholder="Écrire un message..." required></textarea>
                <button type="submit" class="btn-send">
                    <i class="fas fa-paper-plane me-1"></i> Envoyer
                </button>
            </form>
        </div>

    </div>
</div>

<script>
    // Auto-scroll vers le bas
    const chat = document.getElementById('chatMessages');
    if(chat) chat.scrollTop = chat.scrollHeight;
</script>

@endsection