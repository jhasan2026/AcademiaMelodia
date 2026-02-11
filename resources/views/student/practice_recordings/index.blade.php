<x-layout>
    <x-slot:heading>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                    Practice Recordings
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    Upload practice recordings and review instructor feedback.
                </p>
            </div>
        </div>
    </x-slot:heading>

    @if(session('success'))
        <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif



    <x-sidenavbar-container>

        <x-sidenavbar-student :course="$course"></x-sidenavbar-student>


        <div class="ml-64 mb-96 mt-8 grid gap-8 lg:grid-cols-2">

            {{-- Upload Form --}}
            <form method="POST"
                  action="{{ route('student.practice_recordings.store', $course) }}"
                  enctype="multipart/form-data"
                  class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                @csrf

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">
                            Lesson <span class="font-normal text-slate-500">(optional)</span>
                        </label>
                        <select name="lesson_id"
                                class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5
                                       text-slate-900 shadow-sm focus:border-indigo-600
                                       focus:ring-2 focus:ring-indigo-600/20">
                            <option value="">—</option>
                            @foreach($lessons as $l)
                                <option value="{{ $l->id }}">{{ $l->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">
                            Title <span class="font-normal text-slate-500">(optional)</span>
                        </label>
                        <input name="title"
                               value="{{ old('title') }}"
                               class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5
                                      text-slate-900 shadow-sm focus:border-indigo-600
                                      focus:ring-2 focus:ring-indigo-600/20" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Notes</label>
                        <textarea name="notes" rows="3"
                                  class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5
                                         text-slate-900 shadow-sm focus:border-indigo-600
                                         focus:ring-2 focus:ring-indigo-600/20">{{ old('notes') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Audio file</label>
                        <input type="file" name="audio" required
                               class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5
                                      text-slate-900 shadow-sm focus:border-indigo-600
                                      focus:ring-2 focus:ring-indigo-600/20" />
                        <p class="mt-1 text-xs text-slate-500">
                            Supported formats: mp3, wav, m4a. Maximum size 50MB.
                        </p>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center rounded-lg bg-indigo-600 px-5 py-2.5
                                   text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition
                                   focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                            Upload Recording
                        </button>
                    </div>
                </div>
            </form>

            {{-- Recordings List --}}
            <div class="space-y-4">
                @foreach($items as $r)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <div class="text-base font-semibold text-slate-900">
                                    {{ $r->title ?? 'Practice Recording' }}
                                </div>
                                <div class="mt-1 text-xs text-slate-500">
                                    Submitted: {{ optional($r->submitted_at)->format('M d, Y h:i A') ?? '—' }}
                                </div>
                            </div>

                            <form method="POST"
                                  action="{{ route('student.practice_recordings.destroy', [$course, $r]) }}"
                                  onsubmit="return confirm('Delete this recording?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="inline-flex items-center rounded-lg border border-red-200 bg-red-50
                                           px-3 py-2 text-xs font-semibold text-red-700
                                           hover:bg-red-100 transition
                                           focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2">
                                    Delete
                                </button>
                            </form>
                        </div>

                        <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <audio controls class="w-full"
                                   src="{{ Storage::disk('public')->url($r->audio_path) }}"></audio>
                        </div>

                        <div class="mt-4 rounded-xl border border-slate-200 bg-white p-4">
                            <div class="text-sm font-semibold text-slate-900">Instructor Feedback</div>
                            <div class="mt-2 text-sm text-slate-700">
                                Rating:
                                <span class="font-semibold">
                                    {{ $r->rating ?? '—' }}
                                </span>
                            </div>
                            <div class="mt-2 text-sm text-slate-700">
                                {{ $r->feedback ?? 'No feedback has been provided yet.' }}
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="pt-6">
                    {{ $items->links() }}
                </div>
            </div>
        </div>

        <div>
            <a href="{{ route("view_recording_report", $course->id) }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-5 py-2.5
                                   text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition
                                   focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                View Recording Score
            </a>
        </div>

    </x-sidenavbar-container>
</x-layout>
