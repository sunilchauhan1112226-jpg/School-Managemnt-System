<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ str_pad($fee->id, 6, '0', STR_PAD_LEFT) }} — {{ $fee->title }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <style>
        * { font-family: "Google Sans", sans-serif; }
        @media print {
            @page { margin: 16mm; }
            body { background: white !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            .invoice-paper { box-shadow: none !important; border: 0 !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="no-print mb-6 flex items-center justify-between">
            <a href="{{ route('student.fees') }}" class="inline-flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium text-slate-600 hover:bg-white hover:text-blue-800">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Fees
            </a>
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-md bg-blue-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800">
                <i class="fa-solid fa-print" aria-hidden="true"></i> Print / Save as PDF
            </button>
        </div>

        <main class="invoice-paper overflow-hidden rounded-md border border-slate-200 bg-white shadow-sm">
            <div class="h-2 bg-blue-800"></div>
            <div class="p-5 sm:p-8 lg:p-10">
                <header class="flex flex-col gap-6 border-b border-slate-200 pb-7 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('build/assets/ewpes-logo.png') }}" alt="East West Point logo" class="h-14 w-14 rounded-full border border-slate-200 bg-white object-contain p-1">
                        <div>
                            <p class="text-lg font-bold text-blue-800">East West Point</p>
                            <p class="mt-0.5 text-sm text-slate-500">Student portal</p>
                        </div>
                    </div>
                    <div class="sm:text-right">
                        <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Invoice</h1>
                        <p class="mt-1 text-sm font-medium tabular-nums text-slate-500">#{{ str_pad($fee->id, 6, '0', STR_PAD_LEFT) }}</p>
                        <div class="mt-3">
                            @if ($fee->is_paid)
                                <span class="inline-flex items-center gap-2 rounded-md bg-green-50 px-3 py-1.5 text-sm font-semibold text-green-800 ring-1 ring-inset ring-green-200">
                                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i> Paid
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 rounded-md bg-amber-50 px-3 py-1.5 text-sm font-semibold text-amber-800 ring-1 ring-inset ring-amber-200">
                                    <i class="fa-solid fa-clock" aria-hidden="true"></i> Payment due
                                </span>
                            @endif
                        </div>
                    </div>
                </header>

                <section class="grid gap-6 py-7 sm:grid-cols-2" aria-label="Invoice information">
                    <div class="rounded-md border border-slate-200 bg-slate-50 p-5">
                        <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Billed to</h2>
                        <p class="mt-3 font-semibold text-slate-900">{{ $student->name }}</p>
                        @if (!empty($student->email))
                            <p class="mt-1 text-sm text-slate-600">{{ $student->email }}</p>
                        @endif
                        @if (!empty($student->registration_number))
                            <p class="mt-1 text-sm text-slate-600">Registration no. {{ $student->registration_number }}</p>
                        @endif
                    </div>
                    <div class="grid grid-cols-2 gap-4 rounded-md border border-slate-200 p-5">
                        <div>
                            <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Invoice date</h2>
                            <p class="mt-3 text-sm font-medium text-slate-800">{{ $fee->created_at->format('d M Y') }}</p>
                        </div>
                        <div>
                            <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Due date</h2>
                            <p class="mt-3 text-sm font-medium text-slate-800">{{ $fee->due_date ? $fee->due_date->format('d M Y') : 'N/A' }}</p>
                        </div>
                    </div>
                </section>

                <section class="overflow-hidden rounded-md border border-slate-200" aria-label="Invoice items">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <h2 class="font-semibold text-slate-900">Fee details</h2>
                        <p class="mt-1 text-sm text-slate-500">Summary of charges for this invoice</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[22rem] text-left text-sm">
                            <thead class="bg-slate-50 text-xs font-medium uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th scope="col" class="px-5 py-3">Description</th>
                                    <th scope="col" class="px-5 py-3 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-t border-slate-100">
                                    <td class="px-5 py-5 font-medium text-slate-900">{{ $fee->title }}</td>
                                    <td class="px-5 py-5 text-right tabular-nums text-slate-700">Rs. {{ number_format($fee->amount) }}</td>
                                </tr>
                            </tbody>
                            <tfoot class="border-t border-slate-200 bg-slate-50">
                                <tr>
                                    <th scope="row" class="px-5 py-4 text-right font-semibold text-slate-700">Total due</th>
                                    <td class="px-5 py-4 text-right text-lg font-bold tabular-nums text-slate-900">Rs. {{ number_format($fee->amount) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </section>

                <footer class="mt-7 flex flex-col gap-2 border-t border-slate-200 pt-5 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                    <p class="inline-flex items-center gap-2"><i class="fa-solid fa-circle-info text-blue-700" aria-hidden="true"></i> This is a computer-generated invoice. Contact administration for real one.</p>
                    <p>No signature required.</p>
                </footer>
            </div>
        </main>
    </div>
</body>
</html>
