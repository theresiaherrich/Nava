<?php

namespace Database\Seeders;

use App\Models\DimensiRiasec;
use App\Models\SoalRiasec;
use Illuminate\Database\Seeder;

class RiasecSoalSeeder extends Seeder
{
    public function run(): void
    {
        $dimensiDefaults = [
            'R' => [
                'nama' => 'Realistic',
                'deskripsi' => 'Menyukai aktivitas praktis, bekerja dengan alat, mesin, teknologi terapan, atau kegiatan lapangan.',
            ],
            'I' => [
                'nama' => 'Investigative',
                'deskripsi' => 'Menyukai kegiatan analisis, riset, eksperimen ilmiah, pemecahan masalah logis, dan observasi.',
            ],
            'A' => [
                'nama' => 'Artistic',
                'deskripsi' => 'Menyukai ekspresi kreatif, seni visual, desain, musik, penulisan, dan gagasan orisinal.',
            ],
            'S' => [
                'nama' => 'Social',
                'deskripsi' => 'Menyukai interaksi dengan orang lain, mengajar, membimbing, membantu, dan bekerja dalam tim.',
            ],
            'E' => [
                'nama' => 'Enterprising',
                'deskripsi' => 'Menyukai kepemimpinan, negosiasi, kewirausahaan, persuasi, dan pengambilan keputusan bisnis.',
            ],
            'C' => [
                'nama' => 'Conventional',
                'deskripsi' => 'Menyukai keteraturan, pengelolaan data, administrasi, akuntansi, dan prosedur kerja terstruktur.',
            ],
        ];

        $dimensiIds = [];
        foreach ($dimensiDefaults as $kode => $info) {
            $dimensi = DimensiRiasec::firstOrCreate(
                ['kode' => $kode],
                [
                    'nama' => $info['nama'],
                    'deskripsi' => $info['deskripsi'],
                ]
            );
            $dimensiIds[$kode] = $dimensi->id_dimensi;
        }

        $soalList = [
            // Realistic (3 soal)
            ['kode' => 'R', 'teks' => 'Saya senang merakit, memperbaiki, atau mengotak-atik perangkat elektronik dan peralatan mekanik.'],
            ['kode' => 'R', 'teks' => 'Saya lebih menyukai kegiatan praktik langsung di laboratorium atau lapangan dibandingkan hanya membaca teori.'],
            ['kode' => 'R', 'teks' => 'Saya tertarik mempelajari cara kerja mesin, robotika, atau instalasi teknis.'],

            // Investigative (3 soal)
            ['kode' => 'I', 'teks' => 'Saya senang menganalisis data, mencari pola, dan memecahkan soal logika atau matematika yang menantang.'],
            ['kode' => 'I', 'teks' => 'Saya tertarik melakukan eksperimen ilmiah dan meneliti penyebab suatu fenomena secara mendalam.'],
            ['kode' => 'I', 'teks' => 'Saya menikmati membaca artikel sains, teknologi, atau riset untuk memahami sesuatu secara detail.'],

            // Artistic (3 soal)
            ['kode' => 'A', 'teks' => 'Saya senang menuangkan ide melalui desain grafis, gambar, fotografi, video, atau karya seni lainnya.'],
            ['kode' => 'A', 'teks' => 'Saya menikmati menulis cerita, puisi, naskah, atau membuat konsep kreatif yang unik.'],
            ['kode' => 'A', 'teks' => 'Saya lebih suka pekerjaan yang memberi kebebasan berekspresi daripada mengikuti aturan yang kaku.'],

            // Social (3 soal)
            ['kode' => 'S', 'teks' => 'Saya senang membantu teman memahami pelajaran atau menjelaskan suatu materi kepada orang lain.'],
            ['kode' => 'S', 'teks' => 'Saya merasa bersemangat saat terlibat dalam kegiatan sosial, relawan, atau pelayanan masyarakat.'],
            ['kode' => 'S', 'teks' => 'Saya mudah mendengarkan keluh kesah orang lain dan senang memberi dukungan atau saran yang bermanfaat.'],

            // Enterprising (3 soal)
            ['kode' => 'E', 'teks' => 'Saya tertarik memimpin kelompok, mengoordinasikan acara sekolah, atau mengarahkan tim menuju target.'],
            ['kode' => 'E', 'teks' => 'Saya senang meyakinkan orang lain dalam diskusi, presentasi, atau mempromosikan sebuah ide/produk.'],
            ['kode' => 'E', 'teks' => 'Saya bercita-cita mengelola usaha sendiri atau bekerja di bidang manajemen dan bisnis.'],

            // Conventional (3 soal)
            ['kode' => 'C', 'teks' => 'Saya senang menyusun catatan, jadwal, atau dokumen agar tersimpan rapi dan mudah ditemukan kembali.'],
            ['kode' => 'C', 'teks' => 'Saya teliti dalam memeriksa angka, laporan keuangan, atau mengolah data menggunakan spreadsheet.'],
            ['kode' => 'C', 'teks' => 'Saya merasa nyaman bekerja dengan alur kerja yang jelas, teratur, dan sesuai prosedur.'],
        ];

        $urutan = 1;
        foreach ($soalList as $item) {
            SoalRiasec::firstOrCreate(
                [
                    'id_dimensi' => $dimensiIds[$item['kode']],
                    'teks' => $item['teks'],
                ],
                [
                    'urutan' => $urutan,
                    'aktif' => true,
                ]
            );
            $urutan++;
        }
    }
}
