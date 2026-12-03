<x-layout>
    <div class="bg-gray-50 min-h-screen">
        <!-- HERO SECTION -->
        <div class="relative overflow-hidden mb-16 bg-red-600 h-screen">

            <!-- Background Image -->
            <div class="absolute inset-0">
                <img
                    src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=1600&q=80"
                    alt="Background"
                    class="w-full h-full object-cover opacity-80"
                >
            </div>

            <!-- Hero Content -->
            <div class="relative px-6 py-20 sm:px-12 sm:py-28
                        flex flex-col items-center text-center">

                <span class="inline-block py-2 px-4 rounded-full
                                bg-white/20 text-white text-sm
                                font-semibold mb-5 border border-white/30">
                    SELAMAT DATANG DI VENDSPOT
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl
                            font-extrabold text-white mb-6">
                    Temukan Ide &
                    <span class="text-red-200">
                        Inspirasi Baru
                    </span>
                </h1>

                <p class="max-w-2xl text-base sm:text-lg
                            text-red-50 mb-8">
                    Jelajahi kumpulan artikel menarik seputar teknologi,
                    pendidikan, gaya hidup, dan berbagai informasi
                    bermanfaat lainnya.
                </p>

                <div class="flex flex-wrap justify-center gap-4">

                    <a href="#artikel"
                        class="bg-white text-red-600 px-7 py-3
                                rounded-lg font-bold hover:bg-red-50
                                transition shadow-lg">
                        Mulai Baca
                    </a>

                    <a href="/about"
                        class="border border-white text-white
                                px-7 py-3 rounded-lg font-bold
                                hover:bg-white/10 transition">
                        Tentang Kami
                    </a>

                </div>

            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <!-- ABOUT SECTION -->
            <div id="tentang" class="mb-16 text-center">

                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-4">
                    Tentang Artikel Kami
                </h2>

                <p class="max-w-3xl mx-auto text-gray-500 leading-relaxed">
                    Kami menyediakan berbagai artikel informatif dan menarik
                    untuk menambah wawasan, memberikan inspirasi, serta
                    membantu Anda mendapatkan informasi terbaru.
                </p>

            </div>


            <!-- LATEST ARTICLES -->
            <div id="artikel">

                <!-- Section Header -->
                <div class="flex flex-col sm:flex-row
                            sm:justify-between sm:items-end
                            gap-4 mb-8 border-b border-gray-200 pb-5">

                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            Artikel Terbaru
                        </h2>

                        <p class="text-gray-500 text-sm mt-2">
                            Temukan informasi dan wawasan terbaru.
                        </p>
                    </div>

                    <a href="/blogs"
                       class="text-red-600 font-semibold
                              hover:text-red-800 transition">
                        Lihat Semua Artikel →
                    </a>

                </div>


                <!-- Article Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2
                            lg:grid-cols-3 gap-8">

                    @forelse ($blogs as $blog)

                        <article class="bg-white rounded-xl shadow-sm
                                        border border-gray-100 overflow-hidden
                                        hover:shadow-xl transition duration-300 group">

                            <!-- Thumbnail -->
                            <div class="relative overflow-hidden h-52">

                                <img
                                    src="{{ $blog->thumb }}"
                                    alt="{{ $blog->title }}"
                                    class="w-full h-full object-cover
                                           group-hover:scale-105 transition duration-500"
                                >

                                <div class="absolute top-4 left-4
                                            bg-white/90 px-3 py-1
                                            rounded-md text-xs
                                            font-bold text-red-600">
                                    {{ $blog->category }}
                                </div>

                            </div>


                            <!-- Article Content -->
                            <div class="p-6">

                                <div class="text-xs text-gray-500 mb-3">
                                    {{ $blog->created_at->format('d M Y') }}
                                </div>

                                <h3 class="text-xl font-bold text-gray-800
                                           mb-3 line-clamp-2
                                           group-hover:text-red-600 transition">
                                    {{ $blog->title }}
                                </h3>

                                <p class="text-gray-600 text-sm mb-5
                                          leading-relaxed line-clamp-3">
                                    {{ $blog->desc }}
                                </p>

                                <a href="{{ route('blog.detail', $blog->id) }}"
                                   class="inline-flex items-center
                                          text-red-600 font-semibold
                                          text-sm hover:gap-2 transition-all">
                                    Baca Selengkapnya →
                                </a>

                            </div>

                        </article>

                    @empty

                        <div class="col-span-full bg-white rounded-xl
                                    border border-gray-200 p-12 text-center">

                            <h3 class="text-lg font-bold text-gray-700">
                                Belum Ada Artikel
                            </h3>

                            <p class="text-gray-500 mt-2">
                                Artikel terbaru akan ditampilkan di sini.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>


        <!-- FOOTER -->
        <footer class="bg-red-600 text-white py-8">

            <div class="max-w-7xl mx-auto px-4 text-center">

                <h2 class="text-xl font-bold mb-2">
                    VendSpot
                </h2>

                <p class="text-red-100 text-sm">
                    Berbagi informasi, pengetahuan, dan inspirasi.
                </p>

                <div class="border-t border-red-400 mt-6 pt-5">
                    <p class="text-red-100 text-sm">
                        © {{ date('Y') }} VendSpot. All Rights Reserved.
                    </p>
                </div>

            </div>

        </footer>

    </div>
</x-layout>
