<div
    class="w-full px-6 md:px-16 lg:px-28 py-10 md:py-0 md:min-h-[22vh] bg-[#2a2a2a] text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
    <div class="w-full md:w-[56%] flex flex-col gap-2">
        <h6 class="text-xl">NEED HELP?</h6>
        <span class="text-2xl md:text-3xl font-semibold inline-block wrap-break-word">Don't hesitate to contact us for
            more information about the school.</span>
    </div>
    <div class="w-full md:w-auto">
        <a class="inline-block text-center w-full md:w-auto px-10 py-4 bg-transparent border border-white hover:bg-black hover:border-black transition duration-300 ease-in-out focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
            href="{{ route('contact') }}">Contact Us</a>
    </div>
</div>

<!-- Footer Section -->
<footer id="site-footer"
    class="bg-[#0638cc] text-white flex justify-center flex-col px-6 md:px-16 lg:px-28 w-full py-10 md:py-0 md:min-h-[56vh]">
    <div class="top-footer grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-8 border-b border-white pb-8">

        <!-- About -->
        <div class="sm:col-span-2 flex flex-col gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 w-fit">
                <img class="h-auto w-16 shrink-0 sm:w-18" src="{{ asset('build/assets/ewpes-logo.png') }}" alt="EWPES logo">
                <div class="flex flex-col">
                    <span class="text-lg font-bold text-white leading-tight">East West Point</span>
                    <span class="font-extralight text-xs">English School</span>
                </div>
            </a>
            <span>We provide an healthy study friendly environment so students can study happily here in ewpes.</span>
            <div class="flex gap-5 items-center">
                @php
                    $socials = [
                        ['Facebook',  'fa-facebook-f', '#'],
                        ['Instagram', 'fa-instagram',  '#'],
                        ['TikTok',    'fa-tiktok',     '#'],
                        ['LinkedIn',  'fa-linkedin',   '#'],
                    ];
                @endphp
                @foreach ($socials as [$label, $icon, $url])
                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }}"
                        class="w-10 h-10 flex items-center justify-center border border-white rounded-full transition duration-300 ease-in-out hover:bg-blue-300 hover:text-black hover:border-blue-300 hover:scale-125 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        <i class="fa-brands {{ $icon }}" aria-hidden="true"></i>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Contact info -->
        <div class="col-span-2">
            <h6 class="font-semibold text-xl mb-3">Contact Info</h6>
            <div class="flex flex-col gap-2">
                <span><i class="fa-solid fa-location-dot text-blue-300 pr-8" aria-hidden="true"></i> 56705 Itahari
                    Tarahara, Nepal</span>
                <a class="transition-colors duration-300 hover:text-blue-200" href="tel:+97725587171"><i
                        class="fa-solid fa-phone text-blue-300 pr-8" aria-hidden="true"></i> (+977) 025-587171</a>
                <a class="transition-colors duration-300 hover:text-blue-200" href="mailto:info@ewpes.edu.np"><i
                        class="fa-regular fa-envelope text-blue-300 pr-8" aria-hidden="true"></i>
                    info@ewpes.edu.np</a>

                {{-- Office hours + live open/closed badge. Edit the data-* attributes to match the school.
                     Hours are 24h in Nepal time. Days: 0 = Sunday ... 6 = Saturday. --}}
                <div id="office-hours" data-open="9" data-close="17" data-days="0,1,2,3,4,5"
                    class="flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span><i class="fa-solid fa-clock text-blue-300 pr-8" aria-hidden="true"></i> Office Hours 9AM -
                        5PM</span>
                    <span id="office-status" hidden
                        class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-2.5 py-0.5 text-xs font-semibold">
                        <span id="office-dot" class="h-2 w-2 rounded-full bg-gray-300" aria-hidden="true"></span>
                        <span id="office-status-text"></span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Quick inquiry -->
        <div class="sm:col-span-2 flex flex-col gap-4">
            <h6 class="font-semibold text-xl">Request an Email</h6>
            <span>Send your name and email below and our admin shall soon contact you.</span>

            <form id="quick-inquiry-form" method="POST" action="{{ route('quickInquiry.store') }}" novalidate>
                @csrf

                @if ($errors->any())
                    <div role="alert"
                        class="mb-3 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 shadow-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="w-full flex flex-col gap-2">
                    <div class="flex flex-col sm:flex-row gap-2 w-full">
                        <div class="w-full">
                            <label for="qi-name" class="sr-only">Name</label>
                            <input id="qi-name" type="text" name="name" placeholder="Name" autocomplete="name" required
                                aria-describedby="qi-name-error"
                                class="bg-white px-3 py-2 text-slate-900 placeholder-slate-500 text-lg w-full border border-blue-200 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-300 aria-invalid:border-red-400 aria-invalid:ring-2 aria-invalid:ring-red-300">
                            <p id="qi-name-error" class="mt-1 min-h-0 text-sm text-red-100" hidden></p>
                        </div>
                        <div class="w-full">
                            <label for="qi-email" class="sr-only">Email</label>
                            <input id="qi-email" type="email" name="email" placeholder="Email" autocomplete="email"
                                required aria-describedby="qi-email-error"
                                class="bg-white px-3 py-2 text-slate-900 placeholder-slate-500 text-lg w-full border border-blue-200 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-300 aria-invalid:border-red-400 aria-invalid:ring-2 aria-invalid:ring-red-300">
                            <p id="qi-email-error" class="mt-1 text-sm text-red-100" hidden></p>
                        </div>
                    </div>
                    <button id="qi-submit" type="submit"
                        class="bg-blue-600 w-full py-2 text-white font-semibold hover:bg-blue-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-offset-2 focus:ring-offset-[#0638cc] disabled:cursor-not-allowed disabled:opacity-70">
                        <span id="qi-submit-label">SUBMIT</span>
                    </button>
                </div>
            </form>
            <div id="qi-feedback" role="status" aria-live="polite" hidden
                class="fixed top-6 left-1/2 z-50 -translate-x-1/2 -translate-y-3 rounded-md bg-blue-700 px-5 py-3 text-white shadow-lg opacity-0 transition-all duration-300 data-[show=true]:translate-y-0 data-[show=true]:opacity-100 motion-reduce:transition-none"></div>
        </div>
    </div>

    <!-- Bottom footer -->
    <div class="bottom-footer grid grid-cols-1 md:grid-cols-3 mt-5 text-center md:text-left gap-4">
        <span class="md:col-span-3">Copyright © {{ date('Y') }} Hiamlyx tech, All rights reserved.</span>
    </div>
</footer>

<!-- Back to top -->
<button id="back-to-top" type="button" aria-label="Back to top" hidden
    class="fixed bottom-6 right-6 z-40 flex h-11 w-11 items-center justify-center rounded-full bg-blue-700 text-white shadow-lg ring-2 ring-white transition duration-300 hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 opacity-0 translate-y-2 data-[show=true]:opacity-100 data-[show=true]:translate-y-0 motion-reduce:transition-none">
    <i class="fa-solid fa-chevron-up" aria-hidden="true"></i>
</button>

<script>
    (() => {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        /* ---------- Back to top ---------- */
        const toTop = document.getElementById('back-to-top');
        if (toTop) {
            let shown = false, ticking = false;
            const setShown = (on) => {
                if (on === shown) return;
                shown = on;
                if (on) { toTop.hidden = false; requestAnimationFrame(() => toTop.dataset.show = 'true'); }
                else {
                    toTop.dataset.show = 'false';
                    setTimeout(() => { if (!shown) toTop.hidden = true; }, reduceMotion ? 0 : 300);
                }
            };
            window.addEventListener('scroll', () => {
                if (ticking) return;
                ticking = true;
                requestAnimationFrame(() => { setShown(window.scrollY > 500); ticking = false; });
            }, { passive: true });
            toTop.addEventListener('click', () =>
                window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }));
        }

        /* ---------- Office open / closed badge (Nepal time) ---------- */
        const hours = document.getElementById('office-hours');
        const badge = document.getElementById('office-status');
        if (hours && badge) {
            const openH  = Number(hours.dataset.open);
            const closeH = Number(hours.dataset.close);
            const days   = hours.dataset.days.split(',').map(Number);

            const render = () => {
                const parts = new Intl.DateTimeFormat('en-US', {
                    timeZone: 'Asia/Kathmandu', weekday: 'short', hour: 'numeric', hourCycle: 'h23'
                }).formatToParts(new Date());
                const wd   = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']
                                .indexOf(parts.find(p => p.type === 'weekday').value);
                const hour = Number(parts.find(p => p.type === 'hour').value);
                const open = days.includes(wd) && hour >= openH && hour < closeH;

                document.getElementById('office-status-text').textContent = open ? 'Open now' : 'Closed now';
                document.getElementById('office-dot').className =
                    'h-2 w-2 rounded-full ' + (open ? 'bg-green-400' : 'bg-red-300');
                badge.hidden = false;
            };
            render();
            setInterval(render, 60_000);
        }

        /* ---------- Quick inquiry form ---------- */
        const form = document.getElementById('quick-inquiry-form');
        if (form) {
            const nameInput  = document.getElementById('qi-name');
            const emailInput = document.getElementById('qi-email');
            const submitBtn  = document.getElementById('qi-submit');
            const submitText = document.getElementById('qi-submit-label');
            const idleText   = submitText.textContent;
            const feedback   = document.getElementById('qi-feedback');
            let feedbackTimer;
            let feedbackHideTimer;

            const showFeedback = (message) => {
                clearTimeout(feedbackTimer);
                clearTimeout(feedbackHideTimer);
                feedback.textContent = message;
                feedback.hidden = false;
                requestAnimationFrame(() => { feedback.dataset.show = 'true'; });
                feedbackTimer = setTimeout(() => {
                    feedback.dataset.show = 'false';
                    feedbackHideTimer = setTimeout(() => { feedback.hidden = true; }, reduceMotion ? 0 : 300);
                }, 4000);
            };

            const setError = (input, message) => {
                const out = document.getElementById(input.id + '-error');
                out.textContent = message;
                out.hidden = !message;
                if (message) input.setAttribute('aria-invalid', 'true');
                else input.removeAttribute('aria-invalid');
            };

            const check = (input) => {
                const value = input.value.trim();
                let message = '';
                if (input === nameInput) {
                    if (!value) message = 'Enter your name.';
                    else if (value.length < 2) message = 'Name is too short.';
                } else {
                    if (!value) message = 'Enter your email address.';
                    else if (input.validity.typeMismatch || !/^\S+@\S+\.\S+$/.test(value))
                        message = 'Enter a valid email, like name@example.com.';
                }
                setError(input, message);
                return !message;
            };

            // Validate on leaving a field; once invalid, re-check live as they fix it.
            [nameInput, emailInput].forEach((input) => {
                input.addEventListener('blur', () => { if (input.value || input.hasAttribute('aria-invalid')) check(input); });
                input.addEventListener('input', () => { if (input.hasAttribute('aria-invalid')) check(input); });
            });

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const okName  = check(nameInput);
                const okEmail = check(emailInput);
                if (!okName || !okEmail) {
                    (okName ? emailInput : nameInput).focus();
                    return;
                }

                // Submit in the background so the page stays in place.
                submitBtn.disabled = true;
                submitText.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> SENDING…';
                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!response.ok) {
                        const result = await response.json().catch(() => ({}));
                        if (result.errors?.name?.[0]) setError(nameInput, result.errors.name[0]);
                        if (result.errors?.email?.[0]) setError(emailInput, result.errors.email[0]);
                        throw new Error(result.message || 'Unable to send your request. Please try again.');
                    }

                    form.reset();
                    [nameInput, emailInput].forEach((input) => setError(input, ''));
                    showFeedback('Message sent! Our admin will contact you soon.');
                } catch (error) {
                    showFeedback(error.message || 'Unable to send your request. Please try again.');
                } finally {
                    submitBtn.disabled = false;
                    submitText.textContent = idleText;
                }
            });

            // Restore the button if the user comes back via the browser's back button.
            window.addEventListener('pageshow', (e) => {
                if (e.persisted) { submitBtn.disabled = false; submitText.textContent = idleText; }
            });
        }
    })();
</script>
