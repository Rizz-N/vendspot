
<div class="bg-red-600 text-white font-semibold
            h-screen w-64 px-5 py-8
            fixed left-0 top-0 z-1000
            flex flex-col shadow-xl">

    <!-- Header -->
    <div class="mb-10 px-3">
        <h1 class="text-2xl font-bold">
            Dashboard
        </h1>
        <p class="text-red-200 text-sm font-normal mt-1">
            Administrator Panel
        </p>
    </div>

    <!-- Menu -->
    <div class="flex flex-col gap-2">

        <a href="/dashboard"
           class="flex items-center gap-3 px-4 py-3 rounded-lg
                  hover:bg-red-700 transition duration-200">
            
            <span>Profile</span>
        </a>

        <a href="/dashboard/create"
           class="flex items-center gap-3 px-4 py-3 rounded-lg
                  hover:bg-red-700 transition duration-200">
            
            <span>Create</span>
        </a>

        <a href="/dashboard/action"
           class="flex items-center gap-3 px-4 py-3 rounded-lg
                  hover:bg-red-700 transition duration-200">
            
            <span>Action</span>
        </a>

    </div>

    <!-- Logout -->
    <div class="mt-auto pt-5 border-t border-red-400">

        <form action="/logout" method="POST">
            @csrf

            <button type="submit"
                class="w-full bg-white text-red-600
                       flex items-center justify-center gap-3
                       px-4 py-3 rounded-lg font-bold
                       hover:bg-red-100 transition duration-200">

                
                <span>Logout</span>

            </button>
        </form>

    </div>

</div>
