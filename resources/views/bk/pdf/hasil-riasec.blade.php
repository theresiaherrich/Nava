<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Tes RIASEC - {{ $siswa->nama }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 24px 28px;
            line-height: 1.45;
        }
        .header {
            border-bottom: 2px solid #089bd5;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .header-title {
            font-size: 16px;
            font-weight: 700;
            color: #0369a1;
            margin: 0 0 2px 0;
        }
        .header-sub {
            font-size: 10px;
            color: #64748b;
            margin: 0;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .meta-table td {
            padding: 6px 10px;
            font-size: 10.5px;
            border-bottom: 1px solid #e2e8f0;
        }
        .meta-label {
            width: 120px;
            font-weight: 700;
            color: #475569;
        }
        .banner {
            background: #e0f2fe;
            border: 1px solid #bae6fd;
            padding: 12px 14px;
            margin-bottom: 16px;
        }
        .banner-code {
            font-size: 18px;
            font-weight: 700;
            color: #0369a1;
            letter-spacing: 3px;
            margin: 2px 0;
        }
        .section-title {
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
            border-left: 3px solid #089bd5;
            padding-left: 8px;
            margin: 14px 0 8px 0;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.data th {
            background: #f1f5f9;
            color: #334155;
            font-size: 10px;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #cbd5e1;
        }
        table.data td {
            padding: 7px 8px;
            border: 1px solid #e2e8f0;
            font-size: 10.5px;
            vertical-align: top;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 9.5px;
            font-weight: 700;
            background: #e0f2fe;
            color: #0369a1;
        }
        .footer {
            margin-top: 22px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            font-size: 9.5px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="header-title">LAPORAN HASIL TES MINAT &amp; BAKAT HOLLAND RIASEC</p>
        <p class="header-sub">SIAKAD SMA Negeri 1 Kota Malang · Layanan Bimbingan dan Konseling</p>
    </div>

    <table class="meta-table">
        <tr>
            <td class="meta-label">Nama Siswa</td>
            <td>{{ $siswa->nama }}</td>
            <td class="meta-label">NISN / NIS</td>
            <td>{{ $siswa->nisn ?? $siswa->nis ?? '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Kelas</td>
            <td>{{ $riwayat->kelas->nama ?? ('Kelas ' . $tingkat) }}</td>
            <td class="meta-label">Tanggal Tes</td>
            <td>{{ $sesiTes->waktu_selesai ? \Carbon\Carbon::parse($sesiTes->waktu_selesai)->locale('id')->isoFormat('D MMMM Y, HH:mm') : '-' }}</td>
        </tr>
    </table>

    <div class="banner">
        <div style="font-size: 9.5px; font-weight: 700; color: #0369a1; text-transform: uppercase;">Kode Minat Dominan</div>
        <div class="banner-code">{{ strtoupper($sesiTes->kode_dominan ?? '-') }}</div>
        <div style="font-size: 10.5px; color: #0f172a;">
            Profil dominan berdasarkan tiga dimensi tertinggi dari enam tipe kepribadian Holland (R, I, A, S, E, C).
        </div>
    </div>

    <div class="section-title">Rincian Skor 6 Dimensi RIASEC</div>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 55px;">Kode</th>
                <th style="width: 150px;">Dimensi</th>
                <th style="width: 85px;">Skor</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $skorMap = $sesiTes->hasilTes->mapWithKeys(fn($h) => [strtoupper($h->dimensi->kode ?? '') => round($h->skor_normal ?? 0)]);
            @endphp
            @foreach(['R', 'I', 'A', 'S', 'E', 'C'] as $kode)
                @php $d = $dimensi->get($kode); @endphp
                <tr>
                    <td><span class="badge">{{ $kode }}</span></td>
                    <td><strong>{{ $d->nama ?? $kode }}</strong></td>
                    <td><strong>{{ $skorMap[$kode] ?? 0 }}%</strong></td>
                    <td>{{ $d->deskripsi ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($rekomendasiMapel && $rekomendasiMapel->isNotEmpty())
        <div class="section-title">Top 5 Rekomendasi Mata Pelajaran Pilihan</div>
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 35px;">No</th>
                    <th>Mata Pelajaran</th>
                    <th style="width: 120px;">Rumpun</th>
                    <th style="width: 85px;">Kecocokan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rekomendasiMapel as $i => $rek)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $rek->mapel->nama ?? '-' }}</strong></td>
                        <td>{{ $rek->mapel->rumpun ?? ($rek->mapel->kelompok ?? '-') }}</td>
                        <td><strong>{{ round($rek->skor ?? 0) }}%</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if($rekomendasiProdi && $rekomendasiProdi->isNotEmpty())
        <div class="section-title">Top 5 Rekomendasi Program Studi</div>
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 35px;">No</th>
                    <th>Program Studi</th>
                    <th style="width: 130px;">Rumpun</th>
                    <th style="width: 85px;">Kecocokan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rekomendasiProdi as $i => $rek)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $rek->prodi->nama ?? '-' }}</strong></td>
                        <td>{{ $rek->prodi->rumpun ?? '-' }}</td>
                        <td><strong>{{ round($rek->skor ?? 0) }}%</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        Dicetak otomatis dari SIAKAD SMA Negeri 1 Kota Malang pada {{ now()->locale('id')->isoFormat('D MMMM Y, HH:mm') }}
    </div>
</body>
</html>
