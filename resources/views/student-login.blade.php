<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student Portal || Login</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        * {
            font-family: "Google Sans", sans-serif;
        }

        @media (min-width: 64rem) {
            .login-scroll-indicator {
                display: none;
            }
        }

        @keyframes slow-bounce {

            0%,
            100% {
                transform: translateY(-2%);
                animation-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            }

            50% {
                transform: translateY(0);
                animation-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            }
        }

        .slow-bounce {
            animation: slow-bounce 4s infinite;
        }
    </style>
</head>

<body class="min-h-screen w-full m-0 p-0 overflow-x-hidden">
    <x-header />
    <main class="w-full min-h-screen grid lg:grid-cols-2">

        <!-- Left Side: Premium, Institutional Professional Panel -->
        <div
            class="relative flex flex-col justify-between p-12 bg-gray-50 border-r border-gray-200/80 min-h-[60vh] lg:min-h-screen select-none">

            <div class="relative w-full max-w-lg mx-auto my-auto flex flex-col items-center justify-center py-8">
                <div class="absolute -inset-4 bg-white rounded-2xl shadow-xs border border-gray-100"></div>

                <div class="relative z-10 w-full p-4">
                    <img class="w-full max-w-sm mx-auto object-contain slow-bounce"
                        src="{{ asset('build/assets/conatct-page-hero.png') }}" alt="Student illustration">
                </div>
            </div>

            <div class="w-full max-w-md mx-auto lg:mx-0 text-center lg:text-left mt-4">
                <h2 class="text-2xl font-semibold text-gray-900 tracking-tight mb-2">
                    Empowering academic excellence.
                </h2>
                <p class="text-sm text-gray-500 font-normal leading-relaxed">
                    Welcome back to the EWPES Student Portal. Access unified digital workflows, comprehensive course
                    metrics, and your administrative dashboard securely.
                </p>

                <div class="hidden lg:block w-12 h-[2px] bg-blue-700 mt-6 rounded-full"></div>
            </div>

            <i
                class="login-scroll-indicator fa-solid fa-chevron-down slow-bounce lg:hidden text-gray-400 text-sm mt-6"></i>
        </div>

        <!-- Right Side: Full-Height Blue-700 Container -->
        <div class="bg-blue-700 flex flex-col justify-center px-8 sm:px-16 lg:px-24 xl:px-32 py-16 min-h-screen">
            <div class="w-full max-w-md mx-auto">
                <!-- Branding Header Area -->
                <div class="text-center lg:text-left mb-8 flex flex-col gap-5">
                    <div class="flex items-center justify-center lg:justify-start gap-3">
                        <img src="{{ asset('build/assets/ewpes-logo.png') }}" alt="EWPES Logo"
                            class="h-12 w-auto max-w-full object-contain block drop-shadow-xs">
                        <span
                            class="text-white font-semibold text-xl tracking-wide self-center border-l border-white/20 pl-3">
                            Portal </span>
                    </div>
                    <div>
                        <h1 class="text-4xl font-medium text-white tracking-wide mb-2"> Student Login </h1>
                        <p class="text-sm text-blue-100 font-light"> Hey enter your Student ID and password to sign in
                        </p>
                    </div>
                </div>

                <!-- Card Wrapper for Form Elements -->
                <form method="POST" action="{{ route('student.login.submit') }}"
                    class="bg-white rounded-2xl shadow-xl p-8 sm:p-10 flex flex-col gap-6">
                    @csrf

                    {{-- Flash success (after password reset, etc.) --}}
                    @if (session('status'))
                        <div class="flex items-start gap-2 text-sm text-green-700 bg-green-50 border border-green-100 rounded-lg px-4 py-3"
                            role="alert">
                            <svg class="w-4 h-4 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    {{-- Error Message --}}
                    @if ($errors->any())
                        <div class="flex items-start gap-2 text-sm text-red-700 bg-red-50 border border-red-100 rounded-lg px-4 py-3"
                            role="alert">
                            <svg class="w-4 h-4 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    {{-- Student ID (was Email) --}}
                    <div class="flex flex-col gap-2">
                        <label for="student_id" class="text-xs font-semibold text-gray-600"> Student ID </label>
                        <input type="text" id="student_id" name="student_id" value="{{ old('student_id') }}"
                            placeholder="e.g. EWPES-2026-1024" required autofocus autocomplete="username"
                            class="w-full text-sm text-gray-700 bg-gray-50/50 border {{ $errors->has('student_id') ? 'border-red-300' : 'border-gray-100' }} rounded-lg px-4 py-3 outline-hidden focus:border-blue-400 focus:bg-white transition-colors placeholder-gray-400">
                        <p class="text-[11px] text-gray-400 font-light">
                            Use the Student ID issued to you in your approval email.
                        </p>
                    </div>

                    {{-- Password --}}
                    <div class="flex flex-col gap-2">
                        <div class="flex justify-between items-center">
                            <label for="password" class="text-xs font-semibold text-gray-600"> Password </label>
                            <a href="{{ route('student.password.request') }}"
                                class="text-xs font-medium text-blue-600 hover:text-blue-700 transition-colors">
                                Forgot password? </a>
                        </div>
                        <div class="relative">
                            <input type="password" id="password" name="password" placeholder="••••••••••••" required
                                autocomplete="current-password"
                                class="w-full text-sm text-gray-700 bg-gray-50/50 border {{ $errors->has('password') ? 'border-red-300' : 'border-gray-100' }} rounded-lg px-4 py-3 pr-10 outline-hidden focus:border-blue-400 focus:bg-white transition-colors placeholder-gray-400">
                            <button type="button" aria-label="Show password" data-target="password"
                                class="password-toggle absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600 transition-colors">
                                <i class="fa-solid fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Remember Me --}}
                    <label class="flex items-center gap-2 text-xs text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember"
                            class="rounded border-gray-300 text-blue-700 focus:ring-blue-400">
                        Remember me
                    </label>

                    <button type="submit"
                        class="w-full mt-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium py-3.5 rounded-lg shadow-md active:scale-[0.99] transition-all cursor-pointer">
                        Login </button>

                    <div class="text-center mt-2">
                        <p class="text-sm lg:text-xs text-gray-500 font-light"> Don't have account? <a
                                href="{{ route('student.request') }}"
                                class="font-normal text-blue-600 hover:text-blue-700 transition-colors ml-1"> Send
                                account request </a> </p>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>

<script>
    document.querySelectorAll('.password-toggle').forEach((button) => {
        button.addEventListener('click', () => {
            const passwordInput = document.getElementById(button.dataset.target);
            const icon = button.querySelector('i');
            const isPasswordHidden = passwordInput.type === 'password';

            passwordInput.type = isPasswordHidden ? 'text' : 'password';
            button.setAttribute('aria-label', isPasswordHidden ? 'Hide password' : 'Show password');
            icon.classList.toggle('fa-eye', !isPasswordHidden);
            icon.classList.toggle('fa-eye-slash', isPasswordHidden);
        });
    });
</script>

</html>
