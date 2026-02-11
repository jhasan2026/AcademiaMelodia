<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $conversations = Conversation::query()
            ->whereHas('participants', fn($q) => $q->whereKey($user->id))
            ->with([
                'participants:id,first_name,last_name',
                'latestMessage.sender:id,first_name,last_name'
            ])
            ->orderByDesc('last_message_at')
            ->get();

        return view('chat.index', [
            'conversations' => $conversations,
            'me' => $user,
        ]);
    }
}
