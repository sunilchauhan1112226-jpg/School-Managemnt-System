<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>School Mngmnt System || Blog-Categories</title>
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
  <main class="w-full px-8 lg:px-32 py-16 min-h-[100vh] text-gray-900">
    <div class="grid gap-12 lg:grid-cols-3">
      <section class="order-2 lg:order-1 lg:col-span-2">
        <header class="mb-8 border-b border-gray-200 pb-5">
          <p class="mb-2 text-sm  uppercase tracking-widest text-blue-700">Category</p>
          <h1 class="text-4xl font-semibold tracking-tight text-gray-900">{{ $category->name }}</h1>
          <p class="mt-2 text-sm text-gray-500">{{ now()->format('l, F j, Y') }}</p>
        </header>

        <div class="flex flex-col gap-8">
          @forelse ($blogs as $blog)
            <article class="group flex flex-col gap-5 border-b border-gray-200 pb-8 sm:flex-row">
              @if ($blog->image)
                <a href="{{ url('/blogs/' . $blog->id) }}" class="shrink-0 sm:w-2/5">
                  <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}"
                    class="h-56 w-full object-cover transition duration-300 group-hover:brightness-95">
                </a>
              @endif
              <div class="flex flex-col items-start">
                <h2 class="text-2xl font-extrabold leading-tight text-gray-900 transition group-hover:text-blue-800">
                  <a href="{{ url('/blogs/' . $blog->id) }}">{{ $blog->title }}</a>
                </h2>
                <span class="mt-2 text-sm text-blue-700">
                  <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                  {{ optional($blog->created_at)->format('M d, Y') }}
                </span>
                <p class="mt-4 text-sm leading-relaxed text-gray-700">{{ Str::limit(strip_tags($blog->content), 180) }}</p>
                <a href="{{ url('/blogs/' . $blog->id) }}"
                  class="mt-4 font-semibold text-blue-800 hover:underline">Read Full Article <span aria-hidden="true">→</span></a>
              </div>
            </article>
          @empty
            <p class="py-8 text-center text-gray-500">No articles found in this category.</p>
          @endforelse
        </div>
      </section>

      <aside class="order-1 flex flex-col gap-8 lg:order-2 lg:sticky lg:top-[146px] lg:self-start">
        <div class="h-fit bg-white p-6 shadow-lg">
          <h2 class="mb-1 text-xl font-bold text-gray-800">Latest in {{ $category->name }}</h2>
          <div class="mb-3 h-0.5 w-24 bg-blue-700"></div>
          <div class="flex flex-col gap-4">
            @forelse ($blogs as $latest)
              <a href="{{ url('/blogs/' . $latest->id) }}"
                class="group flex items-start gap-4 p-2 transition hover:bg-gray-50">
                @if ($latest->image)
                  <img src="{{ asset('storage/' . $latest->image) }}" alt=""
                    class="h-20 w-20 shrink-0 object-cover">
                @else
                  <div class="flex h-20 w-20 shrink-0 items-center justify-center bg-blue-100 text-blue-600">
                    <i class="fa-regular fa-file-lines text-xl" aria-hidden="true"></i>
                  </div>
                @endif
                <div>
                  <h3 class="line-clamp-2 text-sm font-semibold text-gray-900 transition group-hover:text-blue-800">
                    {{ Str::limit($latest->title, 40) }}
                  </h3>
                  <span class="mt-1 block text-xs text-gray-600">
                    <i class="fa-regular fa-calendar text-blue-700" aria-hidden="true"></i>
                    {{ optional($latest->created_at)->format('M d, Y') }}
                  </span>
                </div>
              </a>
            @empty
              <p class="text-sm text-gray-500">No articles found in this category.</p>
            @endforelse
          </div>
        </div>

        <div class="bg-white shadow-lg p-6  h-fit">
                            <h4 class="text-xl font-bold text-gray-800 mb-1">Explore Others Categories</h4>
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
      </aside>
    </div>
  </main>
</x-layout>

</body>
</html>
