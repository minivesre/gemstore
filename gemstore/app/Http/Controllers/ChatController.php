<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Message;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            // Ambil semua user role 'user' dan urutkan berdasarkan pesan terakhir
            $users = User::where('role', 'user')
                ->with(['messages' => function ($q) use ($user) {
                    $q->where(function ($query) use ($user) {
                        $query->where('sender_id', $user->id)
                              ->orWhere('receiver_id', $user->id);
                    })->latest();
                }])
                ->get()
                ->sortByDesc(function ($u) {
                    return optional($u->messages->first())->created_at;
                });

            $selectedUser = null;
            $messages = collect();

            if ($request->has('user_id')) {
                $selectedUser = User::findOrFail($request->user_id);

                // Tandai semua pesan dari user ini ke admin sebagai sudah dibaca
                Message::where('sender_id', $selectedUser->id)
                    ->where('receiver_id', $user->id)
                    ->where('is_read', false)
                    ->update(['is_read' => true]);

                // Ambil semua pesan chat antara admin dan user
                $messages = Message::where(function ($query) use ($selectedUser, $user) {
                        $query->where('sender_id', $user->id)
                              ->where('receiver_id', $selectedUser->id);
                    })
                    ->orWhere(function ($query) use ($selectedUser, $user) {
                        $query->where('sender_id', $selectedUser->id)
                              ->where('receiver_id', $user->id);
                    })
                    ->with('sender', 'receiver')
                    ->orderBy('created_at')
                    ->get();
            }

            return view('admin.chat', compact('users', 'selectedUser', 'messages'));
        } else {
            // Kalau role user, otomatis chat dengan admin pertama
            $admin = User::where('role', 'admin')->first();

            // Tandai pesan dari admin sebagai sudah dibaca
            Message::where('sender_id', $admin->id)
                ->where('receiver_id', $user->id)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            // Ambil semua pesan antara user & admin
            $messages = Message::where(function ($query) use ($user, $admin) {
                    $query->where('sender_id', $user->id)
                          ->where('receiver_id', $admin->id);
                })
                ->orWhere(function ($query) use ($user, $admin) {
                    $query->where('sender_id', $admin->id)
                          ->where('receiver_id', $user->id);
                })
                ->with('sender', 'receiver')
                ->orderBy('created_at')
                ->get();

            return view('user.chat', compact('messages', 'admin'));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message'     => 'required|string'
        ]);

        $message = Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message'     => $request->message,
            'is_read'     => false
        ]);

        // Jika request dari AJAX, balikan JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message->message,
                'time'    => $message->created_at->format('H:i')
            ]);
        }

        // Jika dari form biasa, redirect back
        return redirect()->back();
    }
}
