<?php

namespace App\Services;

use App\Models\ExamMode;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SscasnFormasiService
{
    /**
     * Katalog Referensi Lengkap Formasi SSCASN 2026–2027 (BKN / KemenPAN-RB)
     * yang terhubung satu jalur dengan Mode Ujian (SKD, SKB, PPPK) dan Subkategori Formasi Teknis.
     */
    public static function catalog(): Collection
    {
        return collect([
            [
                'code' => 'CPNS-BKN-PRAKOM-S1',
                'kode_jabatan' => 'JF-0102-TI',
                'jabatan' => 'Pranata Komputer Ahli Pertama',
                'rumpun' => 'Teknologi Informasi & SPBE',
                'instansi' => 'Badan Kepegawaian Negara (BKN)',
                'unit_penempatan' => 'Direktorat Infrastruktur TI, SIASN & Kantor Regional I–XIV BKN',
                'lokasi' => 'Jakarta Pusat & 14 Kantor Regional BKN (Bandung, Surabaya, Makassar, Medan, Banjarmasin, Denpasar, dll.)',
                'lokasi_detail' => ['Kantor Pusat BKN Jakarta (22 formasi)', 'Kanreg II Surabaya & Kanreg III Bandung (16 formasi)', 'Kanreg IV Makassar & Kanreg X Denpasar (14 formasi)', 'Kanreg V–XIV Luar Jawa & IKN (12 formasi)'],
                'wilayah' => 'Nasional / Pusat & Regional',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'jenjang' => 'S1 / D4',
                'pendidikan' => 'S1 Teknik Informatika / Sistem Informasi / Ilmu Komputer / Rekayasa Perangkat Lunak',
                'sub_category_name' => 'S1 Teknik Informatika',
                'kuota' => 64,
                'pelamar_est' => 1820,
                'persaingan' => 'Ketat',
                'gaji_min' => 7800000,
                'gaji_max' => 11200000,
                'komponen_penghasilan' => 'Gaji Pokok Gol. III/a + Tunjangan Kinerja BKN Grade 8 + Tunjangan Fungsional Prakom',
                'passing_grade' => 'TWK ≥ 65 · TIU ≥ 80 · TKP ≥ 166 (Total Min 311)',
                'target_aman_skd' => 425,
                'target_rincian' => 'TWK 105+ · TIU 140+ · TKP 185+',
                'ipk_min' => '3.00 / 4.00',
                'usia_batas' => '18 – 35 Tahun',
                'persyaratan_khusus' => [
                    'IPK minimal 3,00 pada skala 4,00 dari program studi terakreditasi minimal Baik Sekali/B saat kelulusan.',
                    'Sertifikat TOEFL ITP/Prediction ≥ 475 atau IELTS ≥ 5.5 yang masih berlaku maksimal 2 tahun.',
                    'Diutamakan memiliki portofolio / pemahaman arsitektur API, basis data relasional, atau keamanan aplikasi web.',
                    'Bersedia ditempatkan di Kantor Pusat maupun Kantor Regional BKN di seluruh wilayah Indonesia.',
                ],
                'dokumen_wajib' => ['KTP Elektronik / Suket Dukcapil', 'Ijazah & Transkrip Nilai Asli (bukan SKL)', 'Bukti Akreditasi PT/Prodi pada Tahun Lulus', 'Sertifikat Bahasa Inggris (TOEFL/sejenis)', 'Surat Lamaran & Pernyataan 5 Poin bermeterai elektronik Rp10.000'],
                'jenis_tes_skb' => '100% CAT BKN Substansi Jabatan (Bobot 60%)',
                'materi_skb' => ['Tata Kelola & Layanan TI (ITSM)', 'Rekayasa Perangkat Lunak & Database', 'Keamanan Siber & Jaringan', 'Sistem Pemerintahan Berbasis Elektronik (SPBE) & Satu Data'],
                'saran_strategis' => [
                    'pesan_utama' => 'Formasi BKN Pusat sangat diminati; peluang lolos SKD ke 3x kuota SKB melonjak signifikan jika memilih penempatan Kanreg luar Pulau Jawa (misal Kanreg Manado, Makassar, Jayapura, atau Banjarmasin).',
                    'fokus_materi' => 'Kunci nilai tertinggi ada pada TIU Numerik/Matriks 3x3 dan SKB Perpres 95/2018 (SPBE) serta UU PDP 27/2022 yang menyumbang ~45% soal regulasi Prakom.',
                    'warning_admin' => 'Pastikan tanggal kelulusan di sertifikat akreditasi sesuai tahun terbit ijazah dan jangan menumpuk tanda tangan di atas QR meterai elektronik.',
                ],
            ],
            [
                'code' => 'CPNS-KOMDIGI-PRAKOM-D3',
                'kode_jabatan' => 'JF-0103-TI',
                'jabatan' => 'Pranata Komputer Terampil',
                'rumpun' => 'Teknologi Informasi & Infrastruktur Digital',
                'instansi' => 'Kementerian Komunikasi dan Digital (Komdigi)',
                'unit_penempatan' => 'Pusat Data Nasional & UPT Balai Monitor Spektrum Frekuensi',
                'lokasi' => 'Jakarta, Cikarang (PDNS), Surabaya, Yogyakarta, Makassar & Batam',
                'lokasi_detail' => ['Pusat Data Nasional & Setjen Jakarta (16 formasi)', 'Balai Monitor Spektrum Kelas I Jawa & Batam (14 formasi)', 'UPT Balai Monitor Luar Jawa (12 formasi)'],
                'wilayah' => 'Jawa, Batam & Nasional',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'jenjang' => 'D3',
                'pendidikan' => 'D3 Manajemen Informatika / Teknik Komputer / Teknik Informatika',
                'sub_category_name' => 'D3 Manajemen Informatika',
                'kuota' => 42,
                'pelamar_est' => 980,
                'persaingan' => 'Sedang–Ketat',
                'gaji_min' => 6500000,
                'gaji_max' => 9100000,
                'komponen_penghasilan' => 'Gaji Pokok Gol. II/c + Tukin Komdigi + Tunjangan Fungsional Terampil',
                'passing_grade' => 'TWK ≥ 65 · TIU ≥ 80 · TKP ≥ 166 (Total Min 311)',
                'target_aman_skd' => 410,
                'target_rincian' => 'TWK 100+ · TIU 135+ · TKP 180+',
                'ipk_min' => '2.85 / 4.00',
                'usia_batas' => '18 – 35 Tahun',
                'persyaratan_khusus' => [
                    'IPK minimal 2,85 (skala 4,00) dari prodi D3 terakreditasi BAN-PT/LAM INFOKOM.',
                    'Mampu mengoperasikan sistem jaringan dasar, server Linux, dan penanganan insiden perangkat keras.',
                    'Tidak buta warna (melampirkan surat keterangan sehat dari puskesmas/RS pemerintah pada tahap pemberkasan).',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip D3 Asli', 'Akreditasi Prodi saat lulus', 'Surat Lamaran & Pernyataan e-Materai'],
                'jenis_tes_skb' => 'CAT BKN (70%) + Wawancara Teknis / Psikotes (30%)',
                'materi_skb' => ['Operasional Infrastruktur TI', 'Administrasi Basis Data SQL', 'Troubleshooting Jaringan TCP/IP & Hardware', 'Dokumentasi & Keamanan Layanan Sistem'],
                'saran_strategis' => [
                    'pesan_utama' => 'Kompetisi jalur D3 relatif lebih longgar dibanding S1 Prakom (rasio ~1:23). Pilih penempatan Balai Monitor daerah jika ingin rasio lebih bersahabat (<1:15).',
                    'fokus_materi' => 'Perkuat praktik administrasi SQL dasar, subnetting IPv4, OSI Layer, serta SOP pemeliharaan server PDN.',
                    'warning_admin' => 'Scan ijazah dan transkrip harus asli berwarna (bukan fotokopi legalisir hitam putih) dan resolusi terbaca jelas.',
                ],
            ],
            [
                'code' => 'CPNS-KEMENKES-ASAPOTEKER-D3',
                'kode_jabatan' => 'JF-0204-KES',
                'jabatan' => 'Asisten Apoteker Terampil (Tenaga Teknis Kefarmasian)',
                'rumpun' => 'Kesehatan & Kefarmasian',
                'instansi' => 'Kementerian Kesehatan RI (Direktorat Jenderal Yankes)',
                'unit_penempatan' => 'Rumah Sakit Umum Pusat (RSUP) Vertikal & Balai Kesehatan Kemenkes',
                'lokasi' => 'Jakarta (RSCM/Fatmawati), Bandung (RSHS), Semarang (Kariadi), Surabaya, Makassar, Bali, Palembang',
                'lokasi_detail' => ['RSUPN Dr. Cipto Mangunkusumo & RSJPD Harapan Kita Jakarta (35 formasi)', 'RSUP Dr. Hasan Sadikin & RSUP Dr. Sardjito (30 formasi)', 'RSUP H. Adam Malik Medan, Wahidin Makassar & Prof. Ngoerah Bali (50 formasi)'],
                'wilayah' => 'RS Vertikal Seluruh Indonesia',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'jenjang' => 'D3',
                'pendidikan' => 'D3 Farmasi / D3 Analisis Farmasi & Makanan',
                'sub_category_name' => 'D3 Farmasi',
                'kuota' => 115,
                'pelamar_est' => 2450,
                'persaingan' => 'Sedang',
                'gaji_min' => 6400000,
                'gaji_max' => 8900000,
                'komponen_penghasilan' => 'Gaji Pokok Gol. II/c + Remunerasi BLU RS Vertikal + Tunjangan Fungsional Nakes',
                'passing_grade' => 'TWK ≥ 65 · TIU ≥ 80 · TKP ≥ 166 (Total Min 311)',
                'target_aman_skd' => 405,
                'target_rincian' => 'TWK 95+ · TIU 130+ · TKP 182+',
                'ipk_min' => '2.75 / 4.00',
                'usia_batas' => '18 – 35 Tahun',
                'persyaratan_khusus' => [
                    'WAJIB memiliki Surat Tanda Registrasi (STR) Tenaga Teknis Kefarmasian yang masih berlaku pada saat pendaftaran (bukan surat keterangan sedang proses; STR seumur hidup diterima).',
                    'IPK minimal 2,75 dari perguruan tinggi terakreditasi LAM-PTKes / BAN-PT.',
                    'Bersedia bekerja dengan sistem shift instalasi farmasi rumah sakit.',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip Asli D3 Farmasi', 'STR Asli Aktif (TTK)', 'Surat Lamaran & Pernyataan e-Materai'],
                'jenis_tes_skb' => '100% CAT BKN Substansi Kefarmasian (Bobot 60%)',
                'materi_skb' => ['Pelayanan Kefarmasian & Skrining Resep', 'Pengelolaan Sediaan Farmasi, LASA/High-Alert & BMHP (FEFO/FIFO)', 'Farmakologi Dasar & Penghitungan Dosis Anak/Dewasa', 'UU Kesehatan No. 17/2023 & Permenkes 72/2016'],
                'saran_strategis' => [
                    'pesan_utama' => 'Kebutuhan besar di RS Vertikal BLU membuat total penghasilan (remunerasi) sangat kompetitif. RS Vertikal khusus (seperti RS Paru, RS Mata, atau RSUP luar Jawa) seringkali pelamarnya jauh lebih sedikit daripada RSCM.',
                    'fokus_materi' => 'Latih perhitungan dosis mg/kgBB, pengenceran sediaan, penyimpanan obat LASA & suhu rantai dingin (2–8°C), serta Permenkes No. 72/2016 tentang Standar Pelayanan Kefarmasian di RS.',
                    'warning_admin' => 'Cek ulang masa berlaku STR dan kesesuaian nama pada STR vs KTP vs Ijazah agar tidak terkena status Tidak Memenuhi Syarat (TMS) administrasi.',
                ],
            ],
            [
                'code' => 'CPNS-BPOM-PFM-S1',
                'kode_jabatan' => 'JF-0208-POM',
                'jabatan' => 'Pengawas Farmasi dan Makanan Ahli Pertama',
                'rumpun' => 'Pengawasan Obat, Makanan & Laboratorium',
                'instansi' => 'Badan Pengawas Obat dan Makanan (BPOM)',
                'unit_penempatan' => 'Kedeputian Pengawasan Obat/Pangan Pusat, PPPOMN & BBPOM/BPOM Provinsi',
                'lokasi' => 'Jakarta & Balai Besar/Balai POM di 34 Provinsi + Loka POM Kabupaten',
                'lokasi_detail' => ['Direktorat Pusat & Pusat Pengembangan Pengujian Nasional Jakarta (32 formasi)', 'BBPOM Provinsi Besar: Bandung, Surabaya, Medan, Semarang (28 formasi)', 'BPOM / Loka POM Indonesia Tengah & Timur (30 formasi)'],
                'wilayah' => 'Pusat & 34 Provinsi',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'jenjang' => 'S1 / Profesi',
                'pendidikan' => 'Profesi Apoteker / S1 Farmasi / S1 Kimia / S1 Teknologi Pangan / S1 Biologi',
                'sub_category_name' => 'D3 Farmasi',
                'kuota' => 90,
                'pelamar_est' => 2790,
                'persaingan' => 'Ketat',
                'gaji_min' => 8100000,
                'gaji_max' => 11800000,
                'komponen_penghasilan' => 'Gaji Pokok Gol. III/a atau III/b (Apoteker) + Tukin BPOM + Fungsional PFM',
                'passing_grade' => 'TWK ≥ 65 · TIU ≥ 80 · TKP ≥ 166 (Total Min 311)',
                'target_aman_skd' => 428,
                'target_rincian' => 'TWK 105+ · TIU 140+ · TKP 185+',
                'ipk_min' => '3.00 / 4.00',
                'usia_batas' => '18 – 35 Tahun',
                'persyaratan_khusus' => [
                    'IPK minimal 3,00 (jalur Umum) atau 3,51 predikat Pujian (jalur Cumlaude).',
                    'Sertifikat kemampuan Bahasa Inggris (TOEFL ≥ 450) sesuai ketentuan pengumuman resmi BPOM.',
                    'Bagi kualifikasi Profesi Apoteker wajib melampirkan Ijazah S1 Farmasi + Ijazah Profesi + STRA aktif.',
                    'Tidak buta warna (penting untuk analisis laboratorium & inspeksi kemasan).',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip S1 + Profesi (khusus Apoteker)', 'STRA Aktif (khusus Apoteker)', 'Sertifikat Bahasa Inggris', 'Surat Lamaran & Pernyataan e-Materai'],
                'jenis_tes_skb' => 'CAT BKN (75%) + Psikotes / Wawancara Pengawasan (25%)',
                'materi_skb' => ['CPOB, CDOB & Cara Produksi Pangan Olahan yang Baik (CPPOB)', 'Analisis Kimia (Kromatografi HPLC/GC) & Mikrobiologi Farmasi', 'Farmakovigilans, Keamanan Pangan & BTP Berbahaya', 'Regulasi BPOM & Penyidikan Tindak Pidana Obat/Makanan'],
                'saran_strategis' => [
                    'pesan_utama' => 'Lulusan Profesi Apoteker langsung masuk Golongan III/b. Memilih Loka POM daerah (misal Aceh Tengah, Merauke, Mimika, Belitung) berpeluang lolos 3x lebih besar dibanding Pusat Jakarta.',
                    'fokus_materi' => 'Selain farmakologi, wajib menguasai teknik analisis instrumen (HPLC, Spektrofotometri UV-Vis), standar CPOB/CDOB terbaru, serta keamanan bahan pangan (BTP).',
                    'warning_admin' => 'Pelamar Apoteker wajib menggabungkan file S1 + Profesi dalam satu PDF sesuai instruksi portal agar transkrip tidak dianggap kurang.',
                ],
            ],
            [
                'code' => 'CPNS-KEU-DJP-ANALIS-S1',
                'kode_jabatan' => 'JF-0301-KEU',
                'jabatan' => 'Penelaah Teknis Kebijakan / Analis Keuangan Negara Ahli Pertama',
                'rumpun' => 'Keuangan Negara & Perpajakan',
                'instansi' => 'Kementerian Keuangan RI (DJP / DJPb / DJPK / Setjen)',
                'unit_penempatan' => 'Kantor Pusat Kemenkeu, Kanwil & KPP/KPPN Seluruh Indonesia',
                'lokasi' => 'Jakarta & Kanwil/KPP Pratama di 34 Provinsi',
                'lokasi_detail' => ['Kantor Pusat Kemenkeu Lapangan Banteng & Gatot Subroto Jakarta', 'Kanwil & KPP Pratama Sumatera, Kalimantan, Sulawesi & Maluku/Papua', 'KPPN Perbendaharaan Daerah'],
                'wilayah' => 'Nasional',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'jenjang' => 'S1',
                'pendidikan' => 'S1 Akuntansi / Ilmu Ekonomi / Manajemen Keuangan / Administrasi Fiskal / Hukum',
                'sub_category_name' => 'Auditor & Pengawasan Keuangan',
                'kuota' => 140,
                'pelamar_est' => 5600,
                'persaingan' => 'Sangat Ketat',
                'gaji_min' => 10500000,
                'gaji_max' => 16500000,
                'komponen_penghasilan' => 'Gaji Pokok Gol. III/a + Tunjangan Kinerja Kemenkeu + Tunjangan Khusus DJP (sesuai regulasi)',
                'passing_grade' => 'TWK ≥ 65 · TIU ≥ 80 · TKP ≥ 166 (Total Min 311)',
                'target_aman_skd' => 442,
                'target_rincian' => 'TWK 110+ · TIU 150+ · TKP 186+',
                'ipk_min' => '3.25 / 4.00',
                'usia_batas' => '18 – 30/35 Tahun (sesuai formasi Kemenkeu)',
                'persyaratan_khusus' => [
                    'IPK minimal 3,25 skala 4,00 dari PTN/PTS terakreditasi Unggul/A (atau min 3,51 untuk formasi Cumlaude).',
                    'TOEFL ITP ≥ 500 atau IELTS ≥ 6.0 masih berlaku maksimal 2 tahun.',
                    'Surat Keterangan Catatan Kepolisian (SKCK) & bebas narkoba (dipenuhi saat pemberkasan kelulusan).',
                    'Bersedia tidak mengajukan pindah/mutasi sekurang-kurangnya 10 tahun sejak TMT CPNS.',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip Asli', 'Sertifikat Akreditasi Unggul/A', 'Sertifikat TOEFL ITP/IELTS Asli', 'Surat Lamaran & Pernyataan e-Materai'],
                'jenis_tes_skb' => 'CAT BKN (60%) + Psikotes Lanjutan + Wawancara & Kesamaptaan/Kesehatan',
                'materi_skb' => ['Undang-Undang Keuangan Negara, APBN & HPP Perpajakan', 'Standar Akuntansi Pemerintahan (SAP Akrual PP 71/2010)', 'Analisis Fiskal & Perencanaan Anggaran Berbasis Kinerja', 'SPIP & Pengawasan Pengelolaan Kas Negara'],
                'saran_strategis' => [
                    'pesan_utama' => 'Persaingan tertinggi nasional (1:40). Jangan mengandalkan hanya lolos passing grade (311); peserta aman biasanya tembus 435–450+ pada SKD.',
                    'fokus_materi' => 'Dominasi TIU Kuantitatif & Penalaran Logis (target 145–155) plus kuasai SAP Akrual & UU HPP/KUP secara detail untuk mengamankan nilai SKB CAT.',
                    'warning_admin' => 'Kemenkeu sangat ketat memverifikasi skor & penerbit TOEFL (umumnya menolak TOEFL abal-abal/tanpa verifikasi QR lembaga resmi).',
                ],
            ],
            [
                'code' => 'CPNS-BPK-AUDITOR-S1',
                'kode_jabatan' => 'JF-0302-AUD',
                'jabatan' => 'Pemeriksa (Auditor) Ahli Pertama',
                'rumpun' => 'Pemeriksaan & Pengawasan Keuangan Negara',
                'instansi' => 'Badan Pemeriksa Keuangan (BPK RI)',
                'unit_penempatan' => 'Auditorat Utama Keuangan Negara (AKN I–VII) & BPK Perwakilan 34 Provinsi',
                'lokasi' => 'Jakarta & Kantor BPK Perwakilan Seluruh Provinsi Indonesia',
                'lokasi_detail' => ['Kantor Pusat BPK RI Jakarta', 'BPK Perwakilan Wilayah Sumatera & Jawa', 'BPK Perwakilan Kalimantan, Sulawesi, Bali-Nusra & Papua'],
                'wilayah' => 'Pusat & 34 Ibu Kota Provinsi',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'jenjang' => 'S1',
                'pendidikan' => 'S1 Akuntansi / Manajemen / Ekonomi / Hukum / Teknik Sipil / TI',
                'sub_category_name' => 'Auditor & Pengawasan Keuangan',
                'kuota' => 210,
                'pelamar_est' => 6400,
                'persaingan' => 'Ketat',
                'gaji_min' => 9500000,
                'gaji_max' => 14800000,
                'komponen_penghasilan' => 'Gaji Pokok Gol. III/a + Tunjangan Pemeriksa BPK + Tukin Grade Jabatan',
                'passing_grade' => 'TWK ≥ 65 · TIU ≥ 80 · TKP ≥ 166 (Total Min 311)',
                'target_aman_skd' => 438,
                'target_rincian' => 'TWK 110+ · TIU 145+ · TKP 186+',
                'ipk_min' => '3.00 / 4.00',
                'usia_batas' => '18 – 35 Tahun',
                'persyaratan_khusus' => [
                    'IPK minimal 3,00 pada skala 4,00 dengan akreditasi prodi minimal B/Baik Sekali.',
                    'Sertifikat TOEFL ITP/Prediction ≥ 450 atau setara (cek surat edaran BPK tiap periode).',
                    'Bersedia melaksanakan tugas pemeriksaan lapangan ke seluruh daerah di Indonesia.',
                    'Tidak terikat hubungan kerja/ikatan dinas serta bersedia mengabdi minimal 10 tahun.',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip Asli', 'Sertifikat Bahasa Inggris', 'Sertifikat Akreditasi Kampus/Prodi', 'Surat Lamaran & Pernyataan e-Materai'],
                'jenis_tes_skb' => 'CAT BKN + Tes Psikologi & Wawancara Teknis BPK',
                'materi_skb' => ['Standar Pemeriksaan Keuangan Negara (SPKN)', 'Akuntansi Pemerintahan (SAP) & Audit Sektor Publik (3E)', 'Audit Investigatif & Sistem Pengendalian Intern Pemerintah (SPIP)', 'Hukum Keuangan Negara & Pengadaan Barang/Jasa'],
                'saran_strategis' => [
                    'pesan_utama' => 'Formasi BPK Perwakilan Kalimantan, Sulawesi, atau Maluku memiliki kuota cukup besar dengan skor batas SKB yang lebih moderat dibanding DKI Jakarta/Jabar.',
                    'fokus_materi' => 'Pahami perbedaan LRA (basis kas) vs LO (basis akrual), jenis opini BPK (WTP, WDP, TW, TMP), serta prinsip audit Ekonomi-Efisiensi-Efektivitas (3E).',
                    'warning_admin' => 'Jangan salah mengunggah akreditasi universitas bila pengumuman meminta akreditasi program studi pada tahun kelulusan.',
                ],
            ],
            [
                'code' => 'CPNS-BPK-AUDITOR-CUMLAUDE',
                'kode_jabatan' => 'JF-0302-CML',
                'jabatan' => 'Pemeriksa (Auditor) Ahli Pertama — Jalur Lulusan Terbaik (Cumlaude)',
                'rumpun' => 'Pemeriksaan Keuangan Negara (Formasi Khusus)',
                'instansi' => 'Badan Pemeriksa Keuangan (BPK RI)',
                'unit_penempatan' => 'Auditorat Keuangan Negara Pusat & Perwakilan Prioritas',
                'lokasi' => 'Jakarta & Ibu Kota Provinsi',
                'lokasi_detail' => ['Kantor Pusat BPK RI Jakarta', 'BPK Perwakilan Wilayah Jawa & Luar Jawa'],
                'wilayah' => 'Nasional',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Lulusan Terbaik (Cumlaude)',
                'jenjang' => 'S1',
                'pendidikan' => 'S1 Akuntansi / Hukum / Manajemen (PTN/PTS Terakreditasi Unggul / A)',
                'sub_category_name' => 'Auditor & Pengawasan Keuangan',
                'kuota' => 35,
                'pelamar_est' => 540,
                'persaingan' => 'Sedang',
                'gaji_min' => 9500000,
                'gaji_max' => 14800000,
                'komponen_penghasilan' => 'Sama dengan Jalur Umum (Gol. III/a + Tunjangan Pemeriksa BPK)',
                'passing_grade' => 'Khusus Cumlaude: Total SKD ≥ 311 DAN TIU ≥ 85 (Tanpa batas min TWK/TKP)',
                'target_aman_skd' => 418,
                'target_rincian' => 'Fokus TIU 140+ & Skor Total > 418',
                'ipk_min' => '3.51 / 4.00 (Predikat Dengan Pujian / Cumlaude)',
                'usia_batas' => '18 – 35 Tahun',
                'persyaratan_khusus' => [
                    'WAJIB memiliki keterangan lulus "Dengan Pujian / Cumlaude" tercantum resmi pada Ijazah atau Transkrip Nilai (bukan surat keterangan biasa).',
                    'Perguruan Tinggi dalam negeri DAN Program Studi keduanya WAJIB terakreditasi A / Unggul saat kelulusan.',
                    'Untuk lulusan luar negeri wajib melampirkan penyetaraan ijazah + SK predikat Cumlaude dari Kemendiktisaintek.',
                ],
                'dokumen_wajib' => ['Ijazah & Transkrip bertuliskan Cumlaude/Pujian', 'Bukti Akreditasi A/Unggul Universitas & Prodi', 'TOEFL / Bahasa Inggris', 'e-KTP & Surat Pernyataan e-Materai'],
                'jenis_tes_skb' => 'CAT BKN + Tes Psikologi & Wawancara',
                'materi_skb' => ['SPKN & Jenis Pemeriksaan Keuangan/Kinerja/DTT', 'Akuntansi Akrual Sektor Publik', 'Audit Forensik & Tindak Lanjut Rekomendasi BPK'],
                'saran_strategis' => [
                    'pesan_utama' => 'Jika ijazah/transkrip Anda bertuliskan "Dengan Pujian" DAN kampus + prodi berakreditasi Unggul/A, jalur ini jauh lebih strategis (rasio ~1:15 vs ~1:30 di jalur umum).',
                    'fokus_materi' => 'Ingat aturan khusus Cumlaude: TIU minimal 85 (lebih tinggi 5 poin dari jalur umum), sementara TWK & TKP dihitung akumulatif menuju total skor!',
                    'warning_admin' => 'Pelamar paling sering gagal administrasi di formasi ini karena hanya Prodi yang akreditasi A sementara Universitas masih B, atau kata "Dengan Pujian" tidak tercetak di ijazah/transkrip.',
                ],
            ],
            [
                'code' => 'CPNS-KEMENKES-PERAWAT-S1',
                'kode_jabatan' => 'JF-0201-KES',
                'jabatan' => 'Perawat Ahli Pertama',
                'rumpun' => 'Pelayanan Keperawatan Rumah Sakit',
                'instansi' => 'Kementerian Kesehatan RI',
                'unit_penempatan' => 'IGD, ICU/ICCU, Kamar Bedah & Rawat Inap RS Vertikal Kemenkes',
                'lokasi' => 'RS Vertikal Kemenkes Seluruh Indonesia',
                'lokasi_detail' => ['RSUP Persahabatan, RS Fatmawati & RS Kanker Dharmais Jakarta', 'RSUP Dr. Kariadi Semarang & RSUP Dr. M. Djamil Padang', 'RSUP Prof. Kandou Manado & RSUP Dr. Johannes Leimena Ambon'],
                'wilayah' => 'Nasional (RS Vertikal)',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'jenjang' => 'S1 + Profesi Ners',
                'pendidikan' => 'Profesi Ners (S1 Keperawatan + Ners)',
                'sub_category_name' => 'S1 Keperawatan',
                'kuota' => 180,
                'pelamar_est' => 3900,
                'persaingan' => 'Sedang',
                'gaji_min' => 7200000,
                'gaji_max' => 10400000,
                'komponen_penghasilan' => 'Gaji Pokok Gol. III/b + Remunerasi BLU Rumah Sakit + Tunjangan Fungsional Ners',
                'passing_grade' => 'TWK ≥ 65 · TIU ≥ 80 · TKP ≥ 166 (Total Min 311)',
                'target_aman_skd' => 408,
                'target_rincian' => 'TWK 95+ · TIU 130+ · TKP 185+',
                'ipk_min' => '2.75 (S1) & 3.00 (Profesi Ners)',
                'usia_batas' => '18 – 35 Tahun',
                'persyaratan_khusus' => [
                    'WAJIB melampirkan Ijazah & Transkrip S1 Keperawatan sekaligus Profesi Ners.',
                    'STR Perawat Aktif yang masih berlaku (STR seumur hidup diterima).',
                    'Diutamakan memiliki sertifikat BTCLS / PPGD yang masih berlaku untuk penempatan layanan kritis (IGD/ICU).',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip S1 + Profesi Ners', 'STR Perawat Aktif', 'Akreditasi Kampus/Prodi', 'Surat Lamaran e-Materai'],
                'jenis_tes_skb' => '100% CAT BKN Substansi Keperawatan (Bobot 60%)',
                'materi_skb' => ['Asuhan Keperawatan Medikal Bedah & Gawat Darurat (Triase)', 'Kode Etik Keperawatan & 6 Sasaran Keselamatan Pasien', 'Keperawatan Anak, Maternitas, Jiwa & Komunitas', 'UU Kesehatan No. 17 Tahun 2023 & PPI RS'],
                'saran_strategis' => [
                    'pesan_utama' => 'Profesi Ners berhak masuk Golongan III/b. RS Vertikal wilayah Timur (Ambon, Kupang, Manado, Makassar) sering memberi peluang sangat tinggi bagi peserta dengan SKD ≥ 400.',
                    'fokus_materi' => 'Kuasai kasus prioritas gawat darurat (ABCDE, kode triase), 6 sasaran keselamatan pasien (SKP), serta komunikasi SBAR.',
                    'warning_admin' => 'Pastikan kedua transkrip (S1 dan Profesi Ners) digabung dalam 1 PDF jika portal hanya menyediakan 1 kolom unggah.',
                ],
            ],
            [
                'code' => 'CPNS-KEMENKES-ANESTESI-D4',
                'kode_jabatan' => 'JF-0205-ANS',
                'jabatan' => 'Penata Anestesi Ahli Pertama',
                'rumpun' => 'Pelayanan Medis Operatif & Anestesiologi',
                'instansi' => 'Kementerian Kesehatan RI / RSUD Pemerintah Provinsi',
                'unit_penempatan' => 'Instalasi Bedah Sentral (IBS) & Ruang Pemulihan RS Vertikal / RSUD',
                'lokasi' => 'RSUP Kemenkes & RSUD Tipe A/B di Berbagai Provinsi',
                'lokasi_detail' => ['RSUP Vertikal Jawa & Sumatera', 'RSUD Provinsi Kalimantan, Sulawesi & Bali-Nusra'],
                'wilayah' => 'Nasional',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'jenjang' => 'D4 / Sarjana Terapan',
                'pendidikan' => 'D4 / Sarjana Terapan Keperawatan Anestesiologi / Penata Anestesi',
                'sub_category_name' => 'D4 Anastesi',
                'kuota' => 54,
                'pelamar_est' => 890,
                'persaingan' => 'Peluang Tinggi (1:16)',
                'gaji_min' => 7100000,
                'gaji_max' => 9800000,
                'komponen_penghasilan' => 'Gaji Pokok Gol. III/a + Jasa Pelayanan Tindakan Kamar Operasi + Tunjangan Risiko/Nakes',
                'passing_grade' => 'TWK ≥ 65 · TIU ≥ 80 · TKP ≥ 166 (Total Min 311)',
                'target_aman_skd' => 398,
                'target_rincian' => 'TWK 90+ · TIU 125+ · TKP 183+',
                'ipk_min' => '2.75 / 4.00',
                'usia_batas' => '18 – 35 Tahun',
                'persyaratan_khusus' => [
                    'Wajib memiliki Ijazah D4/Sarjana Terapan Keperawatan Anestesiologi yang linier.',
                    'Wajib memiliki STR Penata Anestesi aktif saat pendaftaran.',
                    'Sehat jasmani, tidak buta warna, dan siap jaga on-call kamar operasi.',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip D4 Anestesi', 'STR Penata Anestesi Aktif', 'Bukti Akreditasi Prodi', 'Surat Lamaran e-Materai'],
                'jenis_tes_skb' => '100% CAT BKN Substansi Kepenataan Anestesi',
                'materi_skb' => ['Asuhan Kepenataan Pra, Intra & Pasca Anestesi (Aldrete/Bromage Score)', 'Manajemen Jalan Napas (Airway) & Resusitasi Jantung Paru', 'Farmakologi Agen Induksi, Pelumpuh Otot & Gas Inhalasi', 'Sterilitas & Keselamatan Pasien Kamar Operasi (Surgical Safety Checklist)'],
                'saran_strategis' => [
                    'pesan_utama' => 'Salah satu formasi nakes dengan keketatan paling sehat (1:16) karena lulusan D4 Keperawatan Anestesiologi masih terbatas. Lolos PG saja sering sudah masuk 3x formasi di beberapa RSUD luar Jawa.',
                    'fokus_materi' => 'Fokuskan pada skoring pra-anestesi ASA, monitoring pasca anestesi (Aldrete & Bromage), klasifikasi Mallampati, serta antidotum obat anestesi.',
                    'warning_admin' => 'Jangan tertukar antara STR Perawat biasa dengan STR Penata Anestesi; pastikan sesuai nomenklatur jabatan yang dilamar.',
                ],
            ],
            [
                'code' => 'CPNS-KEJAKSAAN-JAKSA-S1',
                'kode_jabatan' => 'JF-0401-HKM',
                'jabatan' => 'Calon Jaksa (Ahli Pertama Jaksa)',
                'rumpun' => 'Penegakan Hukum & Peradilan',
                'instansi' => 'Kejaksaan Agung Republik Indonesia',
                'unit_penempatan' => 'Kejaksaan Tinggi & Kejaksaan Negeri Seluruh Indonesia',
                'lokasi' => 'Seluruh Kejaksaan Negeri Kabupaten/Kota & Kejati Provinsi',
                'lokasi_detail' => ['Penempatan Nasional berdasarkan formasi Kejaksaan Agung RI (Penempatan awal di Kejari/Cabjari seluruh Indonesia)'],
                'wilayah' => 'Seluruh Indonesia',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'jenjang' => 'S1',
                'pendidikan' => 'S1 Ilmu Hukum / Hukum',
                'sub_category_name' => 'Hukum & Peradilan',
                'kuota' => 650,
                'pelamar_est' => 19500,
                'persaingan' => 'Ketat',
                'gaji_min' => 7600000,
                'gaji_max' => 11900000,
                'komponen_penghasilan' => 'Gaji Pokok Gol. III/a + Tunjangan Kinerja Kejaksaan + Tunjangan Fungsional Jaksa (setelah PPPJ)',
                'passing_grade' => 'TWK ≥ 65 · TIU ≥ 80 · TKP ≥ 166 (Total Min 311)',
                'target_aman_skd' => 424,
                'target_rincian' => 'TWK 105+ · TIU 135+ · TKP 185+',
                'ipk_min' => '3.00 / 4.00',
                'usia_batas' => 'Maksimal 27 Tahun (syarat khusus Calon Jaksa, cek edaran resmi)',
                'persyaratan_khusus' => [
                    'Batas usia umumnya maksimal 27 tahun saat pendaftaran (lebih ketat dari CPNS biasa!).',
                    'Belum pernah menikah dan bersedia tidak menikah sampai selesai Pendidikan & Pelatihan Pembentukan Jaksa (PPPJ).',
                    'Tinggi badan minimal (Laki-laki ±160 cm / Perempuan ±155 cm), postur proporsional, tidak bertato/bertindik (pria), tidak buta warna.',
                    'TOEFL ≥ 450 & menguasai dasar komputer/hukum acara.',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip S1 Ilmu Hukum', 'Surat Keterangan Belum Menikah', 'Surat Keterangan Sehat/Tinggi Badan', 'Sertifikat TOEFL & Akreditasi'],
                'jenis_tes_skb' => 'CAT BKN (50%) + Psikotes, Kesehatan Jiwa/Fisik, Kesamaptaan, Beladiri & Wawancara',
                'materi_skb' => ['KUHP Nasional (UU 1/2023) & KUHAP Hukum Acara Pidana', 'Hukum Perdata, Tata Usaha Negara & Wewenang Kejaksaan (UU 11/2021)', 'Tindak Pidana Korupsi, TPPU & Restorative Justice', 'Integritas Penegak Hukum & Ketahanan Fisik'],
                'saran_strategis' => [
                    'pesan_utama' => 'Kuota Calon Jaksa termasuk terbesar setiap pembukaan CPNS, namun gugur di SKB non-CAT (fisik/kesamaptaan & kesehatan) sering terjadi. Mulai latihan fisik lari/samapta sambil mengejar SKD 420+.',
                    'fokus_materi' => 'Pahami KUHP baru (UU No. 1/2023), asas Restorative Justice Kejaksaan, dan kewenangan Jaksa Pengacara Negara (JPN).',
                    'warning_admin' => 'Cek batas usia spesifik di tanggal tutup pendaftaran serta aturan status pernikahan yang sangat krusial di Kejaksaan RI.',
                ],
            ],
            [
                'code' => 'CPNS-MA-KLERK-S1',
                'kode_jabatan' => 'JF-0402-MA',
                'jabatan' => 'Klerek - Analis Perkara Peradilan (Calon Hakim)',
                'rumpun' => 'Kekuasaan Kehakiman & Peradilan',
                'instansi' => 'Mahkamah Agung Republik Indonesia',
                'unit_penempatan' => 'Pengadilan Negeri, Pengadilan Agama, PTUN & Dilmil Seluruh Indonesia',
                'lokasi' => 'Seluruh Indonesia (Pengadilan Tingkat Pertama di Kab/Kota)',
                'lokasi_detail' => ['Peradilan Umum (PN Kelas IA/IB/II)', 'Peradilan Agama (PA Kelas IA/IB/II)', 'Peradilan Tata Usaha Negara (PTUN)'],
                'wilayah' => 'Seluruh Indonesia',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'jenjang' => 'S1',
                'pendidikan' => 'S1 Ilmu Hukum / Hukum / Hukum Ekonomi Syariah / Hukum Keluarga Islam',
                'sub_category_name' => 'Hukum & Peradilan',
                'kuota' => 820,
                'pelamar_est' => 21000,
                'persaingan' => 'Sedang–Ketat',
                'gaji_min' => 7500000,
                'gaji_max' => 11500000,
                'komponen_penghasilan' => 'Gaji Pokok Gol. III/a + Tukin Mahkamah Agung + Remunerasi Cakim (setelah diangkat Hakim naik signifikan)',
                'passing_grade' => 'TWK ≥ 65 · TIU ≥ 80 · TKP ≥ 166 (Total Min 311)',
                'target_aman_skd' => 416,
                'target_rincian' => 'TWK 102+ · TIU 134+ · TKP 184+',
                'ipk_min' => '2.75 – 3.00 / 4.00',
                'usia_batas' => '18 – 35 Tahun',
                'persyaratan_khusus' => [
                    'IPK minimal 2,75 (untuk PTN/PTS akreditasi sesuai ketentuan MA RI) dari prodi linier Ilmu Hukum atau Syariah.',
                    'Mampu mengoperasikan sistem peradilan elektronik (e-Court / SIPP).',
                    'Bersedia ditempatkan di satuan kerja pengadilan seluruh wilayah NKRI.',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip Asli', 'Bukti Akreditasi Kampus & Prodi', 'Surat Lamaran ke Ketua Mahkamah Agung e-Materai'],
                'jenis_tes_skb' => 'CAT BKN + Psikotes & Wawancara Substansi Hukum/Integritas Hakim',
                'materi_skb' => ['Hukum Acara Perdata (HIR/RBg) & Hukum Acara Pidana (KUHAP)', 'Hukum Acara PTUN & Peradilan Agama (Kompilasi Hukum Islam)', 'UU Kekuasaan Kehakiman & Kode Etik Pedoman Perilaku Hakim (KEPPH)', 'Digitalisasi Peradilan (e-Court & e-Berpadu)'],
                'saran_strategis' => [
                    'pesan_utama' => 'Dengan kuota besar (>800 kursi), Analis Perkara Peradilan menjadi pintu resmi rekrutmen Calon Hakim dengan tingkat serapan luas.',
                    'fokus_materi' => 'Bedakan kompetensi absolut vs relatif tiap lingkungan peradilan (PN vs PA vs PTUN) serta kuasai pembuktian dalam hukum acara.',
                    'warning_admin' => 'Lulusan Syariah (S.H. dari UIN/IAIN) pastikan memilih formasi yang spesifik mencantumkan prodi Hukum Ekonomi Syariah/Ahwal Syakhshiyyah agar linier.',
                ],
            ],
            [
                'code' => 'CPNS-KUMHAM-IMIGRASI-S1',
                'kode_jabatan' => 'JF-0405-IMG',
                'jabatan' => 'Analis & Pemeriksa Keimigrasian Ahli Pertama / Pemula',
                'rumpun' => 'Keimigrasian, Lintas Batas & Penegakan Hukum',
                'instansi' => 'Kementerian Imigrasi dan Pemasyarakatan RI',
                'unit_penempatan' => 'Kantor Imigrasi (Kanim), Tempat Pemeriksaan Imigrasi (TPI Bandara/Pelabuhan/PLBN)',
                'lokasi' => '34 Kanwil & 126 Kantor Imigrasi/TPI se-Indonesia (Penempatan sesuai domisili/kanwil)',
                'lokasi_detail' => ['Bandara Internasional (Soetta, Ngurah Rai, Kualanamu, Juanda, Hasanuddin)', 'Kantor Imigrasi Daerah & PLBN Perbatasan Darat', 'Rumah Detensi Imigrasi (Rudenim)'],
                'wilayah' => 'Sesuai Wilayah Kanwil yang Dilamar',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'jenjang' => 'S1 / SMA',
                'pendidikan' => 'S1 Hukum / Hubungan Internasional / TI / Semua Jurusan (Ahli Pertama) atau SMA Sederajat (Pemula)',
                'sub_category_name' => 'Keimigrasian & Pemasyarakatan',
                'kuota' => 450,
                'pelamar_est' => 14200,
                'persaingan' => 'Ketat',
                'gaji_min' => 6200000,
                'gaji_max' => 9600000,
                'komponen_penghasilan' => 'Gaji Pokok + Tukin Kementerian Imigrasi & Pemasyarakatan + Tunjangan Shift TPI',
                'passing_grade' => 'TWK ≥ 65 · TIU ≥ 80 · TKP ≥ 166 (Total Min 311)',
                'target_aman_skd' => 418,
                'target_rincian' => 'TWK 100+ · TIU 135+ · TKP 184+',
                'ipk_min' => '2.75 (S1) / Nilai Ijazah Rata-rata 7.0 (SLTA)',
                'usia_batas' => '18–28 Thn (SLTA/Pemula) · 18–35 Thn (S1)',
                'persyaratan_khusus' => [
                    'Khusus formasi SLTA (Penjaga Tahanan / Pemeriksa Pemula): usia maksimal umumnya 28 tahun dan berdomisili sesuai KTP Kanwil provinsi tujuan.',
                    'Tinggi badan minimal (Pria ≥ 165 cm, Wanita ≥ 160 cm), tidak buta warna, tidak bertato, bebas kacamata minus berat sesuai aturan.',
                    'Lulus tes kesamaptaan fisik, kesehatan, pengamatan fisik & keterampilan (PFK).',
                ],
                'dokumen_wajib' => ['e-KTP (cek syarat domisili Kanwil untuk SLTA)', 'Ijazah & Transkrip / Ijazah SMA Asli', 'Surat Keterangan Sehat mencantumkan Tinggi & Berat Badan', 'SKCK & Surat Bebas Narkoba (pemberkasan)'],
                'jenis_tes_skb' => 'CAT BKN (50%) + Kesehatan, Kesamaptaan Jasmani & Wawancara/PFK (50%)',
                'materi_skb' => ['UU No. 6 Tahun 2011 tentang Keimigrasian & Peraturan Pelaksana', 'Pengawasan Orang Asing (TIMPORA), Paspor, Visa & Izin Tinggal (ITAS/ITAP)', 'Pelayanan Publik & Hukum Administrasi Negara', 'Kesiapan Fisik Samapta (Lari 12 Menit, Push-up, Sit-up, Shuttle Run)'],
                'saran_strategis' => [
                    'pesan_utama' => 'Pemilihan Kanwil luar Jawa (seperti Papua Barat, NTT, Kaltara, Maluku Utara) sering menurunkan skor batas lolos SKD hingga 25–35 poin dibanding Kanwil DKI Jakarta / Jabar / Jatim.',
                    'fokus_materi' => 'Bobot tes fisik (Kesamaptaan + Wawancara/PFK) mencapai 50% SKB! Jangan abaikan latihan lari 12 menit sejak tahap SKD.',
                    'warning_admin' => 'Surat Keterangan Sehat WAJIB dari RS Pemerintah/Puskesmas/Klinik TNI-Polri dan mencantumkan tinggi + berat badan serta hasil pemeriksaan buta warna.',
                ],
            ],
            [
                'code' => 'CPNS-KEMENDAGRI-ANALIS-S1',
                'kode_jabatan' => 'JF-0501-PEM',
                'jabatan' => 'Analis Kebijakan Ahli Pertama',
                'rumpun' => 'Tata Kelola Pemerintahan & Kebijakan Publik',
                'instansi' => 'Kementerian Dalam Negeri & Instansi Pusat/Pemda',
                'unit_penempatan' => 'Ditjen Otda, Ditjen Bina Bangda, BSKDN & Sekretariat Jenderal',
                'lokasi' => 'Jakarta Pusat (Medan Merdeka Utara & Kalibata) & IPDN',
                'lokasi_detail' => ['Sekretariat Jenderal & Ditjen Teknis Kemendagri Jakarta', 'Badan Strategi Kebijakan Dalam Negeri (BSKDN)'],
                'wilayah' => 'Jakarta / Pusat',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'jenjang' => 'S1',
                'pendidikan' => 'S1 Ilmu Pemerintahan / Administrasi Publik / Kebijakan Publik / Hukum / Sospol',
                'sub_category_name' => 'Analis Kebijakan & Pemerintahan',
                'kuota' => 75,
                'pelamar_est' => 2600,
                'persaingan' => 'Ketat',
                'gaji_min' => 7500000,
                'gaji_max' => 10800000,
                'komponen_penghasilan' => 'Gaji Pokok Gol. III/a + Tukin Kemendagri + Tunjangan Fungsional Analis Kebijakan',
                'passing_grade' => 'TWK ≥ 65 · TIU ≥ 80 · TKP ≥ 166 (Total Min 311)',
                'target_aman_skd' => 420,
                'target_rincian' => 'TWK 105+ · TIU 135+ · TKP 185+',
                'ipk_min' => '3.00 / 4.00',
                'usia_batas' => '18 – 35 Tahun',
                'persyaratan_khusus' => [
                    'IPK minimal 3,00 skala 4,00 dari prodi terakreditasi B / Baik Sekali.',
                    'TOEFL ≥ 450 (sesuai persyaratan instansi pusat).',
                    'Memiliki kemampuan analisis riset kebijakan dan penyusunan naskah Policy Brief.',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip S1 Asli', 'Sertifikat Akreditasi Prodi', 'TOEFL / Kemampuan Bahasa Inggris', 'Surat Lamaran e-Materai'],
                'jenis_tes_skb' => 'CAT BKN (60%) + Tes Penulisan Policy Brief / Wawancara Kemendagri (40%)',
                'materi_skb' => ['Siklus Formulasi, Adopsi, Implementasi & Evaluasi Kebijakan Publik', 'Penyusunan Policy Brief, Policy Paper & Analisis Stakeholder', 'UU Pemda No. 23/2014 (Urusan Absolut, Konkuren & Otda)', 'UU ASN No. 20/2023 & Reformasi Birokrasi Tematik'],
                'saran_strategis' => [
                    'pesan_utama' => 'Persiapkan diri bukan hanya untuk SKB CAT, melainkan juga simulasi menulis Policy Brief 2–3 halaman secara cepat dan terstruktur berbasis data.',
                    'fokus_materi' => 'Hafalkan pembagian 6 Urusan Absolut Pusat vs Urusan Wajib Pelayanan Dasar Pemda, serta struktur ringkas Policy Brief (Masalah -> Bukti -> Opsi -> Rekomendasi).',
                    'warning_admin' => 'Pastikan judul jurusan di ijazah tercantum persis pada daftar kualifikasi pendidikan formasi di SSCASN.',
                ],
            ],
            [
                'code' => 'CPNS-ATRBPN-PERTANAHAN-S1',
                'kode_jabatan' => 'JF-0504-ATR',
                'jabatan' => 'Penata Pertanahan Ahli Pertama / Analis Hukum Pertanahan',
                'rumpun' => 'Agraria, Tata Ruang & Sertifikasi Elektronik',
                'instansi' => 'Kementerian Agraria dan Tata Ruang / BPN',
                'unit_penempatan' => 'Kantor Wilayah BPN Provinsi & Kantor Pertanahan (Kantah) Kab/Kota',
                'lokasi' => 'Pusat & Kantor Pertanahan Kab/Kota di Seluruh Provinsi Indonesia',
                'lokasi_detail' => ['Kantor Wilayah BPN di 34 Provinsi', 'Kantor Pertanahan Kabupaten/Kota seluruh Indonesia'],
                'wilayah' => 'Nasional (Kantah Kab/Kota)',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'jenjang' => 'S1',
                'pendidikan' => 'S1 Hukum / Ilmu Pertanahan / Teknik Geodesi / Perencanaan Wilayah & Kota (PWK)',
                'sub_category_name' => 'Analis Kebijakan & Pemerintahan',
                'kuota' => 240,
                'pelamar_est' => 5800,
                'persaingan' => 'Sedang',
                'gaji_min' => 7000000,
                'gaji_max' => 10200000,
                'komponen_penghasilan' => 'Gaji Pokok Gol. III/a + Tukin Kementerian ATR/BPN + Insentif PTSL',
                'passing_grade' => 'TWK ≥ 65 · TIU ≥ 80 · TKP ≥ 166 (Total Min 311)',
                'target_aman_skd' => 408,
                'target_rincian' => 'TWK 100+ · TIU 130+ · TKP 182+',
                'ipk_min' => '2.75 / 4.00',
                'usia_batas' => '18 – 35 Tahun',
                'persyaratan_khusus' => [
                    'IPK minimal 2,75 pada skala 4,00 dari perguruan tinggi terakreditasi BAN-PT.',
                    'Mampu melakukan pengukuran/verifikasi data spasial atau telaah sengketa pertanahan.',
                    'Bersedia ditempatkan di Kantor Pertanahan hingga daerah 3T.',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip Asli', 'Bukti Akreditasi Prodi', 'Surat Lamaran e-Materai'],
                'jenis_tes_skb' => '100% CAT BKN Substansi Pertanahan & Tata Ruang (Bobot 60%)',
                'materi_skb' => ['UU Pokok Agraria (UUPA No. 5/1960) & Jenis Hak Atas Tanah (SHM, HGB, HGU, Hak Pakai)', 'Pendaftaran Tanah Sistematis Lengkap (PTSL) & Sertipikat Elektronik', 'Tata Ruang (RTRW/RDTR) & Pengadaan Tanah untuk Kepentingan Umum', 'Penanganan Konflik/Sengketa & Reforma Agraria'],
                'saran_strategis' => [
                    'pesan_utama' => 'Formasi ATR/BPN sangat jelas dan adil karena mayoritas SKB menggunakan 100% CAT BKN tanpa subjektivitas tes tambahan. Memilih Kantah kabupaten luar kota besar memberi peluang lolos sangat tinggi.',
                    'fokus_materi' => 'Pahami batas jangka waktu HGB (30+20+30 thn), HGU (35+25+35 thn), Hak Pakai, serta transformasi Sertipikat Tanah Elektronik (Permen ATR/BPN 3/2023).',
                    'warning_admin' => 'Cek nama kabupaten/kota penempatan yang tertera sebelum finalisasi resume karena tidak bisa diubah setelah submit.',
                ],
            ],
            [
                'code' => 'CPNS-OIKN-DISABILITAS-PRAKOM',
                'kode_jabatan' => 'JF-0109-IKN',
                'jabatan' => 'Pranata Komputer Ahli Pertama — Formasi Khusus Disabilitas / IKN',
                'rumpun' => 'Transformasi Digital & Pemerintahan Kota Cerdas (IKN)',
                'instansi' => 'Otorita Ibu Kota Nusantara / K/L Penempatan IKN & Wilayah Kalimantan',
                'unit_penempatan' => 'Kedeputian Transformasi Hijau & Digital OIKN / Kementerian Pusat di KIPP Nusantara',
                'lokasi' => 'Ibu Kota Nusantara (Penajam Paser Utara, Kalimantan Timur) & Kalimantan',
                'lokasi_detail' => ['Kawasan Inti Pusat Pemerintahan (KIPP) IKN Nusantara', 'Kantor Pendukung Balikpapan / Samarinda'],
                'wilayah' => 'IKN Nusantara & Kalimantan',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Penyandang Disabilitas / Afirmasi IKN',
                'jenjang' => 'S1',
                'pendidikan' => 'S1 Teknik Informatika / Sistem Informasi / Teknik Komputer',
                'sub_category_name' => 'S1 Teknik Informatika',
                'kuota' => 28,
                'pelamar_est' => 290,
                'persaingan' => 'Peluang Sangat Tinggi (1:10)',
                'gaji_min' => 8500000,
                'gaji_max' => 13200000,
                'komponen_penghasilan' => 'Gaji Pokok Gol. III/a + Tukin OIKN / Instansi + Tunjangan Kemahalan/Pionir IKN',
                'passing_grade' => 'Disabilitas: Total SKD ≥ 286 & TIU ≥ 60 · Putra/i Kaltim: Umum 311',
                'target_aman_skd' => 375,
                'target_rincian' => 'Penuhi TIU ≥ 60 & Kejar Total ≥ 375',
                'ipk_min' => '2.75 / 4.00',
                'usia_batas' => '18 – 35 Tahun',
                'persyaratan_khusus' => [
                    'Formasi Disabilitas WAJIB melampirkan Surat Keterangan Dokter RS Pemerintah yang menerangkan jenis & derajat kedisabilitasan + tautan video singkat aktivitas kemandirian kerja.',
                    'Formasi Khusus Putra/Putri Kalimantan wajib membuktikan lahir di Kalimantan dan/atau menamatkan SD/SMP/SMA di wilayah Kalimantan.',
                    'Bersedia bekerja secara penuh di wilayah OIKN Nusantara.',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip Asli', 'Surat Keterangan Dokter Disabilitas + Link Video (untuk Disabilitas) / Ijazah Sekolah Kalimantan (untuk Afirmasi)', 'Surat Lamaran e-Materai'],
                'jenis_tes_skb' => 'CAT BKN + Wawancara Aksesibilitas / Teknis',
                'materi_skb' => ['Smart City & Infrastruktur Digital SPBE', 'Pengelolaan Data Center & Keamanan Informasi (UU PDP)', 'Tata Kelola Aplikasi Pemerintahan Terpadu', 'UU ASN No. 20/2023 & UU No. 8/2016 Penyandang Disabilitas'],
                'saran_strategis' => [
                    'pesan_utama' => 'Formasi afirmasi IKN & kuota 2% Disabilitas nasional sering kali kuotanya bahkan masih menyisakan formasi kosong (rasio ~1:10)! Ambang batas khusus Disabilitas jauh lebih inklusif (TIU 60, Total 286, waktu ujian 130 menit bagi disabilitas netra).',
                    'fokus_materi' => 'Prioritaskan ketuntasan teknis SPBE, arsitektur data, dan keamanan aksesibilitas digital (WCAG).',
                    'warning_admin' => 'Pastikan tautan video aktivitas kerja bagi pelamar Disabilitas diset "Anyone with the link can view" dan tidak terkunci privat.',
                ],
            ],
            [
                'code' => 'CPNS-KEMENAG-PENYULUH-S1',
                'kode_jabatan' => 'JF-0601-AG',
                'jabatan' => 'Penyuluh Agama / Penghulu Ahli Pertama',
                'rumpun' => 'Layanan Keagamaan & Moderasi Beragama',
                'instansi' => 'Kementerian Agama Republik Indonesia',
                'unit_penempatan' => 'Kanwil Kemenag Provinsi, Kankemenag Kab/Kota & KUA Kecamatan',
                'lokasi' => 'KUA Kecamatan & Kankemenag Kabupaten/Kota Seluruh Indonesia',
                'lokasi_detail' => ['Kanwil Kemenag Provinsi se-Indonesia', 'Kankemenag Kabupaten/Kota & Kantor Urusan Agama (KUA) Kecamatan'],
                'wilayah' => 'Seluruh Kecamatan Indonesia',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'jenjang' => 'S1',
                'pendidikan' => 'S1 Hukum Keluarga Islam / Bimbingan Penyuluhan Islam / Komunikasi Penyiaran Islam / Teologi / Agama Linier',
                'sub_category_name' => 'Analis Kebijakan & Pemerintahan',
                'kuota' => 520,
                'pelamar_est' => 11400,
                'persaingan' => 'Sedang',
                'gaji_min' => 6200000,
                'gaji_max' => 8800000,
                'komponen_penghasilan' => 'Gaji Pokok Gol. III/a + Tukin Kementerian Agama + Tunjangan Fungsional',
                'passing_grade' => 'TWK ≥ 65 · TIU ≥ 80 · TKP ≥ 166 (Total Min 311)',
                'target_aman_skd' => 395,
                'target_rincian' => 'TWK 100+ · TIU 115+ · TKP 182+',
                'ipk_min' => '2.75 / 4.00',
                'usia_batas' => '18 – 35 Tahun',
                'persyaratan_khusus' => [
                    'Formasi Penghulu khusus berjenis kelamin laki-laki dan beragama Islam serta mampu membaca kitab/Al-Qur’an dengan baik.',
                    'IPK minimal 2,75 dari PTKIN/PTKI/PTU terakreditasi.',
                    'Menguasai prinsip Moderasi Beragama & tata laksana bimbingan keluarga/masyarakat.',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip S1 Asli', 'Bukti Akreditasi PT/Prodi', 'Surat Pernyataan Komitmen Moderasi Beragama e-Materai'],
                'jenis_tes_skb' => 'CAT Kemenag + Tes Praktik/Wawancara Baca Kitab/Moderasi Beragama',
                'materi_skb' => ['4 Indikator Moderasi Beragama (Komitmen Kebangsaan, Toleransi, Anti-Kekerasan, Akomodatif Budaya Lokal)', 'UU Perkawinan, Kompilasi Hukum Islam & Manajemen KUA', 'Bimbingan Penyuluhan Masyarakat & Kerukunan Umat Beragama', 'UU ASN No. 20/2023 & Etika Pelayanan Publik'],
                'saran_strategis' => [
                    'pesan_utama' => 'Kuota besar tersebar sampai level Kankemenag Kabupaten membuat sebaran persaingan sangat merata (banyak kabupaten hanya ~1:12 s.d 1:18).',
                    'fokus_materi' => 'Pada SKB Kemenag, porsi Moderasi Beragama & Wawasan Kebangsaan sangat dominan baik di tes CAT maupun wawancara praktik.',
                    'warning_admin' => 'Perhatikan syarat khusus jenis kelamin untuk Penghulu vs terbuka untuk Penyuluh Agama agar tidak salah pilih formasi.',
                ],
            ],
            [
                'code' => 'PPPK-KEMENSOS-OPSR-UMUM',
                'kode_jabatan' => 'PPPK-0701-SR',
                'jabatan' => 'Operator Layanan Operasional / Tenaga Kependidikan Sekolah Rakyat',
                'rumpun' => 'Pendidikan & Pemberdayaan Sosial Terpadu',
                'instansi' => 'Kementerian Sosial RI / Pemerintah Daerah',
                'unit_penempatan' => 'Sekolah Rakyat Terintegrasi & Sentra Layanan Kemensos Daerah',
                'lokasi' => 'Lokasi Sentra Kemensos & Sekolah Rakyat Daerah di 38 Provinsi',
                'lokasi_detail' => ['Sentra Terpadu & Sekolah Rakyat Regional Jawa', 'Sekolah Rakyat Wilayah Sumatera, Kalimantan, Sulawesi & Indonesia Timur'],
                'wilayah' => 'Nasional / Daerah',
                'jalur' => 'PPPK',
                'jenis_formasi' => 'PPPK Teknis',
                'jenjang' => 'D3 / S1',
                'pendidikan' => 'D3 / S1 Administrasi Pendidikan / Informatika / Manajemen / Kependidikan / Sederajat',
                'sub_category_name' => 'Operator Sekolah Rakyat',
                'kuota' => 120,
                'pelamar_est' => 1650,
                'persaingan' => 'Sedang (1:14)',
                'gaji_min' => 5200000,
                'gaji_max' => 7400000,
                'komponen_penghasilan' => 'Gaji PPPK Gol. VII/IX + Tunjangan Kinerja Kemensos / TPP Daerah',
                'passing_grade' => 'Sistem Peringkat Terbaik (Nilai Ambang Batas Kompetensi Teknis + Manajerial/Sosio ≥ 117 + Wawancara ≥ 24)',
                'target_aman_skd' => 520,
                'target_rincian' => 'Teknis 320+ · Manajerial+Sosio 165+ · Wawancara 35+',
                'ipk_min' => '2.50 / 4.00',
                'usia_batas' => '20 – 57 Tahun (1 tahun sebelum batas usia pensiun jabatan)',
                'persyaratan_khusus' => [
                    'Memiliki pengalaman kerja yang relevan minimal 2 (dua) tahun di bidang administrasi kependidikan/layanan sosial yang dibuktikan dengan Surat Keterangan Pengalaman Kerja ditandatangani pimpinan unit.',
                    'Mampu mengoperasikan aplikasi pendataan siswa/DTKS, persuratan digital, serta tata kelola asrama/sekolah rakyat.',
                    'Aktif bekerja di instansi pemerintah / terdata pada pangkalan data non-ASN (untuk jalur prioritas PPPK sesuai juknis BKN).',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip Asli', 'Surat Keterangan Pengalaman Kerja Min. 2 Tahun (tanda tangan basah/TTE + stempel)', 'Surat Keterangan Aktif Bekerja Terus-Menerus', 'Surat Lamaran e-Materai'],
                'jenis_tes_skb' => 'Seleksi Kompetensi CAT BKN (Teknis 90, Manajerial 25, Sosiokultural 20, Wawancara 10 soal)',
                'materi_skb' => ['Administrasi Pendataan Pendidikan & Bansos Terpadu', 'Pengelolaan Sarana Prasarana & Kearsipan Digital (SRIKANDI)', 'Kompetensi Manajerial (Integritas, Kerja Sama, Pelayanan Publik)', 'Kompetensi Sosio-Kultural & Pelayanan Ramah Anak Inklusif'],
                'saran_strategis' => [
                    'pesan_utama' => 'Pada PPPK tidak ada SKD-SKB terpisah; seluruh nilai (Teknis + Manajerial + Sosio-Kultural + Wawancara) digabung sekali tes! Manfaatkan pengalaman kerja operasional sekolah/administrasi sosial untuk meraup skor tinggi pada studi kasus Teknis.',
                    'fokus_materi' => 'Setiap jawaban terbaik pada Manajerial/Sosio/Wawancara bernilai 4 poin (bukan 5 seperti TKP); hindari opsi ragu-ragu dan pilih tindakan proaktif kolaboratif.',
                    'warning_admin' => '90% peserta PPPK yang gagal administrasi disebabkan Surat Keterangan Pengalaman Kerja tidak sesuai format instansi, kurang dari 2 tahun, atau tidak distempel resmi.',
                ],
            ],
            [
                'code' => 'PPPK-PEMDA-NAKES-FARMASI',
                'kode_jabatan' => 'PPPK-0204-KES',
                'jabatan' => 'Tenaga Teknis Kefarmasian (PPPK Kesehatan)',
                'rumpun' => 'Kesehatan Primer Puskesmas & RSUD Daerah',
                'instansi' => 'Pemerintah Kabupaten / Kota (Dinas Kesehatan, RSUD & Puskesmas)',
                'unit_penempatan' => 'Puskesmas Kecamatan, Gudang Farmasi Kab/Kota & Instalasi Farmasi RSUD',
                'lokasi' => 'Puskesmas & RSUD Kabupaten/Kota Sesuai Formasi Pemda',
                'lokasi_detail' => ['Puskesmas Induk & Puskesmas Pembantu Kecamatan', 'Instalasi Farmasi Dinas Kesehatan / RSUD Daerah'],
                'wilayah' => 'Pemerintah Kabupaten/Kota',
                'jalur' => 'PPPK',
                'jenis_formasi' => 'PPPK Kesehatan',
                'jenjang' => 'D3',
                'pendidikan' => 'D3 Farmasi',
                'sub_category_name' => 'D3 Farmasi',
                'kuota' => 230,
                'pelamar_est' => 2100,
                'persaingan' => 'Peluang Tinggi (1:9)',
                'gaji_min' => 5400000,
                'gaji_max' => 7600000,
                'komponen_penghasilan' => 'Gaji PPPK Gol. VII + TPP Pemda / Jasa Pelayanan JKN Puskesmas & BLUD RSUD',
                'passing_grade' => 'Peringkat Terbaik (Manajerial+Sosio ≥ 117 · Wawancara ≥ 24 · Teknis sesuai prioritas)',
                'target_aman_skd' => 510,
                'target_rincian' => 'Teknis 315+ · Manajerial+Sosio 165+ · Wawancara 35+',
                'ipk_min' => '2.50 / 4.00',
                'usia_batas' => '20 – 57 Tahun',
                'persyaratan_khusus' => [
                    'Wajib memiliki STR TTK Aktif sesuai nomenklatur Jabatan Fungsional Kesehatan Kemenkes.',
                    'Memiliki pengalaman kerja minimal 2 tahun di fasilitas pelayanan kesehatan (Puskesmas, RS, Klinik) yang dibuktikan surat keterangan pimpinan Fasyankes.',
                    'Prioritas penempatan bagi tenaga non-ASN aktif pada fasilitas kesehatan Pemda terkait.',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip D3 Farmasi', 'STR TTK Aktif', 'Surat Pengalaman Kerja & Aktif Bekerja di Fasyankes (min. 2 tahun)', 'Surat Pernyataan e-Materai'],
                'jenis_tes_skb' => 'CAT BKN Kompetensi Teknis Farmasi + Manajerial + Sosio + Wawancara',
                'materi_skb' => ['Pelayanan Farmasi Klinik & Konseling PIO di Puskesmas', 'Manajemen Rantai Dingin Vaksin & Obat Esensial (LPLPO)', 'Pengendalian Obat Kedaluwarsa, Narkotika-Psikotropika & BMHP', 'Kompetensi Manajerial, Sosio-Kultural & Integritas PPPK'],
                'saran_strategis' => [
                    'pesan_utama' => 'Keketatan PPPK Nakes cenderung bersahabat (~1:9). Nilai Tambahan Afirmasi pengabdian/STR 3T dan penguasaan soal Teknis Kefarmasian (450 poin maksimal) menjadi penentu mutlak ranking.',
                    'fokus_materi' => 'Pelajari alur LPLPO (Laporan Pemakaian dan Lembar Permintaan Obat) Puskesmas, suhu VVM vaksin, dan Permenkes No. 74/2016 Standar Kefarmasian di Puskesmas.',
                    'warning_admin' => 'Pastikan STR sudah tervalidasi di SISDMK Kemenkes dan sinkron dengan akun SSCASN sebelum menutup pendaftaran.',
                ],
            ],
            [
                'code' => 'PPPK-PEMDA-PRAKOM-S1',
                'kode_jabatan' => 'PPPK-0102-TI',
                'jabatan' => 'Pranata Komputer Ahli Pertama (PPPK Teknis)',
                'rumpun' => 'Digitalisasi Daerah & Diskominfo',
                'instansi' => 'Pemerintah Provinsi / Kabupaten / Kota (Diskominfo & OPD)',
                'unit_penempatan' => 'Dinas Komunikasi & Informatika, Bappeda, BKPSDM & Layanan PTSP Daerah',
                'lokasi' => 'Kantor Pemerintah Daerah Provinsi / Kabupaten / Kota',
                'lokasi_detail' => ['Diskominfo Provinsi/Kabupaten/Kota', 'Unit Pengelola SPBE & Sistem Informasi Daerah (OPD)'],
                'wilayah' => 'Pemerintah Daerah',
                'jalur' => 'PPPK',
                'jenis_formasi' => 'PPPK Teknis',
                'jenjang' => 'S1 / D4',
                'pendidikan' => 'S1 Teknik Informatika / Sistem Informasi / Ilmu Komputer',
                'sub_category_name' => 'S1 Teknik Informatika',
                'kuota' => 95,
                'pelamar_est' => 1400,
                'persaingan' => 'Sedang (1:15)',
                'gaji_min' => 5800000,
                'gaji_max' => 8200000,
                'komponen_penghasilan' => 'Gaji PPPK Gol. IX + TPP Pemda Daerah + Tunjangan Fungsional Prakom',
                'passing_grade' => 'Sistem Peringkat Terbaik (Manajerial+Sosio ≥ 117 · Wawancara ≥ 24)',
                'target_aman_skd' => 525,
                'target_rincian' => 'Teknis 325+ · Manajerial+Sosio 168+ · Wawancara 36+',
                'ipk_min' => '2.50 / 4.00',
                'usia_batas' => '20 – 57 Tahun',
                'persyaratan_khusus' => [
                    'Pengalaman kerja relevan di bidang pemrograman/pengelolaan TI minimal 2 tahun secara terus-menerus.',
                    'Memiliki kemampuan integrasi API SPLP/SPBE daerah dan pemeliharaan aplikasi layanan publik Pemda.',
                ],
                'dokumen_wajib' => ['e-KTP', 'Ijazah & Transkrip Asli S1/D4', 'Surat Pengalaman Kerja TI Min. 2 Tahun', 'Surat Keterangan Aktif Bekerja', 'Surat Lamaran e-Materai'],
                'jenis_tes_skb' => 'CAT BKN Kompetensi Teknis TI + Manajerial + Sosio + Wawancara',
                'materi_skb' => ['Pengembangan Aplikasi Web & Integrasi API Pemerintah (SPLP)', 'Arsitektur Keamanan Informasi & Satu Data Daerah', 'Pengelolaan Basis Data, Backup & Business Continuity', 'Kompetensi Manajerial, Sosio-Kultural & Wawancara PPPK'],
                'saran_strategis' => [
                    'pesan_utama' => 'Karena 90 dari 145 soal adalah Kompetensi Teknis TI (bobot maksimal 450 dari total 670 poin), peserta dengan latar belakang dev/sysadmin berpeluang mendulang skor sangat tinggi.',
                    'fokus_materi' => 'Fokuskan latihan pada soal studi kasus Teknis IT Pemerintah (SPBE, UU PDP, SQL, REST API, OWASP Top 10, & Manajemen Risiko TIK).',
                    'warning_admin' => 'Jabatan di Surat Pengalaman Kerja harus secara eksplisit menyebut tugas-tugas di bidang TI/Komputer agar diverifikasi linier.',
                ],
            ],
            [
                'code' => 'PPPK-GURU-INFORMATIKA-S1',
                'kode_jabatan' => 'PPPK-0801-GRU',
                'jabatan' => 'Guru Ahli Pertama — Guru TIK / Informatika & Bimbingan',
                'rumpun' => 'Pendidikan Menengah & Kejuruan Daerah',
                'instansi' => 'Pemerintah Provinsi / Kabupaten / Kota (Dinas Pendidikan)',
                'unit_penempatan' => 'SMPN, SMAN & SMKN Negeri Sesuai Kebutuhan Dapodik Daerah',
                'lokasi' => 'Sekolah Negeri (SMP / SMA / SMK) di Seluruh Kabupaten/Kota & Provinsi',
                'lokasi_detail' => ['SMP Negeri Kabupaten/Kota', 'SMA/SMK Negeri Pemerintah Provinsi'],
                'wilayah' => 'Dinas Pendidikan Daerah',
                'jalur' => 'PPPK',
                'jenis_formasi' => 'PPPK Guru',
                'jenjang' => 'S1 + PPG / Linieritas Dapodik',
                'pendidikan' => 'S1 Pendidikan TIK / Teknik Informatika / Sistem Informasi / Semua Prodi Pemegang Serdik Informatika',
                'sub_category_name' => 'S1 Teknik Informatika',
                'kuota' => 310,
                'pelamar_est' => 3400,
                'persaingan' => 'Peluang Tinggi (Afirmasi Serdik)',
                'gaji_min' => 5600000,
                'gaji_max' => 8600000,
                'komponen_penghasilan' => 'Gaji PPPK Gol. IX + Tunjangan Profesi Guru (TPG 1x Gaji Pokok bila bersertifikat pendidik) + Tamsil/TPP',
                'passing_grade' => 'Afirmasi 100% Kompetensi Teknis bagi Pemegang Sertifikat Pendidik (Serdik) Linier',
                'target_aman_skd' => 540,
                'target_rincian' => 'Maksimalkan SJT Pedagogik, Manajerial, Sosio & Wawancara',
                'ipk_min' => 'Terdaftar di Dapodik / Lulusan PPG Calon Guru',
                'usia_batas' => '20 – 59 Tahun',
                'persyaratan_khusus' => [
                    'Memenuhi kategori prioritas Kemendikdasmen (Guru Non-ASN terdaftar di database BKN/Dapodik minimal 2 tahun ATAU Lulusan PPG Prajabatan bersertifikat pendidik).',
                    'Kesesuaian kualifikasi ijazah dengan tabel linieritas Surat Edaran Dirjen GTK terbaru.',
                    'Pemegang Sertifikat Pendidik (Serdik) linier mendapat afirmasi nilai penuh Kompetensi Teknis (450)!',
                ],
                'dokumen_wajib' => ['e-KTP & Akun Dapodik/SIMPKB sinkron', 'Ijazah S1/D4 Terverifikasi InfoGTK', 'Sertifikat Pendidik (bila memiliki)', 'Surat Pengalaman Mengajar Kepsek/Dinas', 'Surat Pernyataan e-Materai'],
                'jenis_tes_skb' => 'CAT BKN Situational Judgement Test (SJT) Pedagogik + Manajerial + Sosio + Wawancara',
                'materi_skb' => ['Situational Judgement Test (SJT) Pembelajaran & Kelas Inklusif', 'Kurikulum Merdeka, Asesmen Formatif & Pembelajaran Mendalam (Deep Learning)', 'Kompetensi Manajerial & Sosio-Kultural Sekolah', 'Etika Profesi Guru & Pencegahan Perundungan (Anti-Bullying)'],
                'saran_strategis' => [
                    'pesan_utama' => 'Bagi pemegang Sertifikat Pendidik PPG, nilai Kompetensi Teknis otomatis 450 (100%); penentu kelulusan sepenuhnya bergantung pada skor Manajerial, Sosio-Kultural, dan Wawancara!',
                    'fokus_materi' => 'Untuk soal SJT Guru, selalu pilih opsi yang berpusat pada murid (student-centered), berbasis asesmen diagnostik, kolaboratif dengan orang tua/komite, dan bebas hukuman fisik/verbal.',
                    'warning_admin' => 'Lakukan verifikasi dan validasi (Verval) Ijazah di InfoGTK sebelum masa pendaftaran SSCASN dibuka agar data linieritas terbaca otomatis.',
                ],
            ],
        ]);
    }

    /**
     * Informasi Update Kebijakan & Timeline Resmi SSCASN 2026–2027 (Informatif + Actionable).
     */
    public static function updates2027(): array
    {
        return [
            'headline' => 'Pembaruan Kebijakan Seleksi CASN & SSCASN 2026–2027',
            'last_updated' => 'Desember 2026 · Mengacu KepmenPAN-RB No. 674/2026 & UU No. 20/2023',
            'policy_changes' => [
                [
                    'tag' => 'FORMAT SOAL SKD',
                    'title' => 'Pembaruan TIU: Penalaran Matriks 3×3 & Induktif/Analitis Kompleks',
                    'summary' => 'Pada SKD CPNS 2026–2027, ketidaksamaan gambar lama & analogi verbal sederhana digantikan oleh Penalaran Matriks 3×3, Penalaran Induktif terukur, serta Analisis Tabel Data terpadu.',
                    'action_advice' => 'Pastikan simulasi Anda tidak membuang waktu pada format soal usang. Aplikasi ini sudah mengarantina soal lama dan menyiapkan 22+ soal SVG Matriks 3×3 standar 2027.',
                    'tone' => 'primary',
                ],
                [
                    'tag' => 'VERIFIKASI ADMINISTRASI',
                    'title' => 'Kebijakan Meterai Elektronik (e-Materai) & Validasi STR/Akreditasi Otomatis',
                    'summary' => 'Sistem SSCASN kini terintegrasi lebih ketat dengan pangkalan data PDDIKTI, SIASN, dan SISDMK Kemenkes. Kesalahan penulisan NIK, status akreditasi tahun kelulusan, serta penumpukan tanda tangan pada QR e-Materai tetap menjadi penyumbang >60% status TMS.',
                    'action_advice' => 'Siapkan scan warna Ijazah + Transkrip ASLI (bukan fotokopi legalisir), pastikan tanggal SK akreditasi <= tanggal lulus, dan beri jarak antara tanda tangan basah dengan QR e-Materai.',
                    'tone' => 'warning',
                ],
                [
                    'tag' => 'STRATEGI FORMASI',
                    'title' => 'Aturan 1x Masa Pendaftaran & Seleksi PPPK Berbasis Peringkat Terbaik',
                    'summary' => 'Pelamar hanya dapat memilih 1 instansi dan 1 jabatan per periode. Kuota lulus SKD ke tahap SKB tetap dibatasi maksimal 3 (tiga) kali jumlah kebutuhan formasi per lokasi.',
                    'action_advice' => 'Jangan hanya membidik nilai ambang batas minimal (311). Gunakan target skor aman di atas untuk mengukur daya saing riil terhadap rasio pelamar tiap instansi.',
                    'tone' => 'success',
                ],
                [
                    'tag' => 'SKB TERINTEGRASI',
                    'title' => 'Pemetaan Materi Pokok SKB KemenPAN-RB + Bobot 60%',
                    'summary' => 'SKB menyumbang bobot 60% dari skor kelulusan akhir CPNS (vs SKD 40%). Kisi-kisi materi pokok diterbitkan terpusat oleh KemenPAN-RB mencakup Teknis Jabatan, Regulasi Nasional (UU ASN 20/2023, SPBE, UU PDP), dan Studi Kasus.',
                    'action_advice' => 'Dengan fitur 1 Jalur di platform ini, kunci formasi tujuan Anda agar simulasi SKD & SKB Bidang (40 Teknis + 30 Regulasi + 20 Studi Kasus) langsung menyesuaikan jabatan tersebut.',
                    'tone' => 'info',
                ],
            ],
            'timeline' => [
                ['tahap' => '1', 'fase' => 'Pengumuman & Eksplorasi Formasi SSCASN', 'estimasi' => 'Q3 – Q4 2026', 'catatan' => 'Cermati kualifikasi pendidikan linier, lokasi penempatan detail, syarat khusus (STR/TOEFL/IPK), dan rasio pesaing.'],
                ['tahap' => '2', 'fase' => 'Pendaftaran & Unggah Dokumen (sscasn.bkn.go.id)', 'estimasi' => 'Minggu 1 – 3 Seleksi', 'catatan' => 'Buat akun SSCASN, unggah swafoto, KTP, ijazah/transkrip asli, dokumen syarat khusus, dan bubuhkan e-Materai secara benar.'],
                ['tahap' => '3', 'fase' => 'Seleksi Administrasi & Masa Sanggah', 'estimasi' => 'Minggu 4 – 5', 'catatan' => 'Pantau pengumuman MS/TMS. Gunakan masa sanggah 3 hari bila terjadi kesalahan verifikator (bukan kesalahan unggah pelamar).'],
                ['tahap' => '4', 'fase' => 'Pelaksanaan SKD CAT BKN (110 Soal · 100 Menit)', 'estimasi' => 'Bulan ke-2', 'catatan' => 'Penuhi PG TWK 65, TIU 80, TKP 166 sekaligus amankan peringkat 3 besar per formasi.'],
                ['tahap' => '5', 'fase' => 'Seleksi Kompetensi Bidang (SKB CAT & Tambahan)', 'estimasi' => 'Bulan ke-3 – 4', 'catatan' => 'Bobot 60%! Hadapi CAT Teknis/Regulasi/Studi Kasus serta tes tambahan instansi (Wawancara/Praktik/Kesamaptaan).'],
                ['tahap' => '6', 'fase' => 'Integrasi Nilai SKD-SKB, Kelulusan & Usul NIP', 'estimasi' => 'Bulan ke-5', 'catatan' => 'Pengumuman kelulusan akhir, masa sanggah hasil, dan pengisian Daftar Riwayat Hidup (DRH) elektronik untuk penetapan NIP.'],
            ],
            'passing_grades' => [
                ['jalur' => 'CPNS Kebutuhan Umum', 'twk' => '65', 'tiu' => '80', 'tkp' => '166', 'total' => '311 (PG Dasar)', 'waktu' => '100 Menit'],
                ['jalur' => 'CPNS Lulusan Terbaik (Cumlaude) & Diaspora', 'twk' => 'Akumulasi', 'tiu' => '85', 'tkp' => 'Akumulasi', 'total' => '311', 'waktu' => '100 Menit'],
                ['jalur' => 'CPNS Disabilitas / Putra-Putri Papua / 3T', 'twk' => 'Akumulasi', 'tiu' => '60', 'tkp' => 'Akumulasi', 'total' => '286', 'waktu' => '100 / 130 Menit'],
                ['jalur' => 'PPPK (Teknis, Kesehatan & Guru)', 'twk' => 'Teknis (450 max)', 'tiu' => 'Man+Sos ≥ 117', 'tkp' => 'Wawancara ≥ 24', 'total' => 'Peringkat Terbaik (Max 670)', 'waktu' => '120–130 Menit'],
            ],
        ];
    }

    public static function filterMeta(): array
    {
        $catalog = self::catalog();
        return [
            'jalurs' => $catalog->pluck('jalur')->unique()->values()->all(),
            'jenjangs' => $catalog->pluck('jenjang')->unique()->values()->all(),
            'jenis_formasis' => $catalog->pluck('jenis_formasi')->unique()->values()->all(),
            'instansis' => $catalog->pluck('instansi')->unique()->sort()->values()->all(),
            'total_kuota' => (int) $catalog->sum('kuota'),
            'total_formasi' => $catalog->count(),
        ];
    }

    public static function findByCode(?string $code): ?array
    {
        if (!$code) {
            return null;
        }
        return self::catalog()->firstWhere('code', trim($code));
    }

    public static function resolveUserTarget(?User $user): ?array
    {
        if (!$user) {
            return null;
        }

        if (Schema::hasColumn('users', 'sscasn_formasi_code') && !empty($user->sscasn_formasi_code)) {
            $found = self::findByCode($user->sscasn_formasi_code);
            if ($found) {
                return $found;
            }
        }

        if (Schema::hasColumn('users', 'sscasn_formasi_snapshot') && !empty($user->sscasn_formasi_snapshot)) {
            $snap = is_array($user->sscasn_formasi_snapshot)
                ? $user->sscasn_formasi_snapshot
                : json_decode((string) $user->sscasn_formasi_snapshot, true);
            if (is_array($snap) && !empty($snap['jabatan'])) {
                $byCode = !empty($snap['code']) ? self::findByCode($snap['code']) : null;
                return $byCode ?: $snap;
            }
        }

        // Fallback: infer from preferredSubCategory if set
        if ($user->preferredSubCategory) {
            $subName = mb_strtolower(trim((string) $user->preferredSubCategory->name));
            $matched = self::catalog()->first(fn ($item) => mb_strtolower($item['sub_category_name']) === $subName);
            if ($matched) {
                return $matched;
            }
        }

        return null;
    }

    /**
     * Set target formasi on user AND automatically sync preferred_exam_mode_id + preferred_sub_category_id
     * so SKD / SKB / PPPK flows work seamlessly as One Integrated Track ("1 Jalur").
     */
    public static function assignTargetToUser(User $user, string $code): ?array
    {
        $formasi = self::findByCode($code);
        if (!$formasi) {
            return null;
        }

        if (Schema::hasColumn('users', 'sscasn_formasi_code')) {
            $user->sscasn_formasi_code = $formasi['code'];
        }
        if (Schema::hasColumn('users', 'sscasn_formasi_snapshot')) {
            $user->sscasn_formasi_snapshot = $formasi;
        }

        if (Schema::hasTable('exam_modes')) {
            $isPppk = strtoupper($formasi['jalur']) === 'PPPK';
            $primaryModeCode = $isPppk ? 'pppk' : 'skd';
            $fieldModeCode = $isPppk ? 'pppk' : 'skb';

            $primaryMode = ExamMode::query()->where('code', $primaryModeCode)->first();
            $fieldMode = ExamMode::query()->where('code', $fieldModeCode)->first();

            if ($primaryMode && Schema::hasColumn('users', 'preferred_exam_mode_id')) {
                $user->preferred_exam_mode_id = $primaryMode->id;
            }

            if ($fieldMode && Schema::hasTable('sub_categories') && !empty($formasi['sub_category_name'])) {
                $sub = SubCategory::query()
                    ->where('exam_mode_id', $fieldMode->id)
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower($formasi['sub_category_name'])])
                    ->first();

                if (!$sub) {
                    $subPayload = [
                        'exam_mode_id' => $fieldMode->id,
                        'name' => $formasi['sub_category_name'],
                        'slug' => Str::slug($fieldModeCode . '-' . $formasi['sub_category_name']),
                    ];
                    if (Schema::hasColumn('sub_categories', 'kind')) {
                        $subPayload['kind'] = 'formasi';
                    }
                    if (Schema::hasColumn('sub_categories', 'is_active')) {
                        $subPayload['is_active'] = true;
                    }
                    $sub = SubCategory::create($subPayload);
                }

                if ($sub && Schema::hasColumn('users', 'preferred_sub_category_id')) {
                    $user->preferred_sub_category_id = $sub->id;
                }
            }
        }

        $user->save();

        return $formasi;
    }
}
