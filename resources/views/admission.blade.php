<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>School Mngmnt Syst || Admission</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        * {
            font-family: "Google Sans", sans-serif;
        }
    </style>
</head>

<body>
    <x-layout>
        <main>
            {{-- ============ HERO (unchanged) ============ --}}
            <section
                class="relative w-full min-h-[calc(100dvh-80px)] lg:min-h-[calc(100dvh-124px)] bg-center bg-no-repeat overflow-hidden bg-cover flex items-center py-12 md:py-0"
                style="background-image: url('{{ asset('build/assets/admission-bg.jpg') }}')">

                <!-- Dark Overlay Layer -->
                <div class="absolute inset-0 w-full h-full bg-black/50"></div>

                <!-- Hero Content Layer -->
                <div class="relative z-10 w-full px-6 lg:px-28 text-white">
                    <div class="max-w-2xl flex flex-col items-start text-start lg:text-left gap-4">

                        <!-- Top Accent Line -->
                        <div class="bg-blue-400 w-26 h-1"></div>

                        <h3 class="text-3xl sm:text-4xl md:text-5xl font-semibold leading-tight">
                            Admission
                        </h3>

                        <p class="text-base sm:text-lg md:text-xl text-gray-200 max-w-lg leading-relaxed">
                            We provide an healthy learning environment as well as the smoothest admission process in
                            Itahari.
                        </p>

                    </div>
                </div>

            </section>

            {{-- ============ PROCESS (redesigned) ============ --}}
            <section class="w-full bg-white px-6 py-16 lg:px-28 lg:py-24" aria-labelledby="process-heading">
                <div class="max-w-2xl">
                    <h2 id="process-heading" class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-snug">
                        Four steps from first visit to first day
                    </h2>
                    <p class="mt-3 text-slate-600 leading-relaxed">
                        You can send an inquiry online, but admission is completed at the school office.
                    </p>
                </div>

                <ol class="mt-12 grid gap-10 lg:grid-cols-4 lg:gap-8">
                    @php
                        $steps = [
                            ['Inquiry', 'Visit us or call to learn about our programs and fees.'],
                            ['Application', 'Submit the filled form with the necessary documents.'],
                            ['Assessment', 'A short interaction and assessment for student placement.'],
                            ['Enrollment', 'Complete the formalities and join the EWPS family.'],
                        ];
                    @endphp

                    @foreach ($steps as $i => [$title, $text])
                        <li class="relative flex gap-4 lg:flex-col lg:gap-5">
                            {{-- connector: vertical on mobile, horizontal on desktop --}}
                            @unless ($loop->last)
                                <span aria-hidden="true"
                                    class="absolute left-5 top-12 -bottom-10 w-px bg-blue-200 lg:left-14 lg:top-5 lg:bottom-auto lg:right-4 lg:h-px lg:w-auto"></span>
                            @endunless

                            <span
                                class="relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-700 text-base font-semibold text-white ring-4 ring-white">
                                {{ $i + 1 }}
                            </span>

                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">{{ $title }}</h3>
                                <p class="mt-1.5 text-[15px] leading-relaxed text-slate-600 max-w-64">
                                    {{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>

            {{-- ============ INQUIRY FORM (redesigned) ============ --}}
            <section class="w-full bg-slate-50 border-y border-slate-200 px-6 py-16 lg:px-28 lg:py-24"
                aria-labelledby="inquiry-heading">
                <div class="grid gap-12 lg:grid-cols-5 lg:gap-16">

                    <!-- Left: context -->
                    <div class="lg:col-span-2">
                        <div class="flex items-center gap-3">
                            <img class="h-12 w-12 object-contain" src="{{ asset('build/assets/ewpes-logo.png') }}"
                                alt="East West Point English School logo">
                            <span class="text-sm font-semibold text-slate-700 leading-tight">East West Point<br>English
                                School</span>
                        </div>

                        <h2 id="inquiry-heading"
                            class="mt-8 text-2xl sm:text-3xl font-semibold text-slate-900 leading-snug">
                            Register your interest in two minutes
                        </h2>
                        <p class="mt-3 text-slate-600 leading-relaxed">
                            Fill in the form and our team will call you back. To finalize enrollment, please visit the
                            school administration office.
                        </p>

                        <div class="mt-8 border-l-4 border-blue-700 bg-white px-5 py-4">
                            <h3 class="text-sm font-semibold text-slate-900">Bring to the office</h3>
                            <ul class="mt-3 space-y-2 text-sm text-slate-600">
                                <li class="flex gap-2.5"><i class="fa-solid fa-check mt-0.5 text-blue-700"></i>Birth
                                    certificate</li>
                                <li class="flex gap-2.5"><i class="fa-solid fa-check mt-0.5 text-blue-700"></i>Previous
                                    school report card</li>
                                <li class="flex gap-2.5"><i class="fa-solid fa-check mt-0.5 text-blue-700"></i>Two
                                    passport-size photos</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Right: form -->
                    <div class="lg:col-span-3">
                        <form method="POST" action="{{ route('admission.store') }}"
                            class="grid grid-cols-1 gap-x-6 gap-y-5 rounded-lg border border-slate-200 border-t-4 border-t-blue-700 bg-white p-6 shadow-sm sm:grid-cols-2 sm:p-8">
                            @csrf

                            <div class="sm:col-span-2">
                                <h3 class="text-lg font-semibold text-slate-900">Registration inquiry form</h3>
                                <p class="mt-1 text-sm text-slate-500">All fields except remarks are required.</p>
                            </div>

                            @if ($errors->any())
                                <div role="alert"
                                    class="sm:col-span-2 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                                    <p class="font-semibold">Please fix the following:</p>
                                    <ul class="mt-1 list-disc space-y-0.5 pl-5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- Student name -->
                            <div class="sm:col-span-2">
                                <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">
                                    Student's full name
                                </label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}"
                                    placeholder="As written on the birth certificate" autocomplete="off" required
                                    class="block w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-blue-700 focus:ring-2 focus:ring-blue-700/25">
                            </div>

                            <!-- Grade -->
                            <div>
                                <label for="grade" class="mb-1.5 block text-sm font-medium text-slate-700">
                                    Seeking admission for
                                </label>
                                <div class="relative">
                                    <select id="grade" name="grade" required
                                        class="block w-full cursor-pointer appearance-none rounded-md border border-slate-300 bg-white px-3.5 py-2.5 pr-10 text-sm text-slate-900 outline-none transition focus:border-blue-700 focus:ring-2 focus:ring-blue-700/25">
                                        <option value="" disabled @selected(!old('grade'))>Select grade
                                        </option>
                                        <option value="nursery" @selected(old('grade') === 'nursery')>Nursery</option>
                                        <option value="lkg" @selected(old('grade') === 'lkg')>L.K.G</option>
                                        <option value="ukg" @selected(old('grade') === 'ukg')>U.K.G</option>
                                        @for ($g = 1; $g <= 10; $g++)
                                            <option value="grade {{ $g }}" @selected(old('grade') === "grade $g")>
                                                Grade {{ $g }}</option>
                                        @endfor
                                    </select>
                                    <i class="fa-solid fa-chevron-down pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"
                                        aria-hidden="true"></i>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="parentsNum" class="mb-1.5 block text-sm font-medium text-slate-700">
                                    Parent / guardian phone
                                </label>
                                <input id="parentsNum" type="tel" name="parentsNum" value="{{ old('parentsNum') }}"
                                    placeholder="98XXXXXXXX" inputmode="tel" autocomplete="tel" required
                                    class="block w-full rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-blue-700 focus:ring-2 focus:ring-blue-700/25">
                            </div>

                            <!-- Address / remarks -->
                            <div class="sm:col-span-2">
                                <label for="additional" class="mb-1.5 block text-sm font-medium text-slate-700">
                                    Address and remarks <span class="font-normal text-slate-400">(optional)</span>
                                </label>
                                <textarea id="additional" name="additional" rows="3"
                                    placeholder="Current address, or any questions you have for us"
                                    class="block w-full resize-none rounded-md border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-blue-700 focus:ring-2 focus:ring-blue-700/25">{{ old('additional') }}</textarea>
                            </div>

                            <!-- Submit -->
                            <div class="sm:col-span-2 pt-1">
                                <button type="submit"
                                    class="w-full cursor-pointer rounded-md bg-blue-700 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 sm:w-auto sm:min-w-48">
                                    Send inquiry
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            {{-- ============ FOOTER CTA (unchanged) ============ --}}
            <section
                class="w-full min-h-[60vh] px-6 py-10 lg:px-28 bg-center bg-cover bg-no-repeat flex items-center justify-start"
                style="background-image: url('{{ asset('build/assets/admission-footer.jpg') }}')">

                <div
                    class="w-full lg:w-1/2 flex flex-col items-center lg:items-start text-center lg:text-left gap-6 mt-12 lg:mt-0">

                    <div class="flex flex-col items-center lg:items-start">
                        <span class="text-lg text-white shadow-sm font-bold tracking-wide">BE THE PART OF THIS SCHOOL
                            AND GET
                            ACCESS TO STUDENT PORTAL.</span>
                        <div class="bg-blue-400 w-30 h-1 mt-1"></div>
                    </div>

                    @auth('student')
                        <a class="px-3 py-3 lg:px-5 lg:py-4 bg-blue-700 text-white hover:bg-blue-800 transition duration-300 ease-in-out whitespace-nowrap"
                            href="{{ route('student.dashboard') }}">Go to Student Portal <i
                                class="fa-solid fa-user-lock"></i></a>
                    @else
                        <a class="px-3 py-3 lg:px-5 lg:py-4 bg-blue-700 text-white hover:bg-blue-800 transition duration-300 ease-in-out whitespace-nowrap"
                            href="{{ route('student.login') }}">Student Login <i class="fa-solid fa-user-lock"></i></a>
                    @endauth
                </div>
            </section>

            @if (session('success'))
                <div id="success-modal"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm transition-opacity duration-300">

                    <div
                        class="relative w-full max-w-sm transform rounded-lg bg-white p-6 shadow-xl transition-all duration-300 scale-100 mx-4">

                        <button type="button" onclick="closeSuccessModal()" aria-label="Close"
                            class="absolute right-3 top-3 inline-flex justify-center rounded  px-4 py-2 text-3xl"> <i
                                class="fa-regular fa-circle-xmark"></i></button>
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-green-100 mb-4">
                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </div>

                        <div class="text-center">
                            <h3 class="text-lg  font-semibold text-slate-900">Success!</h3>
                            <p class="mt-2 text-sm text-slate-500">
                                {{ session('success') }}
                            </p>
                        </div>

                        <div class="mt-5">
                            <span
                                class="w-full inline-flex justify-center rounded bg-blue-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-800 focus:outline-none transition-colors">
                                Thanks! We will contact you soon.
                            </span>
                        </div>
                    </div>
                </div>

                <script>
                    function closeSuccessModal() {
                        const modal = document.getElementById('success-modal');
                        if (modal) {
                            modal.classList.add('opacity-0', 'pointer-events-none');
                            setTimeout(() => modal.remove(), 300);
                        }
                    }
                </script>
            @endif

        </main>
    </x-layout>
</body>

</html>
