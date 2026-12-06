<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal || Forgot Password</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen w-full bg-blue-700 flex items-center justify-center p-6 font-sans">

    <div class="w-full max-w-md">

        <div class="bg-white rounded-sm shadow-xl p-8 sm:p-10 flex flex-col gap-6">

            <img src="{{ asset('build/assets/ewpes-logo.png') }}" alt="EWPES logo" class="h-12 w-auto self-center">

            <div>
                <h1 class="text-2xl font-semibold text-gray-900 mb-1">Forgot your password?</h1>
                <p class="text-sm text-gray-500">
                    Enter the email address tied to your account. We'll send you a reset link.
                </p>
            </div>

            {{-- Success --}}
            @if (session('status'))
                <div class="text-sm text-green-700 bg-green-50 border border-green-100 rounded-lg px-4 py-3">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Errors --}}
            @if ($errors->any())
                <div class="text-sm text-red-700 bg-red-50 border border-red-100 rounded-lg px-4 py-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <form id="reset-form" method="POST" action="{{ route('student.password.email') }}" class="flex flex-col gap-5">
                @csrf

                <div class="flex flex-col gap-2">
                    <label for="email" class="text-xs font-semibold text-gray-600">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="you@example.com" required autofocus
                        class="w-full text-sm text-gray-700 bg-gray-50/50 border {{ $errors->has('email') ? 'border-red-300' : 'border-gray-100' }} rounded-lg px-4 py-3 outline-hidden focus:border-blue-400 focus:bg-white transition-colors placeholder-gray-400">
                </div>

                <button id="reset-button" type="submit"
                    class="w-full bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium py-3.5 rounded-lg shadow-md active:scale-[0.99] transition-all cursor-pointer">
                    <span id="reset-spinner" hidden class="h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white align-[-3px] mr-2" aria-hidden="true"></span>
                    <span id="reset-button-text">Send Reset Link</span>
                </button>
            </form>

            <div class="text-center">
                <a href="{{ route('student.login') }}"
                    class="text-xs text-blue-600 hover:text-blue-700 transition-colors">
                    ← Back to login
                </a>
            </div>
        </div>

        <p class="text-center text-xs text-blue-100 mt-4">
            Your login uses your Student ID. Email is only used to reset your password.
        </p>
    </div>

    <script>
        const resetForm = document.getElementById('reset-form');
        const resetButton = document.getElementById('reset-button');
        const resetSpinner = document.getElementById('reset-spinner');
        const resetButtonText = document.getElementById('reset-button-text');

        resetForm.addEventListener('submit', function () {
            resetButton.disabled = true;
            resetButton.classList.add('opacity-70', 'cursor-wait');
            resetSpinner.hidden = false;
            resetSpinner.style.display = 'inline-block';
            resetButtonText.textContent = 'Sending...';
        });

        // The form's server response reloads this page; stop the spinner when
        // that response is displayed, including when restored from bfcache.
        window.addEventListener('pageshow', function () {
            resetButton.disabled = false;
            resetButton.classList.remove('opacity-70', 'cursor-wait');
            resetSpinner.hidden = true;
            resetSpinner.style.display = '';
            resetButtonText.textContent = 'Send Reset Link';
        });
    </script>

</body>

</html>
