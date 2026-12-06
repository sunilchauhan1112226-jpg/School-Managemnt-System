<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>School Mngmnt syst || Contact</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        * {
            font-family: "Google Sans", sans-serif;
        }
    </style>
</head>

<body>
    <x-layout>
        <main>
            <section
                class="relative w-full min-h-[calc(100dvh-80px)] lg:min-h-[calc(100dvh-124px)] bg-center bg-no-repeat overflow-hidden bg-cover flex items-center py-12 md:py-0"
                style="background-image: url('https://scontent.fbdp2-1.fna.fbcdn.net/v/t39.30808-6/488198065_641992345212105_1064544295503041041_n.jpg?stp=dst-jpg_tt6&cstp=mx1080x810&ctp=s1080x810&_nc_cat=111&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=833d8c&_nc_ohc=vBO6YLcUJ9oQ7kNvwFwmEwY&_nc_oc=AdpO4yJ5QpiaxzxJ61KCfZ4dWOff19ZfiUfW9U7u3nerdTLtgqHLN9Z1HzzmRFH3cUM&_nc_zt=23&_nc_ht=scontent.fbdp2-1.fna&_nc_gid=JQ5t2MmderiIU7oclXmJVg&_nc_ss=7b2a8&oh=00_AQN-hg6rg4vo7qZLP-HEzus1xYhgtRUBb5xfAB7ZWFENrA&oe=6AE0A558')">

                <!-- Dark Overlay Layer -->
                <div class="absolute inset-0 w-full h-full bg-black/50"></div>

                <!-- Hero Content Layer -->
                <div class="relative z-10 w-full px-6 lg:px-28 text-white">
                    <!-- Responsive layout alignment: Centered on mobile, left-aligned on desktop -->
                    <div class="max-w-2xl flex flex-col items-start text-start lg:text-left gap-4">

                        <!-- Top Accent Line -->
                        <div class="bg-blue-400 w-26 h-1"></div>

                        <!-- Responsive Headline Adjustments -->
                        <h3 class="text-3xl sm:text-4xl md:text-5xl font-semibold leading-tight">
                            Contact Us
                        </h3>

                        <!-- Responsive Body Paragraph Adjustments -->
                        <p class="text-base sm:text-lg md:text-xl text-gray-200 max-w-lg leading-relaxed">
                            Our admins are too hard working pls do not hesitate contacting us.
                        </p>

                    </div>
                </div>

            </section>
            <section class="w-full px-6 lg:px-28 py-26 min-h-[90vh] flex items-center bg-gray-50">
                <!-- Responsive layout: 1 column on mobile, 2 columns on desktop -->
                <div class="w-full h-[90%] grid grid-cols-1 lg:grid-cols-5 gap-12 items-center">

                    <!-- Left Side: Image Container -->
                    <div class="w-[100%] h-[100%] flex justify-center lg:col-span-2">
                        <iframe class="w-full max-w-[600px] min-h-[530px] shadow-lg"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3564.425344896737!2d87.26318557521655!3d26.698855376775274!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39ef6b2aca36603b%3A0x588fd16665507730!2sEast%20West%20Point%20English%20Boarding%20School!5e0!3m2!1sen!2snp!4v1792729738436!5m2!1sen!2snp"
                            allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin">
                        </iframe>
                    </div>


                    <!-- Right Side: Content Area -->
                    <div
                        class="flex flex-col lg:col-span-3 relative items-start text-start lg:items-start lg:text-left gap-4">
                        <div class="bg-blue-400 w-26 h-1"></div>
                        <h6 class="text-2xl font-bold">As soon as your meassge is sent. <span class="text-blue-700">We
                                are ready serving you</span></h6>
                        <!-- Success Message Flash Banner -->
                   @if (session('success'))
<div id="success-message"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-2 sm:-translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0 scale-95"
    class="fixed top-18 sm:top-22 lg:top-34 left-1/2 -translate-x-1/2 z-50 w-[calc(100%-2rem)] max-w-md opacity-100 translate-y-0 transition-all duration-300 ease-in-out">

    <div class="p-4 bg-blue-50 border-l-4 border-blue-500 text-blue-900 flex items-center space-x-3 shadow-xl rounded-r-lg">
        <!-- Success Icon -->
        <svg class="w-6 h-6 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://w3.org">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>

        <!-- Text Content -->
        <span class="text-sm sm:text-base font-medium leading-5">{{ session('success') }}</span>
    </div>
</div>
<script>
    setTimeout(() => {
        const message = document.getElementById('success-message');
        if (message) {
            message.classList.remove('opacity-100', 'translate-y-0');
            message.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => {
                message.style.display = 'none';
            }, 300);
        }
    }, 4500);
</script>
@endif



                        <!-- Validation Errors List (Optional but highly recommended) -->
                        @if ($errors->any())
                            <div
                                class="mb-6 p-4 mx-5 bg-red-50 border-l-4 border-red-500 text-red-700 shadow-sm rounded-r-md">
                                <ul class="list-disc list-inside text-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Contact Form -->
                        <form action="{{ route('contactInquiry.store') }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-2 gap-x-8 gap-y-6 w-full h-full mx-auto p-5">

                                <!-- ROW 1: Name (Left Column) -->
                                <div class="col-span-2 md:col-span-1 flex flex-col">
                                    <input type="text" name="name" maxlength="24" placeholder="Name"
                                        value="{{ old('name') }}"
                                        class="w-full px-6 py-5 bg-gray-100 placeholder-gray-400 rounded-none focus:outline-none focus:ring-1 focus:ring-blue-500 text-lg md:text-xl font-light"
                                        required />
                                </div>

                                <!-- ROW 1: E-Mail (Right Column) -->
                                <div class="col-span-2 md:col-span-1 flex flex-col">
                                    <input type="email" name="email" maxlength="40" placeholder="E-Mail"
                                        value="{{ old('email') }}"
                                        class="w-full px-6 py-5 bg-gray-100 placeholder-gray-400 rounded-none focus:outline-none focus:ring-1 focus:ring-blue-500 text-lg md:text-xl font-light"
                                        required />
                                </div>

                                <!-- ROW 2: Phone Number (Left Column) -->
                                <div class="col-span-2 md:col-span-1 flex flex-col">
                                    <input type="tel" name="phone_num" maxlength="16" placeholder="Phone Number"
                                        value="{{ old('phone_num') }}"
                                        class="w-full px-6 py-5 bg-gray-100 placeholder-gray-400 rounded-none focus:outline-none focus:ring-1 focus:ring-blue-500 text-lg md:text-xl font-light"
                                        required />
                                </div>

                                <!-- ROW 2: Your subject (Right Column) -->
                                <div class="col-span-2 md:col-span-1 flex flex-col">
                                    <input type="text" name="subject" maxlength="90" placeholder="Your subject"
                                        value="{{ old('subject') }}"
                                        class="w-full px-6 py-5 bg-gray-100 placeholder-gray-400 rounded-none focus:outline-none focus:ring-1 focus:ring-blue-500 text-lg md:text-xl font-light"
                                        required />
                                </div>

                                <!-- ROW 3: Message Textarea (Spans across both columns) -->
                                <div class="col-span-2 flex flex-col">
                                    <textarea name="content" rows="6" maxlength="280" placeholder="Your message Here"
                                        class="w-full px-6 py-5 bg-gray-100 placeholder-gray-400 rounded-none focus:outline-none focus:ring-1 focus:ring-blue-500 resize-none text-lg md:text-xl font-light"
                                        required>{{ old('content') }}</textarea>
                                </div>

                                <!-- ROW 4: Submit Button Layer -->
                                <div class="col-span-2 mt-2">
                                    <button type="submit"
                                        class="px-8 py-4 text-white bg-blue-700 font-bold transition-colors duration-200 hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                        Submit Now
                                    </button>
                                </div>

                            </div>
                        </form>


                    </div>

                </div>
            </section>
            <section
                class="w-full min-h-[60vh] px-6 py-10 lg:px-28 bg-center bg-cover bg-no-repeat flex items-center justify-start"
                style="background-image: url('{{ asset('build/assets/contact-bg.png') }}')">

                <!-- Restricting width to 50% on desktop prevents text from ever stretching over to the right side graphics -->
                <div
                    class="w-full lg:w-1/2 flex flex-col items-center lg:items-start text-center lg:text-left gap-6 mt-12 lg:mt-0">

                    <div class="flex flex-col items-center lg:items-start">
                        <span class="text-lg text-black font-bold tracking-wide">THINKING FOR APPLYING AT EWPES?</span>
                        <div class="bg-blue-400 w-30 h-1 mt-1"></div>
                    </div>

                    <a class="px-8 py-4 text-white bg-blue-700 font-bold hover:bg-blue-800 transition-colors shadow-sm"
                        href="{{ route('admission') }}">
                        Apply for Admission
                    </a>

                </div>
            </section>


        </main>
    </x-layout>
</body>

</html>
