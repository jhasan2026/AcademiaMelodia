<x-layout>

    <x-slot:heading>
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Create Schedule</h1>
                <p class="mt-1 text-sm text-slate-600">Add a new schedule entry for this course.</p>
            </div>

            <a href="{{ route('courses.schedules.index', $course) }}"
               class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                Back
            </a>
        </div>
    </x-slot:heading>

    <x-sidenavbar-container>
        <x-sidenavbar :course="$course" />
            <div class="ml-96 flex justify-center mb-96">
                <form method="POST" action="{{ route('courses.schedules.store', $course) }}"
                      class="mt-8 max-w-3xl rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                    @csrf

                    <div class="space-y-8">
                        <div class="border-b border-slate-200 pb-6">
                            <h2 class="text-base font-semibold text-slate-900">Schedule details</h2>
                            <p class="mt-1 text-sm text-slate-600">Provide the essential information for this session.</p>
                        </div>

                        <div class="grid gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Title</label>
                                <input name="title" required value="{{ old('title') }}"
                                       placeholder="e.g., Weekly Live Session"
                                       class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-slate-900 placeholder:text-slate-400 shadow-sm focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20" />
                            </div>

                            <div class="grid gap-6 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Starts at</label>
                                    <input type="datetime-local" name="starts_at" required value="{{ old('starts_at') }}"
                                           class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-sm focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20" />
                                    <p class="mt-2 text-xs text-slate-500">Select the session start date and time.</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700">Ends at <span class="font-normal text-slate-500">(optional)</span></label>
                                    <input type="datetime-local" name="ends_at" value="{{ old('ends_at') }}"
                                           class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-sm focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20" />
                                    <p class="mt-2 text-xs text-slate-500">Leave blank if the end time is not fixed.</p>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700">Meeting URL <span class="font-normal text-slate-500">(Zoom/Meet)</span></label>
                                <input name="meeting_url" value="{{ old('meeting_url') }}"
                                       placeholder="https://"
                                       class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-slate-900 placeholder:text-slate-400 shadow-sm focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700">Notes</label>
                                <textarea name="notes" rows="4"
                                          placeholder="Add any additional information for attendees..."
                                          class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-slate-900 placeholder:text-slate-400 shadow-sm focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-6">
                            <a href="{{ route('courses.schedules.index', $course) }}"
                               class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                                Cancel
                            </a>

                            <button
                                class="inline-flex items-center rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                                Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
    </x-sidenavbar-container>

</x-layout>
