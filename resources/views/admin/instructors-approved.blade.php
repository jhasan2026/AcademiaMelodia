<script src="https://cdn.tailwindcss.com"></script>

<x-layout>
    <x-slot:heading>Approved Instructors</x-slot:heading>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Flash message --}}
        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900 shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white">
                        ✓
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold">Success</p>
                        <p class="text-sm text-emerald-800">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Header --}}
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Approved Instructors</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Manage approved instructor accounts. You can view details or disallow access.
                </p>
            </div>

            <div class="flex gap-2">
                <div class="rounded-2xl bg-white px-4 py-3 shadow ring-1 ring-black/5">
                    <div class="text-xs text-gray-500">Total Approved</div>
                    <div class="text-lg font-semibold text-gray-900">{{ $instructors->count() }}</div>
                </div>
            </div>
        </div>

        {{-- List/Card Container --}}
        <div class="bg-white rounded-3xl shadow ring-1 ring-black/5 overflow-hidden">
            <div class="border-b bg-gradient-to-r from-gray-50 to-white px-6 py-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Instructor Directory</h2>
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
                        Approved
                    </span>
                </div>
            </div>

            <div class="p-6">
                @forelse ($instructors as $instructor)
                    <div class="group relative mb-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            {{-- Left: Profile --}}
                            <div class="flex items-start gap-4">
                                {{-- Avatar --}}
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gray-900 text-white font-bold">
                                    {{ strtoupper(substr($instructor->name ?? 'I', 0, 1)) }}
                                </div>

                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="text-base font-semibold text-gray-900">
                                            {{ $instructor->first_name . " " . $instructor->last_name }}
                                        </p>

                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
                                            Active
                                        </span>
                                    </div>

                                    <p class="mt-1 text-sm text-gray-600">
                                        {{ $instructor->email }}
                                    </p>

                                    <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-gray-600">
                                        <span class="rounded-full bg-gray-100 px-3 py-1 ring-1 ring-gray-200">
                                            Role: Instructor
                                        </span>

                                        <span class="rounded-full bg-gray-100 px-3 py-1 ring-1 ring-gray-200">
                                            Approved:
                                            <span class="font-semibold text-gray-800">
                                                {{ optional($instructor->approved_at)->format('M d, Y') ?? '—' }}
                                            </span>
                                        </span>

                                        <span class="rounded-full bg-gray-100 px-3 py-1 ring-1 ring-gray-200">
                                            ID: <span class="font-semibold text-gray-800">{{ $instructor->id }}</span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Right: Actions --}}
                            <div class="flex flex-wrap gap-2 sm:justify-end">
                                {{-- View details (optional route; remove if not available) --}}

                                {{-- Disallow --}}
                                <form
                                    method="POST"
                                    action="{{ route('admin.instructors.disallow', $instructor) }}"
                                    onsubmit="return confirm('Disallow this instructor? They will lose access.')"
                                    class="inline-flex"
                                >
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center justify-center rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                        Disallow
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- subtle accent line --}}
                        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1 rounded-b-2xl bg-gradient-to-r from-emerald-400/40 via-blue-400/20 to-transparent opacity-0 transition group-hover:opacity-100"></div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 p-10 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-gray-900 text-white">
                            i
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-gray-900">No approved instructors</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            When instructors are approved, they’ll appear here.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layout>
