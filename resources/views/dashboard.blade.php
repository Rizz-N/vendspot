
<x-layout-admin>
    <div class="w-full">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">
                Dashboard
            </h1>

            <p class="text-gray-500 mt-2">
                Selamat datang di Administrator Panel.
            </p>
        </div>

        <!-- Profile & Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Profile -->
            <div class="md:col-span-2 bg-white rounded-xl
                        shadow-md p-6 border border-gray-100">

                <h2 class="text-lg font-bold text-gray-800 mb-6">
                    Administrator Profile
                </h2>

                <div class="flex flex-col gap-5">

                    <!-- Fullname -->
                    <div>
                        <p class="text-sm text-gray-500 mb-1">
                            Fullname
                        </p>

                        <h3 class="text-lg font-semibold text-gray-800">
                            {{ auth()->user()->fullname }}
                        </h3>
                    </div>

                    <div class="border-t border-gray-100"></div>

                    <!-- Username -->
                    <div>
                        <p class="text-sm text-gray-500 mb-1">
                            Username
                        </p>

                        <h3 class="text-lg font-semibold text-gray-800">
                            {{ auth()->user()->username }}
                        </h3>
                    </div>

                    <div class="border-t border-gray-100"></div>

                    <!-- Status -->
                    <div>
                        <p class="text-sm text-gray-500 mb-1">
                            Account Status
                        </p>

                        <span class="inline-block bg-green-100
                                     text-green-700 px-3 py-1
                                     rounded-md text-sm font-semibold">
                            Active
                        </span>
                    </div>

                </div>

            </div>

            <!-- Total Articles -->
            <div class="bg-red-600 rounded-xl shadow-md
                        p-6 text-white flex flex-col
                        justify-between">

                <div>
                    <p class="text-red-100 font-medium">
                        Total Articles
                    </p>

                    <h2 class="text-5xl font-bold mt-5">
                        {{ $totalBlogs }}
                    </h2>

                    <p class="text-red-100 text-sm mt-3">
                        Jumlah seluruh artikel yang tersimpan.
                    </p>
                </div>

                <a href="/dashboard/views"
                   class="mt-8 bg-white text-red-600
                          text-center font-semibold
                          py-3 rounded-lg hover:bg-red-100
                          transition">
                    View All Articles
                </a>

            </div>

        </div>

        <!-- Quick Actions -->
        <div class="mt-8 bg-white rounded-xl shadow-md p-6">

            <h2 class="text-lg font-bold text-gray-800 mb-5">
                Quick Actions
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <!-- Create Post -->
                <a href="/dashboard/create"
                   class="border border-gray-200 rounded-lg
                          p-5 hover:border-red-500
                          hover:bg-red-50 transition">

                    <h3 class="font-bold text-gray-800">
                        Create New Post
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Buat dan tambahkan artikel baru.
                    </p>

                </a>

                <!-- Manage Post -->
                <a href="/dashboard/action"
                   class="border border-gray-200 rounded-lg
                          p-5 hover:border-red-500
                          hover:bg-red-50 transition">

                    <h3 class="font-bold text-gray-800">
                        Manage Articles
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Edit dan hapus artikel yang tersedia.
                    </p>

                </a>

            </div>

        </div>

    </div>
</x-layout-admin>
