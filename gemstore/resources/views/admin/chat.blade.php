@extends('layouts.admin')

@section('content')

<style>
    .chat-container {
        height: 75vh;
        display: flex;
        border-radius: 14px;
        background: #fff;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    }

    .sidebar {
        width: 28%;
        background: #f9fafb;
        padding: 1rem;
        border-right: 1px solid #e5e7eb;
        overflow-y: auto;
    }

    .sidebar h4 {
        margin-bottom: 1rem;
        font-size: 1.05rem;
        font-weight: bold;
        color: #374151;
    }

    .user-link {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.65rem 0.9rem;
        border-radius: 10px;
        color: #111827;
        font-size: 0.95rem;
        margin-bottom: 0.4rem;
        transition: 0.25s;
        text-decoration: none;
    }

    .user-link.active {
        background-color: #dbeafe;
        font-weight: 600;
        color: #1e3a8a;
    }

    .user-link:hover {
        background-color: #e0f2fe;
    }

    .badge-unread {
        background-color: #ef4444;
        color: white;
        font-size: 0.7rem;
        padding: 0.2rem 0.55rem;
        border-radius: 9999px;
        min-width: 20px;
        text-align: center;
        font-weight: 600;
    }

    .chat-area {
        flex: 1;
        background-color: #f9fafb;
        display: flex;
        flex-direction: column;
    }

    .chat-header {
        background: linear-gradient(90deg, #007aff, #0061c7);
        color: white;
        padding: 0.9rem 1rem;
        font-weight: 600;
        font-size: 1rem;
        display: flex;
        align-items: center;
    }

    .chat-messages {
        flex: 1;
        padding: 1rem 1.3rem;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
    }

    .chat-bubble {
        padding: 0.7rem 1rem;
        border-radius: 18px;
        max-width: 70%;
        word-wrap: break-word;
        font-size: 0.92rem;
        line-height: 1.4;
        position: relative;
        animation: fadeIn 0.2s ease-in-out;
    }

    .from-admin {
        background-color: #007aff;
        color: white;
        align-self: flex-end;
        border-bottom-right-radius: 6px;
        margin-left: auto;
    }

    .from-user {
        background-color: #e5e5ea;
        color: black;
        align-self: flex-start;
        border-bottom-left-radius: 6px;
        margin-right: auto;
    }

    .chat-time {
        font-size: 0.7rem;
        opacity: 0.6;
        margin-top: 3px;
        text-align: right;
    }

    .chat-form {
        display: flex;
        padding: 0.8rem 1rem;
        gap: 0.6rem;
        background-color: #f1f5f9;
        border-top: 1px solid #e5e7eb;
    }

    .chat-form input[type="text"] {
        flex: 1;
        padding: 0.6rem 1rem;
        border-radius: 20px;
        border: 1px solid #cbd5e1;
        background: white;
        transition: 0.2s;
    }

    .chat-form input[type="text"]:focus {
        outline: none;
        border-color: #007aff;
        box-shadow: 0 0 0 2px rgba(0,122,255,0.25);
    }

    .chat-form button {
        background-color: #007aff;
        color: white;
        border: none;
        padding: 0.55rem 1.1rem;
        border-radius: 20px;
        font-weight: 500;
        transition: 0.3s;
    }

    .chat-form button:hover {
        background-color: #005bbb;
    }
</style>

<div class="chat-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h4>👥 Daftar User</h4>
        @foreach($users as $u)
            <a href="{{ route('admin.users.chat', ['user_id' => $u->id]) }}"
               class="user-link {{ request('user_id') == $u->id ? 'active' : '' }}">
                <span>{{ $u->name }}</span>

                @php
                    $unread = \App\Models\Message::where('sender_id', $u->id)
                        ->where('receiver_id', auth()->id())
                        ->where('is_read', false)
                        ->count();
                @endphp

                @if($unread > 0)
                    <span class="badge-unread">{{ $unread }}</span>
                @endif
            </a>
        @endforeach
    </div>

    <!-- Chat Area -->
    <div class="chat-area">
        @if ($selectedUser)
            <div class="chat-header">💬 Chat dengan {{ $selectedUser->name }}</div>

            <div class="chat-messages" id="chat-box">
                @forelse($messages as $msg)
                    <div class="chat-bubble {{ $msg->sender_id == auth()->id() ? 'from-admin' : 'from-user' }}">
                        <div>{{ $msg->message }}</div>
                        <div class="chat-time">{{ $msg->created_at->format('H:i') }}</div>
                    </div>
                @empty
                    <p class="text-gray-600 italic">Belum ada pesan.</p>
                @endforelse
            </div>

            <form action="{{ route('admin.users.chat.send') }}" method="POST" class="chat-form">
                @csrf
                <input type="hidden" name="receiver_id" value="{{ $selectedUser->id }}">
                <input type="text" name="message" placeholder="Ketik pesan..." required>
                <button type="submit">Kirim</button>
            </form>
        @else
            <div class="flex items-center justify-center h-full text-gray-600">
                <p>Pilih user di sebelah kiri untuk mulai chat.</p>
            </div>
        @endif
    </div>
</div>

<script>
    const chatBox = document.getElementById('chat-box');
    if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
</script>

@endsection
