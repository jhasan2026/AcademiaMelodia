<x-layout>
    <x-slot:heading>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-gray-900">Lesson Materials</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Browse resources for <span class="font-medium text-gray-900">{{ $course->title ?? $course->name }}</span>
                </p>
            </div>

            <a href="{{ route('courses.show', $course) }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg px-5 py-2.5
                      border border-gray-200 bg-white text-gray-800 text-sm font-semibold
                      shadow-sm hover:bg-gray-50 transition">
                ← Back to course
            </a>
        </div>
    </x-slot:heading>

    @if(session('success'))
        <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 shadow-sm">
            <div class="flex items-start gap-3">
                <div class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></div>
                <div class="text-sm font-medium">{{ session('success') }}</div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800 shadow-sm">
            <div class="text-sm font-semibold">Please fix the following:</div>
            <ul class="mt-2 list-disc pl-5 text-sm">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <x-sidenavbar-container>
        <x-sidenavbar-student :course="$course"></x-sidenavbar-student>

        <div class="mt-12 ml-36 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 border-b border-gray-200 p-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <div class="h-11 w-11 rounded-lg bg-gray-50 border border-gray-200 flex items-center justify-center">
                        <span class="text-lg">📚</span>
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-gray-900">Materials Library</div>
                        <div class="text-sm text-gray-600">
                            @if(method_exists($materials, 'total'))
                                {{ $materials->total() }} total item(s)
                            @else
                                Browse materials
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6">
                @if($materials->count())
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($materials as $material)
                            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                                <div class="p-5">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <h3 class="truncate text-base font-semibold text-gray-900">
                                                {{ $material->title }}
                                            </h3>

                                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                                <span class="inline-flex items-center rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">
                                                    {{ $material->course->title ?? $material->course->name }}
                                                </span>

                                                <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs text-gray-600">
                                                    Material
                                                </span>
                                            </div>
                                        </div>

                                        <div class="flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 bg-gray-50 text-gray-700">
                                            📄
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <a href="{{ Storage::url($material->file_path) }}"
                                           target="_blank"
                                           class="inline-flex w-full items-center justify-center gap-2 rounded-lg px-4 py-2.5
                                                  bg-indigo-600 text-white text-sm font-semibold
                                                  shadow-sm hover:bg-indigo-700
                                                  focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                                                  transition">
                                            View / Download
                                            <span class="text-white/80">↗</span>
                                        </a>
                                    </div>

                                    {{-- ========================= --}}
                                    {{-- ASSIGNMENTS (STUDENT) --}}
                                    {{-- ========================= --}}
                                    @php
                                        $publishedCount = $material->published_assignments_count
                                            ?? ($material->assignments?->count() ?? 0);
                                    @endphp

                                    <div class="mt-5 rounded-xl border border-gray-200 bg-gray-50 p-4">
                                        <div class="flex items-center justify-between gap-3">
                                            <div class="flex items-center gap-2">
                                                <span class="text-sm font-semibold text-gray-900">Assignments</span>
                                                <span class="rounded-full border border-gray-200 bg-white px-2.5 py-0.5 text-xs text-gray-600">
                                                    {{ $publishedCount }} item(s)
                                                </span>
                                            </div>
                                        </div>

                                        @if($publishedCount > 0)
                                            <div class="mt-3 space-y-2">
                                                @foreach(($material->assignments ?? collect())->take(5) as $a)
                                                    @php
                                                        $mySubmission = ($a->submissions ?? collect())->first(); // filtered in controller
                                                        $submitted = (bool) optional($mySubmission)->submitted_at;
                                                    @endphp

                                                    <div class="rounded-lg border border-gray-200 bg-white px-3 py-3">
                                                        <div class="flex items-start justify-between gap-3">
                                                            <div class="min-w-0">
                                                                <div class="truncate text-sm font-semibold text-gray-900">
                                                                    {{ $a->title }}
                                                                </div>

                                                                <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-gray-600">
                                                                    <span class="rounded-full border border-gray-200 bg-gray-50 px-2 py-0.5">
                                                                        {{ strtoupper($a->type) }}
                                                                    </span>

                                                                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-emerald-700">
                                                                        Published
                                                                    </span>

                                                                    @if($a->due_at)
                                                                        <span class="rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-amber-800">
                                                                            Due {{ \Illuminate\Support\Carbon::parse($a->due_at)->format('M d, Y') }}
                                                                        </span>
                                                                    @endif

                                                                    @if($submitted)
                                                                        <span class="rounded-full border border-sky-200 bg-sky-50 px-2 py-0.5 text-sky-700">
                                                                            Submitted ✅
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </div>

                                                            <a href="{{ route('student.assignments.show', $a) }}"
                                                               class="shrink-0 rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-semibold text-gray-800 hover:bg-gray-100 transition">
                                                                Details
                                                            </a>
                                                        </div>

                                                        {{-- Student actions --}}
                                                        <div class="mt-3">
                                                            @if($a->type === 'quiz')
                                                                <div class="flex flex-wrap items-center gap-2">
                                                                    <a href="{{ route('student.quiz.show', $a) }}"
                                                                       class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-semibold
                                                                              bg-indigo-600 text-white hover:bg-indigo-700 transition">
                                                                        Open Quiz ↗
                                                                    </a>

                                                                    <form method="POST" action="{{ route('student.quiz.start', $a) }}">
                                                                        @csrf
                                                                        <button type="submit"
                                                                                class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-semibold
                                                                                       border border-gray-200 bg-white text-gray-800 hover:bg-gray-50 transition">
                                                                            Start Attempt
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                            @else
                                                                {{-- AUDIO SUBMIT (FIXED) --}}
                                                                <form method="POST"
                                                                      action="{{ route('assignments.submit', $a) }}"
                                                                      enctype="multipart/form-data"
                                                                      class="mt-2 flex flex-col gap-2">
                                                                    @csrf

                                                                    <label class="text-xs font-semibold text-gray-700" for="audio-{{ $a->id }}">
                                                                        Upload audio
                                                                    </label>

                                                                    <input
                                                                        id="audio-{{ $a->id }}"
                                                                        type="file"
                                                                        name="audio"
                                                                        accept="audio/*"
                                                                        required
                                                                        class="block w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm"
                                                                    >

                                                                    @error('audio')
                                                                    <div class="text-xs text-red-600">{{ $message }}</div>
                                                                    @enderror

                                                                    <button type="submit"
                                                                            class="inline-flex w-full items-center justify-center rounded-lg px-3 py-2 text-xs font-semibold
                                                                                   bg-indigo-600 text-white hover:bg-indigo-700 transition">
                                                                        Submit Recording ↗
                                                                    </button>

                                                                    <p class="text-[11px] text-gray-500">
                                                                        Allowed size: {{ $a->max_file_mb ?? 30 }}MB.
                                                                    </p>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="mt-3 rounded-lg border border-gray-200 bg-white p-3 text-xs text-gray-600">
                                                No published assignments yet.
                                            </div>
                                        @endif
                                    </div>
                                    {{-- END ASSIGNMENTS --}}
                                </div>

                                <div class="h-px w-full bg-gray-200"></div>

                                <div class="px-5 py-4 text-xs text-gray-500 flex items-center justify-between">
                                    <span class="truncate">Stay on track with materials and tasks</span>
                                    <span class="text-gray-400">•</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8 flex justify-center">
                        <div class="rounded-lg border border-gray-200 bg-white px-4 py-3 shadow-sm">
                            {{ $materials->links() }}
                        </div>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center rounded-xl border border-gray-200 bg-white px-6 py-14 text-center shadow-sm">
                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-xl border border-gray-200 bg-gray-50">
                            <span class="text-2xl">📦</span>
                        </div>
                        <h2 class="text-lg font-semibold text-gray-900">No materials found</h2>
                        <p class="mt-2 max-w-md text-sm text-gray-600">
                            Your instructor hasn’t uploaded materials yet.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </x-sidenavbar-container>
</x-layout>

