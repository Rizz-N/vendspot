<x-layout>
    <!-- ABOUT PAGE -->
    <div class="bg-white">

        <!-- HEADER SECTION -->
        <section class="bg-red-500 text-white py-20 px-4">
            <div class="max-w-4xl mx-auto text-center">
                <span class="inline-block px-4 py-2 mb-5 rounded-full
                             bg-white/20 border border-white/30
                             text-sm font-semibold">
                    TENTANG KAMI
                </span>

                <h1 class="text-4xl sm:text-5xl font-extrabold mb-6">
                    Mengenal <span class="text-red-200">VendSpot</span>
                </h1>

                <p class="text-red-50 text-lg leading-relaxed">
                    Kami adalah platform bloger yang didedikasikan untuk menyajikan
                    tulisan berkualitas, mendalam, dan inspiratif.
                    Misi kami adalah menyebarkan pengetahuan dan ide-ide baru
                    yang dapat membantu Anda tumbuh dan berkembang.
                </p>
            </div>
        </section>

        <!-- CONTAINER UTAMA -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

            <!-- VISI & MISI -->
            <section class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-24">

                <!-- VISI -->
                <div class="bg-red-50 rounded-2xl p-8 border border-red-100">
                    <span class="inline-block text-red-600 text-sm
                                 font-bold uppercase tracking-wider mb-4">
                        Tujuan Kami
                    </span>

                    <h2 class="text-3xl font-bold text-gray-900 mb-5">
                        Visi Kami
                    </h2>

                    <p class="text-gray-600 leading-relaxed">
                        Menjadi sumber referensi utama yang terpercaya bagi
                        para pembaca dalam mencari wawasan baru, solusi praktis,
                        dan inspirasi untuk kehidupan sehari-hari maupun
                        pengembangan karir.
                    </p>
                </div>

                <!-- MISI -->
                <div class="bg-white rounded-2xl p-8 border border-gray-200 shadow-sm">
                    <span class="inline-block text-red-600 text-sm
                                 font-bold uppercase tracking-wider mb-4">
                        Langkah Kami
                    </span>

                    <h2 class="text-3xl font-bold text-gray-900 mb-5">
                        Misi Kami
                    </h2>

                    <ul class="space-y-4 text-gray-600">
                        <li class="flex items-start gap-3">
                            <span class="text-red-600 font-bold">01.</span>
                            <span>
                                Menyajikan artikel yang akurat, terverifikasi,
                                dan mudah dipahami.
                            </span>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="text-red-600 font-bold">02.</span>
                            <span>
                                Menghadirkan perspektif baru dari para penulis
                                yang ahli di bidangnya.
                            </span>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="text-red-600 font-bold">03.</span>
                            <span>
                                Membangun komunitas pembaca yang aktif dan
                                haus akan pengetahuan.
                            </span>
                        </li>
                    </ul>
                </div>

            </section>

            <!-- TEAM SECTION -->
            <section class="mb-16">

                <div class="text-center max-w-2xl mx-auto mb-12">
                    <span class="text-red-600 text-sm font-bold
                                 uppercase tracking-wider">
                        Orang-Orang di Baliknya
                    </span>

                    <h2 class="text-3xl sm:text-4xl font-extrabold
                               text-gray-900 mt-3 mb-4">
                        Tim Kami
                    </h2>

                    <p class="text-gray-600 leading-relaxed">
                        Orang-orang berdedikasi yang bekerja sama untuk
                        menyajikan konten terbaik dan memberikan pengalaman
                        membaca yang bermanfaat.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2
                            lg:grid-cols-4 gap-8">

                    <!-- TEAM 1 -->
                    <div class="text-center group">
                        <div class="w-40 h-40 mx-auto mb-5 rounded-full
                                    overflow-hidden border-4 border-white
                                    shadow-lg group-hover:border-red-200
                                    transition">
                            <img src="{{ asset('images/Isat.jpg') }}"
                                 alt="Satria Ghani Prawira"
                                 class="w-full h-full object-cover">
                        </div>

                        <h3 class="text-lg font-bold text-gray-900">
                            Satria Ghani Prawira
                        </h3>

                        <p class="text-red-600 text-sm font-semibold my-2">
                            UI/UX Designer
                        </p>

                        <p class="text-gray-500 text-sm leading-relaxed">
                            Seni adalah ledakan, seperti melukis, hanya saja catnya tidak pernah kering.
                        </p>
                    </div>

                    <!-- TEAM 4 -->
                    <div class="text-center group">
                        <div class="w-40 h-40 mx-auto mb-5 rounded-full
                                    overflow-hidden border-4 border-white
                                    shadow-lg group-hover:border-red-200
                                    transition">
                            <img src="{{ asset('images/Martinus.jpg') }}"
                                 alt="Martinus Rahmat Pangihutan Parhusip"
                                 class="w-full h-full object-cover">
                        </div>

                        <h3 class="text-lg font-bold text-gray-900">
                            Martinus Rahmat Pangihutan Parhusip
                        </h3>

                        <p class="text-red-600 text-sm font-semibold my-2">
                            UI/UX Designer
                        </p>

                        <p class="text-gray-500 text-sm leading-relaxed">
                            Memastikan setiap artikel nyaman dibaca oleh mata Anda.
                        </p>
                    </div>

                    <!-- TEAM 3 -->
                    <div class="text-center group">
                        <div class="w-40 h-40 mx-auto mb-5 rounded-full
                                    overflow-hidden border-4 border-white
                                    shadow-lg group-hover:border-red-200
                                    transition">
                            <img src="{{ asset('images/Milanda.jpg') }}"
                                 alt="Milanda Nurul Hidayah"
                                 class="w-full h-full object-cover">
                        </div>

                        <h3 class="text-lg font-bold text-gray-900">
                            Milanda Nurul Hidayah
                        </h3>

                        <p class="text-red-600 text-sm font-semibold my-2">
                            Content Writer
                        </p>

                        <p class="text-gray-500 text-sm leading-relaxed">
                            Suka menulis tentang gaya hidup dan pengembangan diri.
                        </p>
                    </div>

                    <!-- TEAM 2 -->
                    <div class="text-center group">
                        <div class="w-40 h-40 mx-auto mb-5 rounded-full
                                    overflow-hidden border-4 border-white
                                    shadow-lg group-hover:border-red-200
                                    transition">
                            <img src="{{ asset('images/Aris.jpg') }}"
                                 alt="Muhammad Alfarizi Ishaq"
                                 class="w-full h-full object-cover">
                        </div>

                        <h3 class="text-lg font-bold text-gray-900">
                            Muhammad Alfarizi Ishaq
                        </h3>

                        <p class="text-red-600 text-sm font-semibold my-2">
                            Founder
                        </p>

                        <p class="text-gray-500 text-sm leading-relaxed">
                            Empty your cup, in order to fill it again.
                        </p>
                    </div>



                </div>
            </section>

            <!-- CALL TO ACTION -->
            <section class="bg-gray-900 rounded-2xl p-10 sm:p-14 text-center">
                <h2 class="text-2xl sm:text-3xl font-bold text-white mb-4">
                    Mari Temukan Inspirasi Baru
                </h2>

                <p class="text-gray-300 mb-8 max-w-2xl mx-auto">
                    Temukan berbagai artikel menarik dan perluas wawasan
                    Anda bersama kami.
                </p>

                <a href="{{ url('/') }}#artikel"
                   class="inline-block bg-red-600 hover:bg-red-700
                          text-white px-7 py-3 rounded-lg font-bold
                          transition">
                    Jelajahi Artikel
                </a>
            </section>

        </div>
    </div>
</x-layout>