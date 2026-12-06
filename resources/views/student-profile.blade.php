<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | {{ $student->first_name }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
</head>
@php
    $fullName = trim($student->first_name . ' ' . $student->last_name);
    $initials = strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1));
@endphp

<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div id="overlay" class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden" hidden></div>

    <aside id="sidebar" aria-label="Student navigation"
        class="fixed inset-y-0 left-0 z-40 flex w-[85vw] max-w-xs -translate-x-full flex-col bg-blue-800 text-blue-50 transition-transform duration-200 motion-reduce:transition-none lg:w-72 lg:max-w-none lg:translate-x-0">
        <div class="flex h-18 shrink-0 items-center justify-between border-b border-blue-700 px-5">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img class="h-12 w-12 rounded-full bg-white object-contain p-0.5" src="{{ asset('build/assets/ewpes-logo.png') }}" alt="EWPES logo">
                <span class="leading-tight">
                    <span class="block text-lg font-bold text-white">East West Point</span>
                    <span class="block text-sm text-blue-200">Student portal</span>
                </span>
            </a>
            <button id="close-btn" type="button" aria-label="Close menu" class="rounded-md p-2 text-blue-100 hover:bg-blue-700 lg:hidden">
                <i class="fa-solid fa-xmark text-xl" aria-hidden="true"></i>
            </button>
        </div>

        <div class="mx-4 mt-5 flex items-center gap-3 rounded-md bg-blue-700/60 p-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white text-base font-semibold text-blue-800">{{ $initials }}</span>
            <div class="min-w-0 leading-tight">
                <p class="truncate text-base font-semibold text-white">{{ $fullName }}</p>
                <p class="text-sm text-blue-200">{{ $student->grade ?? '—' }} &middot; {{ $student->student_id }}</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 pb-4 pt-5">
            <ul class="space-y-1">
                <li><a href="{{ route('student.dashboard') }}" class="flex items-center gap-3.5 rounded-md px-3.5 py-3 text-base font-medium text-blue-100 transition-colors hover:bg-blue-700 hover:text-white"><i class="fa-solid fa-gauge-high w-6 text-center text-lg" aria-hidden="true"></i><span>Dashboard</span></a></li>
            </ul>
            <p class="px-3.5 pb-2 pt-6 text-sm font-medium text-blue-300">Account</p>
            <ul class="space-y-1">
                <li><a href="{{ route('student.fees') }}" class="flex items-center gap-3.5 rounded-md px-3.5 py-3 text-base font-medium text-blue-100 transition-colors hover:bg-blue-700 hover:text-white"><i class="fa-solid fa-receipt w-6 text-center text-lg" aria-hidden="true"></i><span>Fees</span></a></li>
                <li><a href="{{ route('student.profile') }}" aria-current="page" class="flex items-center gap-3.5 rounded-md bg-blue-700 px-3.5 py-3 text-base font-medium text-white"><i class="fa-solid fa-id-card w-6 text-center text-lg" aria-hidden="true"></i><span>Profile</span></a></li>
                <li><a href="{{ route('student.password.change') }}" class="flex items-center gap-3.5 rounded-md px-3.5 py-3 text-base font-medium text-blue-100 transition-colors hover:bg-blue-700 hover:text-white"><i class="fa-solid fa-key w-6 text-center text-lg" aria-hidden="true"></i><span>Change Password</span></a></li>
            </ul>
        </nav>

        <div class="shrink-0 border-t border-blue-700 p-4">
            <form method="POST" action="{{ route('student.logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3.5 rounded-md px-3.5 py-3 text-base font-medium text-blue-100 transition-colors hover:bg-blue-700 hover:text-white">
                    <i class="fa-solid fa-right-from-bracket w-6 text-center text-lg" aria-hidden="true"></i><span>Log out</span>
                </button>
            </form>
        </div>
    </aside>

    <div id="top" class="lg:pl-72">
        <header class="sticky top-0 z-20 flex h-18 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button id="menu-btn" type="button" aria-controls="sidebar" aria-expanded="false" aria-label="Open menu" class="-ml-2 rounded-md p-2 text-slate-600 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-blue-700 lg:hidden">
                    <i class="fa-solid fa-bars text-lg" aria-hidden="true"></i>
                </button>
                <h1 class="text-lg font-semibold text-slate-900">My Profile</h1>
            </div>
        </header>

        <main class="space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            <section>
                <h2 class="text-2xl font-semibold text-slate-900 sm:text-3xl">Your student profile</h2>
                <p class="mt-1 text-slate-600">Review the personal information associated with your student portal account.</p>
            </section>

            <section class="max-w-3xl rounded-md border border-slate-200 bg-white p-6 shadow-sm sm:p-8" aria-label="Student profile details">
                <div class="flex items-center gap-4 border-b border-slate-100 pb-5">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xl font-semibold text-blue-700">{{ $initials }}</div>
                    <div class="min-w-0">
                        <h2 class="truncate text-lg font-semibold text-gray-900">{{ $fullName }}</h2>
                        <p class="text-sm text-gray-500">Student ID: {{ $student->student_id }}</p>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">
                    <div><p class="text-xs font-semibold text-gray-500">First Name</p><p class="mt-1 break-words text-sm font-medium text-gray-900">{{ $student->first_name }}</p></div>
                    <div><p class="text-xs font-semibold text-gray-500">Last Name</p><p class="mt-1 break-words text-sm font-medium text-gray-900">{{ $student->last_name }}</p></div>
                    <div><p class="text-xs font-semibold text-gray-500">Grade / Class</p><p class="mt-1 text-sm font-medium text-gray-900">{{ $student->grade ?? '—' }}</p></div>
                    <div><p class="text-xs font-semibold text-gray-500">Email Address</p><p class="mt-1 break-all text-sm font-medium text-gray-900">{{ $student->email }}</p></div>
                </div>

                <div class="mt-6 rounded-lg border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-800" role="note">
                    <i class="fa-solid fa-circle-info mr-1" aria-hidden="true"></i>
                    To update your name, grade, or email, please contact the school administration.
                </div>
            </section>
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuBtn = document.getElementById('menu-btn');
        const closeBtn = document.getElementById('close-btn');

        function setSidebar(open) {
            sidebar.classList.toggle('-translate-x-full', !open);
            overlay.hidden = !open;
            menuBtn.setAttribute('aria-expanded', open);
            document.body.classList.toggle('overflow-hidden', open);
        }

        menuBtn.addEventListener('click', () => setSidebar(true));
        closeBtn.addEventListener('click', () => setSidebar(false));
        overlay.addEventListener('click', () => setSidebar(false));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setSidebar(false);
        });
    </script>
</body>
</html>
