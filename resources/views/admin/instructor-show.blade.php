<script src="https://cdn.tailwindcss.com"></script>

<x-layout>
    <x-slot:heading>Instructor Request Details</x-slot:heading>

    <div class="max-w-3xl mx-auto p-6">
        <div class="bg-white rounded-2xl shadow ring-1 ring-black/5 p-6 space-y-6">

            {{-- BASIC INFO --}}
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Personal Information</h2>
                <div class="mt-2 text-sm text-gray-700 space-y-1">
                    <p><strong>Name:</strong> {{ $user->first_name }} {{ $user->last_name }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                </div>
            </div>

            {{-- INSTRUCTOR INFO --}}
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Instructor Information</h2>
                <div class="mt-2 text-sm text-gray-700 space-y-1">
                    <p><strong>Qualification:</strong> {{ $user->instructor->qualification }}</p>
                    <p><strong>Specialization:</strong> {{ $user->instructor->specialization ?? '—' }}</p>
                    <p><strong>Experience:</strong>
                        {{ $user->instructor->experience_years ?? 0 }} years
                    </p>
                </div>
            </div>

            {{-- BIO --}}
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Bio</h2>
                <p class="mt-2 text-sm text-gray-700">
                    {{ $user->instructor->bio ?? 'No bio provided.' }}
                </p>
            </div>

            {{-- CV --}}
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Curriculum Vitae</h2>

                @if($user->instructor->cv_path)
                    <a href="{{ asset('storage/' . $user->instructor->cv_path) }}"
                       target="_blank"
                       class="inline-block mt-2 px-4 py-2 rounded-lg bg-gray-800 text-white">
                        View / Download CV
                    </a>
                @else
                    <p class="text-sm text-gray-600 mt-2">No CV uploaded.</p>
                @endif
            </div>

            {{-- ACTIONS --}}
            <div class="flex justify-between pt-4 border-t">
                <a href="{{ route('admin.instructors.pending') }}"
                   class="text-sm font-semibold text-gray-700 hover:underline">
                    ← Back
                </a>

                <div class="flex gap-2">
                    <form method="POST" action="{{ route('admin.instructors.reject', $user->id) }}">
                        @csrf
                        <button class="px-4 py-2 rounded-lg bg-red-600 text-white">
                            Reject
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.instructors.approve', $user->id) }}">
                        @csrf
                        <button class="px-4 py-2 rounded-lg bg-green-600 text-white">
                            Approve
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-layout>
