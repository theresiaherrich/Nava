<?php

namespace Database\Seeders;

use App\Models\DimensiRiasec;
use App\Models\Mapel;
use App\Models\Profesi;
use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class RiasecMasterSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pastikan 6 dimensi RIASEC tersedia dengan deskripsi detail
        $dimensiDefaults = [
            'R' => [
                'nama' => 'Realistic',
                'deskripsi' => 'Tipe Praktis & Teknikal. Individu dengan dimensi Realistic menyukai aktivitas nyata yang melibatkan benda fisik, alat kerja, mesin, perangkat teknologi, atau kegiatan lapangan. Mereka cenderung belajar paling efektif melalui praktik langsung (learning by doing), proyek laboratorium, serta pemecahan masalah teknis yang hasilnya terlihat konkret.',
            ],
            'I' => [
                'nama' => 'Investigative',
                'deskripsi' => 'Tipe Analitis & Ilmiah. Individu dengan dimensi Investigative memiliki rasa ingin tahu tinggi, senang mengamati fenomena, meneliti, menganalisis data, serta memecahkan persoalan logis atau matematis yang kompleks. Mereka menikmati pembelajaran berbasis riset, eksperimen ilmiah, dan eksplorasi konsep secara mendalam.',
            ],
            'A' => [
                'nama' => 'Artistic',
                'deskripsi' => 'Tipe Kreatif & Ekspresif. Individu dengan dimensi Artistic menyukai kebebasan berekspresi, imajinasi, estetika, desain visual, musik, penulisan, maupun seni pertunjukan. Mereka berkembang optimal pada lingkungan belajar yang fleksibel, terbuka terhadap gagasan orisinal, dan mendorong penciptaan karya unik.',
            ],
            'S' => [
                'nama' => 'Social',
                'deskripsi' => 'Tipe Empatik & Kolaboratif. Individu dengan dimensi Social senang berinteraksi, mengajar, membimbing, mendengarkan, serta membantu orang lain berkembang. Mereka memiliki kepekaan sosial tinggi dan cocok pada bidang pendidikan, kesehatan, konseling, psikologi, serta layanan kemasyarakatan.',
            ],
            'E' => [
                'nama' => 'Enterprising',
                'deskripsi' => 'Tipe Persuasif & Kepemimpinan. Individu dengan dimensi Enterprising percaya diri, komunikatif, berani mengambil inisiatif, serta tertarik memimpin tim, bernegosiasi, dan mengelola peluang usaha. Mereka unggul dalam kegiatan organisasi, presentasi, manajemen proyek, dan kewirausahaan.',
            ],
            'C' => [
                'nama' => 'Conventional',
                'deskripsi' => 'Tipe Terstruktur & Sistematis. Individu dengan dimensi Conventional teliti, rapi, dan mengutamakan ketepatan data serta prosedur kerja yang jelas. Mereka sangat nyaman mengelola angka, arsip, laporan keuangan, basis data, dan sistem administrasi yang terorganisasi.',
            ],
        ];

        $dimensiIds = [];
        foreach ($dimensiDefaults as $kode => $info) {
            $dimensi = DimensiRiasec::updateOrCreate(
                ['kode' => $kode],
                [
                    'nama' => $info['nama'],
                    'deskripsi' => $info['deskripsi'],
                ]
            );
            $dimensiIds[$kode] = $dimensi->id_dimensi;
        }

        // 2. Master Profesi
        $profesiData = [
            [
                'nama' => 'Software Engineer',
                'deskripsi' => 'Merancang arsitektur, menulis kode program, menguji keandalan, serta memelihara aplikasi web, mobile, maupun sistem backend. Membutuhkan penguasaan algoritma, struktur data, kolaborasi tim teknologi, dan pemecahan masalah secara sistematis.',
            ],
            [
                'nama' => 'Data Scientist',
                'deskripsi' => 'Mengumpulkan, membersihkan, dan menganalisis data berskala besar menggunakan statistika, pemrograman, dan machine learning untuk menemukan pola serta menghasilkan rekomendasi strategis bagi organisasi atau perusahaan.',
            ],
            [
                'nama' => 'Insinyur Sipil',
                'deskripsi' => 'Merencanakan, menghitung struktur, merancang teknis, dan mengawasi pelaksanaan proyek konstruksi seperti gedung bertingkat, jalan raya, jembatan, serta sistem irigasi agar aman, efisien, dan memenuhi standar keteknikan.',
            ],
            [
                'nama' => 'Insinyur Elektro',
                'deskripsi' => 'Mengembangkan, menguji, dan memelihara sistem kelistrikan, rangkaian elektronika, otomasi industri, robotika, hingga jaringan telekomunikasi. Memadukan pemahaman fisika terapan dengan rekayasa perangkat keras.',
            ],
            [
                'nama' => 'Dokter Umum',
                'deskripsi' => 'Melakukan pemeriksaan klinis, menegakkan diagnosis penyakit, meresepkan terapi medis, serta memberikan edukasi kesehatan preventif kepada pasien. Menuntut ketelitian ilmiah, empati tinggi, dan kesiapan belajar sepanjang hayat.',
            ],
            [
                'nama' => 'Psikolog Klinis',
                'deskripsi' => 'Melakukan asesmen psikologis, wawancara konseling, observasi perilaku, dan intervensi terapi untuk membantu individu mengatasi persoalan emosional, akademik, maupun kesehatan mental secara profesional dan etis.',
            ],
            [
                'nama' => 'Desainer UI/UX',
                'deskripsi' => 'Melakukan riset kebutuhan pengguna, menyusun alur interaksi (wireframe & prototype), serta merancang tampilan antarmuka digital yang estetis, konsisten, aksesibel, dan nyaman digunakan di berbagai perangkat.',
            ],
            [
                'nama' => 'Arsitek',
                'deskripsi' => 'Merancang konsep visual, tata ruang fungsional, pencahayaan, dan estetika bangunan serta kawasan binaan yang ramah lingkungan, sekaligus berkoordinasi dengan tim teknik sipil dalam mewujudkan desain menjadi bangunan nyata.',
            ],
            [
                'nama' => 'Guru / Pendidik',
                'deskripsi' => 'Merancang perangkat ajar, menyampaikan materi secara komunikatif, membimbing perkembangan potensi akademik dan karakter peserta didik, serta melakukan evaluasi pembelajaran secara berkelanjutan.',
            ],
            [
                'nama' => 'Manajer Pemasaran',
                'deskripsi' => 'Merumuskan strategi branding, menganalisis perilaku pasar dan kompetitor, mengelola kampanye promosi digital maupun konvensional, serta memimpin tim untuk meningkatkan daya saing dan pertumbuhan produk.',
            ],
            [
                'nama' => 'Analis Keuangan',
                'deskripsi' => 'Mengevaluasi laporan keuangan, menyusun proyeksi arus kas, menilai kelayakan investasi, dan memetakan risiko finansial guna membantu manajemen mengambil keputusan bisnis berbasis data.',
            ],
            [
                'nama' => 'Akuntan Publik',
                'deskripsi' => 'Menyusun, memeriksa, dan mengaudit laporan keuangan perusahaan atau lembaga sesuai standar akuntansi dan regulasi perpajakan yang berlaku untuk menjamin transparansi serta akuntabilitas finansial.',
            ],
        ];

        $profesiMap = [];
        foreach ($profesiData as $item) {
            $profesi = Profesi::updateOrCreate(
                ['nama' => $item['nama']],
                [
                    'deskripsi' => $item['deskripsi'],
                    'aktif' => true,
                ]
            );
            $profesiMap[$item['nama']] = $profesi->id_profesi;
        }

        // 3. Mata Pelajaran Pilihan (untuk rekomendasi Kelas X)
        $mapelData = [
            [
                'kode' => 'PIL-INF',
                'nama' => 'Informatika',
                'rumpun' => 'Sains & Teknologi',
                'kode_riasec' => 'IRC',
                'deskripsi' => 'Mempelajari pemrograman terstruktur, perancangan algoritma, struktur data, basis data, dan pengembangan aplikasi sederhana. Sangat relevan bagi siswa yang berminat melanjutkan ke Teknik Informatika, Sistem Informasi, atau Sains Data.',
                'status_validasi' => 'tervalidasi',
            ],
            [
                'kode' => 'PIL-FIS',
                'nama' => 'Fisika',
                'rumpun' => 'Sains & Teknologi',
                'kode_riasec' => 'RIC',
                'deskripsi' => 'Mengkaji mekanika fluida, termodinamika, kelistrikan, gelombang, serta penerapannya pada teknologi rekayasa melalui praktikum laboratorium. Cocok sebagai bekal menuju Teknik Mesin, Teknik Sipil, Teknik Elektro, dan Arsitektur.',
                'status_validasi' => 'tervalidasi',
            ],
            [
                'kode' => 'PIL-KIM',
                'nama' => 'Kimia',
                'rumpun' => 'Sains & Teknologi',
                'kode_riasec' => 'IRS',
                'deskripsi' => 'Berfokus pada stoikiometri lanjut, reaksi kesetimbangan, analisis kualitatif-kuantitatif di laboratorium, serta pengenalan kimia organik. Mendukung studi lanjut di Farmasi, Teknik Kimia, Kedokteran, dan Ilmu Pangan.',
                'status_validasi' => 'tervalidasi',
            ],
            [
                'kode' => 'PIL-BIO',
                'nama' => 'Biologi',
                'rumpun' => 'Kesehatan & Hayati',
                'kode_riasec' => 'ISR',
                'deskripsi' => 'Mendalami anatomi dan fisiologi sistem organ manusia, genetika molekuler, mikrobiologi, serta mekanisme imunologi. Menjadi fondasi kuat bagi siswa yang menargetkan Pendidikan Dokter, Keperawatan, Gizi, atau Bioteknologi.',
                'status_validasi' => 'tervalidasi',
            ],
            [
                'kode' => 'PIL-MAT',
                'nama' => 'Matematika Tingkat Lanjut',
                'rumpun' => 'Sains & Teknologi',
                'kode_riasec' => 'ICR',
                'deskripsi' => 'Memperdalam kalkulus diferensial-integral, matriks, vektor, peluang lanjut, dan statistika inferensial untuk pemodelan masalah nyata. Sangat berguna bagi calon mahasiswa Teknik, Sains Data, Aktuaria, dan Ekonomi Kuantitatif.',
                'status_validasi' => 'tervalidasi',
            ],
            [
                'kode' => 'PIL-SOS',
                'nama' => 'Sosiologi',
                'rumpun' => 'Sosial Humaniora',
                'kode_riasec' => 'SAE',
                'deskripsi' => 'Menganalisis struktur sosial, interaksi masyarakat, perubahan sosial, serta metode penelitian sosial kualitatif melalui observasi lapangan. Mendukung peminatan ke Psikologi, Ilmu Komunikasi, Hukum, dan Ilmu Sosial.',
                'status_validasi' => 'tervalidasi',
            ],
            [
                'kode' => 'PIL-ANT',
                'nama' => 'Antropologi',
                'rumpun' => 'Sosial Humaniora',
                'kode_riasec' => 'ASI',
                'deskripsi' => 'Mempelajari keragaman budaya, etnografi, bahasa, dan perilaku manusia dalam konteks masyarakat lokal maupun global. Cocok bagi calon mahasiswa Antropologi, Sosiologi, Hubungan Internasional, dan Ilmu Budaya.',
                'status_validasi' => 'tervalidasi',
            ],
            [
                'kode' => 'PIL-EKO',
                'nama' => 'Ekonomi',
                'rumpun' => 'Ekonomi & Bisnis',
                'kode_riasec' => 'ECS',
                'deskripsi' => 'Mempelajari mekanisme pasar, manajemen usaha, akuntansi dasar, kebijakan ekonomi, serta literasi keuangan dan investasi. Ideal bagi calon mahasiswa Manajemen, Akuntansi, Bisnis Digital, dan Ilmu Ekonomi.',
                'status_validasi' => 'tervalidasi',
            ],
            [
                'kode' => 'PIL-GEO',
                'nama' => 'Geografi',
                'rumpun' => 'Sosial Humaniora',
                'kode_riasec' => 'IRS',
                'deskripsi' => 'Mengkaji sistem informasi geografis (SIG), penginderaan jauh, dinamika wilayah, serta perencanaan tata ruang dan lingkungan. Relevan untuk studi Perencanaan Wilayah & Kota, Geografi, dan Teknik Geodesi.',
                'status_validasi' => 'tervalidasi',
            ],
            [
                'kode' => 'PIL-BING',
                'nama' => 'Bahasa Inggris Tingkat Lanjut',
                'rumpun' => 'Bahasa & Sastra',
                'kode_riasec' => 'ASE',
                'deskripsi' => 'Mengasah keterampilan presentasi profesional, debat argumentatif, penulisan esai akademik, dan komunikasi lintas budaya dalam bahasa Inggris. Mendukung program studi Hubungan Internasional, Sastra, dan Pendidikan Bahasa.',
                'status_validasi' => 'tervalidasi',
            ],
            [
                'kode' => 'PIL-04',
                'nama' => 'Bahasa Indonesia Tingkat Lanjut',
                'rumpun' => 'Bahasa & Sastra',
                'kode_riasec' => 'SAE',
                'deskripsi' => 'Memperdalam penulisan ilmiah, analisis sastra, retorika, dan penyuntingan teks akademik maupun jurnalistik. Mendukung studi lanjut Pendidikan Bahasa, Sastra, Komunikasi, dan Hukum.',
                'status_validasi' => 'tervalidasi',
            ],
            [
                'kode' => 'BA-01',
                'nama' => 'Bahasa Jerman',
                'kelompok' => 'Bahasa Asing',
                'rumpun' => 'Bahasa & Sastra',
                'kode_riasec' => 'ASI',
                'deskripsi' => 'Mempelajari tata bahasa, kosakata, percakapan, serta pemahaman budaya Jerman untuk persiapan studi lanjut dan komunikasi internasional.',
                'status_validasi' => 'tervalidasi',
            ],
            [
                'kode' => 'BA-02',
                'nama' => 'Bahasa Jepang',
                'kelompok' => 'Bahasa Asing',
                'rumpun' => 'Bahasa & Sastra',
                'kode_riasec' => 'AIS',
                'deskripsi' => 'Mempelajari aksara Hiragana, Katakana, Kanji dasar, tata bahasa, dan komunikasi sehari-hari dalam bahasa Jepang beserta pengenalan budayanya.',
                'status_validasi' => 'tervalidasi',
            ],
            [
                'kode' => 'BA-03',
                'nama' => 'Bahasa Mandarin',
                'kelompok' => 'Bahasa Asing',
                'rumpun' => 'Bahasa & Sastra',
                'kode_riasec' => 'AES',
                'deskripsi' => 'Mempelajari pelafalan nada (pinyin), penulisan karakter Hanzi dasar, percakapan bisnis dan harian, serta wawasan budaya Tiongkok.',
                'status_validasi' => 'tervalidasi',
            ],
            [
                'kode' => 'BA-04',
                'nama' => 'Bahasa Arab',
                'kelompok' => 'Bahasa Asing',
                'rumpun' => 'Bahasa & Sastra',
                'kode_riasec' => 'SAI',
                'deskripsi' => 'Mempelajari kaidah nahwu-sharaf dasar, kosa kata, keterampilan membaca teks, dan percakapan bahasa Arab fusha maupun sehari-hari.',
                'status_validasi' => 'tervalidasi',
            ],
        ];

        $unusedMapelIds = Mapel::whereIn('kode', ['PIL-DES', 'PIL-AKT'])->pluck('id_mapel');
        if ($unusedMapelIds->isNotEmpty()) {
            \App\Models\RekomendasiSepuluh::whereIn('id_mapel', $unusedMapelIds)->delete();
            Mapel::whereIn('id_mapel', $unusedMapelIds)->delete();
        }

        foreach ($mapelData as $item) {
            $dimensiKode = substr($item['kode_riasec'], 0, 1);
            Mapel::updateOrCreate(
                ['kode' => $item['kode']],
                [
                    'id_dimensi' => $dimensiIds[$dimensiKode],
                    'nama' => $item['nama'],
                    'kelompok' => $item['kelompok'] ?? 'Pilihan',
                    'rumpun' => $item['rumpun'],
                    'kode_riasec' => $item['kode_riasec'],
                    'deskripsi' => $item['deskripsi'],
                    'is_pilihan' => true,
                    'aktif' => true,
                    'status_validasi' => $item['status_validasi'],
                    'waktu_validasi' => $item['status_validasi'] === 'tervalidasi' ? now() : null,
                ]
            );
        }

        // 4. Program Studi (untuk rekomendasi Kelas XII) + relasi Profesi
        $prodiData = [
            [
                'nama' => 'Teknik Informatika',
                'rumpun' => 'Sains dan Teknologi',
                'kode_riasec' => 'IRC',
                'tentang' => 'Mempelajari prinsip rekayasa perangkat lunak, struktur data dan algoritma, sistem operasi, jaringan komputer, keamanan siber, hingga kecerdasan buatan melalui proyek pemrograman intensif.',
                'deskripsi' => 'Lulusan Teknik Informatika dibekali kemampuan merancang solusi digital yang efisien dan terukur. Sangat sesuai bagi siswa dengan minat analitis-investigatif dan ketertarikan tinggi pada teknologi komputasi modern.',
                'status_validasi' => 'tervalidasi',
                'profesi' => ['Software Engineer', 'Data Scientist', 'Desainer UI/UX'],
            ],
            [
                'nama' => 'Sains Data',
                'rumpun' => 'Sains dan Teknologi',
                'kode_riasec' => 'ICR',
                'tentang' => 'Mengintegrasikan statistika terapan, matematika komputasi, pemrograman Python/R, visualisasi data, dan machine learning untuk mengolah big data menjadi informasi bernilai.',
                'deskripsi' => 'Program studi ini melatih ketajaman berpikir kuantitatif dan investigatif dalam membaca tren serta membangun model prediktif. Prospek karirnya sangat luas di sektor teknologi, perbankan, riset, dan industri digital.',
                'status_validasi' => 'tervalidasi',
                'profesi' => ['Data Scientist', 'Analis Keuangan', 'Software Engineer'],
            ],
            [
                'nama' => 'Teknik Sipil',
                'rumpun' => 'Rekayasa & Infrastruktur',
                'kode_riasec' => 'RIC',
                'tentang' => 'Mengkaji mekanika struktur, rekayasa geoteknik, teknik transportasi, sumber daya air, material konstruksi, dan manajemen proyek infrastruktur sipil.',
                'deskripsi' => 'Cocok bagi siswa yang menyukai penerapan fisika dan matematika ke dalam proyek fisik berskala nyata. Lulusan berperan penting dalam merancang serta mengawasi pembangunan infrastruktur yang aman dan berkelanjutan.',
                'status_validasi' => 'tervalidasi',
                'profesi' => ['Insinyur Sipil', 'Arsitek'],
            ],
            [
                'nama' => 'Teknik Elektro',
                'rumpun' => 'Rekayasa & Teknologi',
                'kode_riasec' => 'RIE',
                'tentang' => 'Mempelajari sistem tenaga listrik, elektronika daya, sistem kendali otomatis, mikrokontroler, Internet of Things (IoT), serta jaringan telekomunikasi.',
                'deskripsi' => 'Menyiapkan insinyur yang terampil merancang, merakit, dan menguji perangkat keras maupun sistem otomasi cerdas. Sesuai untuk siswa bertipe praktis-analitis yang gemar bereksperimen dengan perangkat elektronik.',
                'status_validasi' => 'tervalidasi',
                'profesi' => ['Insinyur Elektro', 'Software Engineer'],
            ],
            [
                'nama' => 'Pendidikan Dokter',
                'rumpun' => 'Ilmu Kesehatan',
                'kode_riasec' => 'ISR',
                'tentang' => 'Mempelajari ilmu kedokteran dasar (anatomi, fisiologi, biokimia, patologi), keterampilan klinis diagnostik, farmakologi, serta kesehatan masyarakat melalui tahap preklinik dan kepaniteraan klinik.',
                'deskripsi' => 'Memadukan ketekunan riset ilmiah yang kuat dengan empati, komunikasi terapeutik, dan dedikasi melayani masyarakat. Ideal bagi siswa dengan ketertarikan pada biologi manusia dan kepedulian sosial tinggi.',
                'status_validasi' => 'tervalidasi',
                'profesi' => ['Dokter Umum', 'Psikolog Klinis'],
            ],
            [
                'nama' => 'Psikologi',
                'rumpun' => 'Sosial Humaniora',
                'kode_riasec' => 'SIA',
                'tentang' => 'Mengkaji proses kognitif, perkembangan manusia, psikologi sosial, psikometri, perilaku organisasi, serta teknik dasar konseling dan observasi klinis.',
                'deskripsi' => 'Membekali mahasiswa kemampuan memahami pola pikir, emosi, dan perilaku manusia secara ilmiah dan empatik. Lulusan dapat berkarier di bidang konseling, HRD perusahaan, riset perilaku, maupun pendidikan.',
                'status_validasi' => 'tervalidasi',
                'profesi' => ['Psikolog Klinis', 'Guru / Pendidik'],
            ],
            [
                'nama' => 'Desain Komunikasi Visual',
                'rumpun' => 'Seni & Desain',
                'kode_riasec' => 'AER',
                'tentang' => 'Mempelajari teori warna, tipografi, ilustrasi, fotografi, videografi, desain identitas merek (branding), serta perancangan antarmuka media interaktif.',
                'deskripsi' => 'Program studi ini mengasah kreativitas artistik yang dipadukan dengan strategi komunikasi visual. Sangat tepat untuk siswa ekspresif yang ingin berkarya di agensi kreatif, studio desain, atau industri produk digital.',
                'status_validasi' => 'tervalidasi',
                'profesi' => ['Desainer UI/UX', 'Manajer Pemasaran'],
            ],
            [
                'nama' => 'Arsitektur',
                'rumpun' => 'Seni & Rekayasa',
                'kode_riasec' => 'ARI',
                'tentang' => 'Mempelajari perancangan ruang, estetika bentuk, fisika bangunan, struktur arsitektural, pemodelan 3D/BIM, serta prinsip arsitektur hijau berkelanjutan.',
                'deskripsi' => 'Menyatukan kepekaan seni desain dengan ketepatan teknis konstruksi dalam menciptakan ruang huni dan bangunan publik yang fungsional. Cocok bagi siswa kreatif yang juga menyukai ketelitian gambar teknik.',
                'status_validasi' => 'tervalidasi',
                'profesi' => ['Arsitek', 'Insinyur Sipil'],
            ],
            [
                'nama' => 'Manajemen Bisnis',
                'rumpun' => 'Ekonomi & Bisnis',
                'kode_riasec' => 'ECS',
                'tentang' => 'Mempelajari manajemen strategis, pemasaran modern, manajemen sumber daya manusia, operasional bisnis, keuangan korporat, serta kewirausahaan.',
                'deskripsi' => 'Mengembangkan jiwa kepemimpinan, kemampuan negosiasi, dan ketajaman membaca peluang pasar. Ideal untuk siswa yang aktif berorganisasi, komunikatif, dan bercita-cita mengelola bisnis atau perusahaan.',
                'status_validasi' => 'tervalidasi',
                'profesi' => ['Manajer Pemasaran', 'Analis Keuangan'],
            ],
            [
                'nama' => 'Akuntansi',
                'rumpun' => 'Ekonomi & Bisnis',
                'kode_riasec' => 'CEI',
                'tentang' => 'Mempelajari akuntansi keuangan menengah dan lanjutan, akuntansi biaya, pengauditan (auditing), perpajakan, serta sistem informasi akuntansi berbasis perangkat lunak.',
                'deskripsi' => 'Melatih ketelitian tinggi, integritas profesional, dan kemampuan analisis laporan finansial secara terstruktur. Sangat sesuai bagi siswa yang nyaman bekerja dengan angka, regulasi, dan tata kelola data keuangan.',
                'status_validasi' => 'tervalidasi',
                'profesi' => ['Akuntan Publik', 'Analis Keuangan'],
            ],
            [
                'nama' => 'Pendidikan Bahasa & Sastra',
                'rumpun' => 'Pendidikan & Bahasa',
                'kode_riasec' => 'SAE',
                'tentang' => 'Mengkaji linguistik, apresiasi sastra, metodologi pengajaran bahasa, pengembangan media ajar, serta keterampilan komunikasi lisan dan tulisan.',
                'deskripsi' => 'Menyiapkan pendidik, penulis, editor, dan komunikator profesional yang mampu membimbing peserta didik serta menghasilkan karya literasi berkualitas.',
                'status_validasi' => 'menunggu',
                'profesi' => ['Guru / Pendidik'],
            ],
        ];

        foreach ($prodiData as $item) {
            $dimensiKode = substr($item['kode_riasec'], 0, 1);
            $prodi = ProgramStudi::updateOrCreate(
                ['nama' => $item['nama']],
                [
                    'id_dimensi' => $dimensiIds[$dimensiKode],
                    'rumpun' => $item['rumpun'],
                    'tentang' => $item['tentang'],
                    'deskripsi' => $item['deskripsi'],
                    'kode_riasec' => $item['kode_riasec'],
                    'aktif' => true,
                    'status_validasi' => $item['status_validasi'],
                    'waktu_validasi' => $item['status_validasi'] === 'tervalidasi' ? now() : null,
                ]
            );

            $ids = collect($item['profesi'])
                ->map(fn (string $namaProfesi) => $profesiMap[$namaProfesi] ?? null)
                ->filter()
                ->values()
                ->all();
            $prodi->profesi()->syncWithoutDetaching($ids);
        }
    }
}
