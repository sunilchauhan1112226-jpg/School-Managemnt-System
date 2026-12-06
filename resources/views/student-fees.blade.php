<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Fees | Student Portal</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        * {
            font-family: "Google Sans", sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div id="overlay" class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden" hidden></div>

    <aside id="sidebar" aria-label="Student navigation"
        class="fixed inset-y-0 left-0 z-40 flex w-[85vw] max-w-xs -translate-x-full flex-col bg-blue-800 text-blue-50 transition-transform duration-200 motion-reduce:transition-none lg:w-72 lg:max-w-none lg:translate-x-0">
        <div class="flex h-[4.5rem] shrink-0 items-center justify-between border-b border-blue-700 px-5">
            <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 text-white">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-blue-800"><img
                        src="{{ asset('build/assets/ewpes-logo.png') }}" alt="East West Point logo"
                        class="h-full w-full rounded-full object-contain"></span>
                <span class="leading-tight"><span class="block text-lg font-bold">East West Point</span><span
                        class="block text-sm text-blue-200">Student portal</span></span>
            </a>
            <button id="close-btn" type="button" aria-label="Close menu"
                class="rounded-md p-2 text-blue-100 hover:bg-blue-700 lg:hidden"><i class="fa-solid fa-xmark text-xl"
                    aria-hidden="true"></i></button>
        </div>
        <nav class="flex-1 overflow-y-auto px-4 pb-4 pt-5">
            <p class="px-3.5 pb-2 text-sm font-medium text-blue-300">Student</p>
            <ul class="space-y-1">
                <li><a href="{{ route('student.dashboard') }}"
                        class="flex items-center gap-3.5 rounded-md px-3.5 py-3 mb-6 text-base font-medium text-blue-100 transition-colors hover:bg-blue-700 hover:text-white focus-visible:outline-2 focus-visible:outline-white"><i
                            class="fa-solid fa-gauge-high w-6 text-center text-lg"
                            aria-hidden="true"></i><span>Dashboard</span></a></li>
                            <p class="px-3.5 pb-2 text-sm font-medium text-blue-300">Account</p>
                <li><a href="{{ route('student.fees') }}" aria-current="page"
                        class="flex items-center gap-3.5 rounded-md bg-blue-700 px-3.5 py-3 text-base font-medium text-white focus-visible:outline-2 focus-visible:outline-white"><i
                            class="fa-solid fa-receipt w-6 text-center text-lg"
                            aria-hidden="true"></i><span>Fees</span></a></li>
                <li><a href="{{ route('student.profile') }}" aria-current="page"
                        class="flex items-center gap-3.5 rounded-md  px-3.5 py-3 text-base font-medium text-white focus-visible:outline-2 focus-visible:outline-white"><i
                            class="fa-solid fa-id-card w-6 text-center text-lg"
                            aria-hidden="true"></i><span>Profile</span></a></li>

            </ul>
        </nav>
    </aside>

    <div id="top" class="lg:pl-72">
        <header
            class="sticky top-0 z-20 flex h-[4.5rem] items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button id="menu-btn" type="button" aria-controls="sidebar" aria-expanded="false"
                    aria-label="Open menu"
                    class="-ml-2 rounded-md p-2 text-slate-600 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-blue-700 lg:hidden"><i
                        class="fa-solid fa-bars text-lg" aria-hidden="true"></i></button>
                <h1 class="text-lg font-semibold text-slate-900">Fee history</h1>
            </div>
            <span class="hidden text-sm text-slate-500 sm:block">{{ now()->format('l, j F Y') }}</span>
        </header>

        <main class="space-y-6 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            <section class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900 sm:text-3xl">Your fees</h2>
                    <p class="mt-1 text-slate-600">Review your bills, payment status, and invoices.</p>
                </div>
                <p class="text-sm text-slate-500 sm:hidden">{{ now()->format('l, j F Y') }}</p>
            </section>

            <section aria-label="Fee summary"
                class="grid grid-cols-1 divide-y divide-slate-200 overflow-hidden rounded-md border border-slate-200 bg-white sm:grid-cols-3 sm:divide-x sm:divide-y-0">
                <div class="p-5">
                    <p class="text-sm text-slate-500">Total billed</p>
                    <p class="mt-1 text-2xl font-semibold text-slate-900">Rs. {{ number_format($totalBilled) }}</p>
                </div>
                <div class="p-5">
                    <p class="text-sm text-slate-500">Paid</p>
                    <p class="mt-1 text-2xl font-semibold text-green-700">Rs. {{ number_format($totalPaid) }}</p>
                </div>
                <div class="p-5">
                    <p class="text-sm text-slate-500">Outstanding</p>
                    <p class="mt-1 text-2xl font-semibold {{ $totalDue > 0 ? 'text-red-600' : 'text-slate-900' }}">Rs.
                        {{ number_format($totalDue) }}</p>
                </div>
            </section>

            <section class="overflow-hidden rounded-md border border-slate-200 bg-white" aria-labelledby="fees-heading">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-5 py-4">
                    <div>
                        <h3 id="fees-heading" class="font-semibold text-slate-900">All fee records</h3>
                        <p class="text-sm text-slate-500">Your bills and their current status</p>
                    </div>
                    <span class="text-sm text-slate-500">{{ count($fees) }}
                        {{ count($fees) === 1 ? 'record' : 'records' }}</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[42rem] text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50 text-slate-500">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-medium">Fee</th>
                                <th scope="col" class="px-5 py-3 text-right font-medium">Amount</th>
                                <th scope="col" class="px-5 py-3 font-medium">Due date</th>
                                <th scope="col" class="px-5 py-3 font-medium">Status</th>
                                <th scope="col" class="px-5 py-3 text-right font-medium">Invoice</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($fees as $fee)
                                <tr class="transition-colors hover:bg-slate-50">
                                    <th scope="row" class="px-5 py-4 font-medium text-slate-900">
                                        {{ $fee->title }}</th>
                                    <td class="px-5 py-4 text-right tabular-nums text-slate-700">Rs.
                                        {{ number_format($fee->amount) }}</td>
                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $fee->due_date ? $fee->due_date->format('d M Y') : '—' }}</td>
                                    <td class="px-5 py-4">
                                        @if ($fee->is_paid)
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700"><i
                                                    class="fa-solid fa-check" aria-hidden="true"></i>Paid</span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700"><i
                                                    class="fa-regular fa-clock" aria-hidden="true"></i>Unpaid</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <a href="{{ route('student.fees.invoice', $fee) }}" target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-2 rounded px-2 py-1 font-medium text-blue-700 hover:bg-blue-50 hover:text-blue-900 focus-visible:outline-2 focus-visible:outline-blue-700">
                                            <i class="fa-solid fa-file-invoice"
                                                aria-hidden="true"></i><span>View</span><span class="sr-only"> invoice
                                                for {{ $fee->title }}</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center"><span
                                            class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-500"><i
                                                class="fa-solid fa-receipt" aria-hidden="true"></i></span>
                                        <p class="font-medium text-slate-700">No fee records yet</p>
                                        <p class="mt-1 text-sm text-slate-500">Your bills will appear here when they
                                            are available.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <p class="pb-2 text-center text-xs text-slate-400">&copy; {{ date('Y') }} Student Portal</p>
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
            menuBtn.setAttribute('aria-expanded', String(open));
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
