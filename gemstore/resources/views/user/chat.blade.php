@extends('layouts.user')

@section('content')



<style>
    .chat-area {
        background-color: #F3E8FF; /* pastel ungu */
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        height: 75vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .chat-header {
        background-color: #6D28D9; /* ungu tua lembut */
        color: white;
        padding: 1rem;
        font-weight: bold;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        font-size: 1.1rem;
    }

    .chat-messages {
        flex: 1;
        padding: 1rem;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        background-color: #EDE9FE; /* ungu muda */
    }

    .chat-bubble {
        padding: 0.6rem 0.9rem;
        border-radius: 16px;
        margin-bottom: 8px;
        max-width: 70%;
        word-wrap: break-word;
        display: inline-block;
        font-size: 0.95rem;
        line-height: 1.4;
    }

    /* User = pink gelap */
    .from-user {
        background-color: #FF4F82;
        color: white;
        align-self: flex-end;
        border-bottom-right-radius: 0;
        box-shadow: 0 2px 6px rgba(255, 79, 130, 0.4);
    }

    /* Admin = ungu pastel */
    .from-admin {
        background-color: #DDD6FE;
        color: black;
        align-self: flex-start;
        border-bottom-left-radius: 0;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .chat-time {
        font-size: 0.75rem;
        opacity: 0.6;
        text-align: right;
        margin-top: 4px;
    }

    .chat-form {
        display: flex;
        padding: 1rem;
        gap: 0.5rem;
        background-color: #F3E8FF;
        border-top: 1px solid #d3c6f7;
    }

    .chat-form input[type="text"] {
        flex: 1;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        border: 1px solid #c4b5fd;
        background: white;
    }

    /* Tombol kirim = toska gelap */
    .chat-form button {
        background-color: #008B8B;
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-weight: 600;
    }
    .chat-form button:hover {
        background-color: #007373;
    }

    /* Quick buttons = pastel ungu */
    .chatbot-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        padding: 1rem;
        background: #EDE9FE;
        border-bottom: 1px solid #d3c6f7;
    }

    .chatbot-buttons button {
        background-color: #D8B4FE;
        border: none;
        padding: 0.4rem 0.8rem;
        border-radius: 999px;
        font-weight: 600;
        color: black;
        cursor: pointer;
    }

    .chatbot-buttons button:hover {
        background-color: #C084FC;
    }
</style>

<div class="max-w-4xl mx-auto">
    <div class="chat-area">
        <!-- Header -->
        <div class="chat-header">💬 Chat dengan Admin</div>

        <!-- Chatbot Quick Questions -->
        <div class="chatbot-buttons">
            <button onclick="askChatbot('Bagaimana status pesanan saya?')">📦 Cek Status Pesanan</button>
            <button onclick="askChatbot('Bagaimana cara membayar?')">💳 Cara Pembayaran</button>
            <button onclick="askChatbot('Bagaimana cara menghubungi admin?')">📞 Kontak Admin</button>
            <button onclick="askChatbot('Ada promo?')">🎁 Promo & Diskon</button>
        </div>

        <!-- Messages -->
        <div class="chat-messages" id="chat-box">
            @forelse ($messages as $msg)
                <div class="chat-bubble {{ $msg->sender_id === auth()->id() ? 'from-user' : 'from-admin' }}">
                    <div>{{ $msg->message }}</div>
                    <div class="chat-time">{{ $msg->created_at->format('H:i') }}</div>
                </div>
            @empty
                <p class="text-gray-600">Belum ada pesan.</p>
            @endforelse
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('user.chat.send') }}" class="chat-form">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $admin->id }}">
            <input type="text" name="message" placeholder="Tulis pesan..." required>
            <button type="submit">Kirim</button>
        </form>
    </div>
</div>

<script>
    const chatBox = document.getElementById('chat-box');
    if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;

    function askChatbot(question) {
        const userBubble = document.createElement('div');
        userBubble.className = 'chat-bubble from-user';
        userBubble.innerHTML = `<div>${question}</div>`;
        chatBox.appendChild(userBubble);

        fetch("{{ route('user.chat.send') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                receiver_id: "{{ $admin->id }}",
                message: question
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const botBubble = document.createElement('div');
                botBubble.className = 'chat-bubble from-admin';
                botBubble.innerHTML = `<div>${data.message}</div><div class="chat-time">${data.time}</div>`;
                chatBox.appendChild(botBubble);
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        });
    }
</script>

@endsection
