<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student Portal || Account Request</title>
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
                transform: translateY(-5%);
                animation-timing-function: cubic-bezier(0.8, 0, 1, 1);
            }

            50% {
                transform: translateY(0);
                animation-timing-function: cubic-bezier(0, 0, 0.2, 1);
            }
        }

        .slow-bounce {
            animation: slow-bounce 3s infinite;
        }

        @keyframes success-toast-enter {
            from {
                opacity: 0;
                transform: translateY(-0.75rem);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes success-toast-exit {
            to {
                opacity: 0;
                transform: translateY(-0.5rem);
            }
        }

        .success-toast-enter {
            animation: success-toast-enter 300ms ease-out both;
        }

        .success-toast-exit {
            animation: success-toast-exit 300ms ease-in both;
        }

        @media (prefers-reduced-motion: reduce) {
            .success-toast-enter,
            .success-toast-exit {
                animation-duration: 1ms;
            }
        }
    </style>
</head>

<body class="min-h-screen w-full m-0 p-0 overflow-x-hidden">
    <x-header />
    <main class="w-full min-h-screen grid lg:grid-cols-2">
        <!-- Left Side: Institutional Professional Panel -->
        <div class="relative flex flex-col justify-between p-12 bg-gray-50 border-r border-gray-200/80 min-h-[60vh] lg:min-h-screen select-none">
            <!-- Centralized Graphic Canvas -->
            <div class="relative w-full max-w-lg mx-auto my-auto flex flex-col items-center justify-center py-8">
                <div class="absolute -inset-4 bg-white rounded-2xl shadow-xs border border-gray-100"></div>
                <div class="relative z-10 w-full p-4">
                    <img src="{{ asset('build/assets/login-req.png') }}"
                        class="w-full max-w-sm mx-auto object-contain slow-bounce" alt="Student illustration">
                </div>
            </div>

            <!-- Institutional Footer Copy -->
            <div class="w-full max-w-md mx-auto lg:mx-0 text-center lg:text-left mt-4">
                <h2 class="text-2xl font-semibold text-gray-900 tracking-tight mb-2">
                    Empowering academic excellence.
                </h2>
                <p class="text-sm text-gray-500 font-normal leading-relaxed">
                    Join the EWPES Student Portal to access unified digital workflows, comprehensive course metrics, and your administrative dashboard.
                </p>
                <div class="hidden lg:block w-12 h-[2px] bg-blue-700 mt-6 rounded-full"></div>
            </div>

            <!-- Mobile Scroll Indicator -->
            <i class="login-scroll-indicator fa-solid fa-chevron-down slow-bounce lg:hidden text-gray-400 text-sm mt-6"></i>
        </div>

        <!-- Right Side: Full-Height Blue-700 Container -->
        <div class="bg-blue-700 flex flex-col justify-center px-8 sm:px-16 lg:px-24 xl:px-32 py-16 min-h-screen">
            <div class="w-full max-w-md mx-auto">

                <!-- Branding Header Area -->
                <div class="text-center lg:text-left mb-8 flex flex-col gap-5">
                    <!-- Adjusted Flex Logo Layout Wrapper Block -->
                    <div class="flex items-center justify-center lg:justify-start gap-3">
                        <img src="{{ asset('build/assets/ewpes-logo.png') }}" alt="EWPES Logo"
                            class="h-12 w-auto max-w-full object-contain block drop-shadow-xs">
                        <!-- Portal Label text styled to sit side-by-side cleanly -->
                        <span
                            class="text-white font-semibold text-xl tracking-wide self-center border-l border-white/20 pl-3">
                            Portal
                        </span>
                    </div>

                    <!-- Title Copy -->
                    <div>
                        <h1 class="text-4xl font-medium text-white tracking-wide mb-2">
                            Account Request
                        </h1>
                        <p class="text-sm text-blue-100 font-light">
                            Fill out your details below to request access to your student portal
                        </p>
                    </div>
                </div>

                <!-- Card Wrapper for Form Elements -->
                <form class="bg-white rounded-2xl shadow-xl p-8 sm:p-10 flex flex-col gap-5"
                    action="{{ route('accountreq.store') }}" method="POST">
                    @csrf
                    <!-- Grid Layout for First and Last Name Fields -->
                    <div class="grid grid-cols-2 gap-4">
                        <!-- First Name Input Block -->
                        <div class="flex flex-col gap-2">
                            <label for="FirstName" class="text-xs font-semibold text-gray-600">
                                First Name
                            </label>
                            <input type="text" id="FirstName" name="FirstName" placeholder="John" required
                                class="w-full text-sm text-gray-700 bg-gray-50/50 border border-gray-100 rounded-lg px-4 py-3 outline-hidden focus:border-blue-400 focus:bg-white transition-colors placeholder-gray-400">
                        </div>

                        <!-- Last Name Input Block -->
                        <div class="flex flex-col gap-2">
                            <label for="LastName" class="text-xs font-semibold text-gray-600">
                                Last Name
                            </label>
                            <input type="text" id="LastName" name="LastName" placeholder="Doe" required
                                class="w-full text-sm text-gray-700 bg-gray-50/50 border border-gray-100 rounded-lg px-4 py-3 outline-hidden focus:border-blue-400 focus:bg-white transition-colors placeholder-gray-400">
                        </div>
                    </div>

                    <!-- Student ID Input Field Block -->
                    <div class="flex flex-col gap-2">
                        <label for="studentId" class="text-xs font-semibold text-gray-600">
                            Student ID / Roll Number
                        </label>
                        <input type="text" id="studentId" name="studentId" placeholder="EWPES-2026-04" required
                            class="w-full text-sm text-gray-700 bg-gray-50/50 border border-gray-100 rounded-lg px-4 py-3 outline-hidden focus:border-blue-400 focus:bg-white transition-colors placeholder-gray-400">
                    </div>

                    <!-- Email Input Field Block -->
                    <div class="flex flex-col gap-2">
                        <label for="email" class="text-xs font-semibold text-gray-600">
                            Email Address
                        </label>
                        <input type="email" id="email" name="email" placeholder="example@email.com" required
                            class="w-full text-sm text-gray-700 bg-gray-50/50 border border-gray-100 rounded-lg px-4 py-3 outline-hidden focus:border-blue-400 focus:bg-white transition-colors placeholder-gray-400">
                    </div>

                    <!-- Class/Grade Dropdown Selection Block -->
                    <div class="flex flex-col gap-2">
                        <label for="grade" class="text-xs font-semibold text-gray-600">
                            Class / Grade
                        </label>
                        <div class="relative w-full">
                            <select id="grade" name="grade" required
                                class="w-full text-sm text-gray-700 bg-gray-50/50 border border-gray-100 rounded-lg px-4 py-3 outline-hidden focus:border-blue-400 focus:bg-white transition-colors appearance-none cursor-pointer">
                                <option value="" disabled selected class="text-gray-400">Select your grade
                                </option>
                                <option value="nursery" @selected(old('grade') === 'nursery')>Nursery</option>
                                <option value="lkg" @selected(old('grade') === 'lkg')>L.K.G</option>
                                <option value="ukg" @selected(old('grade') === 'ukg')>U.K.G</option>
                                <option value="grade 1" @selected(old('grade') === '1')>Grade 1</option>
                                <option value="grade 2" @selected(old('grade') === '2')>Grade 2</option>
                                <option value="grade 3" @selected(old('grade') === '3')>Grade 3</option>
                                <option value="grade 4" @selected(old('grade') === '4')>Grade 4</option>
                                <option value="grade 5" @selected(old('grade') === '5')>Grade 5</option>
                                <option value="grade 6" @selected(old('grade') === '6')>Grade 6</option>
                                <option value="grade 7" @selected(old('grade') === '7')>Grade 7</option>
                                <option value="grade 8" @selected(old('grade') === '8')>Grade 8</option>
                                <option value="grade 9" @selected(old('grade') === '9')>Grade 9</option>
                                <option value="grade 10" @selected(old('grade') === '10')>Grade 10</option>
                            </select>
                            <div
                                class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Submission Action (Theme-aligned) -->
                    <button type="submit"
                        class="w-full mt-3 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium py-3.5 rounded-lg shadow-md active:scale-[0.99] transition-all cursor-pointer">
                        Submit Request
                    </button>

                    <!-- Secondary Return Route to Login -->
                    <div class="text-center mt-1">
                        <p class="text-sm lg:text-xs text-gray-500 font-light">
                            Already have an account?
                            <a href="{{ route('student.login') }}"
                                class="font-normal text-blue-600 hover:text-blue-700 transition-colors ml-1">
                                Sign in instead
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </main>
@if (session('success'))
    <div id="success-toast" role="status" aria-live="polite"
        class="success-toast-enter fixed top-10 inset-x-4 z-50 mx-auto w-auto max-w-sm rounded-xl border border-green-200 bg-white p-4 shadow-xl sm:top-6 sm:left-auto sm:right-6 sm:inset-x-auto sm:mx-0 sm:w-full">
        <div class="flex items-start gap-3">
            <i class="fa-solid fa-circle-check mt-0.5 text-green-600" aria-hidden="true"></i>
            <p class="text-sm font-medium text-gray-800">{{ session('success') }}</p>
        </div>
    </div>
    <script>
        window.setTimeout(() => {
            const toast = document.getElementById('success-toast');
            if (!toast) return;

            toast.classList.remove('success-toast-enter');
            toast.classList.add('success-toast-exit');
            toast.addEventListener('animationend', () => toast.remove(), { once: true });
        }, 4000);
    </script>
@endif

</body>
</html>
