<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Student Portal</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
</head>

<body class="min-h-screen w-full bg-white text-gray-800 antialiased">
    <main class="w-full min-h-screen grid lg:grid-cols-2">
        <section class="relative flex flex-col justify-between bg-gray-50 border-r border-gray-200/80 px-8 py-10 sm:px-12 lg:px-16 min-h-[35vh] lg:min-h-screen">
            <a href="{{ route('student.login') }}" class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-blue-700 transition-colors" aria-label="Back to login">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                Back to login
            </a>

            <div class="w-full max-w-md mx-auto lg:mx-0 py-8">
                <div class="w-14 h-14 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center mb-6">
                    <i class="fa-solid fa-shield-halved text-2xl" aria-hidden="true"></i>
                </div>
                <h2 class="text-2xl font-semibold text-gray-900 tracking-tight mb-2">Keep your account secure.</h2>
                <p class="text-sm text-gray-500 leading-relaxed">Choose a strong, unique password to protect your student portal account. You’ll sign in with your Student ID from now on.</p>
                <div class="hidden lg:block w-12 h-[2px] bg-blue-700 mt-6 rounded-full"></div>
            </div>

            <p class="text-xs text-gray-400">EWPES Student Portal</p>
        </section>

        <section class="bg-blue-700 flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-16 xl:px-24 min-h-screen">
            <div class="w-full max-w-md mx-auto">
                <div class="mb-8 flex flex-col gap-5">
                    <div class="flex items-center justify-center lg:justify-start gap-3">
                        <img src="{{ asset('build/assets/ewpes-logo.png') }}" alt="EWPES Logo" class="h-12 w-auto max-w-full object-contain block drop-shadow-xs">
                        <span class="text-white font-semibold text-xl tracking-wide border-l border-white/20 pl-3">Portal</span>
                    </div>
                    <div class="text-center lg:text-left">
                        <h1 class="text-3xl sm:text-4xl font-medium text-white tracking-wide mb-2">Reset Password</h1>
                        <p class="text-sm text-blue-100 font-light">Create a new password to regain access to your account.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('student.password.update') }}" class="bg-white rounded-2xl shadow-xl p-6 sm:p-8 flex flex-col gap-5">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    @if ($errors->any())
                        <div class="text-sm text-red-700 bg-red-50 border border-red-100 rounded-lg px-4 py-3" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="flex flex-col gap-2">
                        <label for="email" class="text-xs font-semibold text-gray-600">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $email) }}" placeholder="you@example.com" required autofocus autocomplete="email"
                            class="w-full text-sm text-gray-700 bg-gray-50/50 border {{ $errors->has('email') ? 'border-red-300' : 'border-gray-200' }} rounded-lg px-4 py-3 outline-hidden focus:border-blue-400 focus:bg-white transition-colors placeholder-gray-400">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="password" class="text-xs font-semibold text-gray-600">New Password</label>
                        <input type="password" id="password" name="password" placeholder="••••••••" required minlength="8" autocomplete="new-password"
                            class="w-full text-sm text-gray-700 bg-gray-50/50 border {{ $errors->has('password') ? 'border-red-300' : 'border-gray-200' }} rounded-lg px-4 py-3 outline-hidden focus:border-blue-400 focus:bg-white transition-colors placeholder-gray-400">
                        <p class="text-[11px] text-gray-400">Use at least 8 characters.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="password_confirmation" class="text-xs font-semibold text-gray-600">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required minlength="8" autocomplete="new-password"
                            class="w-full text-sm text-gray-700 bg-gray-50/50 border border-gray-200 rounded-lg px-4 py-3 outline-hidden focus:border-blue-400 focus:bg-white transition-colors placeholder-gray-400">
                    </div>

                    <button type="submit" class="w-full mt-1 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium py-3.5 rounded-lg shadow-md active:scale-[0.99] transition-all focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2">
                        Reset Password
                    </button>
                </form>
            </div>
        </section>
    </main>
</body>

</html>
