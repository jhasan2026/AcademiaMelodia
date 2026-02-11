<?php

use App\Http\Controllers\ConversationController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/chat/users', [ConversationController::class, 'searchUsers'])->name('chat.users.search');

    Route::post('/chat/conversations/direct', [ConversationController::class, 'direct'])->name('chat.conversations.direct');
    Route::get('/chat/conversations/{conversation}', [ConversationController::class, 'show'])->name('chat.conversations.show');

    Route::post('/chat/conversations/{conversation}/messages', [MessageController::class, 'store'])->name('chat.messages.store');
    Route::post('/chat/conversations/{conversation}/read', [MessageController::class, 'markRead'])->name('chat.conversations.read');
    Route::post('/chat/conversations/{conversation}/typing', [MessageController::class, 'typing'])->name('chat.conversations.typing');

    Route::delete('/chat/messages/{message}', [MessageController::class, 'destroy'])->name('chat.messages.destroy');
});
