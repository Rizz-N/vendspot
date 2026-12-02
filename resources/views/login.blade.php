
<x-layout>
    <div class="h-screen w-full flex justify-center items-center">

        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">

            <!-- Header -->
            <div class="bg-red-500 px-8 py-8 text-center">
                <h1 class="text-2xl font-bold text-white">
                    Administrator Login
                </h1>

                <p class="text-red-100 text-sm mt-2">
                    Silakan masuk untuk melanjutkan
                </p>
                @if(session()->has('loginError'))
                    <p class="text-red-100 text-sm mt-2">
                        {{ session('loginError') }}
                    </p>
                @endif
            </div>

            <!-- Form -->
            <div class="px-8 py-8">

                <form action="/login" method="POST" class="flex flex-col gap-5">

                    @csrf

                    <!-- Username -->
                    <div class="flex flex-col gap-2">
                        <label class="font-semibold text-gray-700">
                            Username
                        </label>

                        <input
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username Anda"
                            autofocus 
                            class="w-full border border-gray-300 rounded-lg
                            px-4 py-3 text-gray-700 outline-none
                            transition duration-200
                            focus:ring-2 focus:ring-red-500
                            focus:border-red-500"
                            required
                        >
                    </div>

                    <!-- Password -->
                    <div class="flex flex-col gap-2">
                        <label class="font-semibold text-gray-700">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            placeholder="Masukkan password Anda"
                            class="w-full border border-gray-300 rounded-lg
                            px-4 py-3 text-gray-700 outline-none
                            transition duration-200
                            focus:ring-2 focus:ring-red-500
                            focus:border-red-500"
                            required
                        >
                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        class="w-full bg-red-500 hover:bg-red-700
                        text-white font-semibold py-3 rounded-lg
                        transition duration-200 shadow-md
                        mt-2"
                    >
                        Login
                    </button>

                </form>

                <!-- Footer -->
                <p class="text-center text-sm text-gray-400 mt-8">
                    Administrator Panel
                </p>

            </div>
        </div>

    </div>
</x-layout>
