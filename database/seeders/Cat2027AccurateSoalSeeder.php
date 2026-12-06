<?php

namespace Database\Seeders;

use App\Models\ExamMode;
use App\Models\Soal;
use App\Services\FiguralGeneratorService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class Cat2027AccurateSoalSeeder extends Seeder
{
    /**
     * Seeder bank soal terkurasi standar SSCASN CAT 2027 (KepmenPAN-RB No. 674 Tahun 2026).
     * Idempoten melalui pemeriksaan hash_soal sehingga aman dijalankan berulang kali.
     */
    public function run(): void
    {
        $skdModeId = null;
        if (Schema::hasTable('exam_modes')) {
            $skdMode = ExamMode::query()->where('code', 'skd')->first();
            $skdModeId = $skdMode?->id;
        }

        $items = array_merge(
            $this->twkQuestions(),
            $this->tiuQuestions(),
            $this->tkpQuestions()
        );

        $inserted = 0;
        foreach ($items as $item) {
            $hash = sha1(implode('|', [
                mb_strtolower(trim($item['teks_soal'])),
                mb_strtolower(trim($item['opsi_a'])),
                mb_strtolower(trim($item['opsi_b'])),
                mb_strtolower(trim($item['opsi_c'])),
                mb_strtolower(trim($item['opsi_d'])),
                mb_strtolower(trim($item['opsi_e'])),
                $item['kategori'],
            ]));

            if (Schema::hasColumn('soals', 'hash_soal') && Soal::query()->where('hash_soal', $hash)->exists()) {
                continue;
            }

            $payload = [
                'kategori' => $item['kategori'],
                'standar_tahun' => 2027,
                'sub_topik' => $item['sub_topik'],
                'teks_soal' => $item['teks_soal'],
                'opsi_a' => $item['opsi_a'],
                'opsi_b' => $item['opsi_b'],
                'opsi_c' => $item['opsi_c'],
                'opsi_d' => $item['opsi_d'],
                'opsi_e' => $item['opsi_e'],
                'jawaban_benar' => $item['jawaban_benar'],
                'bobot_tkp' => $item['bobot_tkp'] ?? null,
                'pembahasan' => $item['pembahasan'],
            ];

            if (Schema::hasColumn('soals', 'exam_mode_id') && $skdModeId) {
                $payload['exam_mode_id'] = $skdModeId;
            }
            if (Schema::hasColumn('soals', 'difficulty')) {
                $payload['difficulty'] = $item['difficulty'] ?? 'hard';
            }
            if (Schema::hasColumn('soals', 'hash_soal')) {
                $payload['hash_soal'] = $hash;
            }

            Soal::create($payload);
            $inserted++;
        }

        // Tambahkan 6 soal TIU Figural SVG deterministik sesuai 3 format resmi 2027 (Matriks 3x3, Serial, Analogi)
        $figuralCount = 0;
        if (class_exists(FiguralGeneratorService::class)) {
            $existingMatriks = Soal::query()
                ->where('kategori', 'TIU')
                ->where('sub_topik', 'TIU Figural - Penalaran Matriks 3x3')
                ->count();

            if ($existingMatriks < 2) {
                $generator = app(FiguralGeneratorService::class);
                $createdFigural = $generator->generateBatch('mixed', 6, $skdModeId);
                $figuralCount = count($createdFigural);
            }
        }

        if ($this->command) {
            $this->command->info("Cat2027AccurateSoalSeeder selesai: {$inserted} soal teks baru + {$figuralCount} soal figural SVG 2027 ditambahkan.");
        }
    }

    /**
     * 10 Soal TWK HOTS sesuai KepmenPAN-RB No. 674/2026:
     * Nasionalisme, Integritas, Bela Negara, Empat Konsensus Kebangsaan, Bahasa Indonesia.
     */
    public function twkQuestions(): array
    {
        return [
            [
                'kategori' => 'TWK',
                'sub_topik' => 'TWK - Nasionalisme',
                'difficulty' => 'hard',
                'teks_soal' => 'Sebuah kementerian meluncurkan program pengadaan perangkat teknologi layanan publik. Salah satu vendor luar negeri menawarkan harga 12% lebih murah dibanding produk dalam negeri yang sudah memenuhi Tingkat Komponen Dalam Negeri (TKDN) di atas 40% dan standar teknis nasional. Sebagai pejabat pembuat komitmen yang menjunjung nasionalisme ekonomi, langkah paling tepat adalah...',
                'opsi_a' => 'Langsung memilih vendor luar negeri demi menghemat pagu anggaran tahunan instansi.',
                'opsi_b' => 'Memprioritaskan produk dalam negeri yang memenuhi standar TKDN sesuai regulasi pengadaan nasional sambil memastikan efisiensi spesifikasi.',
                'opsi_c' => 'Membatalkan proyek pengadaan sampai harga produk dalam negeri sama persis dengan produk impor.',
                'opsi_d' => 'Memecah paket pengadaan menjadi penunjukan langsung agar kedua vendor mendapatkan porsi merata.',
                'opsi_e' => 'Menyerahkan keputusan sepenuhnya kepada tim teknis tanpa mempertimbangkan kebijakan TKDN.',
                'jawaban_benar' => 'B',
                'pembahasan' => 'Nasionalisme dalam birokrasi diwujudkan melalui keberpihakan nyata pada kemandirian ekonomi bangsa sesuai ketentuan TKDN. Opsi B menyeimbangkan kepatuhan regulasi, dukungan industri nasional, dan mutu teknis. Opsi A mengabaikan TKDN, opsi C menghambat layanan publik, opsi D melanggar aturan pemecahan paket, dan opsi E melepas tanggung jawab pejabat.',
            ],
            [
                'kategori' => 'TWK',
                'sub_topik' => 'TWK - Nasionalisme',
                'difficulty' => 'medium',
                'teks_soal' => 'Di sebuah kabupaten perbatasan, beredar narasi di media sosial yang membandingkan fasilitas infrastruktur lokal dengan negara tetangga untuk memicu sentimen separatisme di kalangan pemuda. Peran paling konstruktif yang dapat dilakukan ASN daerah dalam menjaga Wawasan Nusantara adalah...',
                'opsi_a' => 'Memblokir seluruh akses media sosial masyarakat di wilayah perbatasan secara sepihak.',
                'opsi_b' => 'Mengabaikan isu tersebut karena urusan keamanan merupakan kewenangan eksklusif aparat TNI.',
                'opsi_c' => 'Mendorong transparansi progres pembangunan daerah, membuka dialog partisipatif bersama tokoh pemuda, dan mengakselerasi kualitas layanan dasar.',
                'opsi_d' => 'Membuat akun anonim untuk membalas komentar warganet dengan nada emosional.',
                'opsi_e' => 'Memindahkan seluruh pemuda perbatasan ke ibu kota provinsi agar tidak terpapar isu luar.',
                'jawaban_benar' => 'C',
                'pembahasan' => 'Wawasan Nusantara dan nasionalisme modern diperkuat melalui keadilan pelayanan publik dan komunikasi yang transparan. Opsi C mengatasi akar masalah secara partisipatif dan konstitusional. Opsi A melanggar hak informasi, opsi B pasif, opsi D tidak etis, dan opsi E tidak realistis.',
            ],
            [
                'kategori' => 'TWK',
                'sub_topik' => 'TWK - Integritas',
                'difficulty' => 'hard',
                'teks_soal' => 'Raka adalah ketua panitia seleksi bantuan operasional UMKM di dinas daerah. Dua hari sebelum penetapan penerima, kakak kandungnya mengirim pesan agar proposal milik rekannya diloloskan meski kelengkapan laporan keuangannya belum memenuhi syarat. Sikap berintegritas yang wajib diambil Raka adalah...',
                'opsi_a' => 'Meloloskan sementara proposal tersebut dengan syarat kelengkapan disusulkan setelah dana cair.',
                'opsi_b' => 'Menolak permintaan secara tegas dan sopan, melaporkan potensi benturan kepentingan kepada atasan/unit kepatuhan, serta menilai seluruh berkas sesuai kriteria objektif.',
                'opsi_c' => 'Meminta anggota panitia lain yang menilai berkas tersebut tanpa memberi tahu adanya hubungan kekeluargaan.',
                'opsi_d' => 'Mengundurkan diri dari jabatan ASN agar tidak menghadapi dilema keluarga.',
                'opsi_e' => 'Membiarkan pesan tersebut tanpa tanggapan dan tetap meloloskan berkas jika kuota masih tersisa.',
                'jawaban_benar' => 'B',
                'pembahasan' => 'Integritas menuntut konsistensi terhadap aturan serta transparansi terhadap konflik kepentingan. Opsi B memadukan ketegasan menolak intervensi, pelaporan benturan kepentingan, dan objektivitas penilaian. Opsi A dan E melanggar prinsip akuntabilitas, opsi C menyembunyikan konflik kepentingan, dan opsi D berlebihan.',
            ],
            [
                'kategori' => 'TWK',
                'sub_topik' => 'TWK - Integritas',
                'difficulty' => 'medium',
                'teks_soal' => 'Setelah menyelesaikan pendampingan akreditasi puskesmas, seorang auditor pemerintah menerima parsel makanan bernilai tinggi yang dikirim ke rumah pribadinya oleh pihak pengelola fasilitas tersebut. Berdasarkan prinsip integritas dan pengendalian gratifikasi ASN, tindakan yang tepat adalah...',
                'opsi_a' => 'Menerima parsel tersebut lalu membagikannya kepada tetangga agar tidak dinikmati sendiri.',
                'opsi_b' => 'Mengembalikan parsel secara terbuka jika memungkinkan atau melaporkannya kepada Unit Pengendalian Gratifikasi (UPG) / KPK sesuai batas waktu ketentuan.',
                'opsi_c' => 'Menyimpan parsel di kantor sebagai konsumsi rapat bersama seluruh pegawai.',
                'opsi_d' => 'Menolak secara kasar di depan umum agar pihak pengelola merasa jera.',
                'opsi_e' => 'Menerimanya karena kegiatan audit sudah selesai sehingga tidak memengaruhi hasil penilaian.',
                'jawaban_benar' => 'B',
                'pembahasan' => 'Pemberian yang berkaitan dengan jabatan dan berlawanan dengan kewajiban termasuk gratifikasi yang wajib ditolak atau dilaporkan ke UPG/KPK maksimal 30 hari kerja. Opsi B sesuai prosedur hukum dan etika, sedangkan opsi A, C, dan E tetap merupakan penerimaan gratifikasi yang dilarang.',
            ],
            [
                'kategori' => 'TWK',
                'sub_topik' => 'TWK - Bela Negara',
                'difficulty' => 'hard',
                'teks_soal' => 'Serangan ransomware terhadap pusat data layanan publik dapat melumpuhkan administrasi kependudukan dan meruntuhkan kepercayaan warga terhadap negara. Dalam spektrum Bela Negara menghadapi ancaman non-militer, langkah preventif yang paling tepat bagi ASN pengelola sistem informasi adalah...',
                'opsi_a' => 'Menunggu arahan dari instansi pusat baru melakukan pencadangan data setelah terjadi serangan.',
                'opsi_b' => 'Menerapkan tata kelola keamanan informasi berlapis, autentikasi ganda, audit celah keamanan berkala, dan pencadangan data terenkripsi secara disiplin.',
                'opsi_c' => 'Menghentikan seluruh layanan digital dan kembali menggunakan arsip kertas sepenuhnya.',
                'opsi_d' => 'Membayar tebusan kepada peretas menggunakan kas operasional agar layanan segera pulih.',
                'opsi_e' => 'Menggunakan satu kata sandi bersama untuk seluruh operator agar mudah diingat saat pergantian shift.',
                'jawaban_benar' => 'B',
                'pembahasan' => 'Bela negara di era transformasi digital mencakup perlindungan kedaulatan data dan ketahanan siber terhadap ancaman non-militer. Opsi B mencerminkan kesiapsiagaan profesional sesuai standar keamanan SPBE. Opsi A reaktif, opsi C mundur dari pelayanan modern, opsi D ilegal dan berbahaya, dan opsi E melanggar prinsip keamanan akses.',
            ],
            [
                'kategori' => 'TWK',
                'sub_topik' => 'TWK - Bela Negara',
                'difficulty' => 'medium',
                'teks_soal' => 'Menjelang perayaan hari besar nasional, beredar hoaks yang memelintir kebijakan subsidi pangan pemerintah sehingga memicu kepanikan belanja (panic buying) di beberapa pasar tradisional. Implementasi nilai rela berkorban dan kesadaran berbangsa bagi ASN yang menyaksikan pesan berantai tersebut di grup warga adalah...',
                'opsi_a' => 'Ikut meneruskan pesan tersebut dengan tambahan kalimat "semoga tidak benar" agar warga waspada.',
                'opsi_b' => 'Memverifikasi fakta melalui kanal resmi pemerintah, lalu membagikan klarifikasi yang santun, ringkas, dan dilengkapi sumber rujukan resmi.',
                'opsi_c' => 'Keluar dari seluruh grup komunikasi warga agar tidak terlibat perdebatan.',
                'opsi_d' => 'Menyalahkan warga yang mudah percaya tanpa memberikan informasi pembanding.',
                'opsi_e' => 'Diam saja karena klarifikasi hanya menjadi tugas bagian humas kementerian.',
                'jawaban_benar' => 'B',
                'pembahasan' => 'Disinformasi yang mengganggu stabilitas ekonomi dan sosial merupakan ancaman non-militer. Opsi B menunjukkan peran aktif bela negara melalui literasi informasi yang akurat dan menenangkan masyarakat. Opsi A justru memperluas hoaks, sementara opsi C, D, dan E tidak menyelesaikan keresahan publik.',
            ],
            [
                'kategori' => 'TWK',
                'sub_topik' => 'TWK - Empat Konsensus Kebangsaan',
                'difficulty' => 'hard',
                'teks_soal' => 'Sebuah pemerintah daerah merancang peraturan daerah tentang jam operasional pusat kegiatan masyarakat. Dalam draf awal, aturan tersebut secara tidak langsung membatasi akses ruang publik bagi kelompok minoritas adat setempat. Ditinjau dari Empat Konsensus Kebangsaan (Pancasila, UUD NRI 1945, NKRI, dan Bhinneka Tunggal Ika), evaluasi paling tepat terhadap draf tersebut adalah...',
                'opsi_a' => 'Tetap disahkan selama mendapat dukungan suara mayoritas di tingkat lokal.',
                'opsi_b' => 'Direvisi melalui uji publik inklusif agar selaras dengan jaminan persamaan kedudukan warga negara dalam UUD NRI 1945 serta sila kedua dan kelima Pancasila.',
                'opsi_c' => 'Disahkan terlebih dahulu lalu dievaluasi lima tahun kemudian jika ada gugatan.',
                'opsi_d' => 'Diberlakukan khusus bagi pendatang sementara warga adat dikecualikan tanpa dasar hukum tertulis.',
                'opsi_e' => 'Dibatalkan seluruh aturan ketertiban umum agar tidak ada regulasi sama sekali.',
                'jawaban_benar' => 'B',
                'pembahasan' => 'Dalam Empat Konsensus Kebangsaan, setiap produk hukum daerah wajib tunduk pada nilai keadilan sosial, kemanusiaan yang adil dan beradab, hak konstitusional warga negara (UUD NRI 1945), serta penghormatan keberagaman Bhinneka Tunggal Ika. Opsi B menjamin regulasi yang konstitusional dan inklusif.',
            ],
            [
                'kategori' => 'TWK',
                'sub_topik' => 'TWK - Empat Konsensus Kebangsaan',
                'difficulty' => 'hard',
                'teks_soal' => 'Dalam sistem ketatanegaraan Indonesia pasca-amandemen UUD NRI 1945, apabila sebuah undang-undang yang telah disahkan DPR dan Presiden dinilai warga negara bertentangan dengan hak konstitusional mereka, mekanisme konstitusional yang mencerminkan prinsip negara hukum dan checks and balances adalah...',
                'opsi_a' => 'Mengajukan permohonan pengujian undang-undang terhadap UUD NRI 1945 (judicial review) kepada Mahkamah Konstitusi.',
                'opsi_b' => 'Meminta Mahkamah Agung mencabut undang-undang tersebut secara langsung melalui surat edaran.',
                'opsi_c' => 'Menuntut MPR mengeluarkan ketetapan pembatalan undang-undang dalam sidang istimewa.',
                'opsi_d' => 'Mengajukan banding administratif kepada Ombudsman RI untuk membatalkan undang-undang.',
                'opsi_e' => 'Menolak menaati seluruh peraturan perundang-undangan sampai pemilu berikutnya.',
                'jawaban_benar' => 'A',
                'pembahasan' => 'Berdasarkan UUD NRI 1945, kewenangan menguji undang-undang terhadap UUD NRI 1945 berada pada Mahkamah Konstitusi (MK), sedangkan Mahkamah Agung menguji peraturan di bawah undang-undang terhadap undang-undang. Opsi A tepat secara konstitusional.',
            ],
            [
                'kategori' => 'TWK',
                'sub_topik' => 'TWK - Bahasa Indonesia',
                'difficulty' => 'medium',
                'teks_soal' => 'Perhatikan rancangan kalimat dalam surat dinas berikut: "Bagi para seluruh peserta rapat koordinasi diharapkan agar segera mengumpulkan laporan kinerja paling lambat pada hari Jumat." Perbaikan kalimat tersebut agar menjadi kalimat efektif sesuai kaidah Bahasa Indonesia baku (EYD V) adalah...',
                'opsi_a' => 'Para seluruh peserta rapat koordinasi diharapkan segera mengumpulkan laporan kinerja paling lambat Jumat.',
                'opsi_b' => 'Bagi peserta rapat koordinasi diharapkan mengumpulkan laporan kinerja paling lambat hari Jumat.',
                'opsi_c' => 'Seluruh peserta rapat koordinasi diharapkan segera mengumpulkan laporan kinerja paling lambat pada hari Jumat.',
                'opsi_d' => 'Peserta rapat koordinasi diharapkan agar supaya segera mengumpulkan laporan kinerja pada hari Jumat.',
                'opsi_e' => 'Kepada seluruh peserta rapat koordinasi diharapkan segera mengumpulkan laporan kinerja paling lambat hari Jumat.',
                'jawaban_benar' => 'C',
                'pembahasan' => 'Kalimat awal tidak efektif karena pleonasme ("para seluruh") dan penggunaan preposisi di awal subjek ("Bagi ...") yang menghilangkan kejelasan subjek. Opsi C menghilangkan preposisi di depan subjek dan pleonasme sehingga struktur Subjek-Predikat-Objek-Keterangan menjadi baku dan efektif.',
            ],
            [
                'kategori' => 'TWK',
                'sub_topik' => 'TWK - Bahasa Indonesia',
                'difficulty' => 'medium',
                'teks_soal' => 'Manakah penulisan kata baku dan tanda baca yang sepenuhnya sesuai dengan Pedoman Umum Ejaan Bahasa Indonesia (EYD V) untuk naskah laporan kedinasan?',
                'opsi_a' => 'Analisis resiko sistim pelayanan dilakukan secara berkala di seluruh propinsi.',
                'opsi_b' => 'Analisa risiko sistem pelayanan dilakukan secara berkala di seluruh provinsi.',
                'opsi_c' => 'Analisis risiko sistem pelayanan dilakukan secara berkala di seluruh provinsi.',
                'opsi_d' => 'Analisis risiko sistim pelayanan di lakukan secara berkala di seluruh provinsi.',
                'opsi_e' => 'Analisa resiko sistem pelayanan dilakukan secara berkala di seluruh propinsi.',
                'jawaban_benar' => 'C',
                'pembahasan' => 'Bentuk baku KBBI dan EYD V yang tepat adalah "analisis" (bukan analisa), "risiko" (bukan resiko), "sistem" (bukan sistim), "dilakukan" (imbuhan di- ditulis serangkai), dan "provinsi" (bukan propinsi). Seluruhnya terpenuhi pada opsi C.',
            ],
        ];
    }

    /**
     * 10 Soal TIU sesuai perombakan KepmenPAN-RB No. 674/2026:
     * Penalaran Induktif (Baru), Silogisme, Analitis, Perbandingan Kuantitatif 2-3 data, Deret, Soal Cerita, Tabel Data.
     */
    public function tiuQuestions(): array
    {
        return [
            [
                'kategori' => 'TIU',
                'sub_topik' => 'TIU - Kemampuan Verbal: Penalaran Induktif',
                'difficulty' => 'hard',
                'teks_soal' => 'Perhatikan rangkaian data pelayanan di empat kecamatan selama triwulan pertama berikut: (1) Kecamatan Utara menerapkan antrean daring dan rata-rata waktu tunggu turun dari 45 menit menjadi 18 menit. (2) Kecamatan Selatan menerapkan antrean daring dan waktu tunggu turun dari 50 menit menjadi 20 menit. (3) Kecamatan Timur belum menerapkan antrean daring dan waktu tunggu tetap 48 menit. (4) Kecamatan Barat menerapkan antrean daring serta menambah 1 loket, sehingga waktu tunggu turun dari 42 menit menjadi 15 menit. Kesimpulan induktif yang paling kuat didukung oleh data tersebut adalah...',
                'opsi_a' => 'Penambahan jumlah loket adalah satu-satunya faktor yang menurunkan waktu tunggu pelayanan.',
                'opsi_b' => 'Penerapan sistem antrean daring berkorelasi erat dengan penurunan signifikan rata-rata waktu tunggu pelayanan di kecamatan.',
                'opsi_c' => 'Seluruh warga Kecamatan Timur menolak penggunaan layanan berbasis digital.',
                'opsi_d' => 'Jika Kecamatan Timur menerapkan antrean daring, waktu tunggunya pasti menjadi tepat 15 menit.',
                'opsi_e' => 'Kualitas pegawai di Kecamatan Barat jauh lebih baik daripada pegawai di Kecamatan Utara.',
                'jawaban_benar' => 'B',
                'pembahasan' => 'Pada penalaran induktif, kesimpulan harus digeneralisasi secara proporsional dari pola fakta yang tersedia tanpa klaim berlebihan. Ketiga kecamatan yang memakai antrean daring mengalami penurunan waktu tunggu drastis, sedangkan yang belum tetap tinggi. Opsi B paling akurat; opsi A salah karena Utara dan Selatan turun tanpa tambahan loket, opsi C dan E mengasumsikan hal di luar data, dan opsi D terlalu pasti (overclaim).',
            ],
            [
                'kategori' => 'TIU',
                'sub_topik' => 'TIU - Kemampuan Verbal: Penalaran Induktif',
                'difficulty' => 'hard',
                'teks_soal' => 'Berdasarkan hasil evaluasi pelatihan ASN di tiga angkatan: pada Angkatan I, peserta yang mengerjakan simulasi kasus minimal 4 kali meraih tingkat kelulusan 92%. Pada Angkatan II, peserta dengan pola latihan sama meraih kelulusan 90%. Pada Angkatan III, peserta yang hanya membaca modul tanpa simulasi kasus hanya mencapai kelulusan 58%, sedangkan yang rutin simulasi mencapai 94%. Simpulan induktif yang paling tepat berdasarkan pola tersebut adalah...',
                'opsi_a' => 'Membaca modul pelatihan tidak memiliki manfaat sama sekali bagi peserta ASN.',
                'opsi_b' => 'Peserta yang mengikuti simulasi kasus secara rutin cenderung memiliki tingkat kelulusan jauh lebih tinggi dibandingkan peserta yang tidak melakukannya.',
                'opsi_c' => 'Angkatan III memiliki soal ujian yang jauh lebih mudah dibandingkan Angkatan II.',
                'opsi_d' => 'Setiap peserta yang mengerjakan 4 kali simulasi dijamin 100% lulus ujian.',
                'opsi_e' => 'Tingkat kelulusan peserta selalu meningkat tepat 2% pada setiap angkatan baru.',
                'jawaban_benar' => 'B',
                'pembahasan' => 'Data konsisten di ketiga angkatan menunjukkan perbedaan mencolok antara peserta yang rutin simulasi kasus (90%-94%) dan yang tidak (58%). Opsi B merangkum tren empiris secara objektif dengan kata "cenderung". Opsi A, C, D, dan E menyimpang atau melebih-lebihkan data.',
            ],
            [
                'kategori' => 'TIU',
                'sub_topik' => 'TIU - Kemampuan Verbal: Silogisme',
                'difficulty' => 'medium',
                'teks_soal' => "Premis 1: Semua berkas usulan kenaikan pangkat yang disetujui telah lolos verifikasi administrasi.\nPremis 2: Sebagian berkas yang masuk dari Unit Kerja X belum lolos verifikasi administrasi.\nKesimpulan yang paling tepat adalah...",
                'opsi_a' => 'Semua berkas dari Unit Kerja X ditolak usulan kenaikan pangkatnya.',
                'opsi_b' => 'Sebagian berkas yang masuk dari Unit Kerja X tidak disetujui usulan kenaikan pangkatnya.',
                'opsi_c' => 'Semua berkas yang lolos verifikasi administrasi pasti berasal dari Unit Kerja X.',
                'opsi_d' => 'Sebagian berkas yang disetujui berasal dari Unit Kerja X yang belum diverifikasi.',
                'opsi_e' => 'Tidak ada berkas dari Unit Kerja X yang dapat disetujui.',
                'jawaban_benar' => 'B',
                'pembahasan' => 'Dengan kontraposisi Premis 1: jika belum lolos verifikasi administrasi, maka tidak disetujui. Karena sebagian berkas dari Unit Kerja X belum lolos verifikasi (Premis 2), maka sebagian berkas dari Unit Kerja X tersebut tidak disetujui (Opsi B). Opsi A dan E melakukan generalisasi keliru ("semua"/"tidak ada").',
            ],
            [
                'kategori' => 'TIU',
                'sub_topik' => 'TIU - Kemampuan Verbal: Silogisme',
                'difficulty' => 'hard',
                'teks_soal' => "Premis 1: Jika tingkat kehadiran rapat melebihi 80%, maka keputusan strategis dapat disahkan hari ini.\nPremis 2: Jika keputusan strategis disahkan hari ini, maka anggaran program mulai dicairkan pekan depan.\nPremis 3: Anggaran program tidak mulai dicairkan pekan depan.\nKesimpulan yang sah secara logika adalah...",
                'opsi_a' => 'Tingkat kehadiran rapat hari ini melebihi 80%.',
                'opsi_b' => 'Keputusan strategis disahkan hari ini, tetapi pencairan ditunda.',
                'opsi_c' => 'Tingkat kehadiran rapat hari ini tidak melebihi 80%.',
                'opsi_d' => 'Rapat koordinasi dibatalkan oleh pimpinan instansi.',
                'opsi_e' => 'Anggaran program akan dicairkan bulan depan.',
                'jawaban_benar' => 'C',
                'pembahasan' => 'Misalkan P = kehadiran > 80%, Q = keputusan disahkan hari ini, R = anggaran cair pekan depan. Silogisme hipotetis: P -> Q dan Q -> R menghasilkan P -> R. Dengan Modus Tollens terhadap Premis 3 (~R), diperoleh ~P, yaitu tingkat kehadiran rapat hari ini tidak melebihi 80% (Opsi C).',
            ],
            [
                'kategori' => 'TIU',
                'sub_topik' => 'TIU - Kemampuan Verbal: Penalaran Analitis',
                'difficulty' => 'hard',
                'teks_soal' => 'Lima berkas perkara (A, B, C, D, dan E) harus diverifikasi berurutan dari urutan pertama hingga kelima dengan ketentuan: (1) Berkas A diperiksa tepat sebelum berkas C. (2) Berkas D diperiksa tepat setelah berkas E. (3) Berkas B tidak diperiksa pada urutan pertama maupun terakhir. (4) Berkas C diperiksa sebelum berkas B, dan berkas B diperiksa sebelum berkas E. Berdasarkan ketentuan tersebut, berkas manakah yang diperiksa pada urutan ketiga?',
                'opsi_a' => 'Berkas A',
                'opsi_b' => 'Berkas B',
                'opsi_c' => 'Berkas C',
                'opsi_d' => 'Berkas D',
                'opsi_e' => 'Berkas E',
                'jawaban_benar' => 'B',
                'pembahasan' => 'Pasangan berurutan yang wajib menempel adalah (A, C) dan (E, D). Dari syarat (4), C sebelum B dan B sebelum E, sehingga urutan blok menjadi (A, C) -> B -> (E, D). Dengan demikian, satu-satunya susunan valid dari urutan 1 sampai 5 adalah A, C, B, E, D. Maka berkas pada urutan ketiga adalah Berkas B.',
            ],
            [
                'kategori' => 'TIU',
                'sub_topik' => 'TIU - Kemampuan Numerik: Perbandingan Kuantitatif',
                'difficulty' => 'medium',
                'teks_soal' => 'Diketahui dua nilai kuantitatif berikut: X adalah 3/4 dari 480, sedangkan Y adalah 45% dari 800. Manakah pernyataan hubungan antara X dan Y yang paling tepat?',
                'opsi_a' => 'X > Y',
                'opsi_b' => 'X < Y',
                'opsi_c' => 'X = Y',
                'opsi_d' => 'X = 2Y',
                'opsi_e' => 'Hubungan X dan Y tidak dapat ditentukan.',
                'jawaban_benar' => 'C',
                'pembahasan' => 'Hitung masing-masing nilai: X = (3/4) x 480 = 3 x 120 = 360. Y = (45/100) x 800 = 45 x 8 = 360. Karena kedua nilai sama persis (360), maka X = Y (Opsi C).',
            ],
            [
                'kategori' => 'TIU',
                'sub_topik' => 'TIU - Kemampuan Numerik: Perbandingan Kuantitatif 3 Data',
                'difficulty' => 'hard',
                'teks_soal' => 'Tiga loket pelayanan terpadu mencatat kecepatan layanan konstan berikut: Loket P melayani 12 pemohon dalam 30 menit, Loket Q melayani 18 pemohon dalam 45 menit, dan Loket R melayani 15 pemohon dalam 30 menit. Jika P, Q, dan R menyatakan jumlah pemohon yang dilayani per jam pada masing-masing loket, manakah hubungan kuantitatif yang tepat?',
                'opsi_a' => 'P < Q < R',
                'opsi_b' => 'P = Q < R',
                'opsi_c' => 'P = R > Q',
                'opsi_d' => 'Q > R > P',
                'opsi_e' => 'P = Q = R',
                'jawaban_benar' => 'B',
                'pembahasan' => 'Konversikan ketiganya ke laju per jam (60 menit): P = 12 x (60/30) = 24 pemohon/jam. Q = 18 x (60/45) = 18 x (4/3) = 24 pemohon/jam. R = 15 x (60/30) = 30 pemohon/jam. Jadi hubungan ketiganya adalah P = Q < R (Opsi B).',
            ],
            [
                'kategori' => 'TIU',
                'sub_topik' => 'TIU - Kemampuan Numerik: Deret Angka',
                'difficulty' => 'medium',
                'teks_soal' => 'Tentukan bilangan yang paling tepat untuk melanjutkan pola deret angka berikut: 3, 5, 9, 15, 23, 33, ...',
                'opsi_a' => '42',
                'opsi_b' => '43',
                'opsi_c' => '44',
                'opsi_d' => '45',
                'opsi_e' => '47',
                'jawaban_benar' => 'D',
                'pembahasan' => 'Perhatikan selisih antar suku berurutan: 5 - 3 = +2, 9 - 5 = +4, 15 - 9 = +6, 23 - 15 = +8, 33 - 23 = +10. Selisih membentuk barisan bilangan genap bertingkat (+2 setiap langkah), sehingga selisih berikutnya adalah +12. Maka suku selanjutnya = 33 + 12 = 45 (Opsi D).',
            ],
            [
                'kategori' => 'TIU',
                'sub_topik' => 'TIU - Kemampuan Numerik: Soal Cerita',
                'difficulty' => 'medium',
                'teks_soal' => 'Jarak antara kantor dinas di Kota A dan Kota B adalah 180 km. Pada pukul 07.00 WIB, Petugas 1 berangkat dari Kota A menuju Kota B dengan kecepatan rata-rata 50 km/jam. Pada waktu yang sama, Petugas 2 berangkat dari Kota B menuju Kota A melalui rute yang sama dengan kecepatan rata-rata 40 km/jam. Pada pukul berapakah kedua petugas tersebut akan berpapasan?',
                'opsi_a' => '08.30 WIB',
                'opsi_b' => '08.45 WIB',
                'opsi_c' => '09.00 WIB',
                'opsi_d' => '09.15 WIB',
                'opsi_e' => '09.30 WIB',
                'jawaban_benar' => 'C',
                'pembahasan' => 'Karena berangkat bersamaan dari arah berlawanan, waktu berpapasan (t) = Jarak total / (v1 + v2) = 180 / (50 + 40) = 180 / 90 = 2 jam. Maka keduanya berpapasan pada pukul 07.00 + 2 jam = 09.00 WIB (Opsi C).',
            ],
            [
                'kategori' => 'TIU',
                'sub_topik' => 'TIU - Kemampuan Numerik: Analisis Tabel Data',
                'difficulty' => 'hard',
                'teks_soal' => "Perhatikan tabel rekapitulasi penyelesaian pengaduan publik berikut:\n\n| Bulan | Pengaduan Masuk | Pengaduan Selesai |\n|---|---|---|\n| Januari | 100 | 80 |\n| Februari | 120 | 96 |\n| Maret | 150 | 126 |\n| April | 125 | 105 |\n| Mei | 160 | 144 |\n\nBerdasarkan tabel tersebut, bulan manakah yang memiliki tingkat persentase penyelesaian tertinggi, dan berapa selisih persentasenya dibandingkan bulan Januari?",
                'opsi_a' => 'Maret, selisih 4 persen poin',
                'opsi_b' => 'April, selisih 6 persen poin',
                'opsi_c' => 'Mei, selisih 8 persen poin',
                'opsi_d' => 'Mei, selisih 10 persen poin',
                'opsi_e' => 'Mei, selisih 12 persen poin',
                'jawaban_benar' => 'D',
                'pembahasan' => 'Hitung rasio selesai tiap bulan: Januari = 80/100 = 80%, Februari = 96/120 = 80%, Maret = 126/150 = 84%, April = 105/125 = 84%, Mei = 144/160 = 90%. Tertinggi adalah bulan Mei (90%) dengan selisih terhadap Januari (80%) sebesar 10 persen poin (Opsi D).',
            ],
        ];
    }

    /**
     * 10 Soal TKP SJT Bobot 1-5 sesuai KepmenPAN-RB No. 674/2026:
     * Pelayanan Publik, Jejaring Kerja, Sosial Budaya, TIK/Adaptasi Digital, Profesionalisme, Anti-Radikalisme.
     */
    public function tkpQuestions(): array
    {
        return [
            [
                'kategori' => 'TKP',
                'sub_topik' => 'TKP - Pelayanan Publik',
                'difficulty' => 'hard',
                'teks_soal' => 'Saat jam istirahat siang baru dimulai, seorang warga lanjut usia datang ke loket layanan kependudukan dari desa terpencil karena tidak mengetahui jadwal istirahat. Berkasnya perlu segera diproses agar dapat digunakan untuk berobat sore ini. Sikap paling tepat yang Anda lakukan adalah...',
                'opsi_a' => 'Meminta warga tersebut menunggu hingga jam layanan dibuka kembali sesuai aturan jam kerja.',
                'opsi_b' => 'Menyambut dengan ramah, membantu memeriksa kelengkapan berkasnya terlebih dahulu, dan berkoordinasi dengan rekan piket agar permohonannya dapat diproses secepatnya sesuai prosedur.',
                'opsi_c' => 'Menjelaskan jadwal jam istirahat dengan sopan lalu mengarahkannya duduk di ruang tunggu yang nyaman.',
                'opsi_d' => 'Menerima berkasnya untuk diletakkan di meja loket agar diproses nanti saat jam kerja dimulai kembali.',
                'opsi_e' => 'Memintanya datang kembali esok pagi supaya antrean lebih lengang.',
                'jawaban_benar' => 'B',
                'bobot_tkp' => ['A' => 2, 'B' => 5, 'C' => 3, 'D' => 4, 'E' => 1],
                'pembahasan' => 'Gradasi nilai Pelayanan Publik: Opsi B (5) memadukan empati tinggi, responsif pada kelompok rentan, dan tetap prosedural melalui koordinasi piket. Opsi D (4) membantu mengamankan berkas namun belum segera memproses kebutuhan mendesak. Opsi C (3) sopan tapi pasif. Opsi A (2) kaku. Opsi E (1) menyulitkan warga.',
            ],
            [
                'kategori' => 'TKP',
                'sub_topik' => 'TKP - Pelayanan Publik',
                'difficulty' => 'medium',
                'teks_soal' => 'Seorang pemohon layanan izin usaha menyampaikan keluhan dengan nada tinggi di depan ruang tunggu karena merasa proses verifikasi dokumennya lebih lama dari perkiraan. Tindakan Anda sebagai petugas pelayanan adalah...',
                'opsi_a' => 'Mendengarkan keluhannya dengan tenang, mengajaknya ke ruang konsultasi agar kondusif, memeriksa status berkas secara transparan, serta menjelaskan estimasi penyelesaian dan langkah percepatan yang sah.',
                'opsi_b' => 'Meminta petugas keamanan menenangkan pemohon tersebut agar tidak mengganggu warga lain.',
                'opsi_c' => 'Menjelaskan dengan suara lantang di depan loket bahwa keterlambatan disebabkan oleh berkasnya sendiri.',
                'opsi_d' => 'Meminta maaf secara singkat lalu menyuruhnya mengisi formulir pengaduan tertulis.',
                'opsi_e' => 'Mengalihkan antrean ke rekan kerja lain karena suasana sedang tidak kondusif.',
                'jawaban_benar' => 'A',
                'bobot_tkp' => ['A' => 5, 'B' => 2, 'C' => 1, 'D' => 4, 'E' => 3],
                'pembahasan' => 'Opsi A (5) menunjukkan de-eskalasi profesional, transparansi status layanan, dan fokus solusi. Opsi D (4) sopan dan menyediakan kanal pengaduan namun belum langsung menyelesaikan inti keluhan. Opsi E (3) menghindari masalah. Opsi B (2) terlalu defensif. Opsi C (1) memperkeruh suasana.',
            ],
            [
                'kategori' => 'TKP',
                'sub_topik' => 'TKP - Jejaring Kerja',
                'difficulty' => 'hard',
                'teks_soal' => 'Instansi Anda ditugaskan menyusun peta data terpadu lintas tiga dinas daerah dengan tenggat dua minggu. Namun, dua dinas mitra belum mengirimkan format data karena memiliki standar pencatatan yang berbeda. Langkah kolaboratif paling efektif yang Anda ambil adalah...',
                'opsi_a' => 'Melaporkan keterlambatan kedua dinas tersebut kepada pimpinan daerah agar diberi teguran tertulis.',
                'opsi_b' => 'Menginisiasi rapat sinkronisasi singkat bersama penanggung jawab teknis ketiga dinas untuk menyepakati format pemetaan data bersama dan jadwal pengiriman bertahap.',
                'opsi_c' => 'Menyusun peta data hanya menggunakan data internal instansi Anda agar tenggat terpenuhi.',
                'opsi_d' => 'Mengirimkan surat resmi pengingat setiap hari hingga kedua dinas mengirim datanya.',
                'opsi_e' => 'Menunggu kedua dinas tersebut menyepakati formatnya sendiri sebelum tim Anda mulai bekerja.',
                'jawaban_benar' => 'B',
                'bobot_tkp' => ['A' => 2, 'B' => 5, 'C' => 1, 'D' => 4, 'E' => 3],
                'pembahasan' => 'Jejaring kerja menuntut inisiatif kolaborasi lintas unit. Opsi B (5) proaktif membangun kesepahaman teknis tanpa menyalahkan pihak lain. Opsi D (4) proaktif secara administratif tetapi belum menyelesaikan perbedaan format. Opsi E (3) pasif. Opsi A (2) merusak relasi kerja. Opsi C (1) menggagalkan tujuan integrasi.',
            ],
            [
                'kategori' => 'TKP',
                'sub_topik' => 'TKP - Jejaring Kerja',
                'difficulty' => 'medium',
                'teks_soal' => 'Dalam tim penyusunan program kerja tahunan, terjadi perbedaan pendapat tajam antara anggota senior yang mempertahankan metode konvensional dan anggota baru yang mengusulkan otomatisasi pelaporan. Sebagai koordinator tim, sikap Anda adalah...',
                'opsi_a' => 'Memilih usulan anggota senior demi menjaga keharmonisan dan menghormati pengalaman.',
                'opsi_b' => 'Memfasilitasi diskusi berbasis data manfaat dan risiko dari kedua pendekatan, lalu memadukan keunggulan kendali mutu lama dengan efisiensi pelaporan digital secara bertahap.',
                'opsi_c' => 'Langsung menerapkan usulan anggota baru karena lebih modern dan cepat.',
                'opsi_d' => 'Meminta kedua belah pihak melakukan pemungutan suara tanpa pembahasan lanjutan.',
                'opsi_e' => 'Menunda penyusunan program sampai kedua pihak berdamai sendiri.',
                'jawaban_benar' => 'B',
                'bobot_tkp' => ['A' => 2, 'B' => 5, 'C' => 3, 'D' => 4, 'E' => 1],
                'pembahasan' => 'Opsi B (5) menunjukkan kepemimpinan kolaboratif, inklusif, dan berbasis bukti. Opsi D (4) demokratis tetapi berisiko meninggalkan resistensi. Opsi C (3) progresif namun kurang inklusif. Opsi A (2) bias senioritas. Opsi E (1) menelantarkan target tim.',
            ],
            [
                'kategori' => 'TKP',
                'sub_topik' => 'TKP - Sosial Budaya',
                'difficulty' => 'medium',
                'teks_soal' => 'Anda baru saja dimutasi ke unit pelayanan di wilayah yang memiliki bahasa daerah dan adat sopan santun berbeda dari daerah asal Anda. Beberapa warga tampak canggung berkomunikasi saat mengurus berkas. Langkah adaptasi sosial budaya terbaik adalah...',
                'opsi_a' => 'Tetap menggunakan bahasa birokrasi formal yang kaku agar terlihat profesional.',
                'opsi_b' => 'Mempelajari ungkapan sapaan dasar dan tata krama setempat dari rekan lokal, serta berkomunikasi dengan bahasa Indonesia yang sederhana, hangat, dan menghargai adat warga.',
                'opsi_c' => 'Meminta rekan yang berasal dari daerah setempat selalu mendampingi setiap kali Anda melayani warga.',
                'opsi_d' => 'Mengusulkan mutasi kembali ke daerah asal karena merasa sulit beradaptasi.',
                'opsi_e' => 'Memasang papan pengumuman yang meminta warga wajib menggunakan bahasa Indonesia baku di loket.',
                'jawaban_benar' => 'B',
                'bobot_tkp' => ['A' => 2, 'B' => 5, 'C' => 4, 'D' => 1, 'E' => 3],
                'pembahasan' => 'Sosial budaya menguji kepekaan terhadap keberagaman dan kemampuan menjadi perekat bangsa. Opsi B (5) aktif beradaptasi sambil tetap profesional. Opsi C (4) solutif jangka pendek namun menimbulkan ketergantungan. Opsi E (3) kurang empatik. Opsi A (2) kaku. Opsi D (1) menolak penempatan NKRI.',
            ],
            [
                'kategori' => 'TKP',
                'sub_topik' => 'TKP - Teknologi Informasi dan Komunikasi',
                'difficulty' => 'hard',
                'teks_soal' => 'Instansi Anda baru saja mengimplementasikan aplikasi persuratan elektronik berbasis SPBE untuk menggantikan disposisi kertas. Sebagian pegawai mengeluhkan antarmuka baru tersebut membingungkan dan meminta kembali ke cara manual. Sikap paling adaptif yang Anda tunjukkan adalah...',
                'opsi_a' => 'Mengikuti keinginan mayoritas pegawai untuk sementara kembali menggunakan disposisi kertas.',
                'opsi_b' => 'Mempelajari fitur aplikasi secara mendalam, membuat panduan ringkas bergambar untuk rekan unit, serta mencatat kendala teknis untuk dilaporkan kepada tim pengembang TI.',
                'opsi_c' => 'Menggunakan aplikasi tersebut untuk pekerjaan pribadi saja tanpa peduli apakah rekan lain bisa menggunakannya.',
                'opsi_d' => 'Menunggu jadwal bimbingan teknis resmi dari kementerian sebelum mulai memakai aplikasi.',
                'opsi_e' => 'Menyalahkan tim pengembang TI karena merancang aplikasi yang sulit dipahami.',
                'jawaban_benar' => 'B',
                'bobot_tkp' => ['A' => 2, 'B' => 5, 'C' => 4, 'D' => 3, 'E' => 1],
                'pembahasan' => 'Adaptasi digital menuntut kemauan belajar, berbagi pengetahuan, dan memberi umpan balik konstruktif. Opsi B (5) menggerakkan transformasi digital secara kolektif. Opsi C (4) adaptif secara individu tetapi kurang kolaboratif. Opsi D (3) pasif. Opsi A (2) menghambat SPBE. Opsi E (1) tidak solutif.',
            ],
            [
                'kategori' => 'TKP',
                'sub_topik' => 'TKP - Teknologi Informasi dan Komunikasi',
                'difficulty' => 'hard',
                'teks_soal' => 'Anda menerima tautan pembaruan data kepegawaian melalui pesan singkat dari nomor tidak dikenal yang meminta pengisian NIP, kata sandi akun SSCASN/MyASN, dan kode OTP dalam waktu 30 menit. Tindakan literasi dan keamanan digital paling tepat adalah...',
                'opsi_a' => 'Segera mengisi data tersebut agar tidak terkena sanksi keterlambatan administrasi.',
                'opsi_b' => 'Tidak mengeklik tautan tersebut, memverifikasi kebenarannya ke bagian kepegawaian resmi, lalu mengingatkan rekan satu unit agar mewaspadai modus phishing tersebut.',
                'opsi_c' => 'Mengeklik tautannya terlebih dahulu untuk melihat tampilan halamannya lalu menutupnya jika mencurigakan.',
                'opsi_d' => 'Menghapus pesan tersebut dan tidak memberi tahu siapa pun agar tidak menimbulkan kepanikan.',
                'opsi_e' => 'Meneruskan tautan tersebut ke grup kantor sambil bertanya apakah ada yang sudah mengisi.',
                'jawaban_benar' => 'B',
                'bobot_tkp' => ['A' => 1, 'B' => 5, 'C' => 3, 'D' => 4, 'E' => 2],
                'pembahasan' => 'Keamanan informasi ASN melarang keras pembagian kredensial dan OTP melalui tautan tidak resmi. Opsi B (5) melindungi diri sekaligus mengamankan rekan kerja dari phishing. Opsi D (4) aman untuk diri sendiri namun belum mencegah korban lain. Opsi C (3) berisiko malware. Opsi E (2) berisiko menyebarkan tautan berbahaya. Opsi A (1) membahayakan akun dinas.',
            ],
            [
                'kategori' => 'TKP',
                'sub_topik' => 'TKP - Profesionalisme',
                'difficulty' => 'hard',
                'teks_soal' => 'Dua jam sebelum batas akhir pengumpulan laporan evaluasi triwulan, Anda menemukan kesalahan hitung cukup besar pada tabel yang disusun rekan setim yang saat ini sedang cuti sakit. Sikap profesional yang paling tepat adalah...',
                'opsi_a' => 'Tetap menyerahkan laporan apa adanya karena bagian tersebut merupakan tanggung jawab rekan yang sedang cuti.',
                'opsi_b' => 'Segera melakukan verifikasi ulang sumber data, memperbaiki perhitungan secara akurat, mendokumentasikan catatan koreksi, dan melaporkannya kepada atasan tepat waktu.',
                'opsi_c' => 'Menghubungi rekan yang sedang sakit terus-menerus sampai ia memperbaiki tabel tersebut dari rumah.',
                'opsi_d' => 'Menunda penyerahan laporan hingga rekan tersebut masuk kerja minggu depan.',
                'opsi_e' => 'Menghapus tabel yang salah tanpa menggantinya agar laporan terlihat rapi.',
                'jawaban_benar' => 'B',
                'bobot_tkp' => ['A' => 2, 'B' => 5, 'C' => 3, 'D' => 4, 'E' => 1],
                'pembahasan' => 'Profesionalisme menuntut tanggung jawab atas mutu keluaran tim dan ketepatan waktu. Opsi B (5) menjaga akurasi data, empati terhadap rekan yang sakit, dan akuntabilitas kepada atasan. Opsi D (4) menjaga akurasi tetapi melanggar tenggat. Opsi C (3) kurang empatik. Opsi A (2) membiarkan data keliru. Opsi E (1) memanipulasi kelengkapan laporan.',
            ],
            [
                'kategori' => 'TKP',
                'sub_topik' => 'TKP - Anti-Radikalisme',
                'difficulty' => 'hard',
                'teks_soal' => 'Seorang rekan kerja di unit Anda mulai sering membagikan konten di grup diskusi internal yang merendahkan sistem pemerintahan sah NKRI serta mengajak menolak penghormatan terhadap simbol negara. Sikap paling tepat sesuai komitmen Anti-Radikalisme ASN adalah...',
                'opsi_a' => 'Membiarkannya karena setiap orang memiliki kebebasan berpendapat di ruang digital.',
                'opsi_b' => 'Mengingatkan secara santun dan objektif mengenai kode etik serta netralitas ASN dalam menjaga keutuhan NKRI, dan melaporkan kepada atasan/unit pembina kepegawaian jika perilaku tersebut berlanjut.',
                'opsi_c' => 'Langsung membalas dengan makian keras di grup agar rekan lain ikut mengucilkannya.',
                'opsi_d' => 'Keluar dari grup internal supaya tidak ikut terseret masalah.',
                'opsi_e' => 'Menyebarkan tangkapan layar percakapan tersebut ke media sosial publik agar viral.',
                'jawaban_benar' => 'B',
                'bobot_tkp' => ['A' => 1, 'B' => 5, 'C' => 2, 'D' => 3, 'E' => 4],
                'pembahasan' => 'ASN wajib setia pada Pancasila, UUD NRI 1945, dan NKRI serta melakukan deteksi dini paham radikal secara terukur. Opsi B (5) menggabungkan pembinaan persuasif yang beretika dan eskalasi struktural sesuai mekanisme birokrasi. Opsi E (4) berniat mencegah namun melanggar etika kerahasiaan internal. Opsi D (3) pasif. Opsi C (2) tidak profesional. Opsi A (1) membiarkan pelanggaran ideologi negara.',
            ],
            [
                'kategori' => 'TKP',
                'sub_topik' => 'TKP - Anti-Radikalisme',
                'difficulty' => 'medium',
                'teks_soal' => 'Saat merancang kegiatan bakti sosial instansi di lingkungan masyarakat majemuk, seorang panitia mengusulkan agar bantuan hanya disalurkan kepada kelompok dengan latar belakang keyakinan tertentu saja. Sikap Anda dalam forum rapat tersebut adalah...',
                'opsi_a' => 'Menyetujui usulan tersebut agar proses pendataan penerima lebih cepat selesai.',
                'opsi_b' => 'Menolak usulan tersebut secara tegas namun santun, lalu menekankan bahwa program instansi pemerintah wajib bersifat inklusif, adil, dan menjunjung moderasi serta persatuan warga tanpa diskriminasi.',
                'opsi_c' => 'Diam saja selama rapat berlangsung dan berharap peserta lain yang mengajukan keberatan.',
                'opsi_d' => 'Meninggalkan ruang rapat sebagai bentuk protes tanpa menyampaikan argumentasi.',
                'opsi_e' => 'Mengusulkan agar kegiatan bakti sosial dibatalkan saja untuk menghindari perdebatan.',
                'jawaban_benar' => 'B',
                'bobot_tkp' => ['A' => 1, 'B' => 5, 'C' => 2, 'D' => 3, 'E' => 4],
                'pembahasan' => 'Anti-radikalisme dan moderasi menuntut keberanian menolak diskriminasi berbasis SARA dalam layanan maupun program publik. Opsi B (5) tegas, berprinsip, dan mengedukasi forum secara konstruktif. Opsi E (4) mencegah diskriminasi namun menghilangkan manfaat sosial. Opsi D (3) tidak solutif. Opsi C (2) permisif. Opsi A (1) diskriminatif.',
            ],
        ];
    }
}
