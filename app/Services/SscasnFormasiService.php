<?php

namespace App\Services;

use App\Models\ExamMode;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class SscasnFormasiService
{
    /**
     * Katalog Referensi Formasi SSCASN 2027 (BKN / KemenPAN-RB) yang terhubung satu jalur
     * dengan Mode Ujian (SKD, SKB, PPPK) dan Subkategori Formasi Teknis di aplikasi.
     */
    public static function catalog(): Collection
    {
        return collect([
            [
                'code' => 'CPNS-BKN-PRAKOM-S1',
                'jabatan' => 'Pranata Komputer Ahli Pertama',
                'instansi' => 'Badan Kepegawaian Negara (BKN)',
                'lokasi' => 'Pusat & Kantor Regional BKN',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'pendidikan' => 'S1 Teknik Informatika / Sistem Informasi / Ilmu Komputer',
                'sub_category_name' => 'S1 Teknik Informatika',
                'kuota' => 64,
                'pelamar_est' => 1820,
                'gaji_min' => 7800000,
                'gaji_max' => 11200000,
                'target_aman_skd' => 425,
                'materi_skb' => ['Tata Kelola & Layanan TI (ITSM)', 'Rekayasa Perangkat Lunak & Database', 'Keamanan Siber & Jaringan', 'Sistem Pemerintahan Berbasis Elektronik (SPBE)'],
            ],
            [
                'code' => 'CPNS-KOMDIGI-PRAKOM-D3',
                'jabatan' => 'Pranata Komputer Terampil',
                'instansi' => 'Kementerian Komunikasi dan Digital',
                'lokasi' => 'Jakarta & UPT Balai Monitor',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'pendidikan' => 'D3 Manajemen Informatika / Teknik Komputer',
                'sub_category_name' => 'D3 Manajemen Informatika',
                'kuota' => 42,
                'pelamar_est' => 980,
                'gaji_min' => 6500000,
                'gaji_max' => 9100000,
                'target_aman_skd' => 410,
                'materi_skb' => ['Operasional Infrastruktur TI', 'Administrasi Basis Data', 'Troubleshooting Jaringan & Hardware', 'Dokumentasi Sistem Informasi'],
            ],
            [
                'code' => 'CPNS-KEMENKES-ASAPOTEKER-D3',
                'jabatan' => 'Asisten Apoteker Terampil (Tenaga Teknis Kefarmasian)',
                'instansi' => 'Kementerian Kesehatan RI (RS Vertikal)',
                'lokasi' => 'RSUP Nasional & Daerah',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'pendidikan' => 'D3 Farmasi',
                'sub_category_name' => 'D3 Farmasi',
                'kuota' => 115,
                'pelamar_est' => 2450,
                'gaji_min' => 6400000,
                'gaji_max' => 8900000,
                'target_aman_skd' => 405,
                'materi_skb' => ['Pelayanan Kefarmasian & Resep', 'Pengelolaan Sediaan Farmasi & BMHP', 'Farmakologi Dasar & Dosis', 'Regulasi Kesehatan & Keselamatan Pasien'],
            ],
            [
                'code' => 'CPNS-BPOM-PFM-S1',
                'jabatan' => 'Pengawas Farmasi dan Makanan Ahli Pertama',
                'instansi' => 'Badan Pengawas Obat dan Makanan (BPOM)',
                'lokasi' => 'Pusat & Balai Besar POM Seluruh Indonesia',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'pendidikan' => 'Profesi Apoteker / S1 Farmasi / Kimia / Biologi',
                'sub_category_name' => 'D3 Farmasi',
                'kuota' => 90,
                'pelamar_est' => 2790,
                'gaji_min' => 8100000,
                'gaji_max' => 11800000,
                'target_aman_skd' => 428,
                'materi_skb' => ['CPOB, CDOB & Regulasi Pengawasan Obat', 'Analisis Kimia & Mikrobiologi Farmasi', 'Farmakovigilans & Keamanan Pangan', 'Tindak Pidana Bidang Obat & Makanan'],
            ],
            [
                'code' => 'CPNS-KEMENKES-PERAWAT-S1',
                'jabatan' => 'Perawat Ahli Pertama',
                'instansi' => 'Kementerian Kesehatan RI',
                'lokasi' => 'RS Vertikal Kemenkes',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'pendidikan' => 'Profesi Ners / S1 Keperawatan',
                'sub_category_name' => 'S1 Keperawatan',
                'kuota' => 180,
                'pelamar_est' => 3900,
                'gaji_min' => 7200000,
                'gaji_max' => 10400000,
                'target_aman_skd' => 408,
                'materi_skb' => ['Asuhan Keperawatan Medikal Bedah & Gawat Darurat', 'Etika Keperawatan & Keselamatan Pasien', 'Keperawatan Anak, Maternitas & Komunitas', 'UU Kesehatan No. 17 Tahun 2023'],
            ],
            [
                'code' => 'CPNS-KEMENKES-ANESTESI-D4',
                'jabatan' => 'Penata Anestesi Ahli Pertama',
                'instansi' => 'Kementerian Kesehatan / Pemprov',
                'lokasi' => 'RSUD & RS Vertikal',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'pendidikan' => 'D4 Keperawatan Anestesiologi',
                'sub_category_name' => 'D4 Anastesi',
                'kuota' => 54,
                'pelamar_est' => 890,
                'gaji_min' => 7100000,
                'gaji_max' => 9800000,
                'target_aman_skd' => 402,
                'materi_skb' => ['Asuhan Kepenataan Pra, Intra & Pasca Anestesi', 'Manajemen Jalan Napas & Resusitasi', 'Farmakologi Obat Anestesi & Analgetik', 'Keselamatan Pasien Kamar Operasi'],
            ],
            [
                'code' => 'CPNS-BPK-AUDITOR-S1',
                'jabatan' => 'Pemeriksa (Auditor) Ahli Pertama',
                'instansi' => 'Badan Pemeriksa Keuangan (BPK RI)',
                'lokasi' => 'Kantor Pusat & BPK Perwakilan Provinsi',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'pendidikan' => 'S1 Akuntansi / Manajemen / Ekonomi / Hukum / Teknik',
                'sub_category_name' => 'Auditor & Pengawasan Keuangan',
                'kuota' => 210,
                'pelamar_est' => 6400,
                'gaji_min' => 9500000,
                'gaji_max' => 14800000,
                'target_aman_skd' => 438,
                'materi_skb' => ['Standar Pemeriksaan Keuangan Negara (SPKN)', 'Akuntansi Pemerintahan (SAP) & Keuangan Negara', 'Audit Investigatif & Pengendalian Intern', 'Hukum Keuangan Negara'],
            ],
            [
                'code' => 'CPNS-KEMENDAGRI-ANALIS-S1',
                'jabatan' => 'Analis Kebijakan Ahli Pertama',
                'instansi' => 'Kementerian Dalam Negeri & Instansi Pusat',
                'lokasi' => 'Jakarta',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'pendidikan' => 'S1 Ilmu Pemerintahan / Administrasi Publik / Hukum / Sosial Politik',
                'sub_category_name' => 'Analis Kebijakan & Pemerintahan',
                'kuota' => 75,
                'pelamar_est' => 2600,
                'gaji_min' => 7500000,
                'gaji_max' => 10800000,
                'target_aman_skd' => 420,
                'materi_skb' => ['Siklus Formulasi, Implementasi & Evaluasi Kebijakan', 'Penyusunan Policy Brief & Policy Paper', 'Tata Kelola Pemerintahan & Otonomi Daerah', 'UU ASN No. 20 Tahun 2023'],
            ],
            [
                'code' => 'CPNS-KUMHAM-IMIGRASI-S1',
                'jabatan' => 'Pemeriksa Keimigrasian Ahli Pertama / Pemula',
                'instansi' => 'Kementerian Imigrasi dan Pemasyarakatan',
                'lokasi' => 'Kantor Imigrasi & Tempat Pemeriksaan Imigrasi',
                'jalur' => 'CPNS',
                'jenis_formasi' => 'Umum',
                'pendidikan' => 'S1 Hukum / Hubungan Internasional / Semua Jurusan / SMA Sederajat',
                'sub_category_name' => 'Keimigrasian & Pemasyarakatan',
                'kuota' => 450,
                'pelamar_est' => 14200,
                'gaji_min' => 6200000,
                'gaji_max' => 9600000,
                'target_aman_skd' => 418,
                'materi_skb' => ['UU Keimigrasian & Dokumen Perjalanan RI', 'Pengawasan Orang Asing & Intelijen Keimigrasian', 'Pelayanan Publik & Hukum Administrasi Negara', 'Kesamaptaan & Integritas Aparatur'],
            ],
            [
                'code' => 'PPPK-KEMENSOS-OPSR-UMUM',
                'jabatan' => 'Operator Layanan Operasional / Tenaga Kependidikan Sekolah Rakyat',
                'instansi' => 'Kementerian Sosial / Pemerintah Daerah',
                'lokasi' => 'Sekolah Rakyat Terintegrasi Daerah',
                'jalur' => 'PPPK',
                'jenis_formasi' => 'PPPK Teknis',
                'pendidikan' => 'D3 / S1 Administrasi / Informatika / Pendidikan / Sederajat',
                'sub_category_name' => 'Operator Sekolah Rakyat',
                'kuota' => 120,
                'pelamar_est' => 1650,
                'gaji_min' => 5200000,
                'gaji_max' => 7400000,
                'target_aman_skd' => 520,
                'materi_skb' => ['Administrasi Dapodik & Layanan Sekolah', 'Pengelolaan Sarana Prasarana & Arsip Digital', 'Kompetensi Manajerial & Sosio-Kultural ASN', 'Pelayanan Ramah Anak & Inklusif'],
            ],
            [
                'code' => 'PPPK-PEMDA-NAKES-FARMASI',
                'jabatan' => 'Tenaga Teknis Kefarmasian (PPPK Kesehatan)',
                'instansi' => 'Pemerintah Kabupaten / Kota (Dinas Kesehatan & Puskesmas)',
                'lokasi' => 'Puskesmas & RSUD Kabupaten/Kota',
                'jalur' => 'PPPK',
                'jenis_formasi' => 'PPPK Kesehatan',
                'pendidikan' => 'D3 Farmasi',
                'sub_category_name' => 'D3 Farmasi',
                'kuota' => 230,
                'pelamar_est' => 2100,
                'gaji_min' => 5400000,
                'gaji_max' => 7600000,
                'target_aman_skd' => 510,
                'materi_skb' => ['Pelayanan Farmasi Klinik Puskesmas', 'Manajemen Rantai Dingin Vaksin & Obat Esensial', 'Kompetensi Manajerial & Sosio-Kultural PPPK', 'Wawancara Integritas ASN'],
            ],
            [
                'code' => 'PPPK-PEMDA-PRAKOM-S1',
                'jabatan' => 'Pranata Komputer Ahli Pertama (PPPK Teknis)',
                'instansi' => 'Pemerintah Provinsi / Kabupaten / Kota (Diskominfo)',
                'lokasi' => 'Pemerintah Daerah',
                'jalur' => 'PPPK',
                'jenis_formasi' => 'PPPK Teknis',
                'pendidikan' => 'S1 Teknik Informatika / Sistem Informasi',
                'sub_category_name' => 'S1 Teknik Informatika',
                'kuota' => 95,
                'pelamar_est' => 1400,
                'gaji_min' => 5800000,
                'gaji_max' => 8200000,
                'target_aman_skd' => 525,
                'materi_skb' => ['Pengembangan Aplikasi Web & API Pemerintah', 'Keamanan Informasi & Satu Data Indonesia', 'Kompetensi Manajerial & Sosio-Kultural PPPK', 'Wawancara Berbasis Komputer'],
            ],
        ]);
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
                return $snap;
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
                        'slug' => \Illuminate\Support\Str::slug($fieldModeCode . '-' . $formasi['sub_category_name']),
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
