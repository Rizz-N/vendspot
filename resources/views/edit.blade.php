<x-layout-admin>
    <div class="w-full">

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">
                Edit Artikel
            </h1>

            <p class="text-gray-500 mt-2">
                Perbarui informasi artikel Anda.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6">

            <form action="{{ route('dashboard.update', $blog->id) }}"
                  method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- Judul -->
                <div class="mb-5">
                    <label class="block text-gray-700 font-semibold mb-2">
                        Judul Artikel
                    </label>

                    <input type="text"
                           name="title"
                           value="{{ old('title', $blog->title) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500">

                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Thumbnail -->
                <div class="mb-5">
                    <label class="block text-gray-700 font-semibold mb-2">
                        Thumbnail URL
                    </label>

                    <input
                        type="file"
                        name="thumb"
                        id="thumb"
                        accept="image/jpeg,image/png,image/webp,image/jpg"
                        class="w-full border border-gray-300 rounded-lg
                            px-4 py-3 text-gray-700
                            focus:ring-2 focus:ring-red-500
                            focus:border-red-500 transition"
                        
                    >

                    @error('thumb')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- priview image -->
                <div class="mt-4">
                    <img
                        src="{{ $blog->thumb }}"
                        id="image-preview"
                        class="w-full max-w-md h-64 object-cover rounded-lg border"
                        alt="{{ $blog->title }}"
                    >
                </div>

                <!-- Kategori -->
                <div class="flex flex-col gap-2">
            <label class="font-semibold text-gray-700">
                Kategori
            </label>

            <select
                name="category"
                class="w-full border border-gray-300 rounded-lg
                px-4 py-3 outline-none text-gray-700
                bg-white focus:ring-2 focus:ring-red-500
                focus:border-red-500 transition"
                required
            >
                        <option value="" disabled>
                            Pilih kategori
                        </option>

                        <option value="technology"
                            {{ old('category', $blog->category) == 'technology' ? 'selected' : '' }}>
                            Technology
                        </option>

                        <option value="sport"
                            {{ old('category', $blog->category) == 'sport' ? 'selected' : '' }}>
                            Sport
                        </option>

                        <option value="entertainment"
                            {{ old('category', $blog->category) == 'entertainment' ? 'selected' : '' }}>
                            Entertainment
                        </option>

                        <option value="comedy"
                            {{ old('category', $blog->category) == 'comedy' ? 'selected' : '' }}>
                            Comedy
                        </option>

                    </select>

                    @error('category')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div class="mb-5">
                    <label class="block text-gray-700 font-semibold mb-2">
                        Deskripsi
                    </label>

                    <textarea name="desc"
                              rows="4"
                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-red-500">{{ old('desc', $blog->desc) }}</textarea>

                    @error('desc')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Konten -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        Konten Artikel
                    </label>

                    <input id="content" type="hidden" name="content" value="{{ old('content', $blog->content) }}" >
                    <trix-editor input="content"></trix-editor> 
                    @error('content')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Button -->
                <div class="flex gap-3">

                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                        Update Artikel
                    </button>

                    <a href="/dashboard/action"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-3 rounded-lg transition">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>
</x-layout-admin>
<script>
    const input = document.getElementById('thumb');
    const preview = document.getElementById('image-preview');

    input.addEventListener('change', function () {
        const file = this.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
        }
    });
</script>