<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>School Mngnt Syst || Blog: {{ $blog->title }}</title>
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
            <section class="w-full px-8 lg:px-32 py-16 min-h-[100vh]">
                <div class="grid lg:grid-cols-3 gap-12">

                    <!-- Main Blog Content -->
                    <div class="lg:col-span-2 order-2 lg:order-1">
                        <div class="flex flex-col gap-6">
                            @if ($blog->image)
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}"
                                    class="w-full h-auto object-cover">
                            @endif
                            <div>
                                <h5 class="text-blue-800 text-2xl font-extrabold">{{ $blog->title }}</h5>
                                <span class="text-blue-700">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ optional($blog->created_at)->format('M d, Y') }}
                                </span>
                            </div>
                            <p>{!! $blog->content !!}</p>
                            <div class="flex items-center gap-3 text-lg font-bold">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full">
                                    <img src="{{ asset('build/assets/user.png') }}" alt="Admin"
                                        class="h-full w-full rounded-full object-cover">
                                </div>
                                <span class="min-w-0 break-all">admin@ewpes.edu.np</span>
                            </div>

                        </div>
                    </div>

                    <!-- Sidebar: Latest Blogs Section -->
                    <div class="order-1 lg:order-2 lg:sticky lg:top-[146px] lg:self-start flex flex-col gap-24">

                        <div class="bg-white  shadow-lg p-6  h-fit">
                            <h4 class="text-xl font-bold text-gray-800 mb-1">Latest Blogs</h4>
                            <div class="w-24 h-0.5 bg-blue-700 mb-3"></div>
                            <div class="flex flex-col justify-center gap-6">
                                @forelse($latestblogs as $latest)
                                    <a href="{{ url('/blogs/' . $latest->id) }}"
                                        class="group flex gap-4 items-start hover:bg-white p-2  transition">
                                        @if ($latest->image)
                                            <img src="{{ asset('storage/' . $latest->image) }}" alt=""
                                                class="w-24 h-24 object-cover shrink-0">
                                        @else
                                            <div
                                                class="w-16 h-16 bg-blue-100  shrink-0 flex items-center justify-center text-blue-600">
                                                <i class="fa-regular fa-file-lines text-xl"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h6
                                                class="text-gray-900 font-semibold text-sm line-clamp-2 group-hover:text-blue-800 transition">
                                                {{ Str::limit($latest->title, 24) }}
                                            </h6>
                                            <span class="text-xs text-gray-800 block mt-1">
                                                <i class="fa-regular fa-calendar text-blue-700"></i>
                                                {{ optional($latest->created_at)->format('M d, Y') }}
                                            </span>
                                        </div>
                                    </a>
                                @empty
                                    <p class="text-sm text-gray-500">No other recent blogs found.</p>
                                @endforelse
                            </div>
                        </div>
                        <div class="bg-white shadow-lg p-6  h-fit">
                            <h4 class="text-xl font-bold text-gray-800 mb-1">Categories</h4>
                            <div class="w-24 h-0.5 bg-blue-700 mb-3"></div>
                            <div class="flex flex-col divide-y divide-gray-200">
                                @forelse ($categories as $category)
                                    <div class="py-3 text-gray-700">
                                       <a href="{{ url('/category/' . $category->slug) }}">{{$category->name}}</a>
                                    </div>
                                @empty
                                    <p class="py-3 text-sm text-gray-500">No categories found.</p>
                                @endforelse
                            </div>
                        </div>

                    </div>

                </div>
                <div class="w-full flex justify-center mt-6
                ">
                    <a href="{{ route('home') }}"
                        class="lg:hidden px-4 py-2 bg-blue-700 text-white hover:bg-blue-800 text-center">Back to Home <i
                            class="fa-regular fa-house"></i></a>

                </div>
            </section>
        </main>
    </x-layout>
</body>

</html>
