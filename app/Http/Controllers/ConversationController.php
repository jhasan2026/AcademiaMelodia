<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConversationController extends Controller
{
    public function searchUsers(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $me = $request->user();

        $users = \App\Models\User::query()
            ->where('id', '!=', $me->id)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('first_name', 'like', "%{$q}%")
                        ->orWhere('last_name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->with(['student:id,user_id,profile_pic', 'instructor:id,user_id,profile_pic'])
            ->limit(15)
            ->get()
            ->map(fn($u) => [
                'id' => $u->id,
                'name' => $u->full_name,
                'email' => $u->email,
                'avatar_url' => $u->avatar_url,
            ]);

        return response()->json(['data' => $users]);
    }


    // Create or open a direct (1:1) conversation
    public function direct(Request $request)
    {
        $request->validate([
            'user_id' => ['required','integer','exists:users,id'],
        ]);

        $me = $request->user();
        $otherId = (int) $request->input('user_id');

        if ($otherId === $me->id) abort(422, 'Cannot chat with yourself.');

        $conversationId = DB::transaction(function () use ($me, $otherId) {
            // Find existing direct conversation containing exactly these 2 users.
            $existing = Conversation::query()
                ->where('is_group', false)
                ->whereHas('participants', fn($q) => $q->whereKey($me->id))
                ->whereHas('participants', fn($q) => $q->whereKey($otherId))
                ->withCount('participants')
                ->get()
                ->firstWhere('participants_count', 2);

            if ($existing) return $existing->id;

            $c = Conversation::create([
                'is_group' => false,
                'created_by' => $me->id,
                'last_message_at' => now(),
            ]);

            $c->participants()->attach([
                $me->id => ['role' => 'member', 'last_read_at' => now()],
                $otherId => ['role' => 'member', 'last_read_at' => null],
            ]);

            return $c->id;
        });

        return response()->json(['conversation_id' => $conversationId]);
    }

    public function show(Request $request, Conversation $conversation)
    {
        $me = $request->user();

        abort_unless(
            $conversation->participants()->whereKey($me->id)->exists(),
            403
        );

        $conversation->load(['participants:id,first_name,last_name']);

        $messages = $conversation->messages()
            ->with(['sender:id,first_name,last_name', 'attachments'])
            ->latest()
            ->limit(50)
            ->get()
            ->reverse()
            ->values();

        return response()->json([
            'conversation' => [
                'id' => $conversation->id,
                'is_group' => $conversation->is_group,
                'name' => $conversation->is_group
                    ? ($conversation->name ?? 'Group')
                    : $conversation->participants->firstWhere('id', '!=', $me->id)?->first_name . ' ' .
                    $conversation->participants->firstWhere('id', '!=', $me->id)?->last_name,
                'participants' => $conversation->participants->map(fn($u) => [
                    'id' => $u->id,
                    'name' => $u->first_name.' '.$u->last_name,
                ]),
            ],
            'messages' => $messages->map(fn($m) => [
                'id' => $m->id,
                'uuid' => $m->uuid,
                'sender_id' => $m->sender_id,
                'sender_name' => $m->sender->first_name.' '.$m->sender->last_name,
                'body' => $m->body,
                'type' => $m->type,
                'edited_at' => optional($m->edited_at)->toISOString(),
                'created_at' => $m->created_at->toISOString(),
                'attachments' => $m->attachments->map(fn($a) => [
                    'id' => $a->id,
                    'url' => $a->url(),
                    'original_name' => $a->original_name,
                    'mime_type' => $a->mime_type,
                    'size' => $a->size,
                ]),
            ]),
            'me' => ['id' => $me->id],
        ]);
    }
}
