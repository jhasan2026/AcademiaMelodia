<x-layout>
    <x-slot:heading>
        Chat
    </x-slot:heading>

    <div
        x-data="chatApp({
            meId: {{ (int)$me->id }},
            initialConversations: @js($conversations->map(function($c) use ($me) {
                $other = $c->participants->firstWhere('id', '!=', $me->id);
                $title = $c->is_group
                    ? ($c->name ?? 'Group')
                    : (($other?->first_name ?? 'User').' '.($other?->last_name ?? ''));

                return [
                    'id' => $c->id,
                    'title' => trim($title),
                    'is_group' => $c->is_group,
                    'last_message_at' => optional($c->last_message_at)->toISOString(),
                    'preview' => optional($c->latestMessage)->body,
                ];
            })->values())
        })"
        class="h-[calc(100vh-10rem)]"
    >
        <div class="grid grid-cols-12 h-full rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm">
            <!-- Sidebar -->
            <aside class="col-span-4 lg:col-span-3 border-r border-slate-200 flex flex-col">
                <div class="p-4 border-b border-slate-200">
                    <div class="flex items-center gap-2">
                        <div class="relative w-full">
                            <input
                                x-model.debounce.300ms="userSearch"
                                @input="searchUsers"
                                type="text"
                                placeholder="Search users to start chat…"
                                class="w-full rounded-xl border-slate-200 focus:border-slate-400 focus:ring-0"
                            />
                            <div x-show="userResults.length" class="absolute z-20 mt-2 w-full rounded-xl border border-slate-200 bg-white shadow-lg overflow-hidden">
                                <template x-for="u in userResults" :key="u.id">
                                    <button
                                        type="button"
                                        @click="startDirect(u.id)"
                                        class="w-full text-left px-4 py-3 hover:bg-slate-50"
                                    >
                                        <div class="font-medium text-slate-800" x-text="u.name"></div>
                                        <div class="text-xs text-slate-500" x-text="u.email"></div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex-1 overflow-auto">
                    <template x-for="c in conversations" :key="c.id">
                        <button
                            class="w-full text-left px-4 py-3 border-b border-slate-100 hover:bg-slate-50"
                            :class="activeConversationId === c.id ? 'bg-slate-50' : ''"
                            @click="openConversation(c.id)"
                        >
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="font-semibold text-slate-800 truncate" x-text="c.title"></div>
                                    <div class="text-sm text-slate-500 truncate" x-text="c.preview ?? '—'"></div>
                                </div>
                                <div class="text-xs text-slate-400 whitespace-nowrap" x-text="formatTime(c.last_message_at)"></div>
                            </div>
                        </button>
                    </template>

                    <div x-show="!conversations.length" class="p-6 text-sm text-slate-500">
                        No conversations yet. Search a user above to start.
                    </div>
                </div>
            </aside>

            <!-- Main Chat -->
            <main class="col-span-8 lg:col-span-9 flex flex-col">
                <!-- Header -->
                <div class="p-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <div class="text-lg font-bold text-slate-800" x-text="activeTitle ?? 'Select a chat'"></div>
                        <div class="text-xs text-slate-500" x-show="typingText" x-text="typingText"></div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm"
                            @click="markRead"
                            :disabled="!activeConversationId"
                        >
                            Mark read
                        </button>
                    </div>
                </div>

                <!-- Messages -->
                <div class="flex-1 overflow-auto p-4 bg-slate-50" x-ref="messagePane">
                    <template x-if="!activeConversationId">
                        <div class="h-full flex items-center justify-center text-slate-500">
                            Pick a conversation from the left.
                        </div>
                    </template>

                    <template x-for="m in messages" :key="m.uuid">
                        <div class="mb-3 flex" :class="m.sender_id === meId ? 'justify-end' : 'justify-start'">
                            <div class="max-w-[80%] rounded-2xl px-4 py-2 shadow-sm"
                                 :class="m.sender_id === meId ? 'bg-slate-900 text-white' : 'bg-white text-slate-900 border border-slate-200'">
                                <div class="text-xs opacity-70 mb-1" x-show="m.sender_id !== meId" x-text="m.sender_name"></div>

                                <template x-if="m.type === 'text'">
                                    <div class="whitespace-pre-wrap break-words" x-text="m.body"></div>
                                </template>

                                <template x-if="m.type !== 'text'">
                                    <div>
                                        <div class="whitespace-pre-wrap break-words" x-show="m.body" x-text="m.body"></div>
                                        <div class="mt-2 space-y-2">
                                            <template x-for="a in (m.attachments ?? [])" :key="a.id">
                                                <a class="block text-sm underline"
                                                   :href="a.url"
                                                   target="_blank"
                                                   rel="noreferrer"
                                                   x-text="a.original_name"></a>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <div class="mt-1 text-[11px] opacity-70 flex items-center justify-end gap-2">
                                    <span x-text="formatTime(m.created_at)"></span>
                                    <span x-show="m.edited_at">(edited)</span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Composer -->
                <div class="p-4 border-t border-slate-200 bg-white">
                    <form class="flex items-end gap-2" @submit.prevent="sendMessage">
                        <div class="flex-1">
                            <textarea
                                x-model="draft"
                                @input="emitTyping(true)"
                                @blur="emitTyping(false)"
                                rows="1"
                                placeholder="Type a message…"
                                class="w-full resize-none rounded-2xl border-slate-200 focus:border-slate-400 focus:ring-0"
                            ></textarea>
                            <div class="mt-2 flex items-center gap-2">
                                <input type="file" multiple @change="handleFiles($event)" class="text-sm" />
                                <template x-if="files.length">
                                    <div class="text-xs text-slate-500" x-text="files.length + ' file(s) selected'"></div>
                                </template>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="px-4 py-3 rounded-2xl bg-slate-900 text-white hover:bg-slate-800 disabled:opacity-50"
                            :disabled="!activeConversationId || sending"
                        >
                            <span x-show="!sending">Send</span>
                            <span x-show="sending">Sending…</span>
                        </button>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <script>
        function chatApp({ meId, initialConversations }) {
            return {
                meId,
                conversations: initialConversations ?? [],
                activeConversationId: null,
                activeTitle: null,
                messages: [],
                draft: '',
                files: [],
                sending: false,

                userSearch: '',
                userResults: [],

                typingText: '',
                typingTimer: null,
                lastTypingSentAt: 0,

                // ✅ changed: /api/chat -> /chat
                async searchUsers() {
                    const q = this.userSearch.trim();
                    if (!q) { this.userResults = []; return; }

                    const res = await fetch(`/chat/users?q=${encodeURIComponent(q)}`, {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });

                    const json = await res.json().catch(() => ({}));
                    this.userResults = json.data ?? [];
                },

                // ✅ changed: /api/chat -> /chat
                async startDirect(userId) {
                    this.userResults = [];
                    this.userSearch = '';

                    const res = await fetch(`/chat/conversations/direct`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({ user_id: userId })
                    });

                    const json = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        alert(json.message || `Failed (${res.status})`);
                        return;
                    }

                    await this.openConversation(json.conversation_id);
                },

                // ✅ changed: /api/chat -> /chat
                async openConversation(conversationId) {
                    this.activeConversationId = conversationId;

                    const res = await fetch(`/chat/conversations/${conversationId}`, {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });

                    const json = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        alert(json.message || `Failed (${res.status})`);
                        return;
                    }

                    this.activeTitle = json.conversation?.name ?? 'Chat';
                    this.messages = json.messages ?? [];

                    const last = this.messages[this.messages.length - 1];
                    const idx = this.conversations.findIndex(c => c.id === conversationId);
                    if (idx >= 0 && last) {
                        this.conversations[idx].preview = last.body ?? (last.type !== 'text' ? 'Attachment' : '');
                        this.conversations[idx].last_message_at = last.created_at;
                    }

                    this.scrollToBottom();
                    this.attachRealtime(conversationId);
                    await this.markRead();
                },

                scrollToBottom() {
                    this.$nextTick(() => {
                        const el = this.$refs.messagePane;
                        if (el) el.scrollTop = el.scrollHeight;
                    });
                },

                handleFiles(e) {
                    this.files = Array.from(e.target.files || []);
                },

                // ✅ fixed: never stuck on Sending… (finally)
                // ✅ changed: /api/chat -> /chat
                async sendMessage() {
                    if (!this.activeConversationId) return;
                    if (!this.draft.trim() && !this.files.length) return;

                    this.sending = true;

                    try {
                        const fd = new FormData();
                        fd.append('body', this.draft);
                        for (const f of this.files) fd.append('files[]', f);

                        const res = await fetch(`/chat/conversations/${this.activeConversationId}/messages`, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            },
                            credentials: 'same-origin',
                            body: fd
                        });

                        const json = await res.json().catch(() => ({}));
                        if (!res.ok) {
                            throw new Error(json.message || `Failed (${res.status})`);
                        }

                        this.draft = '';
                        this.files = [];
                        await this.refreshActive();
                        this.emitTyping(false);

                    } catch (e) {
                        alert(e.message || 'Failed to send message.');
                    } finally {
                        this.sending = false;
                    }
                },

                // ✅ changed: /api/chat -> /chat
                async refreshActive() {
                    if (!this.activeConversationId) return;

                    const res = await fetch(`/chat/conversations/${this.activeConversationId}`, {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });

                    const json = await res.json().catch(() => ({}));
                    if (!res.ok) return;

                    this.messages = json.messages ?? [];
                    this.scrollToBottom();

                    const last = this.messages[this.messages.length - 1];
                    const idx = this.conversations.findIndex(c => c.id === this.activeConversationId);
                    if (idx >= 0 && last) {
                        this.conversations[idx].preview = last.body ?? (last.type !== 'text' ? 'Attachment' : '');
                        this.conversations[idx].last_message_at = last.created_at;
                    }
                },

                // ✅ changed: /api/chat -> /chat
                async markRead() {
                    if (!this.activeConversationId) return;

                    await fetch(`/chat/conversations/${this.activeConversationId}/read`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({})
                    });
                },

                // ✅ changed: /api/chat -> /chat
                async emitTyping(isTyping) {
                    if (!this.activeConversationId) return;

                    const now = Date.now();
                    if (isTyping && now - this.lastTypingSentAt < 1200) return;
                    this.lastTypingSentAt = now;

                    await fetch(`/chat/conversations/${this.activeConversationId}/typing`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({ is_typing: !!isTyping })
                    });
                },

                attachRealtime(conversationId) {
                    if (!window.Echo) return;

                    if (this._channelName) {
                        window.Echo.leave(this._channelName);
                    }

                    this._channelName = `private-conversations.${conversationId}`;

                    window.Echo.private(`conversations.${conversationId}`)
                        .listen('.message.sent', (e) => {
                            if (!this.messages.some(m => m.uuid === e.uuid)) {
                                this.messages.push({
                                    uuid: e.uuid,
                                    id: e.id,
                                    sender_id: e.sender.id,
                                    sender_name: e.sender.name,
                                    body: e.body,
                                    type: e.type,
                                    edited_at: e.edited_at,
                                    created_at: e.created_at,
                                    attachments: e.attachments ?? [],
                                });

                                const idx = this.conversations.findIndex(c => c.id === conversationId);
                                if (idx >= 0) {
                                    this.conversations[idx].preview = e.body ?? (e.type !== 'text' ? 'Attachment' : '');
                                    this.conversations[idx].last_message_at = e.created_at;
                                } else {
                                    this.conversations.unshift({
                                        id: conversationId,
                                        title: this.activeTitle ?? 'Chat',
                                        is_group: false,
                                        preview: e.body,
                                        last_message_at: e.created_at,
                                    });
                                }

                                this.scrollToBottom();
                                this.markRead();
                            }
                        })
                        .listen('.user.typing', (e) => {
                            if (e.userId === this.meId) return;
                            clearTimeout(this.typingTimer);

                            this.typingText = e.isTyping ? `${e.userName} is typing…` : '';
                            this.typingTimer = setTimeout(() => this.typingText = '', 2500);
                        });
                },

                formatTime(iso) {
                    if (!iso) return '';
                    const d = new Date(iso);
                    return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                },
            }
        }
    </script>
</x-layout>
