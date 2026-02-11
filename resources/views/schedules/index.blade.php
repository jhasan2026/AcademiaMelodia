<x-layout>
    <x-slot:heading>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Class Schedule</h1>
                <p class="mt-1 text-sm text-slate-600">Manage meeting times and access links.</p>
            </div>

            <a href="{{ route('courses.schedules.create', $course) }}"
               class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5
                      text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition
                      focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                + Add Schedule
            </a>
        </div>
    </x-slot:heading>

    <x-sidenavbar-container>
        <x-sidenavbar :course="$course" />
        <div class="ml-12 flex justify-center mb-96">
        <div class="mt-8 space-y-4">
        @foreach($items as $s)
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <div class="text-base font-semibold text-slate-900">
                            {{ $s->title }}
                        </div>

                        <div class="mt-1 text-sm text-slate-600">
                            {{ $s->starts_at->format('M d, Y h:i A') }}
                            @if($s->ends_at) — {{ $s->ends_at->format('h:i A') }} @endif
                        </div>

                        @if($s->meeting_url)
                            <a href="{{ $s->meeting_url }}" target="_blank"
                               class="mt-3 inline-flex items-center text-sm font-medium text-indigo-700 hover:text-indigo-800">
                                Open meeting link
                                <span class="ml-1" aria-hidden="true">↗</span>
                            </a>
                        @endif

                        @if($s->notes)
                            <div class="mt-3 text-sm leading-relaxed text-slate-700">
                                {{ $s->notes }}
                            </div>
                        @endif
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <a href="{{ route('courses.schedules.edit', [$course, $s]) }}"
                           class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3.5 py-2
                                  text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition
                                  focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                            Edit
                        </a>

                        <form method="POST" action="{{ route('courses.schedules.destroy', [$course, $s]) }}"
                              onsubmit="return confirm('Delete schedule?')">
                            @csrf
                            @method('DELETE')
                            <button
                                class="inline-flex items-center rounded-lg border border-red-200 bg-red-50 px-3.5 py-2
                                       text-xs font-semibold text-red-700 shadow-sm hover:bg-red-100 transition
                                       focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="pt-6">
            {{ $items->links() }}
        </div>
    </div>
        </div>
    </x-sidenavbar-container>
</x-layout>
