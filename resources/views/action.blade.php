
<x-layout-admin>
    <div class="w-full">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center
                    sm:justify-between gap-4 mb-8">

            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Data Artikel
                </h1>

                <p class="text-gray-500 mt-2">
                    Kelola seluruh artikel yang telah dibuat.
                </p>
                @if(session()->has('success'))
                    <p class="text-green-400 mt-2">
                        {{session('success')}}
                    </p>    
                @endif
            </div>

            <a href="/dashboard/create"
               class="bg-red-600 hover:bg-red-700 text-white
                      font-semibold px-5 py-3 rounded-lg
                      transition text-center">
                Create New Post
            </a>

        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">

            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-bold text-gray-800">
                    Daftar Artikel
                </h2>
            </div>

            <!-- Responsive Table -->
            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-red-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-sm font-semibold">
                                No
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Judul
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Kategori
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold whitespace-nowrap">
                                Tanggal Upload
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold">
                                Tanggal Edit
                            </th>

                            <th class="px-6 py-4 text-sm font-semibold text-center">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">

                        @forelse ($blogs as $blog)

                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    {{ $blog->title }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="bg-red-100 text-red-600
                                                 px-3 py-1 rounded-full
                                                 text-xs font-semibold">
                                        {{ $blog->category }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                                    {{ $blog->created_at->format('d M Y')  }}
                                </td>

                                <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                                    {{ $blog->updated_at->format('d M Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <!-- Edit -->
                                        <a href="{{ route('dashboard.edit', $blog->id) }}"
                                           class="bg-yellow-500 hover:bg-yellow-600
                                                  text-white px-4 py-2 rounded-md
                                                  text-sm font-semibold transition">
                                            Edit
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('dashboard.delete', $blog->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="bg-red-600 hover:bg-red-700
                                                       text-white px-4 py-2 rounded-md
                                                       text-sm font-semibold transition">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="px-6 py-12 text-center text-gray-500">
                                    Belum ada artikel yang tersedia.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div class="p-5 border-t border-gray-200">
                {{ $blogs->links() }}
            </div>

        </div>

    </div>
</x-layout-admin>
