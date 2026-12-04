<x-layout-admin>
    <section class="max-w-7xl mx-auto py-2">

        {{-- Section Heading --}}
        <div class="flex flex-col md:flex-row md:items-end
                    justify-between gap-4 mb-8">

            <div>
                <a class="inline-flex items-center gap-2
                  text-red-500 hover:text-red-700
                  font-semibold mb-2 transition" 
                  href="/dashboard">← Kembali ke Dashboard</a>
                <h2 class="text-2xl font-bold text-gray-900">
                    All Article has been uploaded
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
                        lg:grid-cols-2 gap-8">

                @foreach ($blogs as $blog)
                    <x-card
                        :id="$blog->id"
                        :title="$blog->title"
                        :thumb="$blog->thumb"
                        :category="$blog->category"
                        :desc="$blog->desc"
                        :slug="$blog->slug"
                        detailRoute="adminblog.detail"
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
</x-layout-admin>