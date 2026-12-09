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
        'title' => 'Mengenal Artificial Intelligence dan Penerapannya',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'technology',
        'desc' => 'Mengenal teknologi kecerdasan buatan serta penerapannya dalam kehidupan sehari-hari.',
        'content' => '<h1><strong>Pendahuluan</strong></h1><div>Artificial Intelligence atau AI merupakan teknologi yang memungkinkan komputer dan mesin melakukan tugas yang biasanya membutuhkan kecerdasan manusia. Teknologi ini semakin berkembang dan mulai digunakan dalam berbagai bidang kehidupan.</div><div>AI dapat membantu manusia dalam mengolah informasi, mengenali pola, memahami bahasa, hingga memberikan rekomendasi berdasarkan data yang tersedia.</div><h1><strong>Penerapan Artificial Intelligence</strong></h1><div>Berikut beberapa contoh penerapan AI dalam kehidupan sehari-hari:</div><ol><li><strong>Pendidikan:</strong> Membantu proses pembelajaran melalui sistem pembelajaran adaptif.</li><li><strong>Kesehatan:</strong> Membantu menganalisis data dan gambar medis.</li><li><strong>Transportasi:</strong> Membantu navigasi dan pengaturan lalu lintas.</li><li><strong>Bisnis:</strong> Memberikan rekomendasi produk berdasarkan perilaku pelanggan.</li></ol><h1><strong>Kesimpulan</strong></h1><div>Artificial Intelligence memberikan banyak manfaat apabila digunakan secara tepat. Meskipun demikian, manusia tetap perlu mengawasi penggunaannya agar teknologi ini tidak menimbulkan dampak negatif.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'title' => 'Perkembangan Cloud Computing di Era Digital',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'technology',
        'desc' => 'Memahami teknologi cloud computing dan manfaatnya bagi individu maupun perusahaan.',
        'content' => '<h1><strong>Apa Itu Cloud Computing?</strong></h1><div>Cloud computing merupakan teknologi yang memungkinkan pengguna menyimpan data dan menjalankan aplikasi melalui internet. Dengan teknologi ini, pengguna tidak harus selalu mengandalkan perangkat keras milik sendiri.</div><div>Layanan cloud banyak digunakan oleh perusahaan untuk mengelola data, menjalankan aplikasi, dan menyediakan layanan digital.</div><h1><strong>Jenis Layanan Cloud Computing</strong></h1><ol><li><strong>IaaS:</strong> Menyediakan infrastruktur komputasi seperti server dan penyimpanan.</li><li><strong>PaaS:</strong> Menyediakan platform untuk mengembangkan aplikasi.</li><li><strong>SaaS:</strong> Menyediakan aplikasi yang dapat digunakan melalui internet.</li></ol><h1><strong>Keuntungan Cloud Computing</strong></h1><div>Beberapa keuntungan menggunakan teknologi cloud antara lain:</div><ul><li>Menghemat biaya pembelian perangkat keras.</li><li>Memudahkan akses data dari berbagai perangkat.</li><li>Mendukung kolaborasi secara online.</li><li>Mempermudah penyesuaian kapasitas penyimpanan.</li></ul><h1><strong>Kesimpulan</strong></h1><div>Cloud computing menjadi salah satu teknologi penting dalam transformasi digital karena memberikan kemudahan dalam mengelola sumber daya komputasi.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'title' => 'Pentingnya Keamanan Data di Internet',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'technology',
        'desc' => 'Mengenal ancaman keamanan digital dan cara melindungi data pribadi.',
        'content' => '<h1><strong>Pendahuluan</strong></h1><div>Internet telah menjadi bagian penting dalam kehidupan manusia. Berbagai aktivitas seperti berkomunikasi, berbelanja, dan bekerja kini dapat dilakukan secara online.</div><div>Namun, penggunaan internet juga memiliki risiko seperti pencurian data, penipuan digital, dan akses tidak sah terhadap akun pribadi.</div><h1><strong>Ancaman Keamanan Digital</strong></h1><ol><li><strong>Phishing:</strong> Upaya penipuan untuk mendapatkan informasi pribadi.</li><li><strong>Malware:</strong> Perangkat lunak berbahaya yang dapat merusak sistem.</li><li><strong>Pencurian akun:</strong> Pengambilalihan akun tanpa izin pemiliknya.</li></ol><h1><strong>Cara Melindungi Data</strong></h1><ul><li>Gunakan password yang kuat dan berbeda untuk setiap akun.</li><li>Aktifkan autentikasi dua faktor.</li><li>Hindari membuka tautan mencurigakan.</li><li>Jangan membagikan informasi pribadi sembarangan.</li><li>Perbarui sistem operasi dan aplikasi secara berkala.</li></ul><h1><strong>Kesimpulan</strong></h1><div>Keamanan data merupakan tanggung jawab setiap pengguna internet. Dengan menerapkan kebiasaan digital yang aman, risiko penyalahgunaan informasi dapat dikurangi.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'title' => 'Mengenal Framework Laravel untuk Pengembangan Web',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'technology',
        'desc' => 'Mengenal Laravel sebagai framework PHP untuk membangun aplikasi web modern.',
        'content' => '<h1><strong>Apa Itu Laravel?</strong></h1><div>Laravel merupakan framework PHP yang digunakan untuk membangun aplikasi web. Framework ini menyediakan berbagai fitur sehingga pengembang dapat membuat aplikasi dengan struktur kode yang lebih terorganisasi.</div><div>Laravel menggunakan konsep Model View Controller atau MVC untuk memisahkan pengelolaan data, tampilan, dan logika aplikasi.</div><h1><strong>Fitur Utama Laravel</strong></h1><ol><li><strong>Routing:</strong> Mengatur alamat URL dan menghubungkannya dengan controller.</li><li><strong>Eloquent ORM:</strong> Mempermudah interaksi dengan database.</li><li><strong>Blade:</strong> Template engine untuk membuat tampilan.</li><li><strong>Migration:</strong> Mengelola struktur tabel database.</li><li><strong>Seeder:</strong> Memasukkan data awal ke database.</li></ol><h1><strong>Keuntungan Menggunakan Laravel</strong></h1><div>Laravel memiliki dokumentasi yang lengkap, komunitas yang besar, serta berbagai fitur bawaan untuk mempercepat pengembangan aplikasi.</div><h1><strong>Kesimpulan</strong></h1><div>Laravel merupakan pilihan framework yang dapat membantu pengembang membangun aplikasi web secara lebih efisien dan terstruktur.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'title' => 'Manfaat Olahraga bagi Kesehatan Tubuh',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'sport',
        'desc' => 'Mengetahui manfaat aktivitas olahraga untuk menjaga kebugaran tubuh.',
        'content' => '<h1><strong>Pendahuluan</strong></h1><div>Olahraga merupakan aktivitas fisik yang memiliki banyak manfaat bagi kesehatan. Melakukan olahraga secara rutin dapat membantu menjaga kebugaran tubuh dan meningkatkan kualitas hidup.</div><div>Aktivitas olahraga tidak selalu harus dilakukan dengan intensitas tinggi. Berjalan kaki, bersepeda, dan berenang juga merupakan pilihan olahraga yang baik.</div><h1><strong>Manfaat Olahraga</strong></h1><ol><li>Membantu menjaga kesehatan jantung.</li><li>Meningkatkan kekuatan otot dan tulang.</li><li>Membantu menjaga berat badan.</li><li>Meningkatkan kualitas tidur.</li><li>Membantu mengurangi stres.</li></ol><h1><strong>Tips Memulai Olahraga</strong></h1><ul><li>Mulailah dengan aktivitas ringan.</li><li>Tentukan jadwal olahraga yang konsisten.</li><li>Lakukan pemanasan sebelum berolahraga.</li><li>Pastikan tubuh mendapatkan istirahat yang cukup.</li></ul><h1><strong>Kesimpulan</strong></h1><div>Olahraga merupakan kebiasaan positif yang sebaiknya diterapkan dalam kehidupan sehari-hari untuk menjaga kesehatan fisik dan mental.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'title' => 'Teknik Dasar dalam Permainan Sepak Bola',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'sport',
        'desc' => 'Mengenal teknik dasar sepak bola yang perlu dikuasai oleh setiap pemain.',
        'content' => '<h1><strong>Pendahuluan</strong></h1><div>Sepak bola merupakan salah satu olahraga paling populer di dunia. Permainan ini membutuhkan kerja sama tim, kemampuan fisik, dan keterampilan dalam mengolah bola.</div><div>Setiap pemain perlu menguasai teknik dasar agar dapat bermain dengan baik dan membantu tim mencapai kemenangan.</div><h1><strong>Teknik Dasar Sepak Bola</strong></h1><ol><li><strong>Passing:</strong> Teknik mengoper bola kepada rekan satu tim.</li><li><strong>Dribbling:</strong> Teknik menggiring bola untuk melewati lawan.</li><li><strong>Shooting:</strong> Teknik menendang bola ke arah gawang.</li><li><strong>Controlling:</strong> Teknik menerima dan menguasai bola.</li><li><strong>Heading:</strong> Teknik memainkan bola menggunakan kepala.</li></ol><h1><strong>Pentingnya Kerja Sama Tim</strong></h1><div>Selain kemampuan individu, sepak bola membutuhkan komunikasi dan koordinasi yang baik. Pemain harus memahami posisi serta peran masing-masing di lapangan.</div><h1><strong>Kesimpulan</strong></h1><div>Penguasaan teknik dasar dan kerja sama tim merupakan faktor penting dalam permainan sepak bola.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'title' => 'Mengenal Olahraga Bulu Tangkis',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'sport',
        'desc' => 'Mengenal aturan, teknik, dan manfaat olahraga bulu tangkis.',
        'content' => '<h1><strong>Sejarah Singkat Bulu Tangkis</strong></h1><div>Bulu tangkis merupakan olahraga yang dimainkan menggunakan raket dan shuttlecock. Olahraga ini memiliki popularitas tinggi di berbagai negara, termasuk Indonesia.</div><div>Permainan bulu tangkis dapat dilakukan secara tunggal maupun ganda. Setiap pemain harus berusaha mengarahkan shuttlecock melewati net agar jatuh di area lawan.</div><h1><strong>Teknik Dasar Bulu Tangkis</strong></h1><ol><li><strong>Servis:</strong> Pukulan untuk memulai permainan.</li><li><strong>Lob:</strong> Pukulan tinggi menuju bagian belakang lapangan lawan.</li><li><strong>Smash:</strong> Pukulan keras dan menukik.</li><li><strong>Dropshot:</strong> Pukulan pelan yang diarahkan dekat net.</li><li><strong>Netting:</strong> Pukulan tipis di dekat net.</li></ol><h1><strong>Manfaat Bulu Tangkis</strong></h1><div>Olahraga ini membantu meningkatkan kelincahan, koordinasi tubuh, daya tahan, dan kecepatan reaksi.</div><h1><strong>Kesimpulan</strong></h1><div>Bulu tangkis merupakan olahraga yang menyenangkan sekaligus bermanfaat untuk menjaga kebugaran tubuh.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'title' => 'Pentingnya Pemanasan Sebelum Berolahraga',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'sport',
        'desc' => 'Mengapa pemanasan menjadi bagian penting sebelum melakukan aktivitas fisik.',
        'content' => '<h1><strong>Apa Itu Pemanasan?</strong></h1><div>Pemanasan merupakan serangkaian aktivitas ringan yang dilakukan sebelum olahraga utama. Tujuannya adalah mempersiapkan tubuh agar lebih siap melakukan aktivitas fisik.</div><div>Pemanasan biasanya dilakukan dengan gerakan sederhana yang meningkatkan suhu tubuh dan mempersiapkan otot untuk bergerak.</div><h1><strong>Manfaat Pemanasan</strong></h1><ul><li>Meningkatkan aliran darah menuju otot.</li><li>Mempersiapkan persendian untuk bergerak.</li><li>Membantu meningkatkan fleksibilitas.</li><li>Mempersiapkan tubuh menghadapi aktivitas yang lebih berat.</li></ul><h1><strong>Contoh Gerakan Pemanasan</strong></h1><ol><li>Jalan santai atau jogging ringan.</li><li>Gerakan memutar bahu.</li><li>Ayunan tangan dan kaki.</li><li>Gerakan peregangan dinamis.</li></ol><h1><strong>Kesimpulan</strong></h1><div>Pemanasan sebaiknya menjadi bagian dari rutinitas sebelum berolahraga. Lakukan gerakan secara bertahap dan sesuaikan dengan jenis aktivitas yang akan dilakukan.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'title' => 'Perkembangan Industri Film Indonesia',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'entertainment',
        'desc' => 'Melihat perkembangan perfilman Indonesia dan karya sineas lokal.',
        'content' => '<h1><strong>Pendahuluan</strong></h1><div>Industri film Indonesia mengalami perkembangan dari waktu ke waktu. Berbagai karya lokal mulai mendapatkan perhatian dari penonton dalam negeri maupun internasional.</div><div>Perkembangan teknologi produksi dan distribusi juga memberikan kesempatan bagi sineas untuk menghasilkan karya yang lebih beragam.</div><h1><strong>Faktor Perkembangan Film Indonesia</strong></h1><ol><li><strong>Teknologi:</strong> Peralatan produksi semakin berkembang.</li><li><strong>Kreativitas:</strong> Cerita dan genre film semakin beragam.</li><li><strong>Platform digital:</strong> Memudahkan distribusi film kepada penonton.</li><li><strong>Talenta lokal:</strong> Munculnya aktor, sutradara, dan penulis berbakat.</li></ol><h1><strong>Tantangan Industri Film</strong></h1><div>Industri film masih menghadapi berbagai tantangan, seperti persaingan pasar, pembiayaan produksi, dan kebutuhan untuk menghasilkan cerita yang berkualitas.</div><h1><strong>Kesimpulan</strong></h1><div>Industri film Indonesia memiliki potensi besar untuk terus berkembang melalui kreativitas, inovasi, dan dukungan masyarakat.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'title' => 'Musik dan Pengaruhnya dalam Kehidupan',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'entertainment',
        'desc' => 'Mengenal peran musik sebagai hiburan dan media ekspresi manusia.',
        'content' => '<h1><strong>Musik dalam Kehidupan</strong></h1><div>Musik merupakan salah satu bentuk seni yang telah menjadi bagian dari kehidupan manusia. Musik dapat dinikmati melalui berbagai instrumen, suara, dan komposisi yang menghasilkan harmoni.</div><div>Setiap orang memiliki selera musik yang berbeda. Ada yang menyukai musik pop, rock, jazz, klasik, hingga musik tradisional.</div><h1><strong>Manfaat Mendengarkan Musik</strong></h1><ol><li>Membantu menciptakan suasana hati yang lebih baik.</li><li>Menjadi sarana hiburan saat waktu luang.</li><li>Membantu mengekspresikan perasaan.</li><li>Menjadi media untuk mengenal budaya.</li></ol><h1><strong>Perkembangan Musik Digital</strong></h1><div>Teknologi digital mengubah cara masyarakat menikmati musik. Saat ini, lagu dapat diakses melalui layanan streaming tanpa harus membeli media fisik.</div><h1><strong>Kesimpulan</strong></h1><div>Musik tidak hanya berfungsi sebagai hiburan, tetapi juga menjadi bagian dari budaya dan ekspresi manusia.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'title' => 'Rekomendasi Kegiatan Hiburan Saat Akhir Pekan',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'entertainment',
        'desc' => 'Berbagai kegiatan menyenangkan untuk mengisi waktu luang di akhir pekan.',
        'content' => '<h1><strong>Mengisi Waktu Akhir Pekan</strong></h1><div>Akhir pekan merupakan waktu yang tepat untuk beristirahat setelah menjalani aktivitas selama hari kerja. Mengisi waktu luang dengan kegiatan menyenangkan dapat membantu menyegarkan pikiran.</div><div>Kegiatan hiburan tidak harus mahal. Banyak aktivitas sederhana yang dapat dilakukan sendiri maupun bersama orang terdekat.</div><h1><strong>Ide Kegiatan Akhir Pekan</strong></h1><ol><li><strong>Menonton film:</strong> Menikmati film favorit di rumah atau bioskop.</li><li><strong>Membaca buku:</strong> Menambah wawasan melalui bacaan menarik.</li><li><strong>Berwisata:</strong> Mengunjungi tempat baru bersama keluarga.</li><li><strong>Bermain game:</strong> Menikmati permainan sebagai hiburan.</li><li><strong>Memasak:</strong> Mencoba resep makanan baru.</li></ol><h1><strong>Memilih Kegiatan yang Tepat</strong></h1><div>Pilihlah kegiatan yang sesuai dengan minat, waktu, dan anggaran. Jangan lupa memberikan waktu untuk beristirahat agar tubuh kembali bugar.</div><h1><strong>Kesimpulan</strong></h1><div>Akhir pekan dapat dimanfaatkan untuk melakukan aktivitas positif yang menyenangkan dan membantu menjaga keseimbangan kehidupan.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'title' => 'Perkembangan Industri Game di Dunia',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'entertainment',
        'desc' => 'Mengenal perkembangan industri game dari permainan sederhana hingga teknologi modern.',
        'content' => '<h1><strong>Sejarah Perkembangan Game</strong></h1><div>Industri game telah mengalami perkembangan yang sangat pesat. Pada awalnya, permainan digital memiliki tampilan sederhana dengan mekanisme yang terbatas.</div><div>Seiring berkembangnya teknologi, game kini hadir dengan grafis realistis, cerita yang kompleks, dan fitur permainan online.</div><h1><strong>Jenis-Jenis Game</strong></h1><ol><li><strong>Action:</strong> Mengutamakan kecepatan dan refleks pemain.</li><li><strong>Adventure:</strong> Berfokus pada eksplorasi dan cerita.</li><li><strong>Simulation:</strong> Menyimulasikan aktivitas dalam kehidupan nyata.</li><li><strong>Strategy:</strong> Membutuhkan perencanaan dan pengambilan keputusan.</li><li><strong>Role Playing Game:</strong> Memberikan pengalaman memainkan karakter dalam sebuah cerita.</li></ol><h1><strong>Dampak Industri Game</strong></h1><div>Industri game membuka peluang ekonomi melalui pengembangan perangkat lunak, kompetisi esports, pembuatan konten, dan pekerjaan kreatif lainnya.</div><h1><strong>Kesimpulan</strong></h1><div>Game telah berkembang menjadi industri hiburan digital yang besar dan terus menghadirkan inovasi baru.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'title' => 'Mengapa Humor Penting dalam Kehidupan',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'comedy',
        'desc' => 'Memahami peran humor dalam komunikasi dan kehidupan sehari-hari.',
        'content' => '<h1><strong>Pengertian Humor</strong></h1><div>Humor merupakan sesuatu yang dapat menimbulkan rasa lucu dan membuat seseorang tertawa. Humor dapat disampaikan melalui cerita, percakapan, ekspresi, maupun situasi tertentu.</div><div>Dalam kehidupan sehari-hari, humor sering digunakan untuk menciptakan suasana yang lebih santai dan menyenangkan.</div><h1><strong>Manfaat Humor</strong></h1><ol><li>Mencairkan suasana dalam percakapan.</li><li>Membantu membangun hubungan sosial.</li><li>Menjadi sarana hiburan.</li><li>Membantu menghadapi situasi yang menegangkan.</li></ol><h1><strong>Jenis-Jenis Humor</strong></h1><ul><li>Humor verbal melalui permainan kata.</li><li>Humor situasional berdasarkan kejadian tertentu.</li><li>Humor visual melalui ekspresi dan gerakan.</li><li>Satire yang menyampaikan kritik melalui komedi.</li></ul><h1><strong>Kesimpulan</strong></h1><div>Humor memiliki peran penting dalam interaksi sosial. Namun, humor tetap perlu disampaikan dengan memperhatikan situasi dan perasaan orang lain.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'title' => 'Mengenal Stand Up Comedy sebagai Seni Pertunjukan',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'comedy',
        'desc' => 'Mengenal dunia stand up comedy dan teknik dasar seorang komika.',
        'content' => '<h1><strong>Apa Itu Stand Up Comedy?</strong></h1><div>Stand up comedy merupakan seni pertunjukan komedi yang dilakukan oleh seorang komika di hadapan penonton. Komika biasanya menyampaikan materi humor melalui cerita, pengalaman, dan pengamatan terhadap kehidupan sehari-hari.</div><div>Berbeda dengan pertunjukan komedi kelompok, stand up comedy lebih menonjolkan kemampuan individu dalam membangun cerita dan menyampaikan lelucon.</div><h1><strong>Teknik Dasar Stand Up Comedy</strong></h1><ol><li><strong>Setup:</strong> Bagian awal yang membangun konteks cerita.</li><li><strong>Punchline:</strong> Bagian lucu yang menjadi inti lelucon.</li><li><strong>Act Out:</strong> Menggunakan ekspresi dan gerakan untuk memperkuat cerita.</li><li><strong>Callback:</strong> Mengulang bagian lucu sebelumnya dengan konteks baru.</li></ol><h1><strong>Tips Menjadi Komika</strong></h1><ul><li>Amati kejadian menarik di sekitar.</li><li>Latih kemampuan menulis materi.</li><li>Berani tampil di depan penonton.</li><li>Evaluasi penampilan setelah pertunjukan.</li></ul><h1><strong>Kesimpulan</strong></h1><div>Stand up comedy membutuhkan kreativitas, latihan, dan kemampuan komunikasi. Dengan konsistensi, seorang komika dapat mengembangkan gaya komedi yang unik.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'title' => 'Meme sebagai Bentuk Humor di Media Sosial',
        'thumb' => 'https://placehold.co/600x400',
        'category' => 'comedy',
        'desc' => 'Mengenal fenomena meme dan perannya dalam budaya internet.',
        'content' => '<h1><strong>Pendahuluan</strong></h1><div>Meme merupakan salah satu bentuk konten digital yang sering digunakan untuk menyampaikan humor, sindiran, atau pendapat melalui gambar, video, dan teks singkat.</div><div>Konten meme dapat menyebar dengan cepat melalui media sosial karena mudah dipahami dan sering berkaitan dengan kejadian yang sedang populer.</div><h1><strong>Alasan Meme Populer</strong></h1><ol><li>Mudah dibuat dan dibagikan.</li><li>Memiliki pesan yang singkat dan menarik.</li><li>Sering berkaitan dengan kejadian sehari-hari.</li><li>Dapat digunakan untuk menyampaikan berbagai bentuk humor.</li></ol><h1><strong>Dampak Meme di Internet</strong></h1><div>Meme dapat menjadi sarana hiburan dan komunikasi kreatif. Namun, pengguna perlu memperhatikan isi konten agar tidak menyebarkan informasi palsu atau merugikan orang lain.</div><h1><strong>Kesimpulan</strong></h1><div>Meme telah menjadi bagian dari budaya digital modern. Penggunaannya dapat memberikan hiburan sekaligus menjadi media untuk menyampaikan pesan secara kreatif.</div>',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    ];

        foreach ($blogs as &$blog) {
        $blog['created_at'] = $now;
        $blog['updated_at'] = $now;
    }

        DB::table('tbl_blog')->insert($blogs);
    }
}
