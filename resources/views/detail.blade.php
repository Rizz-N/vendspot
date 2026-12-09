<x-layout>
    <div class="mt-10 min-h-screen bg-gray-50 py-12">

    <div class="mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Back Button -->
        <a href="/blogs"
           class="inline-flex items-center gap-2
                  text-red-500 hover:text-red-700
                  font-semibold mb-8 transition">

            ← Kembali ke Blog

        </a>

        <!-- Article -->
        <article class="bg-white rounded-2xl
                        shadow-sm border border-gray-100
                        overflow-hidden
                        prose prose-lg max-w-none
                        prose-headings:font-bold
                        prose-headings:text-gray-900
                        prose-h1:text-3xl
                        prose-h2:text-2xl
                        prose-h3:text-xl
                        prose-p:text-gray-700
                        prose-strong:text-gray-900
                        prose-a:text-red-500
                        prose-li:text-gray-700
                        prose-ul:list-disc
                        prose-ol:list-decimal
                        prose-blockquote:border-red-500
                        prose-blockquote:text-gray-600">

            <!-- Thumbnail -->
            <div class="w-full h-64 md:h-96 overflow-hidden">

                <img
                    src="{{ $blog->thumb }}"
                    alt="{{ $blog->title }}"
                    class="w-full h-full object-cover"
                >

            </div>

            <!-- Content -->
            <div class="p-6 md:p-10">

                <!-- Category & Date -->
                <div class="flex flex-wrap items-center gap-3 mb-5">

                    <span class="bg-red-50 text-red-600
                                 px-4 py-1.5 rounded-full
                                 text-sm font-bold">
                        {{ $blog->category }}
                    </span>

                    <span class="text-sm text-gray-500">
                        {{ $blog->created_at->format('d M Y') }}
                    </span>

                </div>

                <!-- Title -->
                <h1 class="text-3xl md:text-4xl
                           font-extrabold text-gray-900
                           leading-tight mb-6">
                    {{ $blog->title }}
                </h1>

                <!-- Description -->
                <p class="text-lg text-gray-600
                          leading-relaxed mb-8
                          border-l-4 border-red-500 pl-5">
                    {{ $blog->desc }}
                </p>

                <!-- Divider -->
                <div class="border-t border-gray-100 mb-8"></div>

                <!-- Article Body -->
                <div class="text-gray-700 leading-8
                            text-base whitespace-pre-line
                            wrap-break">
                    {!! $blog->content !!}
                </div>

                

            </div>

        </article>
        <!-- Footer -->
            <div class="border-t border-gray-100 mt-2 pt-6">

                <a href="/blogs"
                    class="inline-flex items-center gap-2
                            bg-red-500 hover:bg-red-600
                            text-white px-6 py-3
                            rounded-lg font-semibold
                            transition duration-300">
                    ← Kembali ke Daftar Artikel
                </a>

            </div>

    </div>

</div>
</x-layout>