<x-layout>
    <div class="min-h-screen bg-gray-50">
    <section class="bg-red-500 text-white">
        <div class="max-w-7xl mx-auto px-6 py-16 md:py-20">

            <span class="text-sm font-semibold uppercase tracking-widest text-red-100">
                Our Blog
            </span>

            <h1 class="text-4xl md:text-5xl font-bold mt-3">
                Explore Our Blogs
            </h1>

            <p class="mt-4 text-red-100 max-w-2xl leading-relaxed">
                Discover the latest articles, insights, tutorials, and stories
                from our team. Stay informed and get inspired.
            </p>

        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-14">

        {{-- Section Heading --}}
        <div class="flex flex-col md:flex-row md:items-end
                    justify-between gap-4 mb-8">

            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    Latest Articles
                </h2>

                <p class="text-gray-500 mt-2">
                    Explore our latest articles and updates.
                </p>
            </div>

            <span class="text-sm text-gray-500">
                {{ $blogs->count() }} Articles
            </span>

        </div>

        @if ($blogs->count() > 0)

            <div class="grid grid-cols-1 sm:grid-cols-2
                        lg:grid-cols-3 gap-8">

                @foreach ($blogs as $blog)
                    <x-card
                        :id="$blog->id"
                        :title="$blog->title"
                        :thumb="$blog->thumb"
                        :category="$blog->category"
                        :desc="$blog->desc"
                        :slug="$blog->slug"
                        detailRoute="blog.detail"
                    />
                @endforeach

            </div>

            <div class="mt-12">
                 {{ $blogs->links() }} 
            </div>

        @else

            <div class="bg-white rounded-2xl border border-gray-200
                        py-20 px-6 text-center">

                <div class="text-5xl mb-4">
                </div>

                <h3 class="text-xl font-bold text-gray-800">
                    No Articles Found
                </h3>

                <p class="text-gray-500 mt-2">
                    There are currently no articles available.
                </p>

            </div>

        @endif

    </section>

</div>

</x-layout>