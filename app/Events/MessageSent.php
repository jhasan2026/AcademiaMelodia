<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public function __construct(public Message $message)
    {
        $this->message->load(['sender:id,first_name,last_name', 'attachments']);
    }

    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('conversations.' . $this->message->conversation_id);
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'uuid' => $this->message->uuid,
            'conversation_id' => $this->message->conversation_id,
            'sender' => [
                'id' => $this->message->sender->id,
                'name' => $this->message->sender->first_name.' '.$this->message->sender->last_name,
            ],
            'body' => $this->message->body,
            'type' => $this->message->type,
            'edited_at' => optional($this->message->edited_at)->toISOString(),
            'created_at' => $this->message->created_at->toISOString(),
            'attachments' => $this->message->attachments->map(fn($a) => [
                'id' => $a->id,
                'url' => $a->url(),
                'original_name' => $a->original_name,
                'mime_type' => $a->mime_type,
                'size' => $a->size,
            ]),
        ];
    }
}
