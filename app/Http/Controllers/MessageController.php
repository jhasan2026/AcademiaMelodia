<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Events\UserTyping;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MessageController extends Controller
{
    public function store(Request $request, Conversation $conversation)
    {
        $me = $request->user();

        abort_unless($conversation->participants()->whereKey($me->id)->exists(), 403);

        $request->validate([
            'body' => ['nullable','string','max:10000'],
            'files.*' => ['nullable','file','max:20480'], // 20MB
        ]);

        if (!$request->filled('body') && !$request->hasFile('files')) {
            return response()->json(['message' => 'Empty message.'], 422);
        }

        $message = DB::transaction(function () use ($request, $conversation, $me) {
            $type = $request->hasFile('files') ? 'file' : 'text';

            $m = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $me->id,
                'body' => $request->input('body'),
                'type' => $type,
            ]);

            if ($request->hasFile('files')) {
                foreach ($request->file('files', []) as $file) {
                    $path = $file->store("chat/{$conversation->id}", 'public');
                    MessageAttachment::create([
                        'message_id' => $m->id,
                        'disk' => 'public',
                        'path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getClientMimeType(),
                        'size' => $file->getSize(),
                    ]);
                }
            }

            $conversation->update(['last_message_at' => now()]);

            // bump my read marker
            $conversation->participants()->updateExistingPivot($me->id, [
                'last_read_at' => now(),
            ]);

            return $m->load(['sender:id,first_name,last_name','attachments']);
        });

        broadcast(new MessageSent($message))->toOthers();

        return response()->json(['ok' => true]);
    }

    public function markRead(Request $request, Conversation $conversation)
    {
        $me = $request->user();
        abort_unless($conversation->participants()->whereKey($me->id)->exists(), 403);

        $conversation->participants()->updateExistingPivot($me->id, [
            'last_read_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }

    public function typing(Request $request, Conversation $conversation)
    {
        $me = $request->user();
        abort_unless($conversation->participants()->whereKey($me->id)->exists(), 403);

        $request->validate([
            'is_typing' => ['required','boolean'],
        ]);

        $userName = $me->first_name.' '.$me->last_name;

        broadcast(new UserTyping(
            conversationId: $conversation->id,
            userId: $me->id,
            userName: $userName,
            isTyping: (bool) $request->boolean('is_typing')
        ))->toOthers();

        return response()->json(['ok' => true]);
    }

    public function destroy(Request $request, Message $message)
    {
        $me = $request->user();
        $message->load('conversation');

        abort_unless($message->conversation->participants()->whereKey($me->id)->exists(), 403);
        abort_unless($message->sender_id === $me->id, 403); // only sender can delete

        // soft delete
        $message->delete();

        return response()->json(['ok' => true]);
    }
}
