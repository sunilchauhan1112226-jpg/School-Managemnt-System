<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>School Mngmnt.Sytm || Home</title>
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
                     <section class="relative w-full min-h-[calc(100vh-80px)] lg:min-h-[calc(100vh-124px)] flex items-center justify-center overflow-hidden">

        <video class="absolute inset-0 h-full w-full object-cover" autoplay muted loop playsinline aria-hidden="true">
                <source src="{{ asset('build/assets/School Promotional Video (SCIS).mp4') }}" type="video/mp4">
        </video>

    <!-- Semi-transparent overlay for text readability -->
    <div class="absolute inset-0 bg-black/25 backdrop-blur-[1px]"></div>

    <!-- Hero Content Container -->
    <div class="relative z-10 mx-auto max-w-3xl px-4 text-center text-white">
        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl lg:text-4xl">
            Believed by 3,000+ students
        </h1>
        <p class="mx-auto mt-3 max-w-xl text-sm text-gray-200 sm:text-base">
            “ Be a family toward this institution.”
        </p>
    </div>

    @if ($latestnotices->isNotEmpty())
        <div id="notice-popup" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="notice-popup-title">
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" data-notice-popup-close></div>

            <div class="relative z-10 w-full max-w-md overflow-hidden rounded-xs bg-white shadow-2xl">
                <div class="relative overflow-hidden bg-gray-100" aria-live="polite">
                    <div id="notice-slider" class="flex items-stretch transition-transform duration-300 ease-in-out">
                        @foreach ($latestnotices as $lat)
                            <article class="w-full flex-none">
                                @if ($lat->image)
                                    <div class="flex aspect-4/3 w-full items-center justify-center bg-gray-100 sm:aspect-square">
                                        <img src="{{ asset('storage/' . $lat->image) }}" alt="{{ $lat->title }}" class="h-[95%] w-[95%] object-contain">
                                    </div>
                                @else
                                    <div class="flex aspect-[4/3] w-full items-center justify-center bg-gradient-to-tr from-blue-600 to-indigo-600 sm:aspect-square">
                                        <span class="text-xl font-semibold text-white">Notice</span>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>

                    <button type="button" class="absolute right-4 top-4 flex h-8 w-8 items-center justify-center rounded-full bg-black/40 text-lg text-white transition hover:bg-black/60" aria-label="Close notices" data-notice-popup-close><i class="fa-solid fa-xmark text-xs"></i></button>

                    @if ($latestnotices->count() > 1)
                        <button type="button" id="notice-prev" class="absolute left-3 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white/80 text-gray-800 shadow-sm transition hover:bg-white" aria-label="Previous notice"><i class="fa-solid fa-chevron-left"></i></button>
                        <button type="button" id="notice-next" class="absolute right-3 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white/80 text-gray-800 shadow-sm transition hover:bg-white" aria-label="Next notice"><i class="fa-solid fa-chevron-right"></i></button>
                    @endif
                </div>

                <div class="p-5">
                    <div class="mb-2 flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-blue-600">
                        <span>Latest notice</span>
                        @if ($latestnotices->first()?->created_at)
                            <span class="text-gray-300">•</span>
                            <time class="normal-case tracking-normal text-gray-500">
                                {{ $latestnotices->first()->created_at->format('M d, Y') }}
                            </time>
                        @endif
                    </div>

                    <div class="overflow-hidden">
                        <div id="notice-title-container" class="flex transition-transform duration-300 ease-in-out">
                            @foreach ($latestnotices as $lat)
                                <h2 class="w-full flex-none pr-2 text-lg font-semibold leading-snug text-gray-900 sm:text-xl">
                                    {{ $lat->title }}
                                </h2>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-5 flex justify-start">
                        @if ($latestnotices->isNotEmpty())
                            <a href="{{ route('notices.show', ['id' => $latestnotices->first()->id]) }}" class="inline-flex items-center rounded-xs bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                                View notices
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const noticePopup = document.getElementById('notice-popup');
                if (!noticePopup) return;

                noticePopup.querySelectorAll('[data-notice-popup-close]').forEach((control) => {
                    control.addEventListener('click', () => noticePopup.remove());
                });

                const noticeSlider = document.getElementById('notice-slider');
                const noticeTitleContainer = document.getElementById('notice-title-container');

                if (!noticeSlider || !noticeTitleContainer || !noticeSlider.children.length) return;

                const noticeSlides = noticeSlider.children;
                let currentNotice = 0;

                const showNotice = (index) => {
                    currentNotice = (index + noticeSlides.length) % noticeSlides.length;
                    noticeSlider.style.transform = `translateX(-${currentNotice * 100}%)`;
                    noticeTitleContainer.style.transform = `translateX(-${currentNotice * 100}%)`;
                };

                document.getElementById('notice-prev')?.addEventListener('click', () => showNotice(currentNotice - 1));
                document.getElementById('notice-next')?.addEventListener('click', () => showNotice(currentNotice + 1));

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') noticePopup.remove();
                });
            });
        </script>
    @endif

</section>




            <section class="w-full min-h-[74vh] bg-[#d9e2efcd]">
                <div class="w-full px-28 flex flex-col items-center gap-3 justify-center py-10">
                    <span class="text-md text-[#07078e] font-semibold">NOTICE BOARD</span>
                    <h6 class="text-md sm:text-lg text-center lg:text-3xl font-bold text-[#121212]">GET THE INFORMATIONS
                        & UPDATES</h6>
                </div>

                <div class="events-notices w-full lg:px-28 px-6 pb-8 grid lg:grid-cols-3 gap-10">
                    <div class="events lg:col-span-2 grid gap-4">
                        @foreach ($events as $event)
                            <div
                                class="bg-white min-h-35 shadow-sm rounded-sm grid lg:grid-cols-5 gap-6 items-center py-6 px-8">
                                <div
                                    class="flex sm:flex-col items-center justify-center border border-gray-700 p-4 text-center gap-1 sm:gap-0">
                                    <span class="text-2xl font-extrabold text-gray-800 leading-none">
                                        {{ $event->date->format('d') }}
                                    </span>
                                    <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">
                                        {{ $event->date->format('M') }}
                                    </span>
                                </div>
                                <div class="lg:col-span-4 flex flex-col gap-2">
                                    <h5 class="text-xl font-bold text-blue-800">{{ $event->title }}</h5>
                                    <span>{{ $event->content }}</span>
                                </div>
                            </div>
                        @endforeach

                    </div>
                    <div class="notices col-span-1">
                        <h5 class="text-center block text-white font-bold text-lg py-3 bg-blue-800">Notices Board</h5>
                        <!-- Changed min-h-10 to h-64 to give the board structure -->
                        <div class="w-full min-h-64 bg-white shadow-md flex flex-col">
                            @foreach ($notices as $notice)
                               <a href="{{ route('notices.show', ['id' => $notice->id]) }}">
                                 <div
                                    class="flex flex-col justify-center px-8 py-3 hover:bg-[#edf4fadb] transition 300 ease cursor-pointer {{ $loop->last ? '' : 'border-b border-gray-400' }}">
                                    <span class="text-sm text-gray-600">{{ $notice->date->format('Y-m-d') }}</span>
                                    <span class="text-gray-900 text-sm">{{$notice->title}}</span>
                                </div>
                               </a>
                            @endforeach
                        </div>
                    </div>


                </div>
            </section>
            <section class="engagement-section flex min-h-[70vh] w-full items-center bg-[#f3f3f8] px-6 py-12 lg:px-28">
                <div class="grid w-full items-center justify-center gap-10 md:grid-cols-3">

                    <!-- Content Area (Takes full width on mobile, 2 columns on medium screens and up) -->
                    <div
                        class="md:col-span-2 order-2 md:order-1 flex flex-col items-center gap-6 text-center md:items-start md:text-left">

                        <h6 class="text-xl font-bold text-blue-700 lg:text-2xl px-2 py-1">
                            What We Offer at Ewpes.
                        </h6>

                        <!-- Responsive Card Grid: 1 col on mobile, 2 on tablet, 3 on desktop -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 w-full">

                            <!-- Card 1 -->
                            <div
                                class="flex flex-col w-full rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition-transform duration-300 ease-in-out hover:-translate-y-2 hover:shadow-lg">
                                <!-- Image Container -->
                                <div class="mb-4 flex h-24 w-full items-center justify-center md:justify-start">
                                    <img src="https://static.vecteezy.com/system/resources/previews/024/124/593/non_2x/3d-books-icon-for-web-design-isolated-education-and-online-class-concept-3d-illustration-free-png.png"
                                        alt="Quality Education" class="h-full object-contain" />
                                </div>
                                <!-- Content Area -->
                                <h5 class="mb-2 text-lg font-semibold text-slate-900">Quality Education</h5>
                                <p class="text-sm leading-relaxed text-slate-600">
                                    We make sure quality education is provided in the school so every student can get
                                    the best education.
                                </p>
                            </div>

                            <!-- Card 2 -->
                            <div
                                class="flex flex-col w-full rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition-transform duration-300 ease-in-out hover:-translate-y-2 hover:shadow-lg">
                                <!-- Image Container -->
                                <div class="mb-4 flex h-24 w-full items-center justify-center md:justify-start">
                                    <img src="https://i.pinimg.com/474x/2c/73/c5/2c73c570c1fcf957c1fbf5a56771c16c.jpg"
                                        alt="Holistic Development" class="h-full object-contain" />
                                </div>
                                <!-- Content Area -->
                                <h5 class="mb-2 text-lg font-semibold text-slate-900">Holistic Development</h5>
                                <p class="text-sm leading-relaxed text-slate-600">
                                    We focus on individual learner tracking to foster comprehensive holistic growth
                                    alongside physical sports capabilities.
                                </p>
                            </div>

                            <!-- Card 3 -->
                            <div
                                class="flex flex-col w-full rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition-transform duration-300 ease-in-out hover:-translate-y-2 hover:shadow-lg">
                                <!-- Image Container -->
                                <div class="mb-4 flex h-24 w-full items-center justify-center md:justify-start">
                                    <img src="https://img.magnific.com/free-vector/isometric-university-big-composition-with-campus-yard-lanes-houses-with-shadows-football-playgro_1284-16290.jpg?semt=ais_hybrid&w=740&q=80"
                                        alt="Modern Campus" class="h-full object-contain" />
                                </div>
                                <!-- Content Area -->
                                <h5 class="mb-2 text-lg font-semibold text-slate-900">Modern Campus</h5>
                                <p class="text-sm leading-relaxed text-slate-600">
                                    Our facilities and modern laboratories are fully equipped to build a healthy and
                                    engaging learning environment.
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- Side Presentation Image (Takes 1 column on medium screens and up) -->
                    <div class="md:col-span-1 order-1 md:order-2 flex justify-center w-full">
                        <img src="{{ asset('build/assets/try-haro.png') }}" alt="Try Haro"
                            class="max-h-[45vh] md:max-h-[56vh] w-auto object-contain">
                    </div>

                </div>
            </section>

            <section class="w-full min-h-[70vh] flex items-center bg-white">
                <div class="container mx-auto px-6 lg:px-28 py-12 grid grid-cols-1 md:grid-cols-5 gap-8 items-center">

                    <!-- Text Content Column -->
                    <div class="md:col-span-3 order-2 md:order-1 space-y-4 flex flex-col gap-2">
                        <h6 class="text-md font-bold text-blue-700">WHO WE ARE</h6>
                        <h2 class="text-3xl font-bold text-gray-900">About <span class="text-blue-700 font-bold">EWPES
                                (East West Point English School)</span>
                        </h2>
                        <p class="text-gray-600">It is a matter of great honor for the East West family that East
                            West Point English School, Itahari, has stepped into the 20+ years of the glorious march
                            towards imparting quality education to the students, particularly in the Eastern region of
                            Nepal. We proudly acknowledge the participation of the teachers, students, parents, and the
                            general public to make this institution a center for academic excellence in this beautiful
                            town. We feel proud to share our success that we have successfully produced some of the best
                            minds in the country.
                        </p>
                        <a href="{{ route('about') }}"
                            class="px-8 py-4 self-start hover:bg-blue-800 text-white bg-blue-700 border-none">Read
                            More</a>
                    </div>

                    <!-- Image Column -->
                    <div class="md:col-span-2 order-1 md:order-2 relative">
                        <div
                            class="absolute text-white bg-blue-700 w-52 flex items-center justify-center flex-col gap-0 right-0 bottom-0 h-40 text-lg">
                            <h4 class="text-5xl font-[800]">20+</h4>
                            <span>yrs of excellence</span>
                        </div>
                        <img src="https://scontent.fktm21-1.fna.fbcdn.net/v/t39.30808-6/805673226_1059888053422530_8658687406544807727_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1536&ctp=s2048x1536&_nc_cat=107&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=833d8c&_nc_ohc=axV_AOYxI14Q7kNvwES0zZY&_nc_oc=AdrVtT0i2bX0V8HrvoQH8G7T_mlrDgdx8_VcMYfiycZhROEKp-ZUf4aceuQ4dC9LvjiRntVJyGQLOFywRLcLckf1&_nc_zt=23&_nc_ht=scontent.fktm21-1.fna&_nc_gid=591q1Vc04hkTHgmgDCSGyA&_nc_ss=7b2a8&oh=00_AQTTaDicWGutJvW4tBL40Z-Ds5vf3apO2HANeFd-QwknHw&oe=6AECC93C"
                            alt="Vishwa Adarsha Academy Students" class="w-full h-auto shadow-md object-cover">
                    </div>

                </div>
            </section>
            <!-- Added a gap and responsive vertical padding for mobile layouts -->
            <section
                class="w-full min-h-[70vh] px-6 lg:px-28 py-12 flex flex-col lg:flex-row items-center justify-between gap-8">

                <!-- Content Container: Centered on mobile, left-aligned on desktop -->
                <div class="flex flex-col items-center text-center lg:items-start lg:text-left gap-2 w-full lg:w-auto">
                    <h6 class="text-md font-bold text-blue-700 tracking-wider">NEWS UPDATE</h6>
                    <h4 class="text-3xl font-extrabold text-gray-900 md:text-4xl">
                        Know the latest <span class="text-blue-700">News & Updates.</span>
                    </h4>

                    <span class="flex items-center gap-2 font-semibold mt-1">
                        Explore our blogs
                        <i
                            class="fa-solid fa-arrow-right text-blue-700 transition-transform duration-300 transform rotate-90 lg:rotate-0"></i>
                    </span>
                </div>

                <!-- Button Container: Isolated positioning margins for mobile -->
                <div class="mt-4 lg:mt-0 flex justify-center lg:justify-end w-full lg:w-auto">
                    <!-- Fixed the transition class syntax and added inline-block for proper padding scaling -->
                    <a href="{{route('blog.updates')}}"
                        class="inline-block px-10 py-5 text-xl font-bold bg-blue-700 text-white shadow-sm transition-colors duration-300 ease-in-out hover:bg-blue-800">
                        View All
                    </a>
                </div>

            </section>



        </main>
    </x-layout>
</body>

</html>
