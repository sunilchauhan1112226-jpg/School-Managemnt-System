<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Card - {{ $result->exam_name }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,500;8..60,600;8..60,700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <style>
        *{
            font-family: "Google Sans", sans-serif;
        }
        :root {
            --ink: #124aac;
            --paper: #fbfaf7;
            --rule: #dfe3ea;
            --brass: #c5b32d;
        }
        body { font-family: "DM Sans", system-ui, sans-serif; }
        .serif { font-family: "Source Serif 4", Georgia, serif; }
        .tabular { font-variant-numeric: tabular-nums; }

        @page { size: A4; margin: 12mm; }
        @media print {
            html, body { background: #fff !important; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            tr, .avoid-break { break-inside: avoid; }
        }
        a:focus-visible, button:focus-visible { outline: 2px solid var(--ink); outline-offset: 2px; }
    </style>
</head>
<body class="bg-slate-200 text-slate-800 antialiased p-4 sm:p-8 print:p-0">

@php
    $tones = [
        'good' => ['text' => 'text-emerald-700', 'bar' => 'bg-emerald-600'],
        'mid'  => ['text' => 'text-amber-700',   'bar' => 'bg-amber-500'],
        'poor' => ['text' => 'text-red-700',     'bar' => 'bg-red-600'],
    ];
    $toneFor = fn ($g) => $tones[in_array($g, ['A+', 'A']) ? 'good' : (in_array($g, ['D', 'F']) ? 'poor' : 'mid')];
    $passed = $overallGrade !== 'F';
@endphp

    <div class="max-w-4xl mx-auto space-y-4">

        <!-- Action bar -->
        <div class="print:hidden flex items-center justify-between">
            <a href="{{ route('student.dashboard') }}#results"
               class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 hover:text-slate-900 rounded">
                <i class="fa-solid fa-arrow-left"></i> Back to dashboard
            </a>
            <button onclick="window.print()"
                    class="inline-flex items-center gap-2 rounded-md bg-[var(--ink)] px-4 py-2 text-sm font-medium text-white hover:opacity-90 cursor-pointer">
                <i class="fa-solid fa-print"></i> Print or save as PDF
            </button>
        </div>

        <!-- Report card -->
        <article class="bg-[var(--paper)] shadow-lg print:shadow-none ring-1 ring-slate-300/70 print:ring-0 overflow-hidden">

            <!-- Letterhead -->
            <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between px-6 sm:px-10 pt-8 pb-6">
                <div class="flex items-center gap-4">
                    <img class="h-16 w-16 object-contain" src="{{ asset('build/assets/ewpes-logo.png') }}" alt="East West Point logo">
                    <div>
                        <h1 class="serif text-2xl sm:text-3xl font-semibold text-[var(--ink)] leading-tight">East West Point</h1>
                        <p class="text-sm text-slate-500">Student report card</p>
                    </div>
                </div>
                <div class="sm:text-right">
                    <p class="text-sm text-slate-500">Examination</p>
                    <p class="serif text-lg font-semibold text-[var(--ink)]">{{ $result->exam_name }}</p>
                </div>
            </header>
            <div class="mx-6 sm:mx-10 h-[3px] bg-[var(--brass)]"></div>

            <!-- Student details -->
            <section class="px-6 sm:px-10 py-6 grid gap-x-8 gap-y-4 sm:grid-cols-[1fr_auto_auto] sm:items-end">
                <div>
                    <p class="text-sm text-slate-500 mb-0.5">Student</p>
                    <p class="serif text-2xl font-semibold text-slate-900">{{ $student->first_name }} {{ $student->last_name }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500 mb-0.5">Student ID</p>
                    <p class="font-semibold text-slate-900 tabular">{{ $student->student_id }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500 mb-0.5">Class / Grade</p>
                    <p class="font-semibold text-slate-900">{{ $student->grade }}</p>
                </div>
            </section>

            <!-- Marks -->
            <section class="px-6 sm:px-10 pb-8">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-y border-[var(--rule)] bg-white/60 text-slate-500">
                            <th scope="col" class="py-3 pl-2 font-medium">Subject</th>
                            <th scope="col" class="py-3 text-right font-medium">Obtained</th>
                            <th scope="col" class="py-3 text-right font-medium">Total</th>
                            <th scope="col" class="py-3 pr-2 text-right font-medium">Grade</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--rule)]">
                        @foreach ($subjects as $sub)
                            @php
                                $tone = $toneFor($sub['grade_letter']);
                                $pct = $sub['total_marks'] > 0
                                    ? min(100, round($sub['obtained_marks'] / $sub['total_marks'] * 100))
                                    : 0;
                            @endphp
                            <tr>
                                <td class="py-3.5 pl-2 pr-4 w-1/2">
                                    <p class="font-medium text-slate-900">{{ $sub['subject'] }}</p>
                                    <div class="mt-2 h-1.5 w-full max-w-60 rounded-full bg-slate-200"
                                         role="img" aria-label="{{ $pct }} percent">
                                        <div class="h-full rounded-full {{ $tone['bar'] }}" style="width: {{ $pct }}%"></div>
                                    </div>
                                </td>
                                <td class="py-3.5 text-right font-medium text-slate-900 tabular">{{ $sub['obtained_marks'] }}</td>
                                <td class="py-3.5 text-right text-slate-500 tabular">{{ $sub['total_marks'] }}</td>
                                <td class="py-3.5 pr-2 text-right serif text-lg font-bold {{ $tone['text'] }}">{{ $sub['grade_letter'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>

            <!-- Result summary -->
            <section class="avoid-break bg-[var(--ink)] text-white px-6 sm:px-10 py-7
                            grid grid-cols-2 gap-6 sm:grid-cols-[1fr_1fr_auto] sm:items-center">
                <div>
                    <p class="text-sm text-blue-200 mb-1">Total marks</p>
                    <p class="serif text-3xl font-semibold tabular">
                        {{ $totalObtained }}<span class="text-lg text-blue-300 font-normal"> / {{ $totalPossible }}</span>
                    </p>
                </div>
                <div>
                    <p class="text-sm text-blue-200 mb-1">Percentage</p>
                    <p class="serif text-3xl font-semibold tabular">{{ $percentage }}%</p>
                </div>
                <div class="col-span-2 sm:col-span-1 flex items-center gap-4 sm:justify-end">
                    <div class="text-right">
                        <p class="text-sm text-blue-200">Result</p>
                        <p class="font-semibold">{{ $passed ? 'Passed' : 'Not passed' }}</p>
                    </div>
                    <div class="flex h-20 w-20 items-center justify-center rounded-full border-[3px]
                                {{ $passed ? 'border-[var(--brass)]' : 'border-red-400' }} bg-white/5">
                        <span class="serif text-3xl font-bold">{{ $overallGrade }}</span>
                    </div>
                </div>
            </section>

            <!-- Signatures -->
            <section class="avoid-break border-t border-slate-200 px-6 sm:px-10 py-6 grid grid-cols-2 gap-8 text-sm text-slate-600">
                <div>
                    <div class="h-8 border-b border-slate-300"></div>
                    <p class="pt-2 font-medium">Class teacher</p>
                </div>
                <div>
                    <div class="h-8 border-b border-slate-300"></div>
                    <p class="pt-2 font-medium">Principal</p>
                </div>
            </section>

            <!-- Footer -->
            <footer class="px-6 sm:px-10 py-4 border-t border-[var(--rule)] text-center text-xs text-slate-400">
                Computer-generated report card · Generated on {{ now()->format('d M Y, h:i A') }}
            </footer>
        </article>
    </div>
</body>
</html>
