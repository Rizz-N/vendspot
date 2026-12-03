<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $blogs = [
    [
        'title' => 'Penerapan Database Indexing untuk Mempercepat Kueri Aplikasi',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'technology',
        'desc' => 'Mengenal database indexing dan manfaatnya dalam meningkatkan performa aplikasi.',
        'content' => 'Database indexing merupakan salah satu teknik optimasi yang paling fundamental dan efektif dalam dunia basis data. Pada dasarnya, index berfungsi seperti daftar isi pada sebuah buku. Ketika kita ingin mencari informasi tertentu, kita tidak perlu membaca seluruh halaman buku, melainkan cukup melihat daftar isi untuk mengetahui letak informasi yang dicari. Begitu pula dengan database: tanpa index, sistem harus melakukan full table scan, yaitu membaca seluruh baris data satu per satu hingga menemukan data yang sesuai. Proses ini sangat lambat terutama ketika tabel berisi jutaan atau bahkan miliaran baris data.

Ada beberapa jenis index yang umum digunakan. Index B-Tree adalah yang paling populer dan banyak digunakan pada database relasional seperti MySQL, PostgreSQL, dan SQL Server. Index ini cocok untuk query yang melibatkan pencarian rentang nilai (range queries) dan pencarian nilai yang tepat. Selain itu, terdapat juga Hash Index yang sangat cepat untuk pencarian nilai eksak, namun kurang optimal untuk range queries. Untuk data teks, Full-Text Index sering digunakan agar pencarian kata kunci dalam dokumen atau artikel menjadi lebih efisien. Sementara itu, pada database modern yang mendukung data spasial atau JSON, tersedia Spatial Index dan GIN/GiST Index.

Penerapan indexing yang tepat dapat memberikan peningkatan performa yang sangat signifikan. Kueri yang sebelumnya memakan waktu beberapa detik dapat diselesaikan dalam hitungan milidetik. Namun, indexing bukan tanpa konsekuensi. Setiap kali data ditambahkan, diubah, atau dihapus, index juga harus diperbarui. Jika terlalu banyak index dibuat pada sebuah tabel, operasi write (INSERT, UPDATE, DELETE) dapat menjadi lebih lambat. Oleh karena itu, pemilihan kolom yang akan diindeks harus dilakukan secara hati-hati berdasarkan pola query yang sering digunakan.

Beberapa praktik terbaik dalam penerapan indexing antara lain: mengindeks kolom yang sering muncul di klausa WHERE, JOIN, dan ORDER BY; menghindari pengindeksan kolom yang memiliki kardinalitas rendah (sedikit nilai unik); menggunakan composite index untuk query yang memfilter beberapa kolom sekaligus; serta secara berkala memantau dan menghapus index yang jarang atau tidak pernah digunakan. Dengan pemahaman yang baik mengenai indexing, pengembang dapat membangun aplikasi yang tetap responsif meskipun volume data terus bertambah.',
    ],
    [
        'title' => 'Mengenal Teknologi Artificial Intelligence',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'technology',
        'desc' => 'Memahami perkembangan kecerdasan buatan dalam kehidupan modern.',
        'content' => 'Artificial Intelligence (AI) atau kecerdasan buatan merupakan salah satu bidang teknologi yang paling berkembang pesat dalam beberapa dekade terakhir. Secara sederhana, AI adalah kemampuan sistem komputer untuk meniru proses berpikir manusia, seperti belajar dari pengalaman, mengenali pola, memahami bahasa, dan mengambil keputusan. Konsep AI sudah muncul sejak tahun 1950-an, namun baru dalam sepuluh tahun terakhir teknologi ini benar-benar merambah ke berbagai aspek kehidupan sehari-hari.

Perkembangan AI sangat didorong oleh tiga faktor utama: meningkatnya kekuatan komputasi, ketersediaan data dalam jumlah besar (big data), serta kemajuan algoritma machine learning dan deep learning. Machine learning memungkinkan komputer belajar dari data tanpa harus diprogram secara eksplisit untuk setiap kondisi. Sementara deep learning, yang menggunakan jaringan saraf tiruan berlapis-lapis, mampu menangani tugas-tugas yang jauh lebih kompleks seperti pengenalan wajah, penerjemahan bahasa, dan bahkan menghasilkan teks atau gambar.

Saat ini, AI sudah diterapkan di berbagai sektor. Di bidang kesehatan, AI membantu dokter dalam mendiagnosis penyakit melalui analisis citra medis. Di industri otomotif, teknologi self-driving car mengandalkan AI untuk mengenali lingkungan sekitar dan mengambil keputusan berkendara. Di dunia bisnis, chatbot dan sistem rekomendasi berbasis AI digunakan untuk meningkatkan pengalaman pelanggan. Bahkan di bidang kreatif, AI kini mampu menghasilkan karya seni, musik, dan tulisan.

Meski menjanjikan banyak manfaat, AI juga menimbulkan berbagai tantangan etika dan sosial. Isu privasi data, bias algoritma, dampak terhadap lapangan kerja, serta potensi penyalahgunaan menjadi topik diskusi yang serius. Oleh karena itu, pengembangan AI yang bertanggung jawab menjadi semakin penting. Dengan pemahaman yang baik mengenai potensi dan risikonya, masyarakat dapat memanfaatkan AI secara optimal sambil meminimalkan dampak negatifnya.',
    ],
    [
        'title' => 'Perkembangan Cloud Computing',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'technology',
        'desc' => 'Mengenal layanan cloud computing dan manfaatnya.',
        'content' => 'Cloud computing telah mengubah cara individu maupun organisasi mengelola sumber daya teknologi informasi. Secara sederhana, cloud computing adalah model penyediaan layanan komputasi—seperti server, penyimpanan, database, jaringan, perangkat lunak, dan analitik—melalui internet. Pengguna tidak perlu lagi membeli dan memelihara infrastruktur fisik sendiri, melainkan dapat menyewa sumber daya sesuai kebutuhan dan hanya membayar apa yang digunakan.

Ada tiga model layanan utama dalam cloud computing. Infrastructure as a Service (IaaS) menyediakan sumber daya infrastruktur dasar seperti virtual machine dan storage. Platform as a Service (PaaS) menawarkan lingkungan pengembangan dan deployment aplikasi tanpa harus mengelola infrastruktur di bawahnya. Sedangkan Software as a Service (SaaS) memberikan akses langsung ke aplikasi siap pakai melalui browser atau aplikasi klien, contohnya email, tools kolaborasi, dan software akuntansi.

Keunggulan cloud computing sangat banyak. Fleksibilitas dan skalabilitas memungkinkan perusahaan menyesuaikan kapasitas sumber daya secara cepat sesuai kebutuhan bisnis. Biaya operasional dapat ditekan karena tidak perlu investasi besar di awal untuk perangkat keras. Selain itu, cloud juga menawarkan ketersediaan tinggi, keamanan berlapis, serta kemudahan akses dari mana saja selama terhubung ke internet. Bagi startup dan perusahaan kecil, cloud computing membuka peluang untuk bersaing dengan perusahaan besar tanpa harus membangun infrastruktur sendiri.

Namun, adopsi cloud juga membawa tantangan. Masalah keamanan data, ketergantungan pada penyedia layanan, serta biaya yang dapat membengkak jika tidak dikelola dengan baik menjadi perhatian utama. Oleh karena itu, pemilihan penyedia cloud yang terpercaya, penerapan arsitektur multi-cloud atau hybrid cloud, serta praktik FinOps (Financial Operations) untuk mengelola biaya menjadi langkah penting. Dengan strategi yang tepat, cloud computing dapat menjadi fondasi kuat bagi transformasi digital organisasi.',
    ],
    [
        'title' => 'Pentingnya Keamanan Data Digital',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'technology',
        'desc' => 'Cara menjaga keamanan data dari ancaman digital.',
        'content' => 'Di era digital saat ini, data telah menjadi aset yang sangat berharga. Mulai dari data pribadi, informasi keuangan, hingga rahasia bisnis, semuanya tersimpan dalam bentuk digital. Sayangnya, semakin banyak data yang tersimpan secara digital, semakin besar pula ancaman terhadap keamanannya. Serangan siber seperti ransomware, phishing, malware, dan data breach terus meningkat dari tahun ke tahun, baik dalam skala maupun tingkat kecanggihannya.

Keamanan data digital mencakup berbagai aspek, mulai dari perlindungan terhadap akses tidak sah, menjaga integritas data agar tidak diubah tanpa izin, hingga memastikan ketersediaan data ketika dibutuhkan. Salah satu langkah paling dasar namun sering diabaikan adalah penggunaan password yang kuat dan unik untuk setiap akun. Password yang lemah atau digunakan berulang kali menjadi pintu masuk utama bagi penyerang. Oleh karena itu, penerapan password manager dan autentikasi dua faktor (2FA) sangat dianjurkan.

Selain itu, enkripsi data baik saat disimpan (data at rest) maupun saat dikirim (data in transit) menjadi lapisan pertahanan yang penting. Update perangkat lunak secara berkala juga tidak boleh dilupakan, karena banyak serangan memanfaatkan kerentanan yang sudah diketahui namun belum ditambal. Bagi organisasi, penerapan kebijakan keamanan yang jelas, pelatihan kesadaran keamanan bagi karyawan, serta sistem deteksi dan respons insiden menjadi bagian integral dari strategi keamanan siber.

Ancaman tidak hanya datang dari luar. Insider threat, yaitu ancaman yang berasal dari orang dalam organisasi, juga perlu diwaspadai. Prinsip least privilege—memberikan akses seminimal mungkin sesuai kebutuhan pekerjaan—dapat membantu mengurangi risiko ini. Pada akhirnya, keamanan data digital bukanlah tanggung jawab satu pihak saja, melainkan kolaborasi antara individu, organisasi, dan penyedia layanan teknologi. Dengan kesadaran dan tindakan yang tepat, risiko kebocoran dan penyalahgunaan data dapat diminimalkan.',
    ],
    [
        'title' => 'Mengenal Framework Laravel',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'technology',
        'desc' => 'Belajar dasar framework Laravel untuk pengembangan web.',
        'content' => 'Laravel adalah salah satu framework PHP yang paling populer di dunia untuk pengembangan aplikasi web. Diluncurkan pertama kali pada tahun 2011 oleh Taylor Otwell, Laravel dirancang dengan tujuan membuat proses pengembangan aplikasi menjadi lebih elegan, ekspresif, dan menyenangkan. Framework ini mengadopsi arsitektur Model-View-Controller (MVC) yang memisahkan logika bisnis, tampilan, dan pengontrolan alur aplikasi, sehingga kode lebih terstruktur dan mudah dipelihara.

Salah satu keunggulan utama Laravel adalah ekosistemnya yang kaya. Fitur-fitur seperti Eloquent ORM memudahkan interaksi dengan database menggunakan sintaks yang mirip bahasa manusia. Blade, template engine bawaan Laravel, memungkinkan pengembang menulis tampilan dengan sintaks yang bersih dan powerful. Selain itu, sistem routing yang sederhana, middleware untuk memfilter request, serta sistem autentikasi dan otorisasi yang sudah terintegrasi membuat banyak pekerjaan umum dapat diselesaikan dengan cepat.

Laravel juga dilengkapi dengan berbagai tools yang mempercepat pengembangan. Artisan CLI memungkinkan pengembang menjalankan perintah untuk membuat model, controller, migrasi database, dan banyak lagi hanya dengan beberapa baris perintah. Fitur queue untuk menangani pekerjaan latar belakang, event dan listener untuk arsitektur berbasis event, serta dukungan testing yang baik semakin melengkapi framework ini. Bagi pengembang yang ingin membangun API, Laravel menyediakan dukungan yang kuat melalui resource controllers dan API resources.

Komunitas Laravel sangat aktif dan suportif. Dokumentasi resmi yang lengkap, banyaknya tutorial, paket pihak ketiga di ekosistem Packagist, serta konferensi seperti Laracon menjadikan pembelajaran dan pengembangan dengan Laravel relatif mudah. Bagi pemula yang baru belajar PHP, Laravel dapat menjadi pilihan yang baik karena mendorong praktik terbaik sejak awal. Sementara bagi pengembang berpengalaman, Laravel menawarkan fleksibilitas untuk membangun aplikasi dari skala kecil hingga enterprise dengan performa dan keamanan yang baik.',
    ],
    [
        'title' => 'Manfaat Olahraga bagi Kesehatan',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'sport',
        'desc' => 'Olahraga membantu menjaga kesehatan tubuh dan pikiran.',
        'content' => 'Olahraga merupakan salah satu kebiasaan paling bermanfaat yang dapat dilakukan seseorang untuk menjaga kesehatan jangka panjang. Manfaatnya tidak hanya terbatas pada fisik, tetapi juga mencakup aspek mental dan emosional. Secara fisik, olahraga rutin membantu memperkuat otot dan tulang, meningkatkan kapasitas jantung dan paru-paru, serta membantu menjaga berat badan yang sehat. Aktivitas aerobik seperti berlari, bersepeda, atau berenang sangat efektif dalam meningkatkan kesehatan kardiovaskular, sementara latihan kekuatan membantu mencegah penurunan massa otot seiring bertambahnya usia.

Selain manfaat fisik, olahraga juga memiliki dampak positif yang signifikan terhadap kesehatan mental. Saat berolahraga, tubuh melepaskan endorfin, hormon yang dikenal sebagai “hormon kebahagiaan”. Hal ini membantu mengurangi gejala stres, kecemasan, dan depresi. Banyak penelitian menunjukkan bahwa orang yang aktif secara fisik cenderung memiliki kualitas tidur yang lebih baik, konsentrasi yang lebih tajam, dan rasa percaya diri yang lebih tinggi. Olahraga juga dapat menjadi sarana sosial yang baik, terutama jika dilakukan dalam kelompok atau komunitas.

Tidak perlu menjadi atlet profesional untuk merasakan manfaat olahraga. Organisasi kesehatan dunia merekomendasikan setidaknya 150 menit aktivitas aerobik intensitas sedang atau 75 menit aktivitas intensitas tinggi per minggu, ditambah latihan kekuatan dua kali seminggu. Jenis olahraga yang dipilih sebaiknya disesuaikan dengan minat dan kondisi fisik agar dapat dilakukan secara konsisten. Mulai dari berjalan kaki, yoga, berenang, hingga olahraga tim semuanya memberikan manfaat asalkan dilakukan secara teratur.

Penting juga untuk memperhatikan pemulihan dan menghindari cedera. Pemanasan sebelum berolahraga, pendinginan sesudahnya, serta istirahat yang cukup adalah bagian penting dari rutinitas yang sehat. Dengan menjadikan olahraga sebagai bagian dari gaya hidup, seseorang tidak hanya meningkatkan kualitas hidup di masa kini, tetapi juga menurunkan risiko berbagai penyakit kronis di masa depan seperti diabetes, hipertensi, dan penyakit jantung.',
    ],
    [
        'title' => 'Teknik Dasar Bermain Sepak Bola',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'sport',
        'desc' => 'Mengenal teknik dasar yang harus dikuasai pemain sepak bola.',
        'content' => 'Sepak bola adalah olahraga yang sangat bergantung pada penguasaan teknik dasar. Tanpa fondasi teknik yang baik, seorang pemain akan kesulitan berkembang ke level yang lebih tinggi. Teknik dasar sepak bola meliputi beberapa elemen utama: passing, dribbling, shooting, controlling (mengontrol bola), heading, dan tackling. Setiap teknik ini memiliki peran penting dalam permainan dan harus dilatih secara berulang hingga menjadi otomatis.

Passing adalah teknik mengoper bola kepada rekan setim. Ada berbagai jenis passing, mulai dari short pass yang pendek dan akurat, long pass untuk mengirim bola jarak jauh, hingga through pass yang menembus lini pertahanan lawan. Kunci passing yang baik adalah ketepatan arah, kekuatan yang sesuai, serta timing. Dribbling, di sisi lain, adalah kemampuan membawa bola sambil bergerak. Dribbling yang baik memungkinkan pemain melewati lawan, menciptakan ruang, dan menjaga penguasaan bola. Teknik dribbling melibatkan penggunaan kedua kaki, perubahan arah yang tiba-tiba, serta pengendalian bola yang dekat dengan kaki.

Shooting atau menembak ke gawang adalah teknik yang paling menentukan dalam menghasilkan gol. Shooting yang efektif membutuhkan teknik menendang yang benar, penempatan bola yang akurat, dan ketenangan di depan gawang. Controlling atau first touch juga sangat penting. Pemain yang memiliki first touch bagus dapat langsung mengontrol bola dengan baik sehingga siap untuk langkah berikutnya, baik itu mengoper, menggiring, atau menembak. Heading digunakan untuk menguasai bola di udara, baik untuk mencetak gol maupun mengamankan daerah pertahanan.

Selain teknik individu, pemahaman posisi dan kerjasama tim juga menjadi bagian dari penguasaan dasar sepak bola. Latihan rutin, baik secara individu maupun dalam tim, sangat diperlukan untuk mengasah semua teknik tersebut. Dengan menguasai teknik dasar secara solid, seorang pemain akan memiliki fondasi yang kuat untuk mengembangkan kemampuan taktis dan fisiknya lebih lanjut.',
    ],
    [
        'title' => 'Mengenal Olahraga Bulu Tangkis',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'sport',
        'desc' => 'Olahraga bulu tangkis populer di Indonesia.',
        'content' => 'Bulu tangkis atau badminton merupakan salah satu olahraga paling populer di Indonesia. Sejarah panjang prestasi Indonesia di kancah internasional, terutama melalui kejayaan di Piala Thomas, Piala Uber, dan Olimpiade, membuat bulu tangkis memiliki tempat istimewa di hati masyarakat. Olahraga ini dimainkan dengan menggunakan raket dan shuttlecock (kok), baik dalam format tunggal maupun ganda, di atas lapangan yang dibatasi net.

Karakteristik bulu tangkis menuntut kombinasi kecepatan, kelincahan, ketepatan, dan daya tahan. Permainan berlangsung dengan tempo yang cepat, di mana pemain harus mampu bergerak ke segala arah dalam waktu singkat, menghasilkan pukulan yang akurat, serta menjaga stamina hingga akhir pertandingan. Teknik dasar yang harus dikuasai meliputi servis, forehand, backhand, smash, drop shot, clear, dan net shot. Setiap teknik memiliki fungsi strategis yang berbeda dalam membangun serangan maupun bertahan.

Salah satu daya tarik bulu tangkis adalah aksesibilitasnya. Olahraga ini dapat dimainkan di dalam maupun luar ruangan, tidak membutuhkan lapangan yang terlalu luas, dan relatif mudah dipelajari oleh pemula. Di Indonesia, banyak masyarakat yang bermain bulu tangkis secara rekreasional di lapangan-lapangan sederhana, selain juga mengikuti kompetisi resmi di berbagai tingkatan. Bagi anak-anak, bulu tangkis menjadi sarana yang baik untuk mengembangkan koordinasi tubuh, kelincahan, dan sportivitas.

Di level profesional, bulu tangkis Indonesia terus menghasilkan atlet-atlet berbakat yang bersaing di turnamen internasional seperti All England, BWF World Championships, dan Olimpiade. Prestasi tersebut tidak lepas dari sistem pembinaan yang relatif baik serta antusiasme masyarakat terhadap olahraga ini. Bagi siapa pun yang ingin mencoba, memulai dengan teknik dasar, berlatih secara konsisten, dan bermain secara sportif adalah langkah awal yang tepat untuk menikmati bulu tangkis.',
    ],
    [
        'title' => 'Perkembangan Industri Film Indonesia',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'entertainment',
        'desc' => 'Melihat perkembangan dunia perfilman Indonesia.',
        'content' => 'Industri film Indonesia telah mengalami perjalanan panjang dengan pasang surut yang cukup dinamis. Dari era film hitam putih hingga masuknya teknologi digital, perfilman tanah air terus beradaptasi dengan perubahan zaman. Dalam dua dekade terakhir, industri film Indonesia menunjukkan tanda-tanda kebangkitan yang signifikan, ditandai dengan meningkatnya jumlah produksi film, kualitas teknis yang lebih baik, serta penerimaan yang semakin luas dari penonton dalam negeri maupun internasional.

Salah satu faktor pendorong perkembangan ini adalah munculnya generasi baru sineas yang berani mengeksplorasi tema-tema beragam. Tidak hanya terpaku pada genre horor yang sempat mendominasi, film Indonesia kini merambah drama, komedi, biografi, hingga film berbasis isu sosial. Keberhasilan beberapa film dalam meraih penghargaan di festival internasional turut mengangkat nama Indonesia di kancah dunia. Selain itu, hadirnya platform streaming digital membuka peluang distribusi yang lebih luas dan memberikan ruang bagi film-film independen untuk menjangkau penonton.

Dukungan infrastruktur dan kebijakan juga mulai membaik. Bioskop modern semakin merata di berbagai kota, sementara pemerintah melalui berbagai lembaga mulai memberikan perhatian lebih terhadap pengembangan industri kreatif, termasuk film. Kolaborasi antara produksi lokal dengan platform global juga semakin sering terjadi, membuka peluang pendanaan dan distribusi yang lebih besar. Meski demikian, tantangan masih ada, seperti keterbatasan pendanaan untuk produksi berkualitas tinggi, persaingan dengan film asing, serta kebutuhan peningkatan kapasitas sumber daya manusia di berbagai lini produksi.

Ke depan, industri film Indonesia memiliki potensi besar untuk terus tumbuh. Dengan kekuatan cerita lokal yang otentik, dukungan teknologi, serta semakin tingginya minat penonton terhadap konten lokal, film Indonesia berpeluang tidak hanya menguasai pasar domestik tetapi juga menembus pasar regional dan global. Keberlanjutan perkembangan ini akan sangat bergantung pada kolaborasi antara pelaku industri, pemerintah, dan masyarakat sebagai penonton.',
    ],
    [
        'title' => 'Musik sebagai Bagian dari Kehidupan',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'entertainment',
        'desc' => 'Musik memiliki peran penting dalam kehidupan manusia.',
        'content' => 'Musik telah menjadi bagian tak terpisahkan dari kehidupan manusia sejak zaman dahulu. Hampir di setiap budaya di dunia, musik hadir dalam berbagai bentuk dan fungsi: sebagai sarana ritual, hiburan, ekspresi emosional, maupun media komunikasi. Dalam kehidupan modern, musik semakin mudah diakses melalui berbagai platform digital, membuatnya semakin terintegrasi dalam aktivitas sehari-hari, mulai dari saat bekerja, berolahraga, hingga bersantai.

Secara ilmiah, musik terbukti memiliki pengaruh terhadap kondisi psikologis dan fisiologis manusia. Mendengarkan musik dapat memengaruhi detak jantung, tekanan darah, serta aktivitas gelombang otak. Musik bertempo cepat cenderung meningkatkan energi dan fokus, sementara musik bertempo lambat membantu relaksasi dan mengurangi stres. Banyak orang menggunakan musik sebagai sarana untuk mengelola emosi, baik untuk menenangkan diri saat sedih maupun untuk memperkuat suasana hati yang sudah baik.

Selain sebagai pendengar, banyak orang juga mengekspresikan diri melalui bermusik. Belajar alat musik, bernyanyi, atau bahkan sekadar membuat playlist adalah bentuk partisipasi aktif dalam dunia musik. Proses kreatif dalam bermusik dapat meningkatkan kemampuan kognitif, melatih kedisiplinan, serta memberikan rasa pencapaian. Bagi sebagian orang, musik menjadi jalur karier, sementara bagi yang lain ia tetap menjadi hobi yang memperkaya kualitas hidup.

Musik juga memiliki peran sosial yang kuat. Konser, festival, dan komunitas penggemar menjadi ruang di mana orang-orang dengan minat yang sama dapat bertemu dan berinteraksi. Dalam skala yang lebih luas, musik sering menjadi identitas budaya dan bahkan alat diplomasi budaya antarnegara. Dengan segala manfaatnya, menjaga akses terhadap musik yang berkualitas serta menghargai keragaman genre dan budaya musik menjadi hal yang penting untuk dilestarikan.',
    ],
    [
        'title' => 'Rekomendasi Film untuk Akhir Pekan',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'entertainment',
        'desc' => 'Mengisi waktu luang dengan menonton film.',
        'content' => 'Akhir pekan sering kali menjadi momen yang tepat untuk beristirahat dan mengisi waktu dengan aktivitas yang menyenangkan. Salah satu pilihan hiburan yang paling mudah dan fleksibel adalah menonton film. Baik bersama keluarga, teman, maupun sendirian, menonton film dapat menjadi cara yang efektif untuk melepas penat setelah seminggu bekerja atau berkegiatan. Namun, dengan begitu banyaknya pilihan judul di platform streaming maupun bioskop, terkadang sulit menentukan film mana yang paling cocok untuk ditonton.

Untuk suasana santai bersama keluarga, film bergenre animasi atau komedi ringan biasanya menjadi pilihan aman. Film-film dengan pesan positif, humor yang ramah, dan visual yang menarik cocok dinikmati lintas usia. Bagi yang ingin sesuatu yang lebih mendalam, film drama atau biografi dapat memberikan pengalaman menonton yang lebih emosional dan inspiratif. Sementara itu, penggemar ketegangan dapat memilih film thriller atau misteri yang mampu menjaga rasa penasaran hingga akhir cerita.

Genre fiksi ilmiah dan fantasi juga sering menjadi favorit di akhir pekan karena mampu membawa penonton ke dunia yang berbeda dari realitas sehari-hari. Efek visual yang memukau dan alur cerita yang imajinatif membuat pengalaman menonton terasa lebih immersive. Di sisi lain, film dokumenter dapat menjadi pilihan bagi yang ingin sekaligus belajar sesuatu yang baru, baik tentang sejarah, alam, maupun isu-isu kontemporer.

Agar pengalaman menonton lebih maksimal, beberapa tips sederhana dapat diterapkan: pilih film sesuai suasana hati dan waktu yang tersedia, siapkan camilan favorit, dan minimalkan gangguan dari notifikasi perangkat. Jika menonton bersama orang lain, diskusikan preferensi genre terlebih dahulu agar semua merasa nyaman. Dengan sedikit perencanaan, akhir pekan menonton film dapat menjadi momen yang menyenangkan dan berkualitas.',
    ],
    [
        'title' => 'Perkembangan Industri Game',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'entertainment',
        'desc' => 'Industri game terus berkembang mengikuti teknologi.',
        'content' => 'Industri game telah tumbuh menjadi salah satu sektor hiburan terbesar di dunia, bahkan melampaui industri film dan musik dalam beberapa aspek. Dari era permainan arkade dan konsol klasik hingga munculnya game mobile dan cloud gaming, perjalanan industri ini penuh dengan inovasi teknologi. Saat ini, game tidak hanya sekadar hiburan, tetapi juga menjadi medium sosial, sarana edukasi, dan bahkan lahan ekonomi baru melalui e-sports dan konten kreator.

Perkembangan teknologi grafis menjadi salah satu pendorong utama kemajuan industri game. Dari grafis 2D sederhana hingga rendering real-time yang hampir fotorealistik, pengalaman visual yang ditawarkan game semakin imersif. Selain itu, teknologi artificial intelligence digunakan untuk menciptakan non-player character (NPC) yang lebih cerdas dan dunia game yang lebih dinamis. Virtual Reality (VR) dan Augmented Reality (AR) membuka dimensi baru dalam cara pemain berinteraksi dengan dunia virtual.

Model bisnis industri game juga mengalami transformasi besar. Jika dulu game dijual sebagai produk fisik sekali beli, kini banyak game mengadopsi model free-to-play dengan monetisasi melalui item dalam game, battle pass, atau konten tambahan. Platform distribusi digital seperti Steam, PlayStation Store, dan berbagai app store memudahkan pengembang independen untuk menjangkau pasar global. Di sisi lain, e-sports telah menciptakan ekosistem kompetitif profesional dengan hadiah turnamen yang sangat besar dan basis penggemar yang setia.

Di Indonesia, industri game juga menunjukkan pertumbuhan yang menjanjikan. Semakin banyak studio lokal yang menghasilkan game berkualitas, baik untuk pasar domestik maupun internasional. Pemerintah dan berbagai komunitas mulai memberikan dukungan melalui program inkubasi, pelatihan, dan akses pendanaan. Meski tantangan seperti keterbatasan sumber daya dan persaingan global masih ada, potensi pasar yang besar dan semakin tingginya minat generasi muda terhadap game memberikan optimisme bagi perkembangan industri ini ke depan.',
    ],
    [
        'title' => 'Mengapa Humor Penting dalam Kehidupan',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'comedy',
        'desc' => 'Humor dapat menciptakan suasana yang lebih menyenangkan.',
        'content' => 'Humor adalah salah satu aspek paling manusiawi dalam komunikasi dan interaksi sosial. Kemampuan untuk tertawa dan membuat orang lain tertawa bukan sekadar hiburan, melainkan memiliki fungsi psikologis, sosial, dan bahkan fisiologis yang penting. Dalam kehidupan sehari-hari, humor membantu meringankan ketegangan, mempererat hubungan antarindividu, serta memberikan perspektif yang lebih ringan terhadap masalah yang dihadapi.

Dari sisi kesehatan mental, tertawa terbukti dapat mengurangi kadar hormon stres seperti kortisol dan meningkatkan produksi endorfin. Hal ini membuat seseorang merasa lebih rileks dan berenergi positif. Humor juga dapat menjadi mekanisme coping yang sehat ketika menghadapi situasi sulit. Orang yang mampu melihat sisi lucu dari suatu masalah cenderung lebih tangguh secara emosional dan tidak mudah tenggelam dalam perasaan negatif.

Dalam konteks sosial, humor berperan sebagai perekat hubungan. Candaan yang tepat dapat mencairkan suasana di lingkungan kerja, mempererat keakraban dalam keluarga, serta membantu membangun rapport dengan orang baru. Namun, penting untuk diingat bahwa humor memiliki batas. Humor yang menyinggung, merendahkan, atau bersifat diskriminatif justru dapat merusak hubungan dan menciptakan ketidaknyamanan. Humor yang baik adalah yang inklusif dan tidak menyakiti pihak lain.

Mengembangkan rasa humor tidak berarti harus menjadi komedian profesional. Cukup dengan bersikap terbuka terhadap candaan, tidak terlalu serius dalam segala hal, dan belajar menertawakan diri sendiri. Dalam dunia yang penuh tekanan dan ketidakpastian, kemampuan untuk tetap menemukan alasan untuk tertawa menjadi salah satu bekal berharga untuk menjaga kesejahteraan mental dan kualitas hubungan sosial.',
    ],
    [
        'title' => 'Stand Up Comedy sebagai Hiburan',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'comedy',
        'desc' => 'Mengenal seni komedi tunggal atau stand up comedy.',
        'content' => 'Stand up comedy adalah bentuk hiburan di mana seorang komika tampil di panggung sendirian, menyampaikan materi humor di hadapan penonton secara langsung. Berbeda dengan komedi situasional di televisi atau film, stand up comedy mengandalkan kemampuan komika dalam menulis materi, mengatur timing, serta berinteraksi dengan audiens. Keberhasilan sebuah penampilan sangat ditentukan oleh seberapa baik komika membangun koneksi dengan penonton dan mengelola respons mereka.

Di Indonesia, stand up comedy mengalami popularitas yang pesat sejak sekitar satu dekade terakhir. Munculnya program televisi, kompetisi, dan komunitas stand up di berbagai kota membuat genre ini semakin dikenal masyarakat luas. Banyak komika lokal yang berhasil membangun karier profesional melalui panggung-panggung reguler, konten digital, hingga penampilan di festival internasional. Materi yang diangkat pun beragam, mulai dari pengalaman pribadi, observasi sosial, hingga kritikan ringan terhadap fenomena sehari-hari.

Menjadi komika stand up tidaklah mudah. Prosesnya melibatkan penulisan materi yang terus diasah, latihan berulang, serta keberanian untuk tampil dan menerima respons penonton yang tidak selalu positif. Kegagalan di panggung adalah bagian dari proses pembelajaran. Komika yang sukses biasanya memiliki kepekaan terhadap isu yang relevan, kemampuan storytelling yang baik, serta keunikan sudut pandang yang membedakan mereka dari yang lain.

Bagi penonton, stand up comedy menawarkan hiburan yang segar dan sering kali lebih personal dibandingkan bentuk komedi lainnya. Pengalaman menonton langsung di venue memberikan energi yang berbeda karena interaksi antara komika dan audiens terjadi secara real-time. Dengan semakin banyaknya platform dan kesempatan untuk tampil, stand up comedy diperkirakan akan terus berkembang sebagai salah satu bentuk hiburan yang diminati di Indonesia.',
    ],
    [
        'title' => 'Mengenal Komedi dalam Dunia Digital',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'comedy',
        'desc' => 'Konten komedi menjadi salah satu hiburan populer di internet.',
        'content' => 'Perkembangan teknologi digital dan media sosial telah mengubah cara orang mengonsumsi dan menciptakan konten komedi. Jika dulu humor lebih banyak dinikmati melalui televisi, radio, atau panggung langsung, kini platform digital seperti YouTube, TikTok, Instagram, dan Twitter/X menjadi saluran utama penyebaran konten komedi. Format yang lebih pendek, akses yang mudah, serta kemampuan konten untuk menyebar secara viral membuat komedi digital memiliki jangkauan yang sangat luas.

Salah satu karakteristik menonjol dari komedi digital adalah keberagaman format dan gaya. Mulai dari sketsa pendek, parody, meme, roasting, hingga komedi situasional berbasis cerita, semuanya menemukan tempatnya di internet. Kreator konten tidak lagi harus terikat pada struktur formal seperti di televisi. Mereka dapat bereksperimen dengan gaya yang lebih personal, spontan, dan sesuai dengan karakteristik platform masing-masing. Algoritma media sosial juga berperan besar dalam menentukan konten mana yang akan menjangkau lebih banyak penonton.

Kemudahan menciptakan dan menyebarkan konten membawa tantangan tersendiri. Batas antara humor yang sehat dan konten yang menyinggung atau berbahaya terkadang menjadi kabur. Isu seperti cyberbullying yang dikemas sebagai “candaan”, penyebaran informasi palsu melalui format humor, serta tekanan untuk terus menghasilkan konten viral menjadi perhatian serius. Bagi kreator, menjaga integritas dan tanggung jawab dalam membuat konten komedi menjadi semakin penting.

Meski demikian, komedi digital juga membuka peluang besar bagi banyak orang untuk mengekspresikan kreativitas dan bahkan membangun karier. Banyak komika dan kreator yang memulai dari konten sederhana di media sosial kemudian berkembang menjadi profesional dengan basis penggemar yang solid. Bagi penonton, ketersediaan konten komedi yang melimpah memberikan pilihan hiburan yang hampir tak terbatas. Dengan konsumsi yang bijak dan penciptaan konten yang bertanggung jawab, komedi digital dapat terus menjadi sumber tawa yang positif di era internet.',
    ],
];

        foreach ($blogs as &$blog) {
        $blog['created_at'] = $now;
        $blog['updated_at'] = $now;
    }

        DB::table('tbl_blog')->insert($blogs);
    }
}
