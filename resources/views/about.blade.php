<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>School Mngmnt syst || About</title>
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
                style="background-image: url('https://scontent.fbdp2-1.fna.fbcdn.net/v/t39.30808-6/846798210_1090463520364983_750408875314431197_n.jpg?stp=dst-jpg_tt6&cstp=mx1280x720&ctp=s1280x720&_nc_cat=104&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=833d8c&_nc_ohc=UewN4Km23AYQ7kNvwFtDaXk&_nc_oc=AdqK4n9JPYls2N0t7WUh89L6d1ryhPRfNZdbTqHm6xhIFBI9XRU0hlGqaApopiHK4n8&_nc_zt=23&_nc_ht=scontent.fbdp2-1.fna&_nc_gid=3i1OE0ZR5-c6k_dd9-8Txw&_nc_ss=7b2a8&oh=00_AQNK_CQNp1rVh6uRFn0EHe4aqRYxYodV-dvptWMSLXfLPQ&oe=6ADF4AD7')">

                <!-- Dark Overlay Layer -->
                <div class="absolute inset-0 w-full h-full bg-black/50"></div>

                <!-- Hero Content Layer -->
                <div class="relative z-10 w-full px-6 lg:px-28 text-white">
                    <!-- Responsive layout alignment: Centered on mobile, left-aligned on desktop -->
                    <div class="max-w-2xl flex flex-col items-start text-center lg:text-left gap-4">

                        <!-- Top Accent Line -->
                        <div class="bg-blue-400 w-26 h-1"></div>

                        <!-- Responsive Headline Adjustments -->
                        <h3 class="text-3xl sm:text-4xl md:text-5xl font-semibold leading-tight">
                            Education over advancement
                        </h3>

                        <!-- Responsive Body Paragraph Adjustments -->
                        <p class="text-base sm:text-lg md:text-xl text-gray-200 max-w-lg leading-relaxed">
                            Providing Quality education to make sure students grow.
                        </p>

                    </div>
                </div>

            </section>
            <!-- Main container with responsive vertical padding -->
            <section class="w-full px-6 lg:px-28 py-16 min-h-[80vh] flex items-center bg-gray-50">
                <!-- Responsive layout: 1 column on mobile, 2 columns on desktop -->
                <div class="w-full grid grid-cols-1 lg:grid-cols-5 gap-12 items-center">

                    <!-- Left Side: Image Container -->
                    <div class="w-[100%] flex justify-center lg:col-span-2">
                        <img src="https://scontent.fbdp2-1.fna.fbcdn.net/v/t39.30808-6/792213682_1052744147470254_8612394731277208172_n.jpg?stp=dst-jpg_tt6&cstp=mx1536x2048&ctp=s1536x2048&_nc_cat=104&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=833d8c&_nc_ohc=PpoMMlej8WIQ7kNvwEMfsg3&_nc_oc=AdpIKf5CQkEcAO1X4nyRA7_Vzy3rtHGnmdKJ8Bs1KXTnSf51urI1mga8jVvbDtV2P6Q&_nc_zt=23&_nc_ht=scontent.fbdp2-1.fna&_nc_gid=8ANrjKPdG1vW0b-6bIgb7A&_nc_ss=7b2a8&oh=00_AQMC0khcosbu11EfdJ9u-_XLdfr5ifXs_EL0coaKjs7ujw&oe=6ADF7508"
                            alt="Students celebrating World Environment Day"
                            class="w-full max-w-md lg:max-w-full h-auto shadow-md object-cover" />
                    </div>

                    <!-- Right Side: Content Area -->
                    <div class="flex flex-col lg:col-span-3 items-start text-start lg:items-start lg:text-left gap-4">
                        <div class="bg-blue-400 w-26 h-1"></div>
                        <h6 class="text-2xl font-bold">Showcasing <span class="text-blue-700">East West Point English
                                School</span></h6>
                        <span>
                            East West Point English School was established in 2060 BS to fulfill the need for a
                            pioneering institution that prepares students to become responsible professionals who are
                            confident, can communicate better, think critically, solve problems, make timely decisions,
                            and behave ethically. Also, we encourage our students to take leadership and learn the art
                            of giving cause it is what a good student should really have or say what makes them good
                            students in the first place.
                            <br>
                            <br>
                            At EWPES, we believe that every student is unique, and, so is their learning ability. We
                            also
                            believe that it's not marks or grades that define the knowledge of the student but in fact,
                            it is understanding that defines knowledge. We believe that as an entity nurturing the minds
                            of the future generation, we are equally responsible for ensuring that children at our
                            school are instilled with the right competitive spirit. Therefore, we provide the same
                            attention and care to all our children irrespective of their marks, and every talent is
                            respected.
                        </span>
                        <a href="{{ route('contact') }}"
                            class="px-8 py-4 text-white bg-blue-700 font-bold hover:bg-blue-800">Contact
                            Us</a>
                    </div>

                </div>
            </section>
            <section class="w-full px-6 lg:px-28 min-h-[100vh] py-14">
                <div class="flex flex-col gap-3 py-8">
                    <div class="bg-blue-400 w-26 h-1"></div>
                    <span class="text-lg font-bold text-blue-700">From the Heart of Our Institution</span>
                </div>
                <!-- Changed h-40 to min-h-fit below to prevent content overflow collapse -->
                <div class="grid lg:grid-cols-3 min-h-fit mb-8">
                    <div class="order-2 lg:order-1 lg:col-span-2 flex flex-col gap-2 py-10">
                        <div>
                            <h5 class="text-4xl font-bold">Surya Pandey</h5>
                            <span class="font-bold text-lg">Chairman</span>
                        </div>
                        <span class="break-words">Serving as Chairman of this exceptional institution is both a profound
                            responsibility and an inspiring journey. Our mission goes beyond traditional learning; we
                            are here to ignite curiosity and build the resilience next-generation leaders need. By
                            blending cutting-edge innovation with a deeply rooted culture of empathy, we ensure our
                            students are not just prepared for the future, but ready to shape it for the better.</span>
                    </div>
                    <div class="lg:col-span-1 order-1 lg:order-2 px-4">
                        <img class="w-full h-86 object-cover object-center object-no-repeat"
                            src="https://scontent.fbdp2-1.fna.fbcdn.net/v/t39.30808-6/514061502_1175457811049888_9042187764820801365_n.jpg?stp=dst-jpg_tt6&cstp=mx960x967&ctp=s960x967&_nc_cat=105&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=6ee11a&_nc_ohc=lfRFghs7wsAQ7kNvwEmVjuq&_nc_oc=AdrHcM7_dG66eYDAVW6zcPZOyyuKzYMPLzTSJONQT57_a9-7ZjTJL7-NqZb4A0iWwrA&_nc_zt=23&_nc_ht=scontent.fbdp2-1.fna&_nc_gid=aLCTCqO8swf2OyG9h3FBxQ&_nc_ss=7b2a8&oh=00_AQOgNk5RJcsPaoR90KU-jmnz3cqLUsoH-1Lr5onYgdDa_w&oe=6AE0094C"
                            alt="">
                    </div>
                </div>

                <!-- Changed h-40 to min-h-fit below -->
                <div class="grid lg:grid-cols-3 min-h-fit mb-8">
                    <div class="order-2 lg:order-2 lg:col-span-2 flex flex-col gap-2 py-10">
                        <div>
                            <h5 class="text-4xl font-bold">Shankhar Bista</h5>
                            <span class="font-bold text-lg">Principle</span>
                        </div>
                        <span class="break-words">It is a profound privilege to lead an institution dedicated to shaping
                            the thinkers, leaders, and innovators of tomorrow. My focus remains steadfast on cultivating
                            an
                            environment where academic excellence meets character development. I am deeply committed to
                            honoring our rich legacy while guiding our students toward a bright, impactful
                            future.</span>
                    </div>
                    <div class="lg:col-span-1 order-1 lg:order-1 px-4">
                        <img class="w-full h-86 object-cover object-center object-no-repeat"
                            src="https://scontent.fbdp2-1.fna.fbcdn.net/v/t39.30808-6/730397657_995724126505590_1032620767736419074_n.jpg?stp=dst-jpg_tt6&cstp=mx960x1280&ctp=s960x1280&_nc_cat=102&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=833d8c&_nc_ohc=pS9Lt1x2mc0Q7kNvwFZbEsG&_nc_oc=Adodb03Fp1Bh8c92GzIVS_-h2e1yYgCJsoz67qp1AygY8jm2HlwuBxvBrfC9eXUkppw&_nc_zt=23&_nc_ht=scontent.fbdp2-1.fna&_nc_gid=vIyLk_EIZ3lD32tifa3btA&_nc_ss=7b2a8&oh=00_AQNXijsmAqmZ_RViE55GL0yQCZYGSnxwenCHkTkVKvNSUg&oe=6ADFE4EC"
                            alt="">
                    </div>
                </div>

                <!-- Changed h-40 to min-h-fit below -->
                <div class="grid lg:grid-cols-3 min-h-fit">
                    <div class="order-2 lg:order-1 lg:col-span-2 flex flex-col gap-2 py-10">
                        <div>
                            <h5 class="text-4xl font-bold">Bibek Rai</h5>
                            <span class="font-bold text-lg">Vice-Principle</span>
                        </div>
                        <span class="break-words">Education thrives when inspired vision is put into everyday action. As
                            Vice Principal, my focus is on creating a vibrant, supportive environment where our students
                            feel heard, valued, and challenged to grow. By working hand-in-hand with our dedicated
                            faculty, I am committed to turning our high standards into real, daily experiences that
                            foster both academic curiosity and personal resilience. Together, we are building a safe and
                            energetic community where every student has the tools to discover their true
                            potential.</span>
                    </div>
                    <div class="lg:col-span-1 order-1 lg:order-2 px-4">
                        <img class="w-full h-86 object-cover object-center object-no-repeat"
                            src="https://scontent.fbdp2-1.fna.fbcdn.net/v/t39.30808-6/669362146_2121259162151804_1208022133325010657_n.jpg?stp=dst-jpg_tt6&cstp=mx2040x2048&ctp=s2040x2048&_nc_cat=103&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=a5f93a&_nc_ohc=qEND5NJQgkkQ7kNvwEWnzLC&_nc_oc=AdpfPjq6ck4PdFlEIMf3IIjJwLWalRBUSxUdWquuvjVn8_7lzzu3Z-ImCgS1F9zuXoc&_nc_zt=23&_nc_ht=scontent.fbdp2-1.fna&_nc_gid=DUl9GUYrBqVnjFremJjaTQ&_nc_ss=7b2a8&oh=00_AQOHr54oXJ5YVmLFJmk5N6GOaZzCObtzAiZnrDlUM1jDJQ&oe=6ADFEA44"
                            </div>
                    </div>
            </section>


            <section class="w-full px-6 sm:px-8 lg:px-28 min-h-[70vh] py-12 sm:py-16 flex items-center">
                <div class="w-full grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-12 items-center">

                    <!-- Left Column: Content Area -->
                    <div class="flex flex-col items-start text-left gap-4 min-w-0">
                        <div class="bg-blue-400 w-24 h-1"></div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold">Benefits We Offer at <span
                                class="text-blue-700">EWPES</span></h2>
                        <ul class="list-disc list-inside space-y-2 text-lg sm:text-xl break-words">
                            <li>Qualified teaching faculty</li>
                            <li>Modern learning facilities</li>
                            <li class="break-words">Individual attention for every student</li>
                            <li class="break-words">Strong focus on character development</li>
                            <li>Safe and supportive learning environment</li>
                            <li>Extracurricular activities and opportunities</li>
                            <li>Four times bus support including tiffin pickup & drop</li>
                            <li>Excellent academic guidance and support</li>
                        </ul>
                    </div>


                    <div class="flex items-center gap-4 p-6 max-w-md w-full lg:justify-self-end">
                        <!-- Logo Container -->
                        <div class="w-36 h-36 lg:w-40 lg:h-40 flex-shrink-0 flex items-center justify-center">
                            <img src="{{ asset('build/assets/ewpes-logo.png') }}"
                                alt="East West Point English School Logo" class="w-full h-full object-contain" />
                        </div>
                        <!-- School Name Typography -->
                        <div class="flex flex-col justify-center">
                            <h3 class="text-xl font-extrabold text-blue-700 leading-tight uppercase tracking-wide">
                                East West Point
                            </h3>
                            <span class="text-sm font-semibold tracking-wider text-gray-500 uppercase">
                                English School
                            </span>
                        </div>
                    </div>

                </div>
            </section>


        </main>
    </x-layout>
</body>

</html>
