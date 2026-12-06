<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | {{ $student->first_name }} {{ $student->last_name }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        * {
            font-family: "Google Sans", sans-serif;
            scroll-behavior: smooth;
        }
    </style>
</head>

@php
    $fullName = trim($student->first_name . ' ' . $student->last_name);
    $initials = strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1));
    $today = now()->format('l, j F Y');

    // ✅ RESULTS MODULE — normalize the average for display
    $avgDisplay = is_null($latestAverage) ? '—' : $latestAverage . '%';
    $avgColorCls = is_null($latestAverage)
        ? 'text-slate-900'
        : ($latestAverage >= 60
            ? 'text-green-600'
            : ($latestAverage >= 40
                ? 'text-yellow-600'
                : 'text-red-600'));
    $avgSubLabel = $latestExamName ?? 'No exams yet';
@endphp

<body class="bg-slate-100 text-slate-800 antialiased">

    <div id="overlay" class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden" hidden></div>

    <!-- ================= SIDEBAR ================= -->
    <aside id="sidebar" aria-label="Student navigation"
        class="fixed inset-y-0 left-0 z-40 flex w-[85vw] max-w-xs -translate-x-full flex-col bg-blue-800 text-blue-50 transition-transform duration-200 motion-reduce:transition-none lg:w-72 lg:max-w-none lg:translate-x-0">

        <div class="flex h-18 shrink-0 items-center justify-between border-b border-blue-700 px-5">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img class="h-12 w-12 rounded-full bg-white object-contain p-0.5"
                    src="{{ asset('build/assets/ewpes-logo.png') }}" alt="EWPES logo">
                <span class="leading-tight">
                    <span class="block text-lg font-bold text-white">East West Point</span>
                    <span class="block text-sm text-blue-200">Student portal</span>
                </span>
            </a>
            <button id="close-btn" type="button" aria-label="Close menu"
                class="rounded-md p-2 text-blue-100 hover:bg-blue-700 lg:hidden">
                <i class="fa-solid fa-xmark text-xl" aria-hidden="true"></i>
            </button>
        </div>

        <div class="mx-4 mt-5 flex items-center gap-3 rounded-md bg-blue-700/60 p-3">
            <span
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white text-base font-semibold text-blue-800">
                {{ $initials }}
            </span>
            <div class="min-w-0 leading-tight">
                <p class="truncate text-base font-semibold text-white">{{ $fullName }}</p>
                <p class="text-sm text-blue-200">{{ $student->grade ?? '—' }} &middot; {{ $student->student_id }}</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 pb-4 pt-5">
            <ul class="space-y-1">
                <li>
                    <a href="#top"
                        class="flex items-center gap-3.5 rounded-md px-3.5 py-3 text-base font-medium transition-colors focus-visible:outline-2 focus-visible:outline-white text-blue-100 hover:bg-blue-700 hover:text-white">
                        <i class="fa-solid fa-gauge-high w-6 text-center text-lg" aria-hidden="true"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="#routine"
                        class="flex items-center gap-3.5 rounded-md px-3.5 py-3 text-base font-medium transition-colors focus-visible:outline-2 focus-visible:outline-white text-blue-100 hover:bg-blue-700 hover:text-white">
                        <i class="fa-solid fa-calendar-days w-6 text-center text-lg" aria-hidden="true"></i>
                        <span>Routine</span>
                    </a>
                </li>
                <li>
                    <a href="#homework"
                        class="flex items-center gap-3.5 rounded-md px-3.5 py-3 text-base font-medium transition-colors focus-visible:outline-2 focus-visible:outline-white text-blue-100 hover:bg-blue-700 hover:text-white">
                        <i class="fa-solid fa-book-open w-6 text-center text-lg" aria-hidden="true"></i>
                        <span>Homework</span>
                        @if ($homeworkPending > 0)
                            <span class="ml-auto rounded-full bg-blue-600 text-white px-2 py-0.5 text-xs font-semibold">
                                {{ $homeworkPending }}
                            </span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="#attendance"
                        class="flex items-center gap-3.5 rounded-md px-3.5 py-3 text-base font-medium transition-colors focus-visible:outline-2 focus-visible:outline-white text-blue-100 hover:bg-blue-700 hover:text-white">
                        <i class="fa-solid fa-user-check w-6 text-center text-lg" aria-hidden="true"></i>
                        <span>Attendance</span>
                    </a>
                </li>
                <li>
                    <a href="#results"
                        class="flex items-center gap-3.5 rounded-md px-3.5 py-3 text-base font-medium transition-colors focus-visible:outline-2 focus-visible:outline-white text-blue-100 hover:bg-blue-700 hover:text-white">
                        <i class="fa-solid fa-chart-column w-6 text-center text-lg" aria-hidden="true"></i>
                        <span>Results</span>
                    </a>
                </li>
                <li>
                    <a href="#notices"
                        class="flex items-center gap-3.5 rounded-md px-3.5 py-3 text-base font-medium transition-colors focus-visible:outline-2 focus-visible:outline-white text-blue-100 hover:bg-blue-700 hover:text-white">
                        <i class="fa-solid fa-bullhorn w-6 text-center text-lg" aria-hidden="true"></i>
                        <span>Notices</span>
                        @if (count($notices) > 0)
                            <span class="ml-auto rounded-full bg-blue-600 text-white px-2 py-0.5 text-xs font-semibold">
                                {{ count($notices) }}
                            </span>
                        @endif
                    </a>
                </li>
            </ul>
            <p class="px-3.5 pb-2 pt-6 text-sm font-medium text-blue-300">Account</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('student.fees') }}"
                        class="flex items-center gap-3.5 rounded-md px-3.5 py-3 text-base font-medium transition-colors focus-visible:outline-2 focus-visible:outline-white text-blue-100 hover:bg-blue-700 hover:text-white">
                        <i class="fa-solid fa-receipt w-6 text-center text-lg" aria-hidden="true"></i>
                        <span>Fees</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('student.profile') }}"
                        class="flex items-center gap-3.5 rounded-md px-3.5 py-3 text-base font-medium transition-colors focus-visible:outline-2 focus-visible:outline-white text-blue-100 hover:bg-blue-700 hover:text-white">
                        <i class="fa-solid fa-id-card w-6 text-center text-lg" aria-hidden="true"></i>
                        <span>Profile</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('student.password.change') }}"
                        class="flex items-center gap-3.5 rounded-md px-3.5 py-3 text-base font-medium transition-colors focus-visible:outline-2 focus-visible:outline-white text-blue-100 hover:bg-blue-700 hover:text-white">
                        <i class="fa-solid fa-key w-6 text-center text-lg" aria-hidden="true"></i>
                        <span>Change Password</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="shrink-0 border-t border-blue-700 p-4">
            <form method="POST" action="{{ route('student.logout') }}">
                @csrf
                <button type="submit"
                    class="flex w-full items-center gap-3.5 rounded-md px-3.5 py-3 text-base font-medium transition-colors focus-visible:outline-2 focus-visible:outline-white text-blue-100 hover:bg-blue-700 hover:text-white">
                    <i class="fa-solid fa-right-from-bracket w-6 text-center text-lg" aria-hidden="true"></i>
                    <span>Log out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- ================= MAIN ================= -->
    <div class="lg:pl-72" id="top">

        <header
            class="sticky top-0 z-20 flex h-18 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button id="menu-btn" type="button" aria-controls="sidebar" aria-expanded="false"
                    aria-label="Open menu"
                    class="-ml-2 rounded-md p-2 text-slate-600 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-blue-700 lg:hidden">
                    <i class="fa-solid fa-bars text-lg" aria-hidden="true"></i>
                </button>
                <h1 class="text-lg font-semibold text-slate-900">Dashboard</h1>
            </div>

            <div class="flex items-center gap-1 sm:gap-3">
                <a href="#notices" aria-label="Notices"
                    class="relative rounded-md p-2 text-slate-600 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-blue-700">
                    <i class="fa-regular fa-bell text-lg" aria-hidden="true"></i>
                    @if (count($notices) > 0)
                        <span
                            class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                    @endif
                </a>

                <div class="relative">
                    <button id="profile-btn" type="button" aria-expanded="false" aria-controls="profile-menu"
                        class="flex items-center gap-2.5 rounded-md py-1 pl-1 pr-2 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-blue-700">
                        <span
                            class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-700 text-sm font-semibold text-white">
                            {{ $initials }}
                        </span>
                        <span class="hidden text-left leading-tight sm:block">
                            <span class="block text-sm font-semibold text-slate-900">{{ $fullName }}</span>
                            <span class="block text-xs text-slate-500">{{ $student->grade ?? '—' }}</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400" aria-hidden="true"></i>
                    </button>
                    <div id="profile-menu" hidden
                        class="absolute right-0 mt-2 w-48 overflow-hidden rounded-md border border-slate-200 bg-white py-1 shadow-lg">
                        <a href="{{ route('student.profile') }}"
                            class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">My profile</a>
                        <a href="{{ route('student.password.change') }}"
                            class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Change password</a>
                        <form method="POST" action="{{ route('student.logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full border-t border-slate-100 px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50">
                                Log out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">

            <!-- Greeting -->
            <section class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900 sm:text-3xl">
                        Welcome back, {{ $student->first_name }}
                    </h2>
                    <p class="mt-1 text-slate-600">
                        {{ $student->grade ?? '—' }} &middot; Student ID {{ $student->student_id }}
                    </p>
                </div>
                <p class="text-sm text-slate-500">{{ $today }}</p>
            </section>

            <!-- Summary -->
            <section aria-label="Summary"
                class="grid grid-cols-2 divide-x divide-y divide-slate-200 overflow-hidden rounded-md border border-slate-200 bg-white lg:grid-cols-4 lg:divide-y-0">
                <div class="p-5">
                    <p class="text-sm text-slate-500">Attendance this year</p>
                    <p class="mt-1 text-3xl font-semibold text-slate-900">{{ $attendancePercent }}%</p>
                    @php
                        $recordedAttendance = collect($attendanceDays ?? [])->filter(
                            fn ($day) => in_array($day['status'] ?? null, ['present', 'absent'], true)
                        );
                        $daysPresent = $recordedAttendance->where('status', 'present')->count();
                        $totalDays = $recordedAttendance->count();
                        $attendancePercent = $totalDays > 0 ? round(($daysPresent / $totalDays) * 100) : 0;
                    @endphp
                    <p class="mt-1 text-xs text-slate-500">Present: {{ $daysPresent }} / {{ $totalDays }}</p>
                </div>

                {{-- ✅ RESULTS MODULE — Latest exam average, DB-driven + color coded --}}
                <div class="p-5">
                    <p class="text-sm text-slate-500">Latest exam average</p>
                    <p class="mt-1 text-3xl font-semibold {{ $avgColorCls }}">{{ $avgDisplay }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $avgSubLabel }}</p>
                </div>

                <div class="p-5">
                    <p class="text-sm text-slate-500">Homework pending</p>
                    <p class="mt-1 text-3xl font-semibold text-slate-900">{{ $homeworkPending }}</p>
                    <p class="mt-1 text-xs"><a href="#homework" class="text-blue-700 hover:underline">See the
                            list</a></p>
                </div>

                <!-- FEES CARD -->
                <div class="p-5">
                    <p class="text-sm text-slate-500">Fees due</p>
                    <p
                        class="mt-1 text-3xl font-semibold {{ $feesDue === 'Rs. 0' ? 'text-green-600' : 'text-slate-900' }}">
                        {{ $feesDue }}
                    </p>
                    @if ($feesDue === 'Rs. 0')
                        <p class="mt-1 text-xs text-green-600 font-medium">All paid up! 🎉</p>
                    @else
                        <p class="mt-1 text-xs"><a href="{{ route('student.fees') }}"
                                class="text-blue-700 hover:underline">View fee details</a></p>
                    @endif
                </div>
            </section>

            <!-- Routine + attendance -->
            <div class="grid gap-6 xl:grid-cols-3">
                <section id="routine" class="scroll-mt-24 rounded-md border border-slate-200 bg-white xl:col-span-2"
                    aria-labelledby="routine-h">
                    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                        <h3 id="routine-h" class="font-semibold text-slate-900">Today's routine</h3>
                        <a href="#" class="text-sm text-blue-700 hover:underline">Full week</a>
                    </div>
                    <ol class="divide-y divide-slate-100">
                        @forelse ($routine as $slot)
                            <li class="flex items-center gap-4 px-5 py-3.5">
                                <div class="w-28 shrink-0 text-sm tabular-nums text-slate-500">
                                    {{ $slot['time'] ?? '' }}</div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-medium text-slate-900">{{ $slot['subject'] ?? '—' }}</p>
                                    <p class="truncate text-sm text-slate-500">{{ $slot['teacher'] ?? '' }}</p>
                                </div>
                            </li>
                        @empty
                            <li class="px-5 py-8 text-center text-sm text-slate-400">
                                No classes scheduled yet.
                            </li>
                        @endforelse
                    </ol>
                </section>

                <section id="attendance" class="scroll-mt-24 rounded-md border border-slate-200 bg-white"
                    aria-labelledby="att-h">
                    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                        <h3 id="att-h" class="font-semibold text-slate-900">{{ now()->format('F Y') }}</h3>
                        <a href="#" class="text-sm text-blue-700 hover:underline">Details</a>
                    </div>
                    <div class="p-5">
                        <div class="grid grid-cols-7 gap-1 text-center text-xs text-slate-500">
                            <span class="pb-1">Sun</span><span class="pb-1">Mon</span><span
                                class="pb-1">Tue</span>
                            <span class="pb-1">Wed</span><span class="pb-1">Thu</span><span
                                class="pb-1">Fri</span>
                            <span class="pb-1">Sat</span>

                            @if (count($attendanceDays) === 0)
                                <div class="col-span-7 py-6 text-center text-sm text-slate-400">
                                    Attendance will appear here soon.
                                </div>
                            @else
                                @foreach ($attendanceDays as $day)
                                    @if ($day['blank'] ?? false)
                                        <span></span>
                                    @else
                                        @php
                                            $cls = match ($day['status'] ?? 'none') {
                                                'present' => 'bg-green-100 text-green-800 font-semibold',
                                                'absent' => 'bg-red-100 font-semibold text-red-800',
                                                'holiday' => 'bg-slate-100 text-slate-400',
                                                default => 'bg-white border border-slate-100 text-slate-700',
                                            };
                                        @endphp
                                        <span
                                            class="flex h-9 items-center justify-center rounded text-sm {{ $cls }} {{ !empty($day['today']) ? 'ring-2 ring-blue-700 ring-offset-1 font-bold' : '' }}">
                                            {{ $day['day'] ?? '' }}
                                        </span>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <ul class="mt-4 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-600">
                            <li class="flex items-center gap-1.5"><span
                                    class="h-3 w-3 rounded bg-green-100 ring-1 ring-green-300"></span>Present</li>
                            <li class="flex items-center gap-1.5"><span
                                    class="h-3 w-3 rounded bg-red-100 ring-1 ring-red-300"></span>Absent</li>
                            <li class="flex items-center gap-1.5"><span
                                    class="h-3 w-3 rounded bg-slate-100 ring-1 ring-slate-300"></span>Holiday</li>
                        </ul>
                    </div>
                </section>
            </div>

            <!-- Homework + notices -->
            <div class="grid gap-6 xl:grid-cols-3">
                <section id="homework" class="scroll-mt-24 rounded-md border border-slate-200 bg-white xl:col-span-2"
                    aria-labelledby="hw-h">
                    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                        <h3 id="hw-h" class="font-semibold text-slate-900">Homework</h3>
                        <a href="#" class="text-sm text-blue-700 hover:underline">All homework</a>
                    </div>
                    <ul class="divide-y divide-slate-100">
                        @forelse ($homework as $i => $hw)
                            <li class="flex items-start gap-4 px-5 py-4">
                                <form method="POST" action="{{ route('student.homework.toggle', $hw['id']) }}">
                                    @csrf
                                    <button type="submit"
                                        class="mt-1 flex h-4 w-4 shrink-0 cursor-pointer items-center justify-center rounded border {{ $hw['done'] ? 'border-blue-700 bg-blue-700' : 'border-slate-300 bg-white' }}">
                                        @if ($hw['done'])
                                            <svg class="h-3 w-3 text-white" fill="none" stroke="currentColor"
                                                stroke-width="3" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        @endif
                                    </button>
                                </form>
                                <div class="min-w-0 flex-1 {{ $hw['done'] ? 'text-slate-400 line-through' : '' }}">
                                    <span class="block font-medium">{{ $hw['title'] ?? '—' }}</span>
                                    <span class="block text-sm text-slate-500">{{ $hw['subject'] ?? '' }}</span>
                                </div>
                            </li>
                        @empty
                            <li class="px-5 py-8 text-center text-sm text-slate-400">No homework assigned. 🎉</li>
                        @endforelse
                    </ul>
                </section>

                <section id="notices" class="scroll-mt-24 rounded-md border border-slate-200 bg-white"
                    aria-labelledby="notice-h">
                    <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                        <h3 id="notice-h" class="font-semibold text-slate-900">Notices</h3>
                        <a href="#" class="text-sm text-blue-700 hover:underline">View all</a>
                    </div>
                    <ul class="divide-y divide-slate-100">
                        @forelse ($notices as $n)
                            <li class="px-5 py-4">
                                <div class="flex items-center gap-2 text-xs text-slate-500">
                                    <span class="rounded bg-blue-50 px-1.5 py-0.5 font-medium text-blue-800">
                                        {{ $n['category'] ?? 'Notice' }}
                                    </span>
                                    <span>{{ $n['date'] ?? '' }}</span>
                                </div>
                                <p class="mt-1.5 text-[15px] font-medium leading-snug text-slate-900">
                                    {{ $n['title'] ?? '' }}
                                </p>
                            </li>
                        @empty
                            <li class="px-5 py-8 text-center text-sm text-slate-400">No notices right now.</li>
                        @endforelse
                    </ul>
                </section>
            </div>

            <!-- ✅ RESULTS MODULE — Recent Exam Results (rewritten for App\Models\Result) -->
            <section id="results" class="scroll-mt-24 rounded-md border border-slate-200 bg-white"
                aria-labelledby="res-h">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-5 py-4">
                    <div>
                        <h3 id="res-h" class="font-semibold text-slate-900">Recent Exam Results</h3>
                        <p class="text-sm text-slate-500">Detailed breakdown of your performance</p>
                    </div>
                    <a href="#" class="text-sm text-blue-700 hover:underline">All results</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[38rem] text-left text-sm">
                        <thead class="border-b border-slate-200 text-slate-500">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-medium">Exam</th>
                                <th scope="col" class="px-5 py-3 text-right font-medium">Average</th>
                                <th scope="col" class="px-5 py-3 font-medium">Status</th>
                                <th scope="col" class="px-5 py-3 text-right font-medium">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($results as $r)
                                @php
                                    $subjects = $r->subjects ?? [];
                                    $totalObt = collect($subjects)->sum('obtained_marks');
                                    $totalPos = collect($subjects)->sum('total_marks');
                                    $avg = $totalPos > 0 ? round(($totalObt / $totalPos) * 100, 1) : 0;
                                    $badgeCls = $avg >= 80
                                        ? 'bg-green-100 text-green-800'
                                        : ($avg >= 60
                                            ? 'bg-blue-100 text-blue-800'
                                            : ($avg >= 40
                                                ? 'bg-yellow-100 text-yellow-800'
                                                : 'bg-red-100 text-red-800'));
                                @endphp
                                <tr>
                                    <th scope="row" class="px-5 py-3 font-medium text-slate-900">
                                        {{ $r->exam_name }}
                                        <span class="block text-xs font-normal text-slate-500">{{ $r->created_at->format('d M Y') }}</span>
                                    </th>
                                    <td class="px-5 py-3 text-right tabular-nums font-semibold text-slate-700">
                                        {{ $avg }}%
                                    </td>
                                    <td class="px-5 py-3">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeCls }}">
                                            {{ $avg >= 40 ? 'Passed' : 'Failed' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-right">
                                        <a href="{{ route('student.results.report-card', $r->id) }}"
                                            class="inline-flex items-center gap-1.5 text-sm font-medium text-blue-700 hover:text-blue-900 hover:underline">
                                            <i class="fa-solid fa-file-lines"></i> View Card
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-sm text-slate-400">No results published yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <p class="pb-2 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} Hiamlyx tech, All rights reserved.
            </p>
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuBtn = document.getElementById('menu-btn');

        function setSidebar(open) {
            sidebar.classList.toggle('-translate-x-full', !open);
            overlay.hidden = !open;
            menuBtn.setAttribute('aria-expanded', open);
            document.body.classList.toggle('overflow-hidden', open);
        }
        menuBtn.addEventListener('click', () => setSidebar(true));
        document.getElementById('close-btn').addEventListener('click', () => setSidebar(false));
        overlay.addEventListener('click', () => setSidebar(false));

        const profileBtn = document.getElementById('profile-btn');
        const profileMenu = document.getElementById('profile-menu');

        function setProfile(open) {
            profileMenu.hidden = !open;
            profileBtn.setAttribute('aria-expanded', open);
        }
        profileBtn.addEventListener('click', () => setProfile(profileMenu.hidden));
        document.addEventListener('click', (e) => {
            if (!profileMenu.contains(e.target) && !profileBtn.contains(e.target)) setProfile(false);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                setSidebar(false);
                setProfile(false);
            }
        });

        document.querySelectorAll('aside nav a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) setSidebar(false);
            });
        });
    </script>
</body>

</html>
