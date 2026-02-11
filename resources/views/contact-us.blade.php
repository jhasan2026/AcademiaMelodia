<x-layout>
    <x-slot:heading>Contact Us</x-slot:heading>

    @php
        // Static config (edit these)
        $company = [
            'name' => 'Your Company',
            'support_email' => 'support@example.com',
            'sales_email' => 'sales@example.com',
            'phone' => '+880 1XXX-XXXXXX',
            'address' => "Dhaka, Bangladesh",
            'hours' => 'Sat–Thu, 10:00 AM – 6:00 PM',
        ];

        $faqs = [
            ['q' => 'How soon will I get a reply?', 'a' => 'Usually within 24–48 business hours.'],
            ['q' => 'Do you offer phone support?', 'a' => 'Yes, for urgent issues during business hours.'],
            ['q' => 'Can I request a demo?', 'a' => 'Absolutely—choose “Sales” in the form and tell us what you need.'],
        ];
    @endphp

    <div class="mx-auto w-full max-w-6xl">
        <!-- Hero -->
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="max-w-2xl">
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                        Let’s talk.
                    </h1>
                    <p class="mt-2 text-slate-600">
                        Send us a message and we’ll get back to you. For faster help, include a clear subject and any relevant details.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                        Response in 24–48h
                    </span>
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                        No spam
                    </span>
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                        Secure handling
                    </span>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <!-- Form -->
            <section class="lg:col-span-2">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-lg font-semibold text-slate-900">Send a message</h2>
                    <p class="mt-1 text-sm text-slate-600">Fill out the form and we’ll respond as soon as possible.</p>

                    <form class="mt-6 space-y-5" x-data="contactForm()" @submit.prevent="submit()">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm font-medium text-slate-700" for="name">Full name</label>
                                <input
                                    id="name"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200"
                                    placeholder="Your name"
                                    x-model.trim="form.name"
                                >
                                <p class="mt-1 text-xs text-rose-600" x-show="errors.name" x-text="errors.name"></p>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-slate-700" for="email">Email</label>
                                <input
                                    id="email"
                                    type="email"
                                    class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200"
                                    placeholder="you@example.com"
                                    x-model.trim="form.email"
                                >
                                <p class="mt-1 text-xs text-rose-600" x-show="errors.email" x-text="errors.email"></p>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="text-sm font-medium text-slate-700" for="topic">Topic</label>
                                <select
                                    id="topic"
                                    class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200"
                                    x-model="form.topic"
                                >
                                    <option value="support">Support</option>
                                    <option value="sales">Sales</option>
                                    <option value="feedback">Feedback</option>
                                    <option value="partnership">Partnership</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-slate-700" for="phone">Phone (optional)</label>
                                <input
                                    id="phone"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200"
                                    placeholder="+880 ..."
                                    x-model.trim="form.phone"
                                >
                            </div>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-slate-700" for="subject">Subject</label>
                            <input
                                id="subject"
                                type="text"
                                class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200"
                                placeholder="What’s this about?"
                                x-model.trim="form.subject"
                            >
                            <p class="mt-1 text-xs text-rose-600" x-show="errors.subject" x-text="errors.subject"></p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-slate-700" for="message">Message</label>
                            <textarea
                                id="message"
                                rows="6"
                                class="mt-1 w-full resize-none rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-300 focus:outline-none focus:ring-2 focus:ring-slate-200"
                                placeholder="Tell us what happened, what you need, and any helpful details…"
                                x-model.trim="form.message"
                            ></textarea>
                            <p class="mt-1 text-xs text-rose-600" x-show="errors.message" x-text="errors.message"></p>

                            <div class="mt-2 flex items-center justify-between text-xs text-slate-500">
                                <span>Don’t include passwords or sensitive data.</span>
                                <span x-text="`${form.message.length}/2000`"></span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <label class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-3 text-sm text-slate-700">
                                <input
                                    type="checkbox"
                                    class="mt-1 rounded border-slate-300 text-slate-900 focus:ring-slate-200"
                                    x-model="form.consent"
                                >
                                <span>
                                    I agree to be contacted back regarding my inquiry.
                                    <span class="block text-xs text-slate-500">We only use your details to respond.</span>
                                </span>
                            </label>

                            <div class="flex gap-2">
                                <button
                                    type="button"
                                    class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                                    @click="reset()"
                                >
                                    Clear
                                </button>

                                <button
                                    type="submit"
                                    class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-200 disabled:cursor-not-allowed disabled:opacity-50"
                                    :disabled="loading"
                                >
                                    <span x-show="!loading">Send message</span>
                                    <span x-show="loading">Sending…</span>
                                </button>
                            </div>
                        </div>

                        <!-- Success banner -->
                        <div
                            class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900"
                            x-show="success"
                        >
                            <p class="font-semibold">Message ready ✅</p>
                            <p class="mt-1 text-emerald-800">
                                This project is currently static (no backend). To make it live, connect the form to a route that sends email or stores it.
                            </p>

                            <div class="mt-3 rounded-xl bg-white/70 p-3 text-xs text-emerald-900">
                                <p class="font-semibold">Payload preview</p>
                                <pre class="mt-2 whitespace-pre-wrap" x-text="JSON.stringify(form, null, 2)"></pre>
                            </div>
                        </div>
                    </form>
                </div>
            </section>

            <!-- Sidebar -->
            <aside class="space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-base font-semibold text-slate-900">Contact info</h3>

                    <dl class="mt-4 space-y-4 text-sm">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-slate-500">Support</dt>
                            <dd class="font-medium text-slate-900">
                                <a class="hover:underline" href="mailto:{{ $company['support_email'] }}">
                                    {{ $company['support_email'] }}
                                </a>
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-slate-500">Sales</dt>
                            <dd class="font-medium text-slate-900">
                                <a class="hover:underline" href="mailto:{{ $company['sales_email'] }}">
                                    {{ $company['sales_email'] }}
                                </a>
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-slate-500">Phone</dt>
                            <dd class="font-medium text-slate-900">
                                <a class="hover:underline" href="tel:{{ $company['phone'] }}">{{ $company['phone'] }}</a>
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-slate-500">Address</dt>
                            <dd class="font-medium text-slate-900 text-right">
                                {{ $company['address'] }}
                            </dd>
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-slate-500">Hours</dt>
                            <dd class="font-medium text-slate-900 text-right">
                                {{ $company['hours'] }}
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-5 rounded-2xl bg-slate-50 p-4 text-sm text-slate-700">
                        <p class="font-semibold text-slate-900">Tip</p>
                        <p class="mt-1">For support, include screenshots, exact error messages, and steps to reproduce.</p>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="text-base font-semibold text-slate-900">FAQ</h3>

                    <div class="mt-4 space-y-3">
                        @foreach ($faqs as $item)
                            <details class="group rounded-2xl border border-slate-200 bg-white p-4">
                                <summary class="cursor-pointer list-none text-sm font-medium text-slate-900">
                                    {{ $item['q'] }}
                                    <span class="float-right text-slate-400 group-open:rotate-180">▾</span>
                                </summary>
                                <p class="mt-2 text-sm text-slate-600">{{ $item['a'] }}</p>
                            </details>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-slate-900 p-6 text-white shadow-sm">
                    <h3 class="text-base font-semibold">Prefer email?</h3>
                    <p class="mt-2 text-sm text-white/80">
                        You can email us directly and we’ll respond during business hours.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a
                            class="rounded-xl bg-white/10 px-4 py-2 text-sm font-semibold hover:bg-white/15"
                            href="mailto:{{ $company['support_email'] }}"
                        >
                            Email support
                        </a>
                        <a
                            class="rounded-xl bg-white/10 px-4 py-2 text-sm font-semibold hover:bg-white/15"
                            href="mailto:{{ $company['sales_email'] }}"
                        >
                            Email sales
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <!-- Alpine helper (optional, but makes it feel “real”) -->
    <script>
        function contactForm() {
            return {
                loading: false,
                success: false,
                errors: {},
                form: {
                    name: '',
                    email: '',
                    topic: 'support',
                    phone: '',
                    subject: '',
                    message: '',
                    consent: false,
                },

                reset() {
                    this.success = false;
                    this.errors = {};
                    this.form = {
                        name: '',
                        email: '',
                        topic: 'support',
                        phone: '',
                        subject: '',
                        message: '',
                        consent: false,
                    };
                },

                validate() {
                    this.errors = {};

                    if (!this.form.name) this.errors.name = 'Please enter your name.';
                    if (!this.form.email) this.errors.email = 'Please enter your email.';
                    if (this.form.email && !/^\S+@\S+\.\S+$/.test(this.form.email)) this.errors.email = 'Please enter a valid email.';
                    if (!this.form.subject) this.errors.subject = 'Please add a subject.';
                    if (!this.form.message) this.errors.message = 'Please write a message.';
                    if (this.form.message && this.form.message.length > 2000) this.errors.message = 'Message must be 2000 characters or less.';
                    if (!this.form.consent) this.errors.message = (this.errors.message ? this.errors.message + ' ' : '') + 'Please confirm consent to be contacted back.';

                    return Object.keys(this.errors).length === 0;
                },

                submit() {
                    this.success = false;

                    if (!this.validate()) return;

                    this.loading = true;

                    // Static behavior: pretend to submit successfully
                    setTimeout(() => {
                        this.loading = false;
                        this.success = true;
                    }, 500);
                },
            }
        }
    </script>
</x-layout>
