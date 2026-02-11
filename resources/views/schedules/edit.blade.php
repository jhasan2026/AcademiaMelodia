<x-layout>
    <x-slot:heading>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                    Edit Class Schedule
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    Course:
                    <span class="font-semibold text-slate-900">
                        {{ $schedule->course->name }}
                    </span>
                </p>
            </div>

            <a href="{{ route('courses.show', $schedule->course) }}"
               class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-4 py-2.5
                      text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50 transition
                      focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                ← Back to Course
            </a>
        </div>
    </x-slot:heading>

    <x-sidenavbar-container>
        <x-sidenavbar :course="$course" />
        <div class="ml-96 flex justify-center mb-96">
            <div class="mx-auto max-w-4xl px-4 py-8">
        {{-- Errors --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">
                <div class="mb-2 text-sm font-semibold">Please review the following:</div>
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('courses.schedules.update', [$schedule->course_id, $schedule->id]) }}"
              class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            @csrf
            @method('PUT')

            <div class="space-y-8">
                <div class="border-b border-slate-200 pb-6">
                    <h2 class="text-base font-semibold text-slate-900">Schedule details</h2>
                    <p class="mt-1 text-sm text-slate-600">Update the information below and save your changes.</p>
                </div>

                {{-- Title --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700">Title</label>
                    <input type="text"
                           name="title"
                           value="{{ old('title', $schedule->title) }}"
                           required
                           class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5
                                  text-slate-900 shadow-sm placeholder:text-slate-400
                                  focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">
                </div>

                {{-- Provider --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700">Meeting Provider</label>
                    <select name="provider"
                            class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5
                                   text-slate-900 shadow-sm
                                   focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">
                        <option value="zoom" @selected(old('provider', $schedule->provider) === 'zoom')>Zoom</option>
                        <option value="google_meet" @selected(old('provider', $schedule->provider) === 'google_meet')>Google Meet</option>
                        <option value="custom" @selected(old('provider', $schedule->provider) === 'custom')>Custom Link</option>
                    </select>
                    <p class="mt-2 text-xs text-slate-500">Choose the platform used for this session.</p>
                </div>

                {{-- Meeting Link --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700">Meeting Link</label>
                    <input type="url"
                           name="meeting_url"
                           value="{{ old('meeting_url', $schedule->meeting_url) }}"
                           placeholder="https://zoom.us/j/..."
                           class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5
                                  text-slate-900 shadow-sm placeholder:text-slate-400
                                  focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">
                </div>

                {{-- Time --}}
                <div class="grid gap-6 md:grid-cols-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Starts At</label>
                        <input type="datetime-local"
                               name="starts_at"
                               value="{{ old('starts_at', optional($schedule->starts_at)->format('Y-m-d\TH:i')) }}"
                               required
                               class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5
                                      text-slate-900 shadow-sm
                                      focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Ends At</label>
                        <input type="datetime-local"
                               name="ends_at"
                               value="{{ old('ends_at', optional($schedule->ends_at)->format('Y-m-d\TH:i')) }}"
                               required
                               class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5
                                      text-slate-900 shadow-sm
                                      focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Timezone</label>
                        <input type="text"
                               name="timezone"
                               value="{{ old('timezone', $schedule->timezone ?? 'UTC') }}"
                               class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5
                                      text-slate-900 shadow-sm placeholder:text-slate-400
                                      focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">
                        <p class="mt-2 text-xs text-slate-500">Example: UTC, Asia/Dhaka</p>
                    </div>
                </div>

                {{-- Notes --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700">Notes</label>
                    <textarea name="notes"
                              rows="4"
                              class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5
                                     text-slate-900 shadow-sm placeholder:text-slate-400
                                     focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">{{ old('notes', $schedule->notes) }}</textarea>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-6">
                    <a href="{{ route('courses.show', $schedule->course) }}"
                       class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5
                              text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50 transition
                              focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                        Cancel
                    </a>

                    <button type="submit"
                            class="inline-flex items-center rounded-lg bg-indigo-600 px-5 py-2.5
                                   text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition
                                   focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                        Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
        </div>
    </x-sidenavbar-container>
</x-layout>
