
        <section id="contact" class="bg-[#f5f3ee] px-6 py-20 lg:px-12 lg:py-28">

            <div class="mx-auto max-w-7xl">

                {{-- HEADER --}}
                <div class="max-w-3xl">

                    <div class="mb-5 flex items-center gap-3 text-[10px] uppercase tracking-[0.22em] text-black/45">
                        <span class="h-px w-8 bg-[#c8b89a]"></span>
                        {{ $pageContent?->eyebrow ?: 'Get In Touch' }}
                    </div>

                    @if (filled($pageContent?->heading))
<h1 class="font-serif text-4xl font-light leading-[1.1] text-[#0d0d0d] md:text-5xl lg:text-6xl whitespace-pre-line">{{ $pageContent->heading }}</h1>
@else
<h1 class="font-serif text-4xl font-light leading-[1.1] text-[#0d0d0d] md:text-5xl lg:text-6xl">
                        Let's Talk
                        <br>
                        <em class="text-[#a08060]">Procurement.</em>
                    </h1>
@endif

                    @if (filled($pageContent?->description))
<p class="mt-7 max-w-2xl text-sm font-light leading-[1.9] text-[#555]">{{ $pageContent->description }}</p>
@else
<p class="mt-7 max-w-2xl text-sm font-light leading-[1.9] text-[#555]">
                        Whether you are looking for educational supplies, technology,
                        furniture, or specialized procurement solutions, our team is
                        ready to discuss your requirements.
                    </p>
@endif

                </div>


                {{-- CONTENT --}}
                <div class="mt-14 grid gap-12 lg:grid-cols-[0.85fr_1.15fr] lg:gap-20">

                    {{-- CONTACT INFORMATION --}}
                    <div>

                        <div class="border-t border-black/10">

                            {{-- ADDRESS --}}
                            <div class="flex gap-5 border-b border-black/10 py-6">

                                <div class="flex h-10 w-10 shrink-0 items-center justify-center border border-black/10 bg-white">
                                    <svg
                                        class="h-4 w-4 text-[#a08060]"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.5"
                                            d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 1118 0z"
                                        />
                                        <circle
                                            cx="12"
                                            cy="10"
                                            r="3"
                                        />
                                    </svg>
                                </div>

                                <div>
                                    <div class="mb-2 text-[9px] uppercase tracking-[0.2em] text-black/40">
                                        Office
                                    </div>

                                    <address class="not-italic text-sm leading-[1.8] text-[#0d0d0d]">
                                        15/F Asian Star Building,<br>
                                        Asean Drive Corner, Singapura Lane,<br>
                                        Filinvest City, Alabang,<br>
                                        Muntinlupa City
                                    </address>
                                </div>

                            </div>


                            {{-- PHONE --}}
                            <div class="flex gap-5 border-b border-black/10 py-6">

                                <div class="flex h-10 w-10 shrink-0 items-center justify-center border border-black/10 bg-white">
                                    <svg
                                        class="h-4 w-4 text-[#a08060]"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.5"
                                            d="M22 16.92v3a2 2 0 01-2.18 2
                                            19.79 19.79 0 01-8.63-3.07
                                            A19.5 19.5 0 013.07 9.81
                                            19.79 19.79 0 01.0.14
                                            2 2 0 012 1h3a2 2 0 012 1.72
                                            c.127.96.361 1.903.7 2.81
                                            a2 2 0 01-.45 2.11L6.09 8.91
                                            a16 16 0 006 6l1.27-1.27
                                            a2 2 0 012.11-.45
                                            c.907.339 1.85.573 2.81.7
                                            A2 2 0 0122 16.92z"
                                        />
                                    </svg>
                                </div>

                                <div>
                                    <div class="mb-2 text-[9px] uppercase tracking-[0.2em] text-black/40">
                                        Phone
                                    </div>

                                    <a
                                        href="tel:+63288217261"
                                        class="text-sm text-[#0d0d0d] transition hover:text-[#a08060]"
                                    >
                                        +632 8821 7261
                                    </a>

                                    <div class="mt-1 text-[11px] text-black/35">
                                        Office Line
                                    </div>
                                </div>

                            </div>


                            {{-- EMAIL --}}
                            <div class="flex gap-5 border-b border-black/10 py-6">

                                <div class="flex h-10 w-10 shrink-0 items-center justify-center border border-black/10 bg-white">
                                    <svg
                                        class="h-4 w-4 text-[#a08060]"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.5"
                                            d="M4 4h16c1.1 0 2 .9 2 2v12
                                            c0 1.1-.9 2-2 2H4a2 2 0 01-2-2V6
                                            c0-1.1.9-2 2-2z"
                                        />
                                        <polyline points="22,6 12,13 2,6" />
                                    </svg>
                                </div>

                                <div>
                                    <div class="mb-2 text-[9px] uppercase tracking-[0.2em] text-black/40">
                                        Email
                                    </div>

                                    <a
                                        href="mailto:info@metro-mobilia.com"
                                        class="text-sm text-[#0d0d0d] transition hover:text-[#a08060]"
                                    >
                                        info@metro-mobilia.com
                                    </a>

                                    <div class="mt-1 text-[11px] text-black/35">
                                        General Inquiries
                                    </div>
                                </div>

                            </div>


                            {{-- WEBSITE --}}
                            <div class="flex gap-5 border-b border-black/10 py-6">

                                <div class="flex h-10 w-10 shrink-0 items-center justify-center border border-black/10 bg-white">
                                    <svg
                                        class="h-4 w-4 text-[#a08060]"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <circle
                                            cx="12"
                                            cy="12"
                                            r="10"
                                        />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.5"
                                            d="M2 12h20
                                            M12 2a15.3 15.3 0 014 10
                                            15.3 15.3 0 01-4 10
                                            15.3 15.3 0 01-4-10
                                            15.3 15.3 0 014-10z"
                                        />
                                    </svg>
                                </div>

                                <div>
                                    <div class="mb-2 text-[9px] uppercase tracking-[0.2em] text-black/40">
                                        Website
                                    </div>

                                    <a
                                        href="https://www.metro-mobilia.com"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-sm text-[#0d0d0d] transition hover:text-[#a08060]"
                                    >
                                        www.metro-mobilia.com
                                    </a>

                                    <div class="mt-1 text-[11px] text-black/35">
                                        Corporate Website
                                    </div>
                                </div>

                            </div>

                        </div>


                        {{-- CONTACT NOTE --}}
                        <div class="mt-8 border-l-2 border-[#c8b89a] bg-white/50 px-5 py-4">

                            <div class="text-[9px] uppercase tracking-[0.18em] text-black/40">
                                Procurement Inquiries
                            </div>

                            <p class="mt-2 text-xs leading-[1.8] text-black/50">
                                For government, institutional, or corporate requirements,
                                please provide as much information as possible so our team
                                can better understand your procurement needs.
                            </p>

                        </div>

                    </div>


                    {{-- CONTACT FORM --}}
                    <div class="border border-black/10 bg-white p-6 shadow-sm sm:p-10">

                        <div class="mb-8">

                            <div class="text-[9px] uppercase tracking-[0.2em] text-black/40">
                                Send an Inquiry
                            </div>

                            <h2 class="mt-2 font-serif text-2xl font-light text-[#0d0d0d]">
                                Tell us what you need.
                            </h2>

                        </div>


                        {{-- SUCCESS MESSAGE --}}
                        @if(session('success'))
                            <div class="mb-6 border border-green-900/10 bg-green-50 px-4 py-4 text-xs text-green-800">
                                {{ session('success') }}
                            </div>
                        @endif


                        {{-- VALIDATION ERRORS --}}
                        @if($errors->any())
                            <div class="mb-6 border border-red-900/10 bg-red-50 px-4 py-4">

                                <div class="text-[9px] font-medium uppercase tracking-[0.18em] text-red-700">
                                    Please check the following
                                </div>

                                <ul class="mt-2 space-y-1 text-xs text-red-600">
                                    @foreach($errors->all() as $error)
                                        <li>• {{ $error }}</li>
                                    @endforeach
                                </ul>

                            </div>
                        @endif


                        <form
                            action="{{ route('contact.store') }}"
                            method="POST"
                            class="space-y-5"
                        >
                            @csrf

                            {{-- NAME --}}
                            <div class="grid gap-5 sm:grid-cols-2">

                                <div>

                                    <label
                                        for="first_name"
                                        class="mb-2 block text-[9px] uppercase tracking-[0.18em] text-black/45"
                                    >
                                        First Name
                                    </label>

                                    <input
                                        id="first_name"
                                        type="text"
                                        name="first_name"
                                        value="{{ old('first_name') }}"
                                        placeholder="Juan"
                                        required
                                        autocomplete="given-name"
                                        class="w-full border border-black/10 bg-[#f5f3ee] px-4 py-3.5 text-sm text-[#0d0d0d] outline-none transition placeholder:text-black/25 focus:border-[#a08060] focus:bg-white"
                                    >

                                </div>


                                <div>

                                    <label
                                        for="last_name"
                                        class="mb-2 block text-[9px] uppercase tracking-[0.18em] text-black/45"
                                    >
                                        Last Name
                                    </label>

                                    <input
                                        id="last_name"
                                        type="text"
                                        name="last_name"
                                        value="{{ old('last_name') }}"
                                        placeholder="Dela Cruz"
                                        required
                                        autocomplete="family-name"
                                        class="w-full border border-black/10 bg-[#f5f3ee] px-4 py-3.5 text-sm text-[#0d0d0d] outline-none transition placeholder:text-black/25 focus:border-[#a08060] focus:bg-white"
                                    >

                                </div>

                            </div>


                            {{-- ORGANIZATION --}}
                            <div>

                                <label
                                    for="organization"
                                    class="mb-2 block text-[9px] uppercase tracking-[0.18em] text-black/45"
                                >
                                    Organization / Agency
                                </label>

                                <input
                                    id="organization"
                                    type="text"
                                    name="organization"
                                    value="{{ old('organization') }}"
                                    placeholder="Department / Company Name"
                                    autocomplete="organization"
                                    class="w-full border border-black/10 bg-[#f5f3ee] px-4 py-3.5 text-sm text-[#0d0d0d] outline-none transition placeholder:text-black/25 focus:border-[#a08060] focus:bg-white"
                                >

                            </div>


                            {{-- EMAIL --}}
                            <div>

                                <label
                                    for="email"
                                    class="mb-2 block text-[9px] uppercase tracking-[0.18em] text-black/45"
                                >
                                    Email Address
                                </label>

                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="email@organization.gov.ph"
                                    required
                                    autocomplete="email"
                                    class="w-full border border-black/10 bg-[#f5f3ee] px-4 py-3.5 text-sm text-[#0d0d0d] outline-none transition placeholder:text-black/25 focus:border-[#a08060] focus:bg-white"
                                >

                            </div>


                            {{-- PRODUCT --}}
                            <div>

                                <label
                                    for="product_interest"
                                    class="mb-2 block text-[9px] uppercase tracking-[0.18em] text-black/45"
                                >
                                    Product Interest
                                </label>

                                <select
                                    id="product_interest"
                                    name="product_interest"
                                    class="w-full border border-black/10 bg-[#f5f3ee] px-4 py-3.5 text-sm text-[#0d0d0d] outline-none transition focus:border-[#a08060] focus:bg-white"
                                >
                                    <option value="">— Select a category —</option>

                                    <option
                                        value="School Furniture"
                                        @selected(old('product_interest') === 'School Furniture')
                                    >
                                        School Furniture
                                    </option>

                                    <option
                                        value="IT Equipment"
                                        @selected(old('product_interest') === 'IT Equipment')
                                    >
                                        IT Equipment (Laptops & Tablets)
                                    </option>

                                    <option
                                        value="Math & Science Kits"
                                        @selected(old('product_interest') === 'Math & Science Kits')
                                    >
                                        Math & Science Kits
                                    </option>

                                    <option
                                        value="Textbooks"
                                        @selected(old('product_interest') === 'Textbooks')
                                    >
                                        Textbooks
                                    </option>

                                    <option
                                        value="Manipulative Toys"
                                        @selected(old('product_interest') === 'Manipulative Toys')
                                    >
                                        Manipulative Toys
                                    </option>

                                    <option
                                        value="Other / Multiple Categories"
                                        @selected(old('product_interest') === 'Other / Multiple Categories')
                                    >
                                        Other / Multiple Categories
                                    </option>

                                </select>

                            </div>


                            {{-- MESSAGE --}}
                            <div>

                                <label
                                    for="message"
                                    class="mb-2 block text-[9px] uppercase tracking-[0.18em] text-black/45"
                                >
                                    Message
                                </label>

                                <textarea
                                    id="message"
                                    name="message"
                                    rows="6"
                                    placeholder="Briefly describe your procurement needs, product requirements, estimated quantity, or project details..."
                                    class="w-full resize-none border border-black/10 bg-[#f5f3ee] px-4 py-3.5 text-sm leading-[1.7] text-[#0d0d0d] outline-none transition placeholder:text-black/25 focus:border-[#a08060] focus:bg-white"
                                >{{ old('message') }}</textarea>

                            </div>


                            {{-- SUBMIT --}}
                            <button
                                type="submit"
                                class="group flex w-full items-center justify-center gap-3 bg-[#0d0d0d] px-5 py-4 text-[10px] font-medium uppercase tracking-[0.2em] text-white transition hover:bg-[#a08060]"
                            >
                                <span>Send Inquiry</span>

                                <span class="transition-transform duration-300 group-hover:translate-x-1">
                                    →
                                </span>
                            </button>

                            <p class="text-center text-[9px] leading-relaxed text-black/30">
                                By submitting this form, your inquiry will be forwarded
                                to Metro Mobilia Corporation for review.
                            </p>

                        </form>

                    </div>

                </div>

            </div>

        </section>
