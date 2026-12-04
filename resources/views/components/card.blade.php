
@props([
    'id',
    'title',
    'thumb',
    'category',
    'desc',
    'detailRoute' => 'blog.detail',
    'createdAt' => null,
])

<article class="bg-white rounded-xl shadow-sm
                border border-gray-100 overflow-hidden
                hover:shadow-xl transition duration-300 group">

    <!-- Thumbnail -->
    <div class="relative overflow-hidden h-52">

        <img
            src="{{ $thumb }}"
            alt="{{ $title }}"
            class="w-full h-full object-cover
                   group-hover:scale-105 transition duration-500"
        >

        <div class="absolute top-4 left-4
                    bg-white/90 px-3 py-1
                    rounded-md text-xs
                    font-bold text-red-600">
            {{ $category }}
        </div>

    </div>

    <!-- Article Content -->
    <div class="p-6">

        <div class="text-xs text-gray-500 mb-3">
            {{ $createdAt ? \Carbon\Carbon::parse($createdAt)->format('d M Y') : '' }}
        </div>

        <h3 class="text-xl font-bold text-gray-800
                   mb-3 line-clamp-2
                   group-hover:text-red-600 transition">
            {{ $title }}
        </h3>

        <p class="text-gray-600 text-sm mb-5
                  leading-relaxed line-clamp-3">
            {{ $desc }}
        </p>

        <a href="{{ route($detailRoute, $id) }}"
           class="inline-flex items-center gap-1
                  text-red-600 font-semibold
                  text-sm hover:gap-2 transition-all">
            Baca Selengkapnya →
        </a>

    </div>

</article>
