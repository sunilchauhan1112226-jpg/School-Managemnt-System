<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>School Mngnt Syst || Blog & Updates</title>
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

<body class="bg-gray-50 text-gray-800 antialiased">
    <x-layout>
        <main>
            <!-- Hero Section -->
            <section
                class="relative w-full min-h-[calc(100dvh-80px)] lg:min-h-[calc(100dvh-124px)] bg-center bg-no-repeat overflow-hidden bg-cover flex items-center py-12 md:py-0"
                style="background-image: url('https://scontent.fktm21-1.fna.fbcdn.net/v/t39.30808-6/722753021_984002571011079_4881485498022419602_n.jpg?stp=cp6_dst-jpg_tt6&cstp=mx1600x1200&ctp=s1600x1200&_nc_cat=110&_nc_map=urlgen_bucketless&ccb=1-7&_nc_sid=833d8c&_nc_ohc=Xd_qRo8eaT8Q7kNvwGGYBMI&_nc_oc=AdoevduAvQL4Hh8Q3kPnbmVKR0qnVIHVQBmO5OCfrCnzGDaCCUrXuZlPheno-fe0gM63Ds3BohQDpfl3BT05JEbz&_nc_zt=23&_nc_ht=scontent.fktm21-1.fna&_nc_gid=jpjysZ6U7CbdJfAc9mt3mw&_nc_ss=7b2a8&oh=00_AQTfYOcA2jDCclCMlawz6IWvfUZzse6P1mGji20qoneWOA&oe=6AEA10AB')">

                <!-- Dark Overlay Layer -->
                <div class="absolute inset-0 w-full h-full bg-black/50"></div>

                <!-- Hero Content Layer -->
                <div class="relative z-10 w-full px-6 lg:px-28 text-white">
                    <!-- Responsive layout alignment: Centered on mobile, left-aligned on desktop -->
                    <div class="max-w-2xl flex flex-col items-start text-center lg:text-left gap-4">

                        <!-- Top Accent Line -->
                        <div class="bg-blue-400 w-26 h-1"></div>

                        <!-- Responsive Headline Adjustments -->

                        <h3 class="text-3xl sm:text-4xl md:text-5xl font-bold leading-tight">Blogs & Updates</h3>

                        <!-- Responsive Body Paragraph Adjustments -->
                        <p class="text-base sm:text-lg text-gray-200 max-w-lg leading-relaxed">
                            Stay updated with the latest news, announcements, and blogs from our school community.</span>
                        </p>

                    </div>
                </div>

            </section>

            <!-- Main Content Area -->
            <section class="max-w-7xl mx-auto px-6 py-16 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

                    <aside class="w-full order-1 lg:order-2 sticky lg:top-[146px] flex flex-col gap-8">
                        <!-- Latest Blogs Widget -->
                        <div class="bg-white shadow-md border border-gray-100 p-6">
                            <h4 class="text-lg font-bold text-gray-900 mb-1">Latest Blogs</h4>
                            <div class="w-16 h-0.5 bg-blue-600 mb-4"></div>
                            <div class="flex flex-col gap-4">
                                @forelse($latestblogs as $latest)
                                    <a href="{{ url('/blogs/' . $latest->id) }}"
                                        class="group flex gap-4 items-center p-2 hover:bg-gray-50 transition">
                                        <div
                                            class="w-16 h-16 shrink-0 overflow-hidden bg-gray-100 border border-gray-100">
                                            @if ($latest->image)
                                                <img src="{{ asset('storage/' . $latest->image) }}" alt=""
                                                    class="w-full h-full object-cover">
                                            @else
                                                <div
                                                    class="w-full h-full bg-blue-50 flex items-center justify-center text-blue-600">
                                                    <i class="fa-regular fa-file-lines text-lg"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h6
                                                class="text-gray-900 font-semibold text-sm line-clamp-2 group-hover:text-blue-600 transition-colors">
                                                {{ Str::limit($latest->title, 40) }}
                                            </h6>
                                            <span class="text-xs text-gray-500 flex items-center gap-1 mt-1">
                                                <i class="fa-regular fa-calendar text-blue-600"></i>
                                                {{ optional($latest->created_at)->format('M d, Y') }}
                                            </span>
                                        </div>
                                    </a>
                                @empty
                                    <p class="text-sm text-gray-500 py-2">No other recent blogs found.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Categories Widget -->
                        <div class="bg-white shadow-md order-1 lg:order-2 border border-gray-100 p-6">
                            <h4 class="text-lg font-bold text-gray-900 mb-1">Categories</h4>
                            <div class="w-16 h-0.5 bg-blue-600 mb-2"></div>
                            <div class="flex flex-col divide-y divide-gray-100">
                                @forelse ($categories as $category)
                                    <a href="{{ url('/category/' . $category->slug) }}"
                                        class="py-3 font-medium text-sm text-gray-700 hover:text-blue-600 transition-colors block">
                                        {{ $category->name }}
                                    </a>
                                @empty
                                    <p class="py-3 text-sm text-gray-500">No categories found.</p>
                                @endforelse
                            </div>
                        </div>
                    </aside>

                    <!-- Blog Entries (Left Column) -->
                    <div class="lg:col-span-2 order-2 lg:order-1 w-full">
                        @if ($blogs->count())
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                @foreach ($blogs as $blog)
                                    <article
                                        class="flex flex-col overflow-hidden bg-white shadow-md border border-gray-100 hover:shadow-lg transition-shadow duration-300">
                                        <a href="{{ url('/blogs/' . $blog->id) }}"
                                            class="block overflow-hidden aspect-video w-full bg-gray-100">
                                            @if ($blog->image)
                                                <img src="{{ asset('storage/' . $blog->image) }}"
                                                    alt="{{ $blog->title }}"
                                                    class="h-full w-full object-cover hover:scale-105 transition-transform duration-300">
                                            @else
                                                <div
                                                    class="flex h-full w-full items-center justify-center bg-blue-50 text-blue-600">
                                                    <i class="fa-regular fa-file-lines text-5xl" aria-hidden="true"></i>
                                                </div>
                                            @endif
                                        </a>
                                        <div class="p-6 flex flex-col flex-1">
                                            @if ($blog->category)
                                                <span
                                                    class="text-xs font-bold uppercase tracking-wider text-blue-600">{{ $blog->category->name }}</span>
                                            @endif
                                            <h2
                                                class="mt-2 text-xl font-bold text-gray-900 line-clamp-2 min-h-[3.5rem]">
                                                <a href="{{ url('/blogs/' . $blog->id) }}"
                                                    class="hover:text-blue-600 transition-colors">{{ $blog->title }}</a>
                                            </h2>
                                            <p class="mt-3 text-sm text-gray-600 line-clamp-3 flex-1">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 140) }}
                                            </p>
                                            <div
                                                class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between text-sm text-gray-500">
                                                <span class="flex items-center gap-1.5"><i
                                                        class="fa-regular fa-calendar text-blue-600"
                                                        aria-hidden="true"></i>
                                                    {{ optional($blog->created_at)->format('M d, Y') }}</span>
                                                <a href="{{ url('/blogs/' . $blog->id) }}"
                                                    class="font-semibold text-blue-600 hover:text-blue-800 hover:underline">Read
                                                    more</a>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                            @if (method_exists($blogs, 'links'))
                                <div class="mt-12">{{ $blogs->withQueryString()->links() }}</div>
                            @endif
                        @else
                            <div class="bg-white p-12 text-center border border-gray-100 shadow-sm">
                                <p class="text-gray-500 text-lg">No blogs found in this category.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Sidebar (Right Column) -->
                </div>
            </section>
        </main>
    </x-layout>
</body>

</html>
