<script src="https://cdn.tailwindcss.com"></script>

<x-layout>
    <x-slot:heading>
        Instructor Details
    </x-slot:heading>

    <section class="text-gray-600 body-font">
        <div class="pt-24 pb-16">
            <div class="mx-auto max-w-lg px-6">
                <div class="rounded-2xl bg-white/80 backdrop-blur border border-white/40 shadow-xl ring-1 ring-black/5">
                    <div class="px-8 pt-8 pb-6 border-b border-gray-200/70">
                        <h2 class="text-2xl font-semibold tracking-tight text-gray-900">Instructor Information</h2>
                        <p class="mt-1 text-sm text-gray-600">Add your qualifications and upload your CV.</p>
                    </div>

                    <form method="POST" action="{{ route('register.instructor.details.store') }}" enctype="multipart/form-data" class="px-8 py-8">
                        @csrf

                        <div class="space-y-6">
                            <x-form-field>
                                <x-form-label for="qualification">Qualification</x-form-label>
                                <div class="mt-2">
                                    <x-form-input id="qualification" name="qualification" :value="old('qualification')" required />
                                    <x-form-error name="qualification" />
                                </div>
                            </x-form-field>

                            <x-form-field>
                                <x-form-label for="specialization">Specialization</x-form-label>
                                <div class="mt-2">
                                    <x-form-input id="specialization" name="specialization" :value="old('specialization')" />
                                    <x-form-error name="specialization" />
                                </div>
                            </x-form-field>

                            <x-form-field>
                                <x-form-label for="experience_years">Experience (years)</x-form-label>
                                <div class="mt-2">
                                    <x-form-input id="experience_years" name="experience_years" type="number" min="0" :value="old('experience_years')" />
                                    <x-form-error name="experience_years" />
                                </div>
                            </x-form-field>

                            <x-form-field>
                                <x-form-label for="bio">Bio</x-form-label>
                                <div class="mt-2">
                                    <textarea id="bio" name="bio" class="w-full rounded-xl border border-gray-300 p-3" rows="4">{{ old('bio') }}</textarea>
                                    <x-form-error name="bio" />
                                </div>
                            </x-form-field>

                            <x-form-field>
                                <x-form-label for="cv">Upload CV (PDF/DOC/DOCX)</x-form-label>
                                <div class="mt-2">
                                    <input id="cv" name="cv" type="file" required class="w-full rounded-xl border border-gray-300 p-3 bg-white" />
                                    <x-form-error name="cv" />
                                </div>
                            </x-form-field>

                            <div class="flex items-center justify-between pt-2">
                                <a href="/" class="text-sm font-semibold text-gray-700 hover:text-gray-900 hover:underline underline-offset-4">
                                    Cancel
                                </a>

                                <x-form-submit-button>
                                    Submit for Approval
                                </x-form-submit-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layout>
