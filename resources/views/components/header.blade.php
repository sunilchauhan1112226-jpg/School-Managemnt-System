@php
    $navLinks = [
        ['route' => 'home', 'label' => 'Home', 'mobile' => 'Home'],
        ['route' => 'about', 'label' => 'About', 'mobile' => 'About'],
        ['route' => 'academics', 'label' => 'Academics', 'mobile' => 'Academics'],
        ['route' => 'contact', 'label' => 'Contact', 'mobile' => 'Contact'],
        ['route' => 'admission', 'label' => 'Admission', 'mobile' => 'Admission'],
        ['route' => 'blog.updates', 'label' => 'Blog & Updates', 'mobile' => 'Blog'],
    ];
@endphp

<header id="site-header" class="w-full sticky top-0 z-50 bg-white shadow-sm transition-shadow duration-300">

    <!-- Top bar: desktop only. Collapses once the page is scrolled (see script). -->
    <div id="top-bar"
        class="hidden lg:flex h-11 overflow-hidden bg-blue-700 text-white items-center justify-between px-6 lg:px-28 text-sm border-b border-blue-400 transition-[height] duration-300 ease-in-out motion-reduce:transition-none">
        <div>
            <a href="#" class="text-[13px]"><i class="fa-solid fa-location-dot text-md"></i> ITAHARI-SUB-METROPOLITON
                CITY TARAHARA 20</a>
        </div>
        <div class="flex gap-4">
            <a href="mailto:info@ewpes.edu.np"><i class="fa-solid fa-envelope"></i> info@ewpes.edu.np</a>
            <a href="mailto:admin@ewpes.edu.np">admin@ewpes.edu.np</a>
            <a href="tel:+9779708545589"><i class="fa-solid fa-phone"></i> +977 9708545589</a>
            <a href="tel:+9779829399342">9829399342</a>
        </div>
    </div>

    <!-- Main navigation -->
    <nav aria-label="Main"
        class="relative bg-white text-gray-800 h-20 flex items-center px-4 md:px-12 lg:px-28 justify-between z-50">

        <!-- Brand -->
        <a href="{{ route('home') }}" class="h-[70%] flex gap-2 items-center">
            <img class="h-full object-contain" src="{{ asset('build/assets/ewpes-logo.png') }}" alt="EWPES logo">
            <div class="flex flex-col lg:hidden xl:flex gap-0.5">
                <span class="text-lg font-bold text-blue-700 leading-tight">East West Point</span>
                <span class="font-extralight text-xs">English School</span>
            </div>
        </a>

        <!-- Desktop links -->
        <div class="hidden lg:flex items-center gap-4 lg:gap-8 justify-between font-medium">
            @foreach ($navLinks as $link)
                @php $active = request()->routeIs($link['route']); @endphp
                <a href="{{ route($link['route']) }}" @if ($active) aria-current="page" @endif
                    class="nav-link relative text-base lg:text-lg font-semibold transition-colors hover:text-blue-700
                           after:absolute after:inset-x-0 after:-bottom-1.5 after:h-0.5 after:origin-left after:bg-blue-700 after:transition-transform after:duration-300
                           {{ $active ? 'text-blue-700 after:scale-x-100' : 'text-gray-800 after:scale-x-0 hover:after:scale-x-100' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach

            @auth('student')
                <a class="px-3 py-3 lg:px-5 lg:py-4 bg-blue-700 text-white hover:bg-blue-800 transition duration-300 ease-in-out whitespace-nowrap"
                    href="{{ route('student.dashboard') }}">Go to Student Portal <i class="fa-solid fa-user-lock"></i></a>
            @else
                <a class="block px-4 py-3 bg-blue-700 text-white hover:bg-blue-800 transition duration-300 ease-in-out whitespace-nowrap"
                        href="{{ route('student.login') }}">Student Login <i class="fa-solid fa-user-lock"></i></a>
            @endauth
        </div>

        <!-- Mobile menu button: hamburger turns into a close icon via aria-expanded -->
        <button id="mobile-menu-btn" type="button" aria-controls="mobile-menu" aria-expanded="false"
            aria-label="Open navigation menu"
            class="group lg:hidden p-2 -mr-2 text-gray-600 hover:text-blue-700 focus-visible:outline-2 focus-visible:outline-blue-700">
            <svg class="w-6 h-6 group-aria-expanded:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg class="w-6 h-6 hidden group-aria-expanded:block" fill="none" stroke="currentColor"
                viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>

        <!-- Mobile dropdown (animated; invisible = not focusable while closed) -->
        <div id="mobile-menu" data-open="false"
            class="absolute top-full right-0 w-72 max-w-[85vw] max-h-[calc(100dvh-5rem)] overflow-y-auto bg-white border-t border-gray-100 flex flex-col px-4 py-4 gap-1 font-medium shadow-lg lg:hidden z-40
                   invisible opacity-0 -translate-y-2 transition duration-200 ease-out motion-reduce:transition-none
                   data-[open=true]:visible data-[open=true]:opacity-100 data-[open=true]:translate-y-0">
            @foreach ($navLinks as $link)
                @php $active = request()->routeIs($link['route']); @endphp
                <a href="{{ route($link['route']) }}" @if ($active) aria-current="page" @endif
                    class="py-3 pl-3 text-base font-semibold border-l-2 transition-colors hover:text-blue-700
                           {{ $active ? 'border-blue-700 text-blue-700 bg-blue-50' : 'border-transparent text-gray-800' }}">
                    {{ $link['mobile'] }}
                </a>
            @endforeach
            <div class="pt-3">
                @auth('student')
                    <a class="block px-4 py-3 bg-blue-700 text-white hover:bg-blue-800 transition duration-300 ease-in-out whitespace-nowrap"
                        href="{{ route('student.dashboard') }}">Go to Student Portal <i
                            class="fa-solid fa-user-lock"></i></a>
                @else
                    <a class="block px-4 py-3 bg-blue-700 text-white hover:bg-blue-800 transition duration-300 ease-in-out whitespace-nowrap"
                        href="{{ route('student.login') }}">Student Login <i class="fa-solid fa-user-lock"></i></a>
                @endauth
            </div>
        </div>
    </nav>
</header>

<script>
    (() => {
        const header = document.getElementById('site-header');
        const topBar = document.getElementById('top-bar');
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        if (!header || !btn || !menu) return;

        /* ---------- Mobile menu ---------- */
        const setMenu = (open, returnFocus = false) => {
            menu.dataset.open = String(open);
            btn.setAttribute('aria-expanded', String(open));
            btn.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
            if (!open && returnFocus) btn.focus();
        };
        const isOpen = () => menu.dataset.open === 'true';

        btn.addEventListener('click', () => setMenu(!isOpen()));
        menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setMenu(false)));

        // Click outside closes the menu
        document.addEventListener('click', (e) => {
            if (isOpen() && !menu.contains(e.target) && !btn.contains(e.target)) setMenu(false);
        });

        // Escape closes the menu and returns focus to the button
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isOpen()) setMenu(false, true);
        });

        // Reset if the window grows past the mobile breakpoint
        window.matchMedia('(min-width: 1024px)').addEventListener('change', (e) => {
            if (e.matches) setMenu(false);
        });

        /* ---------- Scroll behaviour ---------- */
        // Top bar collapses after scrolling down; two thresholds avoid flicker
        // (collapsing shifts the page up by the bar's height).
        const COLLAPSE_AT = 80,
            EXPAND_AT = 20;
        const barHeight = topBar ? topBar.offsetHeight : 0;
        let collapsed = false,
            ticking = false;

        const update = () => {
            const y = window.scrollY;
            header.classList.toggle('shadow-md', y > 8);
            header.classList.toggle('shadow-sm', y <= 8);

            if (topBar) {
                if (!collapsed && y > COLLAPSE_AT) {
                    collapsed = true;
                    topBar.style.height = '0px';
                    topBar.style.borderBottomWidth = '0px';
                } else if (collapsed && y < EXPAND_AT) {
                    collapsed = false;
                    topBar.style.height = barHeight + 'px';
                    topBar.style.borderBottomWidth = '';
                }
            }
            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(update);
            }
        }, {
            passive: true
        });
        update();
    })();
</script>
