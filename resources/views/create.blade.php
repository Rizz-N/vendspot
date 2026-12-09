
<x-layout-admin>
    <div class="w-full">

        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="font-bold text-2xl text-gray-800">
                Create New Post
            </h1>

            <p class="text-gray-500 mt-2">
                Buat postingan baru dengan mengisi form berikut.
            </p>
            @if(session()->has('success'))
                <p class="text-green-400 mt-2">
                    {{session('success')}}
                </p>    
            @endif
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-md p-8">

            <form action="/create" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">

                @csrf

                <!-- Judul -->
                <div class="flex flex-col gap-2">
                    <label class="font-semibold text-gray-700">
                        Thumbnail
                    </label>

                    <input
                        type="file"
                        name="thumb"
                        accept="image/jpeg,image/png,image/webp,image/jpg"
                        class="w-full border border-gray-300 rounded-lg
                            px-4 py-3 text-gray-700
                            focus:ring-2 focus:ring-red-500
                            focus:border-red-500 transition"
                        required
                    >

                    @error('thumb')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <!-- priview image -->
                <div class="mt-4">
                    <img
                        id="image-preview"
                        class="hidden w-full max-w-md h-64 object-cover rounded-lg border"
                        alt="Preview gambar"
                    >
                </div>

                <!-- Judul -->
                <div class="flex flex-col gap-2">
                    <label class="font-semibold text-gray-700">
                        Judul Post
                    </label>

                    <input
                        type="text"
                        name="title"
                        placeholder="Masukkan judul post"
                        class="w-full border border-gray-300 rounded-lg
                        px-4 py-3 outline-none text-gray-700
                        focus:ring-2 focus:ring-red-500
                        focus:border-red-500 transition"
                        required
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
                        <option value="" disabled selected>
                            Pilih kategori
                        </option>

                        <option value="technology">Technology</option>
                        <option value="sport">Sport</option>
                        <option value="entertainment">Entertainment</option>
                        <option value="comedy">Comedy</option>
                    </select>
                </div>

                <!-- Deskripsi -->
                <div class="flex flex-col gap-2">
                    <label class="font-semibold text-gray-700">
                        Deskripsi
                    </label>

                    <textarea
                        name="desc"
                        rows="3"
                        placeholder="Masukkan deskripsi singkat post"
                        class="w-full border border-gray-300 rounded-lg
                        px-4 py-3 outline-none text-gray-700
                        resize-none focus:ring-2 focus:ring-red-500
                        focus:border-red-500 transition"
                        required
                    ></textarea>
                </div>

                <!-- Konten -->
                <div class="flex flex-col gap-2">
                    <label class="font-semibold text-gray-700">
                        Konten
                    </label>

                    <input id="content" type="hidden" name="content">
                    <trix-editor input="content"></trix-editor> 
                </div>

                <!-- Buttons -->
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">

                    <button
                        type="submit"
                        class="px-8 py-3 rounded-lg bg-red-600
                        text-white font-semibold hover:bg-red-700
                        shadow-md transition"
                    >
                        Submit Post
                    </button>

                </div>

            </form>

        </div>
    </div>
</x-layout-admin>
<script>
    const input = document.querySelector('input[name="thumb"]');
    const preview = document.getElementById('image-preview');

    input.addEventListener('change', function () {
        const file = this.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
            preview.removeAttribute('src');
        }
    });
</script>
