<x-layout>
    <x-slot:heading>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-gray-900">Lesson Materials</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Manage downloadable resources for <span class="font-medium text-gray-900">{{ $course->title }}</span>
                </p>
            </div>

            <a href="{{ route('lesson_materials.create', $course) }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg px-5 py-2.5
                      bg-indigo-600 text-white text-sm font-semibold
                      shadow-sm hover:bg-indigo-700
                      focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                      transition">
                Upload New Material
                <span class="text-white/80">↗</span>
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

    <x-sidenavbar-container>
        <x-sidenavbar :course="$course"></x-sidenavbar>

        <!-- Page container -->
        <div class="mt-12 ml-36 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <!-- Header row -->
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

            <!-- Content -->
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
                                                    {{ $material->course->title }}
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

                                    <div class="mt-4 flex items-center justify-between gap-3">
                                        <a href="{{ route('lesson_materials.edit',  [$course, $material]) }}"
                                           class="inline-flex flex-1 items-center justify-center rounded-lg px-4 py-2
                                                  border border-amber-200 bg-amber-50 text-amber-800 text-sm font-semibold
                                                  hover:bg-amber-100 transition">
                                            Edit
                                        </a>

                                        <form action="{{ route('lesson_materials.destroy', [$course, $material]) }}"
                                              method="POST"
                                              class="flex-1"
                                              onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex w-full items-center justify-center rounded-lg px-4 py-2
                                                           border border-red-200 bg-red-50 text-red-700 text-sm font-semibold
                                                           hover:bg-red-100 transition">
                                                Delete
                                            </button>
                                        </form>
                                    </div>

                                    {{-- ========================= --}}
                                    {{-- ASSIGNMENTS SECTION (UPDATED) --}}
                                    {{-- ========================= --}}
                                    <div class="mt-5 rounded-xl border border-gray-200 bg-gray-50 p-4">
                                        <div class="flex items-center justify-between gap-3">
                                            <div class="flex items-center gap-2">
                                                <span class="text-sm font-semibold text-gray-900">Assignments</span>

                                                <span class="rounded-full border border-gray-200 bg-white px-2.5 py-0.5 text-xs text-gray-600">
                                                    {{ $material->assignments?->count() ?? 0 }} item(s)
                                                </span>
                                            </div>

                                            <a href="{{ route('assignments.create', $material) }}"
                                               class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-semibold
                                                      bg-indigo-600 text-white
                                                      shadow-sm hover:bg-indigo-700 transition">
                                                + Create
                                            </a>
                                        </div>

                                        @if(($material->assignments?->count() ?? 0) > 0)
                                            <div class="mt-3 space-y-2">
                                                @foreach($material->assignments->take(3) as $a)
                                                    <div class="flex items-center justify-between gap-3 rounded-lg border border-gray-200 bg-white px-3 py-2">
                                                        <div class="min-w-0">
                                                            <a href="{{ route('assignments.show', $a) }}"
                                                               class="block truncate text-sm font-semibold text-gray-900 hover:underline">
                                                                {{ $a->title }}
                                                            </a>

                                                            <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-gray-600">
                                                                <span class="rounded-full border border-gray-200 bg-gray-50 px-2 py-0.5">
                                                                    {{ strtoupper($a->type) }}
                                                                </span>

                                                                @if($a->is_published)
                                                                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-emerald-700">
                                                                        Published
                                                                    </span>
                                                                @else
                                                                    <span class="rounded-full border border-gray-200 bg-gray-50 px-2 py-0.5 text-gray-600">
                                                                        Draft
                                                                    </span>
                                                                @endif

                                                                @if($a->due_at)
                                                                    <span class="rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-amber-800">
                                                                        Due {{ \Illuminate\Support\Carbon::parse($a->due_at)->format('M d, Y') }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        {{-- Actions --}}
                                                        <div class="flex shrink-0 flex-wrap items-center gap-2 justify-end">
                                                            <a href="{{ route('assignments.edit', $a) }}"
                                                               class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-100 transition">
                                                                Manage
                                                            </a>

                                                            <a href="{{ route('assignments.submissions', $a) }}"
                                                               class="rounded-lg border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-800 hover:bg-sky-100 transition">
                                                                Submissions
                                                            </a>

                                                            @if($a->is_published)
                                                                <form method="POST" action="{{ route('assignments.unpublish', $a) }}">
                                                                    @csrf
                                                                    <button type="submit"
                                                                            class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-100 transition">
                                                                        Unpublish
                                                                    </button>
                                                                </form>
                                                            @else
                                                                <form method="POST" action="{{ route('assignments.publish', $a) }}">
                                                                    @csrf
                                                                    <button type="submit"
                                                                            class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 transition">
                                                                        Publish
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach

                                                @if($material->assignments->count() > 3)
                                                    <div class="pt-2 text-center">
                                                        <span class="text-xs text-gray-500">
                                                            Showing latest 3 assignments
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <div class="mt-3 rounded-lg border border-gray-200 bg-white p-3 text-xs text-gray-600">
                                                No assignments yet. Create a quiz or recording task for this material.
                                            </div>
                                        @endif
                                    </div>
                                    {{-- END ASSIGNMENTS SECTION --}}
                                </div>

                                <div class="h-px w-full bg-gray-200"></div>

                                <div class="px-5 py-4 text-xs text-gray-500 flex items-center justify-between">
                                    <span class="truncate">Keep your course resources organized</span>
                                    <span class="text-gray-400">•</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8 flex justify-center">
                        <div class="rounded-lg border border-gray-200 bg-white px-4 py-3 shadow-sm">
                            {{ $materials->links() }}
                        </div>
                    </div>
                @else
                    <!-- Empty state -->
                    <div class="flex flex-col items-center justify-center rounded-xl border border-gray-200 bg-white px-6 py-14 text-center shadow-sm">
                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-xl border border-gray-200 bg-gray-50">
                            <span class="text-2xl">📦</span>
                        </div>
                        <h2 class="text-lg font-semibold text-gray-900">No materials found</h2>
                        <p class="mt-2 max-w-md text-sm text-gray-600">
                            Upload PDFs, slides, or resources so students can access them from this course page.
                        </p>

                        <div class="mt-6">
                            <a href="{{ route('lesson_materials.create', $course) }}"
                               class="inline-flex items-center justify-center gap-2 rounded-lg px-6 py-2.5
                                      bg-indigo-600 text-white text-sm font-semibold
                                      shadow-sm hover:bg-indigo-700
                                      focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                                      transition">
                                Upload First Material
                                <span class="text-white/80">↗</span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </x-sidenavbar-container>
</x-layout>
