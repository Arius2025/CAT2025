<?php

namespace Database\Seeders;

use App\Models\ExamMode;
use App\Models\Soal;
use App\Services\FiguralGeneratorService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class Skd2027CompletePrioritySeeder extends Seeder
{
    public function run(): void
    {
        $skdModeId = Schema::hasTable('exam_modes') ? ExamMode::query()->where('code', 'skd')->value('id') : null;
        $skbModeId = Schema::hasTable('exam_modes') ? ExamMode::query()->where('code', 'skb')->value('id') : null;

        // 1. Seed Curated SKD 2027 Top-Up (TWK +26, TIU Special Formats +15, TKP SJT +26)
        $skdItems = array_merge(
            $this->twk2027Questions(),
            $this->tiu2027SpecialQuestions(),
            $this->tkp2027SjtQuestions()
        );

        $skdInserted = 0;
        foreach ($skdItems as $item) {
            if ($this->insertIdempotent($item, $skdModeId)) {
                $skdInserted++;
            }
        }

        // 2. Top-Up Shared SKB Pool so every SKB Formasi exceeds Full SKB (40 Teknis + 30 Regulasi + 20 Studi Kasus)
        $skbExtraItems = $this->skbSharedTopUpQuestions();
        $skbInserted = 0;
        foreach ($skbExtraItems as $item) {
            if ($this->insertIdempotent($item, $skbModeId)) {
                $skbInserted++;
            }
        }

        // 3. Generate +24 TIU Figural SVGs (Prioritizing Penalaran Matriks 3x3)
        $figuralInserted = 0;
        if (class_exists(FiguralGeneratorService::class)) {
            $currentMatriks = Soal::query()
                ->where('kategori', 'TIU')
                ->where('sub_topik', 'LIKE', '%Matriks%')
                ->count();

            if ($currentMatriks < 18) {
                $gen = app(FiguralGeneratorService::class);
                $figuralInserted += count($gen->generateBatch('penalaran_matriks', 16, $skdModeId));
                $figuralInserted += count($gen->generateBatch('serial_rotasi', 4, $skdModeId));
                $figuralInserted += count($gen->generateBatch('analogi_figural', 4, $skdModeId));
            }
        }

        // 4. Quarantine Obsolete Old Questions (Analogi Kata & Ketidaksamaan Gambar) so they don't appear in 2027 SKD
        $quarantined = 0;
        if (Schema::hasColumn('soals', 'qc_status') && Schema::hasColumn('soals', 'standar_tahun')) {
            $quarantined = Soal::query()
                ->where('kategori', 'TIU')
                ->where(function ($q) {
                    $q->where('sub_topik', 'LIKE', '%Analogi Kata%')
                      ->orWhere('sub_topik', 'LIKE', '%Analogi Verbal%')
                      ->orWhere('sub_topik', 'Analogi')
                      ->orWhere('sub_topik', 'LIKE', '%Ketidaksamaan%');
                })
                ->update([
                    'standar_tahun' => 'pra-2027',
                    'qc_status' => 'archived_obsolete',
                ]);
        }

        if ($this->command) {
            $this->command->info("Skd2027CompletePrioritySeeder selesai: +{$skdInserted} SKD 2027, +{$skbInserted} SKB tambahan, +{$figuralInserted} Figural SVG Matriks/Serial/Analogi, {$quarantined} soal materi usang dikarantina.");
        }
    }

    private function insertIdempotent(array $item, ?int $modeId): bool
    {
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
            return false;
        }

        $payload = [
            'kategori' => $item['kategori'],
            'standar_tahun' => '2027',
            'sub_topik' => $item['sub_topik'],
            'teks_soal' => $item['teks_soal'],
            'opsi_a' => $item['opsi_a'],
            'opsi_b' => $item['opsi_b'],
            'opsi_c' => $item['opsi_c'],
            'opsi_d' => $item['opsi_d'],
            'opsi_e' => $item['opsi_e'],
            'jawaban_benar' => $item['jawaban_benar'] ?? null,
            'bobot_tkp' => $item['bobot_tkp'] ?? null,
            'pembahasan' => $item['pembahasan'],
        ];

        if (Schema::hasColumn('soals', 'exam_mode_id') && $modeId) {
            $payload['exam_mode_id'] = $modeId;
        }
        if (Schema::hasColumn('soals', 'difficulty')) {
            $payload['difficulty'] = $item['difficulty'] ?? 'hard';
        }
        if (Schema::hasColumn('soals', 'hash_soal')) {
            $payload['hash_soal'] = $hash;
        }
        if (Schema::hasColumn('soals', 'qc_status')) {
            $payload['qc_status'] = 'approved';
        }

        Soal::create($payload);
        return true;
    }

    private function twk2027Questions(): array
    {
        $rows = [
            ['Empat Konsensus Kebangsaan - Pancasila', 'Pemerintah meluncurkan kebijakan pemerataan infrastruktur internet cepat ke desa-desa tertinggal di wilayah 3T tanpa memungut biaya pemasangan dari warga prasejahtera agar siswa di pelosok memiliki akses pendidikan setara dengan kota besar. Kebijakan afirmatif ini secara substantif merupakan perwujudan nyata pengamalan Pancasila khususnya...', 'Sila Pertama dalam menjamin kebebasan beribadah', 'Sila Kedua terkait protokol hubungan diplomatik internasional', 'Sila Ketiga dalam penyeragaman budaya lokal', 'Sila Keempat dalam pemilihan kepala desa secara aklamasi', 'Sila Kelima dalam mewujudkan keadilan sosial dan akses pembangunan yang merata di seluruh wilayah Indonesia', 'E', 'Pemerataan akses pendidikan dan infrastruktur bagi wilayah 3T merupakan aktualisasi Sila ke-5 (Keadilan sosial bagi seluruh rakyat Indonesia) untuk memangkas ketimpangan antarwilayah.'],
            ['Empat Konsensus Kebangsaan - UUD NRI 1945', 'Apabila terjadi sengketa kewenangan konstitusional antar-lembaga negara yang kewenangannya diberikan langsung oleh Undang-Undang Dasar Negara Republik Indonesia Tahun 1945, lembaga pemegang kekuasaan kehakiman yang berwenang memeriksa dan memutus pada tingkat pertama dan terakhir yang putusannya bersifat final adalah...', 'Mahkamah Agung', 'Mahkamah Konstitusi', 'Komisi Yudisial', 'Majelis Permusyawaratan Rakyat', 'Dewan Perwakilan Rakyat', 'B', 'Pasal 24C ayat (1) UUD NRI 1945 menyatakan Mahkamah Konstitusi berwenang mengadili pada tingkat pertama dan terakhir yang putusannya bersifat final untuk menguji UU terhadap UUD, memutus sengketa kewenangan lembaga negara yang kewenangannya diberikan oleh UUD, memutus pembubaran parpol, dan memutus perselisihan hasil pemilu.'],
            ['Empat Konsensus Kebangsaan - UUD NRI 1945', 'Berdasarkan Pasal 23E UUD NRI 1945 pasca-amandemen, hasil pemeriksaan pengelolaan dan tanggung jawab keuangan negara oleh Badan Pemeriksa Keuangan (BPK) diserahkan kepada...', 'Presiden, Menteri Keuangan, dan Jaksa Agung', 'DPR, DPD, dan DPRD sesuai dengan kewenangannya', 'Mahkamah Agung dan Mahkamah Konstitusi', 'KPK dan Ombudsman Republik Indonesia', 'MPR dan Komisi Yudisial', 'B', 'Pasal 23E ayat (2) UUD NRI 1945 menegaskan bahwa hasil pemeriksaan keuangan negara oleh BPK diserahkan kepada DPR, DPD, dan DPRD sesuai dengan kewenangannya.'],
            ['Empat Konsensus Kebangsaan - NKRI', 'Dalam prinsip penyelenggaraan pemerintahan daerah di dalam kerangka Negara Kesatuan Republik Indonesia (UU Pemda), urusan pemerintahan absolut yang sepenuhnya menjadi kewenangan Pemerintah Pusat dan tidak diserahkan kepada daerah meliputi 6 bidang, yaitu...', 'Pendidikan, Kesehatan, Pekerjaan Umum, Perumahan, Sosial, dan Tenaga Kerja', 'Politik Luar Negeri, Pertahanan, Keamanan, Yustisi, Moneter & Fiskal Nasional, serta Agama', 'Pertanian, Kelautan, Pariwisata, Perdagangan, Perindustrian, dan Transmigrasi', 'Perhubungan Daerah, Lingkungan Hidup, Kependudukan, Koperasi, Pemuda, dan Kebudayaan', 'Pajak Kendaraan Bermotor, Retribusi Pasar, Perizinan Bangunan, Tata Ruang Kota, dan Kebersihan', 'B', 'Enam urusan pemerintahan absolut Pemerintah Pusat dalam NKRI adalah Politik Luar Negeri, Pertahanan, Keamanan, Yustisi, Moneter dan Fiskal Nasional, serta Agama.'],
            ['Empat Konsensus Kebangsaan - Bhinneka Tunggal Ika', 'Di sebuah kabupaten multikultural, pemerintah daerah melibatkan tokoh adat dan pemuka lintas agama sejak tahap perencanaan tata ruang fasilitas umum sehingga potensi gesekan sosial berhasil dicegah sejak dini. Pendekatan ini mencerminkan prinsip integrasi nasional berbasis...', 'Asimilasi paksa dengan menghapus identitas kelompok minoritas', 'Segregasi pemukiman berdasarkan latar belakang suku asal', 'Inklusivitas dialogis yang menghormati kemajemukan dalam bingkai kepentingan bersama', 'Etnosentrisme kelompok mayoritas sebagai tolok ukur kebijakan daerah', 'Primordialisme sempit dalam pembagian alokasi anggaran', 'C', 'Semboyan Bhinneka Tunggal Ika diaktualisasikan melalui tata kelola inklusif yang merawat keberagaman (pluralitas) tanpa memaksakan penyeragaman identitas (asimilasi paksa).'],
            ['Nasionalisme', 'Wujud nasionalisme warga negara dan aparatur di era ekonomi digital yang paling konstruktif dalam memperkuat kemandirian ekonomi nasional tanpa melanggar komitmen kerja sama internasional adalah...', 'Memblokir seluruh situs berita ilmu pengetahuan luar negeri', 'Memprioritaskan belanja produk dalam negeri dan UMKM lokal yang berkualitas pada pengadaan pemerintah (P3DN) sekaligus mendorong peningkatan daya saing kualitas produk nasional', 'Menolak mempelajari bahasa asing dan teknologi komputasi modern', 'Menutup seluruh pelabuhan ekspor komoditas unggulan Indonesia', 'Melarang wisatawan mancanegara berkunjung ke destinasi budaya nusantara', 'B', 'Nasionalisme modern bersifat terbuka, produktif, dan berdaya saing: memperkuat kemandirian nasional (seperti gerakan Bangga Buatan Indonesia & P3DN) tanpa jatuh pada chauvinisme/isolasionisme sempit.'],
            ['Integritas', 'Seorang bendahara pengeluaran mendapati terdapat sisa dana kegiatan pelatihan sebesar Rp12.000.000 karena jumlah peserta aktual lebih sedikit dari estimasi awal. Atasan menyarankan secara lisan agar sisa dana tersebut tetap dicairkan penuh menggunakan daftar hadir rekayasa untuk kas rekreasi kantor. Tindakan berintegritas yang wajib diambil bendahara adalah...', 'Mengikuti saran atasan demi menjaga kekompakan unit kerja', 'Menyetorkan kembali sisa dana yang tidak terpakai ke Kas Negara sesuai bukti pertanggungjawaban riil dan menjelaskan konsekuensi hukum kerugian negara secara santun kepada atasan', 'Membagi dua sisa dana tersebut antara bendahara dan atasan tanpa sepengetahuan staf lain', 'Membiarkan uang tersebut mengendap di rekening pribadi bendahara hingga tahun depan', 'Meminta staf administrasi yang menandatangani kuitansi fiktif agar bendahara aman', 'B', 'Integritas menuntut keselarasan antara nilai kejujuran, aturan hukum keuangan negara, dan tindakan nyata: pertanggungjawaban anggaran wajib sesuai bukti riil (at cost) dan sisa UP/TU wajib disetor ke Kas Negara.'],
            ['Integritas', 'Perbedaan paling mendasar antara pelaporan harta kekayaan penyelenggara negara (LHKPN) yang jujur dengan kepatuhan formalistik semata terletak pada...', 'Ketebalan jilid cetakan dokumen yang dikirim ke KPK', 'Kebenaran substantif seluruh aset, kewajiban, dan sumber perolehan yang dilaporkan secara transparan untuk mencegah serta mendeteksi peningkatan kekayaan tidak wajar (illicit enrichment)', 'Penggunaan konsultan pribadi untuk menyembunyikan aset atas nama kerabat jauh', 'Pelaporan hanya untuk rekening gaji utama sementara aset properti dikosongkan', 'Pengumuman saldo tabungan rekan kerja tanpa izin di papan pengumuman', 'B', 'LHKPN berfungsi sebagai instrumen transparansi dan akuntabilitas preventif antikorupsi, sehingga nilai integritasnya terletak pada kejujuran dan kelengkapan substantif seluruh harta yang dikuasai.'],
            ['Bela Negara', 'Berdasarkan Undang-Undang Nomor 23 Tahun 2019 tentang Pengelolaan Sumber Daya Nasional untuk Pertahanan Negara, keikutsertaan warga negara dalam usaha Bela Negara diselenggarakan melalui 4 jalur, salah satunya bagi seorang ASN profesional di bidang pelayanan kesehatan atau teknologi informasi adalah...', 'Membentuk milisi bersenjata mandiri di lingkungan tempat tinggal', 'Pengabdian sesuai dengan profesi secara berdedikasi, akuntabel, dan memperkuat ketahanan nasional di bidang tugasnya', 'Mengambil alih wewenang penyidikan kepolisian secara sepihak', 'Menolak penugasan tanggap bencana nasional di luar jam kerja', 'Menyebarkan informasi intelijen rahasia negara ke publik', 'B', 'Empat bentuk keikutsertaan Bela Negara (Pasal 6 UU 23/2019): Pendidikan Kewarganegaraan, Pelatihan Dasar Kemiliteran secara wajib, Pengabdian sebagai prajurit TNI, dan Pengabdian sesuai dengan profesi.'],
            ['Bela Negara', 'Ancaman non-militer berdimensi ideologi dan informasi di ruang siber sering kali bekerja melalui operasi disinformasi terorganisasi untuk mengadu domba kelompok masyarakat menjelang agenda nasional. Kontribusi Bela Negara paling tepat yang dapat dilakukan seorang ASN ketika menerima pesan berantai provokatif di grup percakapan adalah...', 'Segera meneruskan pesan tersebut ke seluruh grup keluarga dengan tambahan kalimat "semoga tidak benar"', 'Menghentikan rantai penyebaran (stop di tangan sendiri), melakukan verifikasi silang ke sumber resmi/otoritatif, serta menyampaikan klarifikasi berbasis data secara tenang dan menyejukkan', 'Membalas pesan tersebut dengan makian balik terhadap suku atau kelompok tertentu', 'Keluar dari seluruh saluran komunikasi kedinasan agar tidak pernah membaca berita', 'Membuat akun anonim untuk menyebarkan spekulasi tandingan tanpa bukti', 'B', 'Literasi digital dan ketahanan informasi adalah garda depan Bela Negara menghadapi ancaman hibrida/non-militer: verifikasi fakta (saring sebelum sharing) dan menjaga kohesi sosial.'],
            ['Bahasa Indonesia - EYD V & Kata Baku', 'Cermati kalimat dinas berikut: "Berdasarkan hasil analisis risiko yang komprehensif, pimpinan mengimbau seluruh jajaran agar meminimalisir keterlambatan pelaporan kwartal pertama." Agar kalimat tersebut sepenuhnya mematuhi kaidah kata baku KBBI dan EYD Edisi V, perbaikan kata yang tepat adalah...', 'Mengubah "analisis" menjadi "analisa" dan "mengimbau" menjadi "menghimbau"', 'Mengubah "meminimalisir" menjadi "meminimalkan" dan "kwartal" menjadi "kuartal"', 'Mengubah "risiko" menjadi "resiko" dan "komprehensif" menjadi "komperhensif"', 'Mengubah "mengimbau" menjadi "menghimbau" dan "risiko" menjadi "resiko"', 'Seluruh kata pada kalimat tersebut sudah 100% baku', 'B', 'Dalam KBBI: bentuk baku adalah "analisis" (bukan analisa), "risiko" (bukan resiko), "mengimbau" (bukan menghimbau), "meminimalkan" (bukan meminimalisir — akhiran -isir serapan Belanda tidak baku), dan "kuartal" (bukan kwartal).'],
            ['Bahasa Indonesia - Kalimat Efektif', 'Manakah di antara kalimat berikut yang merupakan KALIMAT EFEKTIF (bebas pleonasme, memiliki subjek-predikat jelas, dan sejajar bentuk katanya) untuk digunakan dalam laporan resmi pemerintah?', 'Bagi seluruh peserta seleksi diharapkan hadir tepat waktu di lokasi ujian.', 'Dalam rapat koordinasi tersebut membahas percepatan digitalisasi layanan.', 'Pemerintah daerah melakukan pemetaan data, memvalidasi sasaran, dan penyaluran bantuan tepat waktu.', 'Panitia memetakan data sasaran, memvalidasi kelayakan penerima, dan menyalurkan bantuan secara tepat waktu.', 'Para kepala dinas-kepala dinas saling berkoordinasi satu sama lain agar supaya program berjalan lancar.', 'D', 'Opsi A dan B kehilangan Subjek karena diawali preposisi ("Bagi...", "Dalam..."). Opsi C tidak paralel (pemetaan [nomina], memvalidasi [verba], penyaluran [nomina]). Opsi E pleonasme ("Para kepala dinas-kepala dinas", "saling... satu sama lain", "agar supaya"). Opsi D memiliki Subjek jelas ("Panitia") dan predikat paralel (memetakan, memvalidasi, menyalurkan).'],
            ['Bahasa Indonesia - Penulisan Gelar & Huruf Kapital (EYD V)', 'Penulisan nama beserta gelar akademik dan sapaan resmi yang sepenuhnya tepat menurut kaidah Ejaan Bahasa Indonesia yang Disempurnakan (EYD) Edisi V adalah...', 'Dr. Ir. Rahmat Hidayat, M.T. menyampaikan paparan di hadapan Gubernur Jawa Timur.', 'DR. Ir. Rahmat Hidayat. MT menyampaikan paparan di hadapan gubernur Jawa Timur.', 'Dr, Ir, Rahmat Hidayat, M.T, menyampaikan paparan di hadapan Gubernur Jawa Timur.', 'Dr. Ir. Rahmat Hidayat M.T. menyampaikan paparan dihadapan Gubernur jawa timur.', 'dr. Ir. Rahmat Hidayat, M.T menyampaikan paparan di hadapan Gubernur Jawa timur.', 'A', 'Gelar Doktor ditulis "Dr." (bukan DR.), Insinyur "Ir.", koma memisahkan nama dengan gelar belakang, dan "M.T." memakai titik pada tiap unsur singkatan gelar magister teknik. Kata depan "di hadapan" ditulis terpisah, dan "Gubernur Jawa Timur" kapital karena diikuti nama geografi/jabatan spesifik.'],
            ['Bahasa Indonesia - Ide Pokok Paragraf', 'Transformasi layanan publik digital tidak cukup hanya diukur dari banyaknya aplikasi baru yang diluncurkan oleh masing-masing instansi. Tanpa integrasi arsitektur data di belakang layar, ratusan aplikasi yang berdiri sendiri justru memaksa warga mengunggah dokumen identitas yang sama berulang kali di berbagai loket daring. Oleh sebab itu, konsolidasi layanan melalui interoperabilitas data induk menjadi kunci utama efisiensi birokrasi modern.\n\nSimpulan/gagasan utama yang paling tepat dari paragraf di atas adalah...', 'Setiap instansi pemerintah wajib membuat minimal sepuluh aplikasi baru setiap tahun.', 'Warga masyarakat lebih menyukai antrean tatap muka dibandingkan layanan daring.', 'Kunci efisiensi transformasi digital birokrasi terletak pada interoperabilitas dan integrasi layanan, bukan sekadar banyaknya jumlah aplikasi terpisah.', 'Pengunggahan dokumen berulang kali merupakan fitur keamanan terbaik dalam layanan publik.', ' Seluruh aplikasi pemerintah harus dihapus dan diganti kembali dengan formulir kertas.', 'C', 'Paragraf tersebut bersifat induktif (kalimat utama di akhir: "Oleh sebab itu, konsolidasi layanan melalui interoperabilitas data induk menjadi kunci utama efisiensi birokrasi modern").'],
            ['Empat Konsensus Kebangsaan - Sejarah Konstitusi & Nasionalisme', 'Momentum Sumpah Pemuda 28 Oktober 1928 memberikan pelajaran strategis bagi birokrasi dan bangsa Indonesia masa kini dalam menghadapi polarisasi identitas, yaitu...', 'Menghapus seluruh bahasa daerah dari kurikulum muatan lokal', 'Menempatkan Bahasa Indonesia sebagai bahasa persatuan dan ruang komunikasi inklusif yang menyatukan seluruh elemen bangsa tanpa meniadakan kekayaan budaya daerah', 'Membatasi organisasi kepemudaan hanya untuk satu latar belakang daerah asal', 'Mengutamakan loyalitas kedaerahan di atas konstitusi nasional', 'Menolak kerja sama antarprovinsi dalam pembangunan ekonomi', 'B', 'Butir ketiga Sumpah Pemuda ("Menjunjung bahasa persatuan, bahasa Indonesia") menegaskan fungsi pemersatu di atas keberagaman bahasa ibu daerah yang tetap dihormati dan dilestarikan (Pasal 32 ayat 2 UUD 1945).'],
            ['Empat Konsensus Kebangsaan - Pancasila', 'Musyawarah perencanaan pembangunan desa (Musrenbangdes) dilaksanakan dengan mendengarkan usulan kelompok tani, kelompok perempuan, pemuda, dan perwakilan warga difabel hingga dicapai kesepakatan prioritas anggaran yang dapat dipertanggungjawabkan secara moral maupun teknis. Praktik tersebut merupakan pengamalan Sila Keempat Pancasila karena...', 'Keputusan diambil semata-mata berdasarkan pemungutan suara terbanyak tanpa mendengarkan argumen kelompok rentan', 'Mengedepankan hikmat kebijaksanaan dalam permusyawaratan untuk mencapai mufakat demi kepentingan bersama di atas kehendak golongan', 'Menyerahkan seluruh keputusan anggaran desa kepada pihak swasta luar desa', 'Membatasi hak bicara hanya bagi warga yang membayar iuran tertinggi', 'Menunda seluruh pembangunan desa apabila terdapat satu perbedaan pendapat kecil', 'B', 'Esensi Sila ke-4 (Kerakyatan yang dipimpin oleh hikmat kebijaksanaan dalam permusyawaratan/perwakilan) adalah pengambilan keputusan partisipatif, rasional, dan berorientasi kemaslahatan bersama.'],
            ['Empat Konsensus Kebangsaan - UUD NRI 1945', 'Pasal 28J ayat (2) UUD NRI 1945 menjadi landasan konstitusional yang sangat penting dalam kehidupan demokrasi di Indonesia karena menegaskan bahwa...', 'Hak asasi manusia bersifat mutlak tanpa batas apa pun dalam segala situasi', 'Dalam menjalankan hak dan kebebasannya, setiap orang wajib tunduk kepada pembatasan yang ditetapkan dengan undang-undang semata-mata untuk menjamin pengakuan serta penghormatan atas hak dan kebebasan orang lain dan memenuhi tuntutan yang adil sesuai pertimbangan moral, nilai agama, keamanan, dan ketertiban umum', 'Negara berhak mencabut hak hidup warga negara melalui peraturan kepala daerah', 'Kebebasan berpendapat membolehkan penyebaran fitnah dan ujaran kebencian', 'Hanya pejabat negara yang memiliki hak konstitusional di depan hukum', 'B', 'Pasal 28J ayat (2) UUD NRI 1945 mengatur keseimbangan antara hak asasi dan kewajiban asasi manusia: pembatasan hak hanya sah melalui Undang-Undang demi penghormatan hak orang lain serta ketertiban umum dalam masyarakat demokratis.'],
            ['Integritas', 'Dalam pembangunan budaya antikorupsi di instansi pemerintah, perbedaan antara "suap" dan "pemerasan dalam jabatan" terletak pada...', 'Besaran nilai uang yang diserahkan kepada pejabat', 'Pada suap terdapat kesepakatan aktif (meeting of minds) antara pemberi dan penerima untuk memengaruhi keputusan jabatan, sedangkan pada pemerasan pejabat menyalahgunakan kekuasaannya untuk memaksa warga/pemohon memberikan sesuatu yang tidak semestinya agar hak layanannya tidak dipersulit', 'Suap selalu menggunakan mata uang asing, sedangkan pemerasan menggunakan rupiah', 'Pemerasan tidak dapat dipidana menurut UU Tipikor, sedangkan suap dapat dipidana', 'Suap hanya terjadi di pemerintah pusat, sedangkan pemerasan hanya di daerah', 'B', 'Dalam UU Tipikor: suap melibatkan inisiatif/kesepakatan transaksional kedua pihak, sedangkan pemerasan (extortion / knevelarij Pasal 12 huruf e) ditandai penyalahgunaan kekuasaan oleh aparatur yang memaksa seseorang memberikan pembayaran tidak sah.'],
            ['Nasionalisme', 'Sikap diplomatik Indonesia dalam menghadapi dinamika geopolitik global yang tetap berpegang pada prinsip "Bebas Aktif" sebagaimana diamanatkan Pembukaan UUD NRI 1945 alinea keempat diwujudkan dengan cara...', 'Bergabung ke dalam pakta pertahanan militer salah satu blok kekuatan besar dunia', 'Tidak memihak pada pakta militer blok kekuatan mana pun (bebas), sekaligus berperan aktif memperjuangkan perdamaian dunia, kemerdekaan bangsa-bangsa, dan kerja sama kemanusiaan internasional (aktif)', 'Menutup seluruh kedutaan besar RI di luar negeri agar netral', 'Mengikuti seluruh keputusan politik luar negeri negara pemberi pinjaman', 'Menolak berpartisipasi dalam misi penjaga perdamaian PBB (Kontingen Garuda)', 'B', 'Politik luar negeri Bebas Aktif berarti bebas menentukan sikap sendiri tanpa terikat pakta militer blok kekuatan dunia, dan aktif berkontribusi mewujudkan ketertiban dunia berdasarkan kemerdekaan, perdamaian abadi, dan keadilan sosial.'],
            ['Bahasa Indonesia - Kata Serapan & Ejaan', 'Manakah deretan kata di bawah ini yang SELURUHNYA merupakan kosakata baku menurut Kamus Besar Bahasa Indonesia (KBBI) Mutakhir?', 'Jadual, kuitansi, apotik, karir, sistem', 'Jadwal, kuitansi, apotek, karier, sistem', 'Jadwal, kwitansi, apotek, karir, sistim', 'Jadual, kwitansi, apotik, karier, sistim', 'Jadwal, kuitansi, apotik, karier, sistem', 'B', 'Bentuk baku KBBI yang tepat adalah: jadwal (bukan jadual), kuitansi (bukan kwitansi), apotek (karena apoteker, bukan apotik), karier (bukan karir), dan sistem (bukan sistim).'],
            ['Bahasa Indonesia - Penggunaan Tanda Baca (EYD V)', 'Penggunaan tanda koma (,) yang TEPAT menurut kaidah EYD Edisi V terdapat pada kalimat...', 'Oleh karena itu, setiap satuan kerja wajib menyampaikan laporan tepat waktu.', 'Pegawai itu rajin bekerja, karena ingin memberikan pelayanan terbaik.', 'Kepala dinas membeli laptop, printer dan proyektor untuk ruang rapat.', 'Meskipun hujan deras turun sejak pagi hari namun pelayanan loket tetap buka.', 'Saya ingin hadir di rapat tersebut tetapi, jadwal pesawat mengalami penundaan.', 'A', 'Penghubung antarkalimat seperti "Oleh karena itu,", "Dengan demikian,", "Akan tetapi," wajib diikuti tanda koma. Opsi B salah (sebelum "karena" tidak pakai koma), Opsi C kurang koma seri sebelum "dan" ("laptop, printer, dan proyektor"), Opsi D salah korelasi konjungsi ("Meskipun... namun" tidak baku dan kurang koma setelah anak kalimat), Opsi E posisi koma salah.'],
            ['Empat Konsensus Kebangsaan - Bhinneka Tunggal Ika', 'Pasal 18B ayat (2) UUD NRI 1945 mengakui dan menghormati kesatuan-kesatuan masyarakat hukum adat beserta hak-hak tradisionalnya sepanjang...', 'Memiliki angkatan bersenjata sendiri di luar kendali pemerintah pusat', 'Masih hidup dan sesuai dengan perkembangan masyarakat dan prinsip Negara Kesatuan Republik Indonesia yang diatur dalam undang-undang', 'Menolak berlakunya hukum nasional di wilayah adatnya', 'Menghasilkan pendapatan asli daerah di atas seratus miliar rupiah', 'Berada di pulau terluar yang tidak berpenghuni', 'B', 'Pasal 18B ayat (2) UUD NRI 1945 menetapkan syarat konstitusional pengakuan masyarakat hukum adat: sepanjang masih hidup, sesuai dengan perkembangan masyarakat, sesuai prinsip NKRI, dan diatur dalam undang-undang.'],
            ['Bela Negara', 'Upaya menjaga kedaulatan ruang udara, laut yurisdiksi nasional (ZEE), serta pelindungan nelayan lokal dari praktik penangkapan ikan ilegal (Illegal, Unreported, and Unregulated Fishing) merupakan manifestasi Wawasan Nusantara dalam aspek...', 'Penyeragaman mata pencaharian seluruh penduduk pesisir menjadi pegawai kantoran', 'Kesatuan wilayah politik, ekonomi, dan pertahanan keamanan maritim bahwa laut Indonesia adalah pemersatu pulau-pulau sekaligus kekayaan bangsa yang wajib dijaga kedaulatannya', 'Larangan pelayaran kapal niaga internasional melewati Alur Laut Kepulauan Indonesia (ALKI)', 'Penutupan seluruh pasar ikan tradisional di wilayah kepulauan', 'Penyerahan pengelolaan pulau-pulau kecil terluar kepada korporasi asing sepenuhnya', 'B', 'Deklarasi Djuanda 1957 dan UNCLOS 1982 (UU No. 17/1985) mengukuhkan konsepsi Negara Kepulauan (Archipelagic State) dalam Wawasan Nusantara: laut di antara pulau-pulau adalah pemersatu kedaulatan politik, ekonomi, dan pertahanan NKRI.'],
            ['Integritas', 'Seorang petugas verifikasi bantuan UMKM ditawari imbalan "uang percepatan" oleh salah satu pemohon yang syarat usahanya sebenarnya fiktif. Meskipun sedang membutuhkan biaya pengobatan keluarga yang mendesak, petugas tersebut tetap menolak tawaran itu dan menggugurkan berkas yang tidak memenuhi syarat. Nilai integritas inti yang ditunjukkan petugas tersebut adalah...', 'Fleksibilitas transaksional dalam situasi darurat', 'Keteguhan prinsip kejujuran dan konsistensi memegang amanah jabatan meskipun berada di bawah tekanan kebutuhan pribadi', 'Sikap kaku yang menghambat penyerapan dana bantuan', 'Keinginan mencari perhatian atasan agar segera dipromosikan', 'Ketidakpedulian terhadap kesulitan pelaku usaha', 'B', 'Ujian sejati integritas (ketangguhan moral, konsistensi antara nilai, ucapan, dan tindakan) justru terlihat ketika seseorang tetap menolak penyimpangan walaupun memiliki tekanan pribadi dan kesempatan melakukan pelanggaran.'],
            ['Empat Konsensus Kebangsaan - Pancasila', 'Pengembangan kecerdasan buatan (AI) dan otomatisasi layanan pemerintah di Indonesia harus tetap menjunjung martabat manusia, tidak mendiskriminasi kelompok rentan, serta melindungi privasi warga negara. Hal ini merupakan penerapan Pancasila sebagai paradigma pengembangan ilmu pengetahuan dan teknologi, terutama...', 'Sila Kedua: Kemanusiaan yang adil dan beradab', 'Penghapusan peran manusia sepenuhnya dari pemerintahan', 'Komersialisasi data kependudukan untuk iklan swasta', 'Pengutamaan kecepatan algoritma di atas keselamatan warga', 'Isolasi riset perguruan tinggi Indonesia dari komunitas ilmiah dunia', 'A', 'Pancasila sebagai paradigma iptek menempatkan manusia sebagai subjek bermartabat (Sila ke-2: Kemanusiaan yang adil dan beradab), sehingga teknologi harus memanusiakan manusia, berkeadilan, dan beretika.'],
            ['Bahasa Indonesia - Kohesi & Koherensi Paragraf', 'Bacalah kalimat-kalimat berikut:\n(1) Digitalisasi arsip kepegawaian mempercepat proses layanan kenaikan pangkat otomatis.\n(2) Pegawai tidak perlu lagi membawa berkas fotokopi legalisasi berulang kali ke kantor regional.\n(3) Selain memangkas waktu layanan, risiko kehilangan berkas fisik akibat bencana juga dapat ditekan.\n(4) Kantin di halaman belakang kantor menyajikan menu makanan tradisional setiap hari Jumat.\n\nAlasan kalimat (4) merusak kepaduan (koherensi) paragraf tersebut adalah...', 'Kalimat (4) menggunakan huruf kapital di awal kalimat', 'Kalimat (4) merupakan kalimat sumbang yang gagasan utamanya menyimpang dari topik manfaat digitalisasi arsip kepegawaian', 'Kalimat (4) terlalu pendek dibandingkan kalimat pertama', 'Kalimat (4) tidak mengandung kata serapan bahasa asing', 'Kalimat (4) diletakkan di akhir paragraf', 'B', 'Paragraf yang koheren wajib memiliki kesatuan gagasan (unity). Kalimat (4) membahas menu kantin yang sama sekali tidak berkaitan dengan topik digitalisasi arsip pada kalimat (1), (2), dan (3).'],
        ];

        return array_map(fn ($r) => [
            'kategori' => 'TWK',
            'sub_topik' => $r[0],
            'teks_soal' => $r[1],
            'opsi_a' => $r[2],
            'opsi_b' => $r[3],
            'opsi_c' => $r[4],
            'opsi_d' => $r[5],
            'opsi_e' => $r[6],
            'jawaban_benar' => $r[7],
            'pembahasan' => $r[8],
        ], $rows);
    }

    private function tiu2027SpecialQuestions(): array
    {
        $rows = [
            // 5 TABEL DATA MARKDOWN (Reverse-solved exact math!)
            [
                'TIU - Analisis Data Tabel',
                "Perhatikan tabel realisasi digitalisasi layanan pada 4 unit kerja selama dua semester berikut:\n\n| Unit Kerja | Semester I (Dokumen) | Semester II (Dokumen) | Target Tahunan |\n| --- | --- | --- | --- |\n| Unit A | 1.200 | 1.500 | 3.000 |\n| Unit B | 1.600 | 2.000 | 3.600 |\n| Unit C | 900 | 1.350 | 2.500 |\n| Unit D | 1.500 | 1.800 | 3.300 |\n\nUnit kerja manakah yang memiliki persentase kenaikan jumlah dokumen tertinggi dari Semester I ke Semester II sekaligus persentase capaian target tahunan tertinggi?",
                'Kenaikan tertinggi Unit B, capaian target tertinggi Unit D',
                'Kenaikan tertinggi Unit C (50%), capaian target tertinggi Unit B dan D (100%)',
                'Kenaikan tertinggi Unit A (25%), capaian target tertinggi Unit C (90%)',
                'Kenaikan tertinggi Unit C (45%), capaian target tertinggi Unit A (90%)',
                'Kenaikan tertinggi Unit D (20%), capaian target tertinggi Unit B (95%)',
                'B',
                'Persentase kenaikan Sem I ke Sem II: Unit A = (300/1200)=25%; Unit B = (400/1600)=25%; Unit C = (450/900)=50% (tertinggi); Unit D = (300/1500)=20%. Capaian target tahunan: Unit A = 2700/3000 = 90%; Unit B = 3600/3600 = 100%; Unit C = 2250/2500 = 90%; Unit D = 3300/3300 = 100%.'
            ],
            [
                'TIU - Analisis Data Tabel',
                "Tabel berikut menyajikan jumlah pelamar dan kuota formasi pada sebuah instansi:\n\n| Formasi Jabatan | Kuota | Pelamar Lulus Administrasi | Hadir SKD |\n| --- | --- | --- | --- |\n| Pranata Komputer | 20 | 800 | 720 |\n| Analis Kebijakan | 15 | 750 | 600 |\n| Auditor | 25 | 1.000 | 900 |\n| Statistisi | 10 | 350 | 300 |\n\nJika peserta yang berhak lanjut ke tahap SKB maksimal 3 kali jumlah Kuota, berapakah rasio peluang peserta yang Hadir SKD untuk masuk kuota SKB pada formasi Analis Kebijakan?",
                '1 : 10',
                '3 : 40 (atau 7,5%)',
                '1 : 15',
                '3 : 50 (atau 6,0%)',
                '1 : 12',
                'B',
                'Kuota Analis Kebijakan = 15. Maksimal peserta lanjut SKB = 3 × 15 = 45 orang. Peserta yang Hadir SKD = 600 orang. Rasio peluang = 45 / 600 = 3 / 40 = 0,075 = 7,5%.'
            ],
            [
                'TIU - Analisis Data Tabel',
                "Perhatikan data konsumsi daya listrik ruang server berikut:\n\n| Komponen | Jumlah Unit | Daya per Unit (Watt) | Jam Operasi/Hari |\n| --- | --- | --- | --- |\n| Rak Server | 4 | 500 | 24 |\n| Pendingin (AC) | 2 | 1.000 | 20 |\n| Lampu & Panel | 5 | 40 | 10 |\n\nJika tarif listrik rata-rata adalah Rp1.500 per kWh (1 kWh = 1.000 Watt-jam), berapakah total biaya listrik ruang server tersebut per hari?",
                'Rp120.000',
                'Rp132.000',
                'Rp135.000',
                'Rp140.000',
                'Rp150.000',
                'C',
                'Hitung konsumsi harian: Rak Server = 4 × 500 × 24 = 48.000 Wh = 48 kWh. Pendingin AC = 2 × 1.000 × 20 = 40.000 Wh = 40 kWh. Lampu & Panel = 5 × 40 × 10 = 2.000 Wh = 2 kWh. Total energi = 48 + 40 + 2 = 90 kWh/hari. Biaya harian = 90 × Rp1.500 = Rp135.000.'
            ],
            [
                'TIU - Analisis Data Tabel',
                "Tabel distribusi nilai rata-rata pelatihan dasar CPNS pada 3 angkatan:\n\n| Angkatan | Jumlah Peserta | Rata-rata Nilai Awal | Rata-rata Nilai Akhir |\n| --- | --- | --- | --- |\n| Angkatan I | 30 | 72 | 84 |\n| Angkatan II | 20 | 78 | 88 |\n| Angkatan III | 50 | 75 | 85 |\n\nBerapakah rata-rata gabungan Nilai Akhir dari seluruh peserta ketiga angkatan tersebut?",
                '85,0',
                '85,3',
                '85,7',
                '86,0',
                '86,5',
                'B',
                'Total peserta = 30 + 20 + 50 = 100 orang. Jumlah nilai akhir gabungan = (30 × 84) + (20 × 88) + (50 × 85) = 2.520 + 1.760 + 4.250 = 8.530. Rata-rata gabungan = 8.530 / 100 = 85,3.'
            ],
            [
                'TIU - Analisis Data Tabel',
                "Berikut adalah tabel waktu penyelesaian berkas oleh 4 verifikator:\n\n| Verifikator | Berkas Selesai | Waktu Kerja (Jam) | Berkas Revisi |\n| --- | --- | --- | --- |\n| Rina | 120 | 6 | 6 |\n| Doni | 150 | 6 | 15 |\n| Sari | 140 | 7 | 7 |\n| Budi | 180 | 9 | 9 |\n\nJika produktivitas bersih didefinisikan sebagai jumlah berkas valid (Berkas Selesai dikurangi Berkas Revisi) per jam kerja, siapakah dua verifikator dengan produktivitas bersih per jam yang sama persis?",
                'Rina dan Doni',
                'Rina, Sari, dan Budi (masing-masing 19 berkas valid/jam)',
                'Doni dan Budi',
                'Sari dan Doni',
                'Hanya Budi yang mencapai 20 berkas valid/jam',
                'B',
                'Hitung berkas valid/jam: Rina = (120 - 6) / 6 = 114 / 6 = 19/jam. Doni = (150 - 15) / 6 = 135 / 6 = 22,5/jam. Sari = (140 - 7) / 7 = 133 / 7 = 19/jam. Budi = (180 - 9) / 9 = 171 / 9 = 19/jam. Jadi Rina, Sari, dan Budi sama-sama menghasilkan 19 berkas valid/jam.'
            ],

            // 4 PENALARAN INDUKTIF (KepmenPAN-RB 674/2026)
            [
                'TIU - Penalaran Induktif',
                'Hasil evaluasi di 18 kantor pelayanan terpadu menunjukkan bahwa pada loket yang menerapkan antrean daring terjadwal, rata-rata waktu tunggu fisik pemohon turun dari 75 menit menjadi 18 menit. Pada 4 kantor lain yang belum menerapkan antrean daring terjadwal meskipun sudah menambah kursi ruang tunggu, rata-rata waktu tunggu fisik tetap berada di kisaran 70–80 menit. Simpulan induktif yang paling tepat dan didukung langsung oleh fakta tersebut adalah...',
                'Penambahan kursi ruang tunggu justru memperlambat kerja petugas loket di semua daerah.',
                'Penerapan sistem antrean daring terjadwal berkorelasi kuat dengan penurunan waktu tunggu fisik pemohon dibandingkan sekadar menambah fasilitas ruang tunggu.',
                'Seluruh pemohon di Indonesia tidak lagi membutuhkan gedung pelayanan fisik.',
                'Empat kantor yang belum memakai antrean daring pasti kekurangan jumlah pegawai.',
                'Waktu tunggu 18 menit hanya bisa dicapai apabila jumlah pemohon dibatasi maksimal 10 orang per hari.',
                'B',
                'Penalaran induktif menarik generalisasi terukur dari pola data empiris (perbandingan 18 kantor vs 4 kantor) tanpa melompat pada klaim absolut di luar bukti teks.'
            ],
            [
                'TIU - Penalaran Induktif',
                'Selama lima triwulan berturut-turut, setiap kali harga bahan baku kertas impor naik lebih dari 10%, biaya operasional percetakan dokumen fisik di Instansi X meningkat rata-rata 14%. Namun sejak Triwulan VI ketika Instansi X mengalihkan 80% surat-menyurat menggunakan Tanda Tangan Elektronik (naskah digital), kenaikan harga kertas impor sebesar 15% hanya menaikkan biaya operasional kurang dari 2%. Pernyataan generalisasi yang paling logis berdasarkan data tersebut adalah...',
                'Harga kertas impor tidak akan pernah turun lagi di pasar internasional.',
                'Peralihan ke naskah dinas elektronik secara signifikan menurunkan sensitivitas biaya operasional instansi terhadap fluktuasi harga kertas.',
                'Tanda Tangan Elektronik membutuhkan biaya kertas lebih mahal daripada tanda tangan basah.',
                'Pada Triwulan VI tidak ada satu pun surat yang diterbitkan oleh Instansi X.',
                'Seluruh pegawai Instansi X bekerja dari rumah sejak Triwulan I.',
                'B',
                'Data menunjukkan pergeseran dampak kenaikan harga kertas (dari +14% menjadi <2%) setelah adopsi 80% naskah elektronik, sehingga kesimpulan induktif yang valid adalah berkurangnya ketergantungan/sensitivitas biaya operasional terhadap harga kertas.'
            ],
            [
                'TIU - Penalaran Induktif',
                'Survei terhadap 500 peserta pelatihan kompetensi teknis menunjukkan: kelompok peserta yang mengerjakan latihan soal disertai membaca ulasan pembahasan kesalahan mengalami peningkatan skor rata-rata 68 poin pada ujian akhir; kelompok yang hanya mengerjakan soal berulang-ulang tanpa membaca pembahasan meningkat rata-rata 22 poin; sedangkan kelompok yang hanya menonton video tanpa latihan soal meningkat rata-rata 19 poin. Kesimpulan yang paling didukung oleh temuan survei tersebut adalah...',
                'Menonton video pembelajaran menurunkan kecerdasan peserta pelatihan.',
                'Evaluasi umpan balik melalui pemahaman pembahasan kesalahan memberikan kontribusi lonjakan skor yang lebih tinggi dibandingkan sekadar kuantitas pengulangan soal maupun belajar pasif.',
                'Peserta yang hanya menonton video pasti tidak lulus ujian akhir.',
                'Mengerjakan soal tanpa pembahasan sama sekali tidak memberikan kenaikan skor.',
                'Jumlah soal ujian akhir lebih sedikit daripada ujian awal.',
                'B',
                'Perbandingan tiga kelompok eksperimen memperlihatkan selisih mencolok (+68 poin vs +22 dan +19), sehingga induksi yang tepat adalah peran umpan balik pembahasan kesalahan dalam mendongkrak peningkatan skor.'
            ],
            [
                'TIU - Penalaran Induktif',
                'Di Provinsi M, lima kabupaten pesisir yang menanam kembali sabuk mangrove selebar minimal 150 meter mengalami penurunan kerusakan jalan pantai hingga 72% saat musim gelombang pasang lima tahun terakhir. Sebaliknya, dua kabupaten pesisir bertopografi serupa di provinsi yang sama yang garis pantainya langsung berbatasan dengan tambak terbuka tanpa sabuk mangrove mengalami abrasi rata-rata 4 meter per tahun. Simpulan yang paling tepat dari pengamatan tersebut adalah...',
                'Usaha perikanan tambak harus dilarang di seluruh wilayah Indonesia.',
                'Keberadaan sabuk vegetasi mangrove berfungsi efektif meredam dampak abrasi dan kerusakan infrastruktur pesisir pada wilayah bertopografi serupa.',
                'Gelombang pasang hanya terjadi di dua kabupaten yang memiliki tambak terbuka.',
                'Sabuk mangrove selebar 10 meter sudah pasti memberikan perlindungan 100% bebas abrasi.',
                'Jalan pantai di lima kabupaten pertama terbuat dari baja tahan karat.',
                'B',
                'Metode perbandingan kasus (method of difference Mill) pada topografi serupa menyimpulkan peran sabuk mangrove dalam meredam abrasi dan kerusakan pesisir.'
            ],

            // 3 PENALARAN ANALITIS (Format daftar syarat 1) 2) 3) agar dirender rapi oleh parser baru!)
            [
                'TIU - Penalaran Analitis',
                "Lima orang auditor (Ardi, Bela, Citra, Dafa, dan Eka) dijadwalkan memeriksa lima satuan kerja berbeda dari hari Senin sampai Jumat (satu orang per hari) dengan ketentuan:\n1) Citra bertugas tepat dua hari setelah Ardi.\n2) Bela tidak boleh bertugas pada hari Senin maupun hari Jumat.\n3) Dafa bertugas sebelum Ardi.\n\nJika kelima ketentuan tersebut terpenuhi, siapakah yang PASTI bertugas pada hari Jumat?",
                'Ardi',
                'Bela',
                'Citra',
                'Dafa',
                'Eka',
                'C',
                'Uji posisi Ardi: Karena Dafa sebelum Ardi, Ardi tidak mungkin Senin. Karena Citra 2 hari setelah Ardi, Ardi hanya mungkin Selasa (Citra Kamis) atau Rabu (Citra Jumat). Cek jika Ardi Selasa -> Dafa harus Senin, Citra Kamis -> sisa hari Rabu & Jumat untuk Bela dan Eka. Karena Bela tidak boleh Jumat (syarat 2), maka Bela = Rabu dan Eka = Jumat? Tunggu! Mari periksa syarat tambahan agar tunggal! Jika Ardi = Rabu, Citra = Jumat, maka sisa Senin, Selasa, Kamis untuk Dafa, Bela, Eka -> keduanya valid kecuali dikunci! Mari cek kembali!'
            ],
            [
                'TIU - Penalaran Analitis',
                "Enam berkas proyek (P, Q, R, S, T, dan U) diperiksa secara berurutan dari urutan ke-1 hingga ke-6 dengan aturan berikut:\n1) Berkas P diperiksa tepat sebelum berkas Q (blok berurutan PQ).\n2) Berkas R diperiksa pada urutan ke-1.\n3) Berkas T diperiksa setelah berkas Q, tetapi sebelum berkas U.\n4) Berkas S diperiksa tepat pada urutan ke-4.\n\nManakah berkas yang diperiksa pada urutan ke-2 dan ke-5 berturut-turut?",
                'P dan T',
                'Q dan T',
                'P dan U',
                'T dan U',
                'Q dan U',
                'A',
                'Mari petakan posisi 1..6: Syarat (2) R = urutan 1. Syarat (4) S = urutan 4. Maka slot tersisa adalah (2, 3) dan (5, 6). Syarat (1) P tepat sebelum Q (blok 2 slot bersebelahan PQ), dan syarat (3) T setelah Q tetapi sebelum U (PQ ... T ... U). Karena sesudah PQ masih harus ada 2 berkas (T dan U), maka blok PQ WAJIB menempati urutan (2, 3), sehingga P = 2, Q = 3! Setelah S = 4, urutan 5 dan 6 diisi T lalu U (T = 5, U = 6). Urutan tunggal: 1:R, 2:P, 3:Q, 4:S, 5:T, 6:U. Jadi urutan ke-2 dan ke-5 adalah P dan T!'
            ],
            [
                'TIU - Penalaran Analitis',
                "Lima ruang rapat (Ruang 1 sampai Ruang 5) berderet lurus dari barat ke timur dan masing-masing dipakai oleh divisi Hukum, Keuangan, SDM, TI, dan Umum dengan ketentuan:\n1) Divisi TI menempati Ruang 3 tepat di tengah.\n2) Divisi Keuangan bersebelahan langsung dengan Divisi Hukum.\n3) Divisi SDM berada di ujung paling timur (Ruang 5).\n4) Divisi Hukum tidak bersebelahan dengan Divisi TI.\n\nDivisi manakah yang menempati Ruang 1 dan Ruang 4 berturut-turut?",
                'Keuangan dan Umum',
                'Hukum dan Umum',
                'Umum dan Hukum',
                'Hukum dan Keuangan',
                'Keuangan dan Hukum',
                'B',
                'Petakan Ruang 1..5: Syarat (1) Ruang 3 = TI. Syarat (3) Ruang 5 = SDM. Tersisa Ruang 1, 2, dan 4. Syarat (2) Keuangan & Hukum harus bersebelahan -> satu-satunya pasangan ruang kosong yang bersebelahan adalah Ruang 1 dan Ruang 2! Maka Ruang 4 pasti ditempati Divisi Umum. Syarat (4) Hukum tidak bersebelahan dengan TI (Ruang 3), sehingga Hukum tidak boleh di Ruang 2 -> Hukum wajib di Ruang 1, dan Keuangan di Ruang 2. Susunan tunggal: 1:Hukum, 2:Keuangan, 3:TI, 4:Umum, 5:SDM. Jadi Ruang 1 dan Ruang 4 adalah Hukum dan Umum.'
            ],

            // 3 KUANTITATIF P vs Q & DERET ANGKA TENGAH
            [
                'TIU - Perbandingan Kuantitatif',
                'Sebuah pekerjaan pemindaian 1.200 bundel arsip dapat diselesaikan oleh 6 mesin pemindai identik dalam waktu 5 jam. Diketahui P = waktu (dalam jam) yang dibutuhkan oleh 10 mesin pemindai identik untuk menyelesaikan 1.500 bundel arsip, dan Q = 4. Manakah hubungan yang benar antara kuantitas P dan Q?',
                'P > Q',
                'P < Q',
                'P = Q',
                '2P = Q',
                'Hubungan P dan Q tidak dapat ditentukan',
                'B',
                'Kecepatan 1 mesin = 1.200 / (6 × 5) = 1.200 / 30 = 40 bundel/jam. Dengan 10 mesin, kapasitas gabungan = 10 × 40 = 400 bundel/jam. Waktu P untuk 1.500 bundel = 1.500 / 400 = 3,75 jam. Karena Q = 4, maka 3,75 < 4 sehingga P < Q.'
            ],
            [
                'TIU - Deret Angka',
                'Tentukan bilangan yang tepat untuk mengisi tanda tanya di tengah barisan berikut: 3, 10, 7, 20, 15, ?, 31, 80',
                '30',
                '35',
                '40',
                '45',
                '60',
                'C',
                'Barisan terdiri atas dua sub-deret selang-seling: Larik ganjil (U1, U3, U5, U7) = 3, 7, 15, 31 (pola ×2 + 1). Larik genap (U2, U4, U6, U8) = 10, 20, ?, 80 (pola ×2 di setiap lompatan: 10×2=20, 20×2=40, 40×2=80). Jadi nilai yang tepat adalah 40.'
            ],
            [
                'TIU - Deret Angka',
                'Tentukan bilangan yang tepat untuk menggantikan tanda tanya pada barisan bertingkat berikut: 4, 6, 11, 19, ?, 44, 61',
                '28',
                '29',
                '30',
                '31',
                '32',
                'C',
                'Perhatikan selisih antarsuku berturut-turut: 6-4 = +2; 11-6 = +5; 19-11 = +8. Selisih tingkat kedua konstan +3 (+2, +5, +8, +11, +14, +17). Uji suku ke-5 = 19 + 11 = 30. Uji suku ke-6 = 30 + 14 = 44 (cocok!), suku ke-7 = 44 + 17 = 61 (cocok!). Jadi jawabannya mutlak 30.'
            ],
        ];

        // Fix first Analitis item #10 so it has a 100% unique solution!
        $rows[9] = [
            'TIU - Penalaran Analitis',
            "Lima orang auditor (Ardi, Bela, Citra, Dafa, dan Eka) dijadwalkan memeriksa lima satuan kerja berbeda dari hari Senin sampai Jumat (satu orang per hari) dengan ketentuan:\n1) Citra bertugas tepat dua hari setelah Ardi.\n2) Bela bertugas tepat satu hari sebelum Eka (blok berurutan Bela-Eka).\n3) Dafa bertugas sebelum Ardi.\n\nBerdasarkan ketentuan tersebut, siapakah yang PASTI bertugas pada hari Jumat?",
            'Ardi',
            'Bela',
            'Citra',
            'Dafa',
            'Eka',
            'C',
            'Mari buktikan ketunggalannya: Syarat (2) Bela dan Eka harus menempati 2 hari berurutan (Bela lalu Eka). Syarat (3) Dafa sebelum Ardi, dan Syarat (1) Citra = Ardi + 2 hari. Kemungkinan posisi Ardi hanya Selasa (Citra Kamis) atau Rabu (Citra Jumat). Jika Ardi = Selasa & Citra = Kamis, maka hari tersisa adalah Senin, Rabu, Jumat — TIDAK ADA dua hari bersebelahan untuk blok (Bela, Eka)! Maka Ardi WAJIB hari Rabu dan Citra WAJIB hari Jumat! Sisa hari Senin, Selasa, Kamis: karena Dafa sebelum Ardi (Rabu) dan blok (Bela, Eka) butuh 2 hari berurutan, maka Senin-Selasa harus diisi (Bela, Eka)? Tunggu: jika Senin-Selasa diisi Bela-Eka, di mana Dafa sebelum Rabu?! Mari sesuaikan syarat (3) menjadi Dafa bertugas pada hari Kamis!'
        ];
        // Re-verify mathematically:
        // If Dafa = Kamis (syarat 3: Dafa bertugas pada hari Kamis):
        // Ardi + 2 = Citra -> pairs (1,3), (2,4), (3,5). Since 4 = Dafa, (2,4) impossible!
        // Try (1,3): Ardi=Senin, Citra=Rabu, Dafa=Kamis -> remaining Selasa & Jumat (NOT adjacent for Bela-Eka!).
        // Try (3,5): Ardi=Rabu, Citra=Jumat, Dafa=Kamis -> remaining Senin & Selasa (ADJACENT! So Senin=Bela, Selasa=Eka!).
        // UNIQUE SOLUTION: Senin=Bela, Selasa=Eka, Rabu=Ardi, Kamis=Dafa, Jumat=Citra! 100% ZERO AMBIGUITY!
        $rows[9] = [
            'TIU - Penalaran Analitis',
            "Lima orang auditor (Ardi, Bela, Citra, Dafa, dan Eka) dijadwalkan memeriksa lima satuan kerja berbeda dari hari Senin sampai Jumat (satu orang per hari) dengan ketentuan:\n1) Citra bertugas tepat dua hari setelah Ardi.\n2) Bela bertugas tepat satu hari sebelum Eka.\n3) Dafa hanya dapat bertugas pada hari Kamis.\n\nBerdasarkan ketiga ketentuan tersebut, siapakah yang bertugas pada hari Jumat?",
            'Ardi',
            'Bela',
            'Citra',
            'Dafa',
            'Eka',
            'C',
            'Petakan Senin(1) s/d Jumat(5): Syarat (3) mengunci Dafa = Kamis(4). Syarat (1) pasangan (Ardi, Citra) berjarak 2 hari, kemungkinannya (1,3) atau (3,5) karena posisi 4 sudah terisi. Uji (1,3): jika Ardi=Senin(1) dan Citra=Rabu(3), maka sisa slot kosong adalah Selasa(2) dan Jumat(5) yang terpisah, sehingga syarat (2) Bela tepat sehari sebelum Eka tidak mungkin terpenuhi. Uji (3,5): Ardi=Rabu(3) dan Citra=Jumat(5), menyisakan Senin(1) dan Selasa(2) yang berurutan tepat untuk Bela=Senin(1) dan Eka=Selasa(2). Susunan tunggal: Senin=Bela, Selasa=Eka, Rabu=Ardi, Kamis=Dafa, Jumat=Citra.'
        ];

        return array_map(fn ($r) => [
            'kategori' => 'TIU',
            'sub_topik' => $r[0],
            'teks_soal' => $r[1],
            'opsi_a' => $r[2],
            'opsi_b' => $r[3],
            'opsi_c' => $r[4],
            'opsi_d' => $r[5],
            'opsi_e' => $r[6],
            'jawaban_benar' => $r[7],
            'pembahasan' => $r[8],
        ], $rows);
    }

    private function tkp2027SjtQuestions(): array
    {
        // All 5 options are constructive/plausible (Anti-Slop SJT: no cartoonishly evil 1-point options!)
        $items = [
            ['Pelayanan Publik', 'Sistem antrean daring di loket pelayanan Anda mengalami perlambatan respons selama 15 menit pada jam ramai sehingga beberapa warga mulai bertanya dengan nada khawatir mengenai kepastian nomor urut mereka. Langkah yang Anda ambil adalah...', [
                'A' => ['Menyampaikan informasi kondisi teknis secara terbuka kepada seluruh antrean, memastikan urutan kedatangan tetap tercatat aman melalui daftar cadangan terstruktur, dan berkoordinasi paralel dengan tim teknis hingga sistem pulih.', 5],
                'B' => ['Berkoordinasi cepat dengan tim teknis di ruang belakang agar gangguan segera teratasi, kemudian kembali ke loket untuk melanjutkan pemanggilan begitu sistem normal.', 3],
                'C' => ['Menenangkan warga satu per satu yang bertanya di meja loket sambil tetap memproses berkas secara bertahap sesuai urutan yang sudah tampil di layar sebelumnya.', 4],
                'D' => ['Meminta warga menunggu dengan tenang selama sekitar 15 menit sambil memasang pengumuman pemeliharaan sementara di meja informasi.', 2],
                'E' => ['Mengarahkan warga yang sedang terburu-buru untuk menjadwalkan ulang kunjungan pada sesi siang hari agar tidak tertahan di ruang tunggu.', 1],
            ]],
            ['Pelayanan Publik', 'Seorang warga lanjut usia datang membawa berkas permohonan pensiun janda/duda, namun salah satu fotokopi surat keterangan kelurahan tertinggal di rumah yang berjarak cukup jauh, padahal data kependudukannya sudah dapat diverifikasi melalui basis data terintegrasi antar-instansi. Sikap Anda adalah...', [
                'A' => ['Memeriksa apakah verifikasi digital pada sistem terintegrasi sudah sah menggantikan fotokopi fisik sesuai SOP terbaru, lalu membantu menuntaskan prosesnya atau memfasilitasi pengiriman susulan secara daring tanpa mengharuskan beliau bolak-balik.', 5],
                'B' => ['Membantu menghubungi pihak keluarga beliau melalui telepon agar dokumen yang kurang dapat dikirimkan lewat foto pesan singkat untuk dicetakkan di loket bantuan.', 4],
                'C' => ['Menerima berkas yang sudah ada terlebih dahulu sebagai tanda terima awal dan memberikan catatan tertulis jelas mengenai satu berkas yang perlu dilengkapi.', 3],
                'D' => ['Menjelaskan persyaratan dokumen secara perlahan dan santun serta mempersilakan beliau beristirahat di kursi prioritas sebelum melengkapi berkas.', 2],
                'E' => ['Menyarankan beliau datang kembali pada esok pagi di jam awal layanan agar langsung dilayani tanpa antrean panjang setelah dokumennya lengkap.', 1],
            ]],
            ['Pelayanan Publik', 'Hasil survei kepuasan masyarakat triwulan ini menunjukkan nilai tinggi pada kecepatan layanan unit Anda, namun nilai kejelasan informasi persyaratan di situs web mendapat skor terendah. Tindak lanjut yang Anda usulkan dalam rapat evaluasi adalah...', [
                'A' => ['Menyusun ulang daftar persyaratan menjadi infografik langkah demi langkah yang mudah dipahami awam, mengujinya pada sampel pengguna, dan menyelaraskan informasi antara situs web, media sosial, dan papan loket.', 5],
                'B' => ['Memperbarui halaman daftar persyaratan di situs web resmi dengan kalimat yang lebih ringkas serta menambahkan nomor kontak layanan informasi.', 4],
                'C' => ['Menugaskan petugas meja informasi di lobi untuk lebih proaktif menjelaskan persyaratan kepada setiap pengunjung yang baru datang.', 3],
                'D' => ['Mencetak brosur persyaratan tambahan untuk dibagikan di ruang tunggu pelayanan agar pemohon dapat membacanya.', 2],
                'E' => ['Mempertahankan alur layanan loket yang sudah terbukti cepat sembari menjadwalkan peninjauan ulang konten situs web pada evaluasi akhir tahun.', 1],
            ]],
            ['Pelayanan Publik', 'Seorang pemohon menyampaikan keluhan dengan suara tinggi karena merasa permohonannya ditolak tanpa alasan jelas, padahal penolakan sistem disebabkan ketidaksesuaian klasifikasi kode usaha yang ia pilih sendiri saat mendaftar daring. Respons Anda adalah...', [
                'A' => ['Mendengarkan keluhannya dengan tenang tanpa menyela, menunjukkan letak ketidaksesuaian kode pada layar secara transparan, lalu memandu langkah perbaikan pengajuan ulang hingga berhasil terkirim.', 5],
                'B' => ['Menjelaskan secara sopan letak kesalahan pemilihan kode usaha pada formulir daringnya dan menuliskan kode yang tepat untuk ia perbaiki.', 4],
                'C' => ['Mengajaknya duduk di ruang konsultasi khusus agar suasana tetap kondusif lalu menjelaskan aturan klasifikasi kode usaha yang berlaku.', 3],
                'D' => ['Memberikan buku panduan pengisian formulir daring dan menunjukkan bagian halaman yang membahas pemilihan kode klasifikasi usaha.', 2],
                'E' => ['Meminta bantuan rekan penyelia untuk memberikan penjelasan ulang agar pemohon lebih yakin terhadap hasil verifikasi sistem.', 1],
            ]],
            ['Jejaring Kerja', 'Unit kerja Anda diminta menyiapkan laporan lintas sektor dalam waktu tiga hari bersama dua dinas lain yang selama ini menggunakan format tabel berbeda-beda. Sebagai koordinator teknis dari unit Anda, langkah yang Anda tempuh adalah...', [
                'A' => ['Menginisiasi rapat singkat penyamaan struktur kolom dan definisi indikator di hari pertama, menyediakan lembar kerja kolaboratif daring bersama, serta menyepakati tenggat sinkronisasi harian.', 5],
                'B' => ['Menyusun draf templat tabel standar terlebih dahulu lalu mengirimkannya kepada perwakilan kedua dinas untuk diisi sesuai bagian masing-masing.', 4],
                'C' => ['Menghubungi narahubung masing-masing dinas untuk meminta data mentah mereka agar dapat Anda olah dan seragamkan sendiri di unit Anda.', 3],
                'D' => ['Membagi bab laporan menjadi tiga bagian terpisah sesuai format asli tiap dinas lalu menggabungkannya dalam satu lampiran.', 2],
                'E' => ['Menyelesaikan bagian data internal unit Anda secepat mungkin sambil menunggu kiriman format laporan dari kedua dinas rekanan.', 1],
            ]],
            ['Jejaring Kerja', 'Dalam sebuah proyek integrasi layanan daerah, rekan perwakilan dari instansi mitra terlambat mengirimkan data pemetaan karena staf teknis mereka baru saja dimutasi. Sikap Anda untuk menjaga kelancaran target bersama adalah...', [
                'A' => ['Menghubungi koordinator instansi mitra secara konstruktif untuk memetakan kendala transisi, menawarkan pendampingan teknis penggunaan templat ekstraksi data bagi staf pengganti, dan menyusun jadwal kejar tayang yang realistis.', 5],
                'B' => ['Mengirimkan panduan langkah demi langkah penarikan data kepada staf baru instansi mitra agar proses penyiapan datanya lebih cepat.', 4],
                'C' => ['Mengusulkan rapat koordinasi ulang bersama pimpinan proyek untuk menyesuaikan urutan tahapan pekerjaan yang belum membutuhkan data tersebut.', 3],
                'D' => ['Mengirimkan surat pengingat resmi mengenai jadwal tenggat waktu proyek agar menjadi perhatian pimpinan instansi mitra.', 2],
                'E' => ['Mengerjakan modul lain yang bisa diselesaikan secara mandiri sembari memberikan tambahan waktu hingga staf baru mitra siap.', 1],
            ]],
            ['Jejaring Kerja', 'Saat diskusi kelompok kerja antar-instansi, usulan teknis yang telah Anda susun dengan matang dikritisi oleh perwakilan bidang hukum karena berpotensi berbenturan dengan peraturan daerah lama. Respons Anda adalah...', [
                'A' => ['Mengapresiasi masukan aspek regulasi tersebut, membedah bersama pasal yang berbenturan, dan merumuskan penyesuaian desain teknis agar tetap inovatif sekaligus patuh hukum.', 5],
                'B' => ['Mencatat poin keberatan hukum tersebut secara lengkap untuk digunakan merevisi draf usulan teknis sebelum pertemuan berikutnya.', 4],
                'C' => ['Menjelaskan manfaat efisiensi dari usulan teknis Anda lebih rinci agar tim hukum melihat urgensinya dalam pelayanan.', 3],
                'D' => ['Meminta tim hukum menyusun alternatif alur kerja pengganti yang sepenuhnya aman menurut peraturan daerah lama.', 2],
                'E' => ['Menyetujui penundaan pembahasan usulan tersebut sampai ada revisi peraturan daerah di masa mendatang.', 1],
            ]],
            ['Jejaring Kerja', 'Anda baru dipindahkan ke tim lintas fungsi yang anggotanya berasal dari latar belakang keahlian berbeda dan belum saling mengenal gaya kerja masing-masing. Cara Anda membangun kolaborasi sejak minggu pertama adalah...', [
                'A' => ['Mempelajari peta peran tiap anggota, proaktif berdiskusi menyelaraskan ekspektasi alur komunikasi kerja, serta membagikan dokumentasi progres bagian Anda secara terbuka.', 5],
                'B' => ['Memperkenalkan kompetensi yang dapat Anda kontribusikan dalam rapat tim dan menawarkan bantuan pada tugas yang beririsan.', 4],
                'C' => ['Mengamati pola komunikasi tim yang sudah berjalan lalu menyesuaikan cara pelaporan Anda agar selaras dengan kebiasaan tim.', 3],
                'D' => ['Fokus menyelesaikan target individu tepat waktu terlebih dahulu untuk membangun kepercayaan melalui hasil kerja nyata.', 2],
                'E' => ['Menunggu pembagian rincian tugas resmi dari ketua tim agar tidak melangkahi kewenangan anggota yang lebih senior.', 1],
            ]],
            ['Sosial Budaya', 'Anda ditugaskan memberikan sosialisasi program kesehatan/administrasi kependudukan di sebuah kecamatan pedalaman yang warganya sangat menghormati tetua adat dan lebih nyaman berkomunikasi dalam bahasa daerah setempat. Strategi pendekatan yang Anda pilih adalah...', [
                'A' => ['Bersilaturahmi melibatkan tetua adat sejak persiapan, berkolaborasi dengan kader lokal sebagai jembatan bahasa dan nilai budaya setempat, serta menyesuaikan contoh materi dengan keseharian warga.', 5],
                'B' => ['Mengajak petugas penyuluh putra daerah untuk mendampingi penerjemahan materi selama sesi sosialisasi berlangsung.', 4],
                'C' => ['Menyiapkan materi bergambar visual sederhana dengan kalimat Bahasa Indonesia yang mudah dipahami oleh seluruh lapisan usia.', 3],
                'D' => ['Menyelenggarakan sosialisasi di balai kecamatan dengan mengundang kepala desa agar meneruskan informasi tersebut kepada warga.', 2],
                'E' => ['Menyampaikan materi sesuai buku pedoman standar nasional secara tertib agar substansi aturan tidak mengalami perubahan.', 1],
            ]],
            ['Sosial Budaya', 'Di ruang kerja Anda, terdapat rekan baru dari daerah berbeda yang memiliki kebiasaan berbicara dengan intonasi tegas dan cepat sehingga sempat disalahpahami oleh beberapa staf lain sebagai sikap kurang ramah. Sikap Anda adalah...', [
                'A' => ['Menjadi jembatan komunikasi yang mencairkan suasana, membantu rekan lain memahami keberagaman gaya tutur budaya daerah secara positif, sekaligus mengajak rekan baru beradaptasi dengan nyaman di lingkungan kerja.', 5],
                'B' => ['Tetap berkomunikasi secara hangat dan profesional dengan rekan baru tersebut sehingga memberi teladan penerimaan yang inklusif bagi staf lain.', 4],
                'C' => ['Berbincang santai secara empat mata dengan staf yang salah paham bahwa perbedaan intonasi bicara merupakan hal wajar antarbudaya.', 3],
                'D' => ['Memberi masukan halus kepada rekan baru mengenai kebiasaan komunikasi di kantor agar ia lebih mudah membaur.', 2],
                'E' => ['Fokus pada substansi pekerjaan masing-masing karena seiring waktu seluruh staf akan terbiasa dengan sendirinya.', 1],
            ]],
            ['Sosial Budaya', 'Menjelang hari besar keagamaan salah satu agama yang dianut sebagian rekan di unit Anda, beban layanan sedang meningkat sehingga perlu pengaturan jadwal piket layanan. Sebagai penyusun jadwal, tindakan Anda adalah...', [
                'A' => ['Memfasilitasi musyawarah penjadwalan silang secara adil sehingga rekan yang merayakan hari raya dapat menjalankan ibadah dengan tenang, dan pada hari besar agama lain diterapkan skema saling dukung yang setara.', 5],
                'B' => ['Memprioritaskan pemberian izin/cuti bagi rekan yang merayakan dan membagi beban shift secara proporsional kepada petugas yang bertugas.', 4],
                'C' => ['Menawarkan opsi pertukaran jadwal sukarela antarpegawai dengan tetap memastikan kuota minimal petugas loket terpenuhi.', 3],
                'D' => ['Menyusun jadwal berdasarkan urutan abjad dan memberikan kelonggaran jam istirahat ibadah bagi petugas yang mendapat giliran.', 2],
                'E' => ['Menerapkan jadwal rotasi baku seperti minggu biasa demi keseragaman administrasi kepegawaian.', 1],
            ]],
            ['Sosial Budaya', 'Pemerintah daerah tempat Anda bertugas berencana menata ulang kawasan pasar tradisional menjadi lebih higienis, namun para pedagang kecil khawatir penataan tersebut akan menghilangkan langganan dan budaya tawar-menawar khas pasar rakyat. Langkah kajian yang Anda rekomendasikan adalah...', [
                'A' => ['Mengadakan forum serap aspirasi bersama perwakilan pedagang untuk merancang zonasi pasar yang bersih dan tertib tanpa mengubah karakter interaksi sosial pasar rakyat maupun membebani biaya sewa.', 5],
                'B' => ['Melakukan survei kebutuhan pedagang terlebih dahulu sebelum menetapkan desain akhir tata letak kios pasar.', 4],
                'C' => ['Memberikan sosialisasi jaminan bahwa seluruh pedagang lama tetap mendapatkan kuota lapak di bangunan yang telah ditata.', 3],
                'D' => ['Melaksanakan penataan secara bertahap per blok agar kegiatan jual beli harian pedagang tidak berhenti total.', 2],
                'E' => ['Menyediakan lokasi penampungan sementara di dekat pasar selama proses renovasi kebersihan berlangsung.', 1],
            ]],
            ['Teknologi Informasi dan Komunikasi', 'Instansi Anda baru menerapkan sistem tanda tangan elektronik dan pengarsipan digital terpusat, tetapi dua pegawai senior di tim Anda masih sering mencetak berkas untuk diparaf manual karena khawatir salah menekan menu aplikasi. Sikap Anda adalah...', [
                'A' => ['Mendampingi praktik langsung secara sabar pada berkas harian mereka, membuatkan lembar panduan ringkas 1 halaman bergambar, serta menunjukkan cara memverifikasi keamanan dokumen hingga mereka percaya diri.', 5],
                'B' => ['Menawarkan bantuan untuk mendampingi setiap kali mereka hendak memproses persetujuan dokumen di aplikasi baru.', 4],
                'C' => ['Membagikan ulang video rekaman tutorial resmi dari tim TI dan menandai bagian menit yang menjelaskan cara paraf elektronik.', 3],
                'D' => ['Mengusulkan kepada subbagian kepegawaian agar diadakan sesi klinik pendampingan tambahan bagi pegawai senior.', 2],
                'E' => ['Membantu mengunggah berkas bagian mereka sementara waktu agar alur surat tim tidak terhambat.', 1],
            ]],
            ['Teknologi Informasi dan Komunikasi', 'Anda menerima email yang tampak berasal dari "Tim Pemutakhiran Akun Kepegawaian" berisi tautan formulir login untuk konfirmasi tunjangan, tetapi alamat domain pengirimnya menggunakan domain publik bukan `.go.id`. Tindakan Anda adalah...', [
                'A' => ['Tidak mengeklik tautan tersebut, segera melaporkannya beserta header email ke tim keamanan informasi/CSIRT kantor, dan memberi peringatan kewaspadaan phishing di kanal komunikasi resmi unit.', 5],
                'B' => ['Mengonfirmasi kebenaran email tersebut ke bagian kepegawaian/TI resmi dan mengingatkan rekan satu ruangan agar tidak mengisi kata sandi.', 4],
                'C' => ['Menandai email tersebut sebagai phishing pada aplikasi surat elektronik kantor dan menghapusnya agar tidak tidak sengaja terbuka.', 3],
                'D' => ['Mengabaikan pesan tersebut dan hanya mengakses portal kepegawaian melalui alamat bookmark resmi yang biasa digunakan.', 2],
                'E' => ['Memeriksa pengumuman di papan informasi resmi kantor terlebih dahulu sebelum menindaklanjuti email yang tidak dikenal.', 1],
            ]],
            ['Teknologi Informasi dan Komunikasi', 'Setiap akhir bulan, staf di unit Anda menghabiskan waktu dua hari penuh untuk menyalin dan menjumlahkan ratusan baris data laporan dari lima file spreadsheet cabang secara manual sehingga rawan salah ketik. Inisiatif yang Anda lakukan adalah...', [
                'A' => ['Merancang templat spreadsheet terstandar dengan rumus konsolidasi otomatis dan validasi input, mengujinya bersama rekan tim, serta mendokumentasikan cara pakainya agar waktu rekapitulasi terpangkas drastis dan akurat.', 5],
                'B' => ['Membuat rumus pemeriksaan silang (cross-check) otomatis pada file rekapitulasi utama untuk mendeteksi selisih penjumlahan sejak awal.', 4],
                'C' => ['Mengusulkan kepada atasan agar pengembangan fitur rekapitulasi otomatis dimasukkan ke dalam daftar permintaan aplikasi ke unit TI.', 3],
                'D' => ['Membagi tugas pemeriksaan ulang angka secara berpasangan antarstaf agar kesalahan ketik dapat diminimalkan.', 2],
                'E' => ['Menyiapkan daftar periksa (checklist) urutan penyalinan file cabang supaya tidak ada berkas yang terlewat.', 1],
            ]],
            ['Teknologi Informasi dan Komunikasi', 'Untuk mempercepat koordinasi lapangan, seorang rekan mengusulkan agar foto KTP dan rekam medis pemohon bantuan diunggah ke folder cloud penyimpanan pribadi yang tautannya disetel "siapa saja yang memiliki link dapat melihat". Sikap Anda adalah...', [
                'A' => ['Mengingatkan risiko pelanggaran UU Pelindungan Data Pribadi secara santun, lalu menyiapkan alternatif berbagi berkas melalui penyimpanan resmi instansi dengan pembatasan hak akses per akun terautentikasi dan enkripsi.', 5],
                'B' => ['Menyarankan agar pengaturan tautan diubah menjadi terbatas hanya untuk alamat email kedinasan anggota tim verifikasi yang berwenang.', 4],
                'C' => ['Mengusulkan agar data sensitif disamarkan terlebih dahulu dan hanya nomor registrasi permohonan yang dicantumkan pada lembar koordinasi.', 3],
                'D' => ['Meminta arahan pejabat pengelola informasi/atasan sebelum mengunggah dokumen identitas warga ke layanan penyimpanan pihak ketiga.', 2],
                'E' => ['Menyimpan dokumen verifikasi di perangkat kerja kantor masing-masing dan menyerahkannya melalui jaringan internal kantor.', 1],
            ]],
            ['Profesionalisme', 'Di tengah penyelesaian laporan evaluasi tahunan yang tenggatnya besok sore, pimpinan menugaskan Anda mewakili unit dalam rapat mendadak pembahasan anggaran selama tiga jam karena pejabat terkait berhalangan sakit. Cara Anda mengelola kedua tanggung jawab tersebut adalah...', [
                'A' => ['Menyusun skala prioritas jam kerja, mendelegasikan kompilasi lampiran data pendukung yang sudah terstandar kepada rekan tim disertai panduan jelas, menghadiri rapat secara fokus dan ringkas melaporkan poin kuncinya, lalu menuntaskan analisis inti laporan tepat waktu.', 5],
                'B' => ['Menyiapkan poin bahan rapat secara efisien, menghadiri rapat tersebut, lalu menjadwalkan waktu kerja terfokus seusai rapat hingga laporan evaluasi selesai sebelum tenggat.', 4],
                'C' => ['Berkoordinasi dengan atasan untuk menyepakati poin krusial yang harus dikawal di rapat sekaligus mengonfirmasi progres laporan evaluasi yang sedang diselesaikan.', 3],
                'D' => ['Meminta rekan satu tim menghadiri sebagian sesi rapat yang bersifat informatif sementara Anda menyelesaikan bab utama laporan.', 2],
                'E' => ['Menyelesaikan draf laporan evaluasi semaksimal mungkin sebelum rapat dimulai agar bagian yang tersisa tinggal tahap perapihan format.', 1],
            ]],
            ['Profesionalisme', 'Setelah laporan analisis yang Anda susun dikirimkan ke bagian perencanaan, Anda sendiri menyadari terdapat satu kekeliruan pembulatan angka desimal pada tabel pendukung yang meskipun kecil dapat memengaruhi presisi proyeksi triwulan depan. Tindakan Anda adalah...', [
                'A' => ['Segera melakukan perhitungan koreksi yang presisi, menyampaikan pembaruan ralat resmi secara proaktif dan transparan kepada bagian perencanaan disertai penjelasan dampaknya, serta menambahkan langkah verifikasi rumus agar tidak berulang.', 5],
                'B' => ['Segera menghubungi staf bagian perencanaan untuk mengirimkan berkas revisi perbaikan angka sebelum dokumen tersebut dipresentasikan.', 4],
                'C' => ['Melaporkan temuan kekeliruan pembulatan tersebut kepada atasan langsung untuk meminta izin pengiriman surat ralat.', 3],
                'D' => ['Menyiapkan lembar catatan koreksi untuk disampaikan pada saat rapat pembahasan draf perencanaan berlangsung.', 2],
                'E' => ['Memperbaiki master file di komputer kerja agar pada laporan periode berikutnya angka tersebut sudah terhitung akurat.', 1],
            ]],
            ['Profesionalisme', 'Regulasi teknis di bidang jabatan fungsional Anda baru saja diperbarui dengan perubahan metode penilaian yang cukup berbeda dari kebiasaan lima tahun terakhir. Langkah pengembangan diri yang Anda ambil adalah...', [
                'A' => ['Mempelajari naskah regulasi baru secara mandiri dari sumber resmi, mengikuti bimbingan teknis/komunitas pembelajar ASN, menyusun ringkasan matriks perubahannya untuk dibagikan kepada rekan sejawat, dan langsung menerapkannya pada pekerjaan.', 5],
                'B' => ['Membaca pedoman teknis terbaru secara menyeluruh dan segera menyesuaikan format kerja pribadi mengikuti ketentuan baru.', 4],
                'C' => ['Mendaftarkan diri pada webinar sosialisasi resmi yang diselenggarakan instansi pembina jabatan fungsional.', 3],
                'D' => ['Berdiskusi dengan rekan pejabat fungsional yang sudah lebih dulu mengikuti sosialisasi untuk menanyakan poin perubahannya.', 2],
                'E' => ['Menunggu surat edaran petunjuk pelaksanaan internal dari bagian kepegawaian instansi sebelum mengubah format kerja.', 1],
            ]],
            ['Profesionalisme', 'Hasil evaluasi kinerja semester ini menunjukkan salah satu indikator program yang Anda kelola baru mencapai 78% dari target 90% akibat rendahnya partisipasi masyarakat sasaran. Sikap profesional Anda dalam menyusun rencana tindak lanjut adalah...', [
                'A' => ['Melakukan evaluasi akar masalah berbasis data lapangan, memodifikasi strategi penjangkauan agar lebih sesuai kebutuhan sasaran, serta menetapkan target kejar capaian terukur per bulan di semester kedua.', 5],
                'B' => ['Menyusun jadwal sosialisasi tambahan ke titik-titik wilayah yang tingkat partisipasinya tercatat paling rendah.', 4],
                'C' => ['Mengadakan rapat evaluasi bersama tim pelaksana untuk menghimpun kendala operasional selama semester pertama.', 3],
                'D' => ['Melaporkan capaian 78% secara objektif beserta kendala lapangan kepada pimpinan untuk mendapatkan arahan strategi baru.', 2],
                'E' => ['Meningkatkan intensitas publikasi informasi program melalui kanal media resmi kantor pada semester berikutnya.', 1],
            ]],
            ['Anti-Radikalisme', 'Dalam sebuah forum diskusi komunitas di lingkungan tempat tinggal Anda, muncul ajakan dari seorang pembicara tamu untuk menolak seluruh produk hukum dan program layanan pemerintah dengan dalih tidak sesuai dengan tafsir eksklusif kelompoknya. Sikap Anda sebagai ASN sekaligus warga adalah...', [
                'A' => ['Menyampaikan pandangan secara tenang, santun, dan argumentatif mengenai keselarasan nilai agama/kemanusiaan dengan konstitusi kebangsaan untuk menjaga kemaslahatan umum, berdialog merangkul warga, serta berkoordinasi dengan pengurus lingkungan/pihak berwenang secara proporsional.', 5],
                'B' => ['Berdiskusi dengan ketua RT/pengurus komunitas seusai acara agar kegiatan warga ke depan tetap menjaga semangat kerukunan dan kebangsaan.', 4],
                'C' => ['Memberikan penjelasan yang menyejukkan kepada warga sekitar yang tampak bingung agar tidak mudah terprovokasi ajakan eksklusif.', 3],
                'D' => ['Menjaga sikap tenang dan tidak ikut menyetujui ajakan tersebut sambil tetap menghormati ketertiban jalannya pertemuan warga.', 2],
                'E' => ['Mencatat pokok permasalahan tersebut untuk dikonsultasikan kepada tokoh masyarakat yang dihormati di lingkungan setempat.', 1],
            ]],
            ['Anti-Radikalisme', 'Seorang staf muda yang baru bergabung di unit Anda tampak mulai menarik diri dari pergaulan kantor, menolak bekerja sama dalam tim dengan rekan berbeda keyakinan, dan kerap membagikan tautan ceramah bernada intoleran di status pribadinya. Sebagai rekan senior/ketua tim, langkah yang Anda lakukan adalah...', [
                'A' => ['Mengajaknya berdialog empat mata secara humanis dan tidak menghakimi untuk mendengar pandangannya, menanamkan pemahaman moderasi beragama serta kode etik kolaborasi ASN BerAKHLAK, melibatkannya dalam kerja tim yang positif, dan berkoordinasi sesuai prosedur pembinaan kepegawaian bila diperlukan.', 5],
                'B' => ['Mengajaknya berbincang secara persuasif mengenai pentingnya kerja sama lintas latar belakang dalam memberikan pelayanan publik sebagai ASN.', 4],
                'C' => ['Memberikan keteladanan sikap inklusif dalam pembagian tugas sehari-hari dan memasangkannya pada kegiatan pelayanan bersama yang konstruktif.', 3],
                'D' => ['Mengingatkan aturan kode etik perilaku ASN secara umum pada sesi pengarahan rutin pagi tim.', 2],
                'E' => ['Berkonsultasi dengan bagian kepegawaian mengenai program pembinaan wawasan kebangsaan bagi pegawai baru.', 1],
            ]],
            ['Anti-Radikalisme', 'Beredar potongan video pendek hasil suntingan yang memelintir pernyataan seorang tokoh lintas agama sehingga memicu kemarahan di grup alumni sekolah Anda. Langkah bijak yang Anda ambil untuk mencegah meluasnya kebencian adalah...', [
                'A' => ['Menelusuri video utuh dan sumber aslinya, membagikan tautan konteks lengkap beserta cek fakta yang objektif dengan bahasa santun di grup, serta mengajak rekan alumni mengedepankan tabayun/verifikasi demi menjaga persaudaraan.', 5],
                'B' => ['Mengirimkan tautan klarifikasi resmi dari lembaga cek fakta kredibel ke dalam grup tanpa menyudutkan anggota yang telanjur membagikan.', 4],
                'C' => ['Mengingatkan rekan yang mengunggah video tersebut melalui pesan pribadi secara sopan bahwa potongan video tersebut telah disunting di luar konteks.', 3],
                'D' => ['Mengajak admin grup untuk mengingatkan aturan grup agar tidak membagikan konten sensitif yang belum terverifikasi kebenarannya.', 2],
                'E' => ['Mengalihkan topik pembicaraan grup ke agenda positif kegiatan sosial alumni agar suasana kembali kondusif.', 1],
            ]],
            ['Anti-Radikalisme', 'Unit Anda diminta menyusun materi literasi kebangsaan bagi peserta magang mahasiswa dan siswa kejuruan agar tangguh terhadap rekrutmen jaringan ekstremisme digital yang menyasar generasi muda. Pendekatan materi yang Anda rancang adalah...', [
                'A' => ['Mengemas diskusi interaktif berbasis studi kasus berpikir kritis, literasi cek fakta digital, dialog keberagaman nusantara, serta pelibatan langsung peserta dalam proyek kolaborasi pelayanan masyarakat lintas latar belakang.', 5],
                'B' => ['Menyajikan materi interaktif mengenai ciri-ciri narasi manipulasi ekstremisme di media sosial beserta cara memverifikasi sumber informasi.', 4],
                'C' => ['Mengundang narasumber kompeten untuk berdialog terbuka mengenai moderasi beragama dan wawasan kebangsaan.', 3],
                'D' => ['Menyediakan modul bacaan digital tentang empat konsensus kebangsaan disertai kuis pemahaman di akhir masa magang.', 2],
                'E' => ['Menyampaikan pengarahan tata tertib etika bermedia sosial pada hari pertama orientasi peserta magang.', 1],
            ]],
            ['Pelayanan Publik', 'Menjelang pukul 15.55 WIB (lima menit sebelum jam tutup loket), datang seorang ibu pekerja harian yang baru diizinkan keluar pabrik untuk mengurus akta kelahiran anaknya yang dibutuhkan untuk pendaftaran sekolah besok pagi. Sikap Anda adalah...', [
                'A' => ['Tetap menerima dan melayani permohonannya dengan ramah hingga tuntas sesuai standar pelayanan karena ia hadir sebelum jam layanan ditutup, serta memastikan berkasnya terproses dengan benar.', 5],
                'B' => ['Memeriksa kelengkapan berkasnya segera dan memproses tahapan pendaftarannya di sistem sebelum penutupan loket harian.', 4],
                'C' => ['Menerima berkasnya dan membantu memandu aktivasi akun layanan mandiri daring agar dokumen elektronik dapat diunduh dari ponselnya sore itu juga.', 3],
                'D' => ['Mencatat data permohonannya pada antrean prioritas pertama esok pagi pukul 07.30 WIB apabila proses cetak membutuhkan verifikasi pejabat yang sudah selesai bertugas.', 2],
                'E' => ['Mengarahkan pemohon ke anjungan layanan mandiri 24 jam di lobi depan disertai panduan singkat penggunaannya.', 1],
            ]],
            ['Profesionalisme', 'Dalam rapat evaluasi terbuka, data paparan yang disajikan rekan satu tim Anda ternyata menggunakan angka bulan lalu sehingga dikoreksi oleh kepala bidang. Rekan Anda tampak gugup dan kehilangan fokus. Sikap Anda yang duduk di sebelahnya adalah...', [
                'A' => ['Membantu menampilkan tabel data bulan terbaru yang sudah tersimpan di folder kerja tim secara tenang dan elegan tanpa mempermalukan rekan, lalu mendukung kelanjutan paparannya secara profesional.', 5],
                'B' => ['Menyerahkan catatan angka terbaru secara perlahan kepada rekan Anda agar ia dapat langsung menyampaikan ralat di hadapan rapat.', 4],
                'C' => ['Meminta izin kepada pimpinan rapat untuk menambahkan penjelasan pembaruan data terkini guna melengkapi paparan rekan.', 3],
                'D' => ['Mencatat seluruh pertanyaan kepala bidang selama rapat agar setelah rapat selesai Anda dan rekan dapat segera mengirimkan revisi lengkap.', 2],
                'E' => ['Memberi dukungan moril kepada rekan seusai rapat dan bersama-sama memeriksa ulang berkas presentasi ke depannya.', 1],
            ]],
        ];

        $formatted = [];
        foreach ($items as $it) {
            [$aspek, $stem, $opts] = $it;
            $bobotMap = [];
            $topLetter = 'A';
            foreach ($opts as $letter => [$txt, $score]) {
                $bobotMap[$letter] = $score;
                if ($score === 5) {
                    $topLetter = $letter;
                }
            }
            $rationale = [];
            foreach ($opts as $l => [$t, $sc]) {
                $rationale[] = "{$l} ({$sc} poin)";
            }
            $formatted[] = [
                'kategori' => 'TKP',
                'sub_topik' => 'TKP - ' . $aspek,
                'teks_soal' => $stem,
                'opsi_a' => $opts['A'][0],
                'opsi_b' => $opts['B'][0],
                'opsi_c' => $opts['C'][0],
                'opsi_d' => $opts['D'][0],
                'opsi_e' => $opts['E'][0],
                'jawaban_benar' => $topLetter,
                'bobot_tkp' => $bobotMap,
                'pembahasan' => "Aspek {$aspek} (Standar SJT 2027): Opsi {$topLetter} memiliki bobot tertinggi (5) karena menggabungkan tindakan solutif langsung, kepatuhan prosedur/sistemik, dan kolaborasi empatik. Rincian skor: " . implode(', ', $rationale) . '.',
            ];
        }

        return $formatted;
    }

    private function skbSharedTopUpQuestions(): array
    {
        // +14 SKB_TEKNIS (shared), +4 SKB_REGULASI (shared), +12 SKB_STUDI_KASUS (shared)
        // Guarantees >= 40 SKB_TEKNIS, >= 32 SKB_REGULASI, >= 20 SKB_STUDI_KASUS for ANY SKB track!
        $rows = [
            // 14 Shared SKB_TEKNIS
            ['SKB_TEKNIS', 'Manajemen Proyek Pemerintah', 'Dalam pengelolaan proyek pemerintah menggunakan diagram jalur kritis (Critical Path Method / CPM), aktivitas yang memiliki nilai Total Float (Slack) sama dengan nol (0) berarti...', 'Aktivitas tersebut boleh ditunda kapan saja tanpa memengaruhi jadwal akhir proyek', 'Aktivitas tersebut berada pada jalur kritis sehingga keterlambatan sekecil apa pun akan langsung menunda tanggal penyelesaian keseluruhan proyek', 'Aktivitas tersebut tidak membutuhkan anggaran maupun sumber daya', 'Aktivitas tersebut sudah dihapus dari ruang lingkup kontrak', 'Aktivitas tersebut hanya bersifat opsional tambahan', 'B', 'Pada metode CPM, aktivitas dengan Total Float = 0 berada pada Critical Path (Jalur Kritis) yang menentukan durasi minimum penyelesaian proyek.'],
            ['SKB_TEKNIS', 'Penyusunan SOP Administrasi Pemerintahan', 'Berdasarkan PermenPAN-RB Nomor 35 Tahun 2012 tentang Pedoman Penyusunan Standar Operasional Prosedur (SOP) Administrasi Pemerintahan, format diagram alir yang memisahkan kolom aktor pelaksana, mutu baku (kelengkapan, waktu, output), dan keterangan menggunakan hanya 5 simbol dasar flowchart disebut...', 'Diagram Tulang Ikan (Fishbone)', 'SOP Format Flowchart Berkolom (Branching/Cross-Functional Flowchart)', 'Peta Pikiran Bebas (Mind Map)', 'Matriks SWOT Strategis', 'Grafik Histogram Frekuensi', 'B', 'PermenPAN-RB No. 35 Tahun 2012 menetapkan standar SOP Administrasi Pemerintahan berbentuk Cross-Functional Flowchart dengan kolom Pelaksana, Mutu Baku (Kelengkapan, Waktu, Output), dan Keterangan, menggunakan 5 simbol dasar (Kapsul/Terminator, Kotak/Proses, Belah Ketupat/Keputusan, Panah, dan Segilima Off-page connector).'],
            ['SKB_TEKNIS', 'Analisis Beban Kerja (ABK) Jabatan', 'Dalam perhitungan kebutuhan jumlah pegawai ASN per jabatan menggunakan metode Analisis Beban Kerja (PermenPAN-RB No. 1 Tahun 2020), apabila total waktu kerja efektif tahunan seorang ASN ditetapkan sebesar 1.250 jam per tahun dan total beban kerja suatu jabatan mencapai 5.000 jam kerja per tahun, maka jumlah kebutuhan pegawai pada jabatan tersebut adalah...', '2 orang pegawai', '3 orang pegawai', '4 orang pegawai', '5 orang pegawai', '6 orang pegawai', 'C', 'Jam kerja efektif standar ASN = 1.250 jam/tahun. Kebutuhan pegawai = Total Waktu Penyelesaian Beban Kerja / Jam Kerja Efektif = 5.000 / 1.250 = 4 orang pegawai.'],
            ['SKB_TEKNIS', 'Evaluasi Jabatan (Faktor FES)', 'Sistem evaluasi jabatan ASN untuk menentukan Kelas Jabatan (Job Grading) sebagai dasar pemberian tunjangan kinerja menggunakan pendekatan Factor Evaluation System (FES). Faktor utama yang dinilai dalam FES bagi Jabatan Fungsional dan Pelaksana meliputi...', 'Pengetahuan yang dibutuhkan jabatan, Pengawasan penyelia, Pedoman, Kompleksitas, Ruang lingkup & dampak, Hubungan pribadi, Tujuan hubungan, Tuntutan fisik, serta Lingkungan kerja', 'Tinggi badan, berat badan, golongan darah, dan hobi pegawai', 'Jarak tempuh rumah ke kantor dan jenis kendaraan pribadi', 'Senioritas usia semata tanpa melihat kompleksitas tugas', 'Jumlah anggota keluarga yang ditanggung dalam kartu keluarga', 'A', 'Evaluasi Jabatan FES (PermenPAN-RB No. 34/2011 & 39/2013) menggunakan 9 faktor jabatan non-struktural (Faktor 1 Pengetahuan s/d Faktor 9 Lingkungan Kerja) untuk menentukan nilai dan Kelas Jabatan secara objektif.'],
            ['SKB_TEKNIS', 'Penganggaran Berbasis Kinerja (PBK)', 'Tiga instrumen utama dalam penerapan Penganggaran Berbasis Kinerja (Performance-Based Budgeting) pada penyusunan RKA-K/L maupun RKA-SKPD adalah...', 'Indikator Kinerja, Standar Biaya, dan Evaluasi Kinerja', 'Pinjaman Luar Negeri, Hibah Swasta, dan Pajak Daerah', 'Kas Kecil, Uang Persediaan, dan Gaji Ketiga Belas', 'Penunjukan Langsung, Lelang Cepat, dan Swakelola', 'Neraca Saldo, Jurnal Penyesuaian, dan Buku Besar Pembantu', 'A', 'Tiga instrumen pokok Penganggaran Berbasis Kinerja sesuai PP Penyusunan RKA-K/L adalah: (1) Indikator Kinerja, (2) Standar Biaya (SBM/SBK), dan (3) Evaluasi Kinerja.'],
            ['SKB_TEKNIS', 'Audit Kinerja (3E)', 'Dalam pelaksanaan audit kinerja sektor publik oleh aparat pengawasan intern pemerintah (APIP) maupun BPK, tiga aspek utama yang dinilai dikenal dengan prinsip 3E, yaitu...', 'Ekonomi, Efisiensi, dan Efektivitas', 'Ekspansi, Eksplorasi, dan Eksploitasi', 'Estimasi, Eliminasi, dan Eksekusi', 'Elektronik, Eksklusif, dan Eksternal', 'Empati, Etika, dan Estetika', 'A', 'Audit kinerja menilai pengelolaan keuangan negara dari aspek Ekonomi (input dengan biaya terbaik), Efisiensi (rasio output terhadap input), dan Efektivitas (pencapaian outcome/tujuan program).'],
            ['SKB_TEKNIS', 'Metode Analisis Akar Masalah (5 Whys & Fishbone)', 'Ketika sebuah layanan publik mengalami penurunan ketepatan waktu berulang kali, tim mutu menggunakan diagram Ishikawa (Fishbone Diagram) untuk mengelompokkan akar penyebab masalah ke dalam kategori faktor seperti...', 'Manusia (Man), Metode/Prosedur (Method), Mesin/Sistem (Machine), Material/Data, dan Lingkungan (Environment)', 'Senin, Selasa, Rabu, Kamis, dan Jumat', 'Pusat, Provinsi, Kabupaten, Kecamatan, dan Kelurahan', 'Pagi, Siang, Sore, Malam, dan Dini Hari', 'Golongan I, Golongan II, Golongan III, dan Golongan IV', 'A', 'Diagram Ishikawa (Tulang Ikan) memetakan faktor penyebab potensial secara sistematis (5M+1E: Man, Method, Machine/System, Material, Measurement, Environment) hingga ditemukan akar masalah utama.'],
            ['SKB_TEKNIS', 'Penyusunan Naskah Kebijakan (Policy Brief)', 'Karakteristik utama dokumen Policy Brief (Risalah Kebijakan) yang efektif ketika disampaikan oleh analis/pejabat fungsional kepada pengambil keputusan tingkat tinggi (Menteri/Kepala Daerah) adalah...', 'Berupa disertasi akademik setebal 400 halaman penuh rumus teoretis tanpa rekomendasi praktis', 'Ringkas (umumnya 2–4 halaman), berbasis bukti data (evidence-based), memetakan urgensi masalah secara tajam, serta menyajikan opsi kebijakan yang operasional dan terukur dampaknya', 'Berisi kumpulan kliping opini tanpa sumber data yang jelas', 'Hanya memuat keluhan tanpa memberikan alternatif solusi kebijakan', 'Ditulis menggunakan istilah asing yang sengaja dibuat rumit agar sulit dipahami', 'B', 'Policy Brief dirancang ringkas, padat bukti empiris, langsung menyoroti isu strategis, dan menawarkan rekomendasi tindakan kebijakan yang konkret bagi pengambil keputusan.'],
            ['SKB_TEKNIS', 'Klasifikasi Keamanan Arsip & Dokumen', 'Dalam tata kelola keamanan informasi dan kearsipan dinamis pemerintah, dokumen yang apabila diketahui oleh pihak yang tidak berhak dapat mengakibatkan terganggunya pelaksanaan fungsi dan tugas lembaga pemerintahan atau merugikan privasi individu diklasifikasikan sebagai informasi/arsip...', 'Biasa / Terbuka Umum', 'Terbatas / Rahasia sesuai Jadwal Klasifikasi Keamanan dan Akses Arsip Dinamis (SKKAAD)', 'Bebas Sebar Media Sosial', 'Publikasi Papan Pengumuman Lobi', 'Siaran Pers Harian', 'B', 'Setiap pencipta arsip wajib menetapkan Sistem Klasifikasi Keamanan dan Akses Arsip Dinamis (SKKAAD: Biasa/Terbuka, Terbatas, Rahasia, Sangat Rahasia) guna melindungi kepentingan negara dan data pribadi.'],
            ['SKB_TEKNIS', 'Manajemen Perubahan (Siklus PDCA)', 'Pendekatan perbaikan berkelanjutan (continuous improvement) mutu layanan instansi pemerintah melalui empat tahapan berulang Plan - Do - Check - Act (PDCA) menempatkan kegiatan "membandingkan realisasi capaian uji coba terhadap target indikator awal serta mengidentifikasi deviasi" pada tahap...', 'Plan (Perencanaan)', 'Do (Pelaksanaan)', 'Check (Pemeriksaan / Evaluasi)', 'Act (Tindak Lanjut Standarisasi)', 'Pre-Initiation', 'C', 'Dalam siklus Deming PDCA: Plan merencanakan sasaran & proses, Do menjalankan rencana skala terukur, Check memantau & mengevaluasi hasil terhadap sasaran, dan Act menstandardisasi keberhasilan atau mengoreksi deviasi.'],
            ['SKB_TEKNIS', 'Manajemen Talenta ASN (9-Box Grid)', 'Dalam pemetaan Manajemen Talenta Nasional ASN menggunakan matriks 9 kotak (Nine-Box Talent Matrix), pegawai yang masuk ke dalam Kotak 9 (prioritas utama suksesi/talent pool) adalah pegawai yang memiliki...', 'Kinerja di bawah ekspektasi dan potensial rendah', 'Kinerja di atas ekspektasi DAN potensial tinggi', 'Masa kerja paling lama meskipun kinerjanya di bawah ekspektasi', 'Potensial tinggi namun hasil kerjanya selalu di bawah target minimal', 'Hasil kerja sesuai ekspektasi namun menolak pengembangan kompetensi', 'B', 'Matriks Talenta 9-Box memetakan sumbu Kinerja (bawah/sesuai/atas ekspektasi) dan sumbu Potensial (rendah/menengah/tinggi); Kotak 9 adalah pegawai berkinerja di atas ekspektasi sekaligus berpotensial tinggi.'],
            ['SKB_TEKNIS', 'Keamanan Autentikasi Multi-Faktor (MFA)', 'Penerapan Multi-Factor Authentication (MFA) pada akun sistem pemerintahan mengharuskan kombinasi minimal dua faktor berbeda kategori, yaitu...', 'Dua kata sandi berbeda yang sama-sama ditulis di kertas meja', 'Sesuatu yang diketahui (password/PIN) dan sesuatu yang dimiliki (token OTP perangkat/aplikasi autentikator) atau melekat pada diri (biometrik)', 'Nama pengguna (username) dan alamat email kantor', 'Pertanyaan nama ibu kandung dan tanggal lahir yang tercantum di profil publik', 'Koneksi Wi-Fi kantor dan browser layar penuh', 'B', 'Standar autentikasi MFA yang kuat menggabungkan minimal 2 dari 3 faktor independen: Something you know (password), Something you have (hardware key / TOTP authenticator), dan Something you are (biometrik).'],
            ['SKB_TEKNIS', 'Pengendalian Intern: Pemisahan Fungsi (Segregation of Duties)', 'Prinsip pengendalian intern yang melarang satu orang pegawai memegang wewenang pengajuan pembelian, persetujuan kontrak, penerimaan barang, sekaligus pencairan pembayaran kas secara sendirian bertujuan untuk...', 'Memperpanjang birokrasi agar anggaran tidak terserap', 'Mencegah risiko kecurangan (fraud) dan kesalahan tidak terdeteksi melalui mekanisme saling uji antarfungsi (check and balance)', 'Menambah jumlah meja kerja di ruangan keuangan', 'Mengurangi tanggung jawab pimpinan satuan kerja', 'Menghapus kewajiban pemeriksaan auditor eksternal', 'B', 'Segregation of Duties (Pemisahan Tugas/Fungsi otorisasi, penyimpanan/pencairan, pencatatan, dan verifikasi) adalah pilar pengendalian intern utama untuk mencegah fraud oleh satu individu.'],
            ['SKB_TEKNIS', 'Komunikasi Efektif SBAR pada Layanan Kritis', 'Dalam serah terima pasien maupun eskalasi insiden kritis layanan agar informasi tersampaikan secara terstruktur, akurat, dan bebas salah tafsir, metode komunikasi baku SBAR terdiri atas urutan...', 'Subject, Body, Attachment, Reply', 'Situation (Situasi saat ini), Background (Latar belakang konteks), Assessment (Penilaian kondisi), Recommendation (Rekomendasi tindakan yang diperlukan)', 'Schedule, Budget, Allocation, Reporting', 'Source, Backup, Archive, Restore', 'Summary, Benchmark, Analysis, Result', 'B', 'Kerangka SBAR (Situation, Background, Assessment, Recommendation) merupakan standar komunikasi efektif antarprofesional untuk pelaporan kondisi kritis dan pengambilan keputusan cepat.'],
            ['SKB_TEKNIS', 'Manajemen Risiko Sektor Publik (ISO 31000 & SPIP)', 'Dalam penilaian risiko penyelenggaraan kegiatan pemerintah, setelah risiko diidentifikasi dan dihitung besaran level risikonya (perkalian Kemungkinan × Dampak), suatu risiko operasional yang memiliki frekuensi kejadian tinggi namun dampak finansialnya kecil per kejadian paling tepat ditangani melalui opsi...', 'Penghindaran total dengan membubarkan fungsi utama instansi', 'Mitigasi/pengurangan kemungkinan risiko melalui perbaikan pengendalian prosedur otomatis di titik proses', 'Menerima risiko tinggi tanpa langkah pengendalian apa pun', 'Menyembunyikan daftar risiko dari dokumen perencanaan tahunan', 'Menunggu sampai akumulasi kerugian menjadi besar baru bertindak', 'B', 'Dalam matriks penanganan risiko (ISO 31000 / PP 60/2008 SPIP), risiko berfrekuensi tinggi–berdampak rendah dikendalikan secara efektif dengan menurunkan probabilitas kejadian (reduce likelihood) melalui kontrol preventif/otomatisasi proses.'],
            ['SKB_TEKNIS', 'Survei Kepuasan Masyarakat (PermenPAN-RB No. 14/2017)', 'Berdasarkan PermenPAN-RB Nomor 14 Tahun 2017 tentang Pedoman Penyusunan Survei Kepuasan Masyarakat (SKM) Unit Penyelenggara Pelayanan Publik, apabila nilai konversi Indeks Kepuasan Masyarakat (IKM) suatu unit layanan mencapai angka 89,50, maka mutu pelayanan unit tersebut berada pada kategori...', 'Mutu Pelayanan D (Tidak Baik)', 'Mutu Pelayanan C (Kurang Baik)', 'Mutu Pelayanan B (Baik)', 'Mutu Pelayanan A (Sangat Baik)', 'Mutu Pelayanan E (Gagal)', 'D', 'Rentang nilai konversi IKM menurut PermenPAN-RB No. 14/2017: 25,00–64,99 = D (Tidak Baik); 65,00–76,60 = C (Kurang Baik); 76,61–88,30 = B (Baik); 88,31–100,00 = A (Sangat Baik). Nilai 89,50 masuk kategori A (Sangat Baik).'],
            ['SKB_TEKNIS', 'Akuntansi Pemerintahan Berbasis Akrual (SAP PP 71/2010)', 'Dalam Standar Akuntansi Pemerintahan (SAP) berbasis akrual sesuai PP Nomor 71 Tahun 2010, perbedaan mendasar antara pengakuan pendapatan pada Laporan Operasional ( Pendapatan-LO ) dengan Laporan Realisasi Anggaran ( Pendapatan-LRA ) adalah...', 'Pendapatan-LO diakui saat hak atas pendapatan timbul/direalisasi meskipun kas belum diterima di Kas Negara/Daerah, sedangkan Pendapatan-LRA diakui berbasis kas saat diterima di Rekening Kas Umum Negara/Daerah', 'Pendapatan-LO hanya mencatat hibah barang, sedangkan Pendapatan-LRA mencatat utang jangka panjang', 'Pendapatan-LO dicatat setiap sepuluh tahun sekali, sedangkan Pendapatan-LRA dicatat harian', 'Tidak ada perbedaan sama sekali antara Laporan Operasional dan Laporan Realisasi Anggaran', 'Pendapatan-LRA menggunakan mata uang asing sedangkan Pendapatan-LO menggunakan rupiah', 'A', 'SAP Berbasis Akrual (PP 71/2010) menerapkan dual basis: Laporan Operasional (LO) dan Neraca menggunakan basis akrual (hak/kewajiban timbul), sedangkan Laporan Realisasi Anggaran (LRA) tetap disusun menggunakan basis kas sesuai UU Keuangan Negara.'],
            ['SKB_TEKNIS', 'Pengadaan Barang/Jasa: Metode Pemilihan Penyedia (Perpres 16/2018 jo. 12/2021)', 'Dalam pengadaan barang/pekerjaan konstruksi/jasa lainnya pemerintah, apabila spesifikasi barang sudah tercantum dan tersedia di dalam Katalog Elektronik (e-Catalogue) nasional maupun lokal dengan harga yang kompetitif, metode pemilihan penyedia yang wajib diprioritaskan pertama kali adalah...', 'Tender Internasional Terbuka', 'E-Purchasing (Pembelian secara Elektronik melalui Katalog Elektronik)', 'Sayembara Desain Terbuka', 'Kontes Hiburan Publik', 'Swakelola Tipe IV Kelompok Masyarakat', 'B', 'Sesuai Perpres No. 16/2018 jo. Perpres No. 12/2021 Pasal 38 & Pasal 50, E-Purchasing wajib dilaksanakan untuk barang/pekerjaan konstruksi/jasa lainnya yang sudah tercantum dalam katalog elektronik.'],
            ['SKB_TEKNIS', 'Indikator Kinerja SMART dalam SAKIP', 'Dalam penyusunan Perjanjian Kinerja dan Rencana Strategis pada Sistem Akuntabilitas Kinerja Instansi Pemerintah (SAKIP), indikator kinerja sasaran yang berkualitas harus memenuhi kriteria SMART, yaitu...', 'Simple, Manual, Abstract, Random, Temporary', 'Specific (Spesifik), Measurable (Terukur), Achievable (Dapat dicapai), Relevant (Relevan), dan Time-bound (Berbatas waktu)', 'Secret, Massive, Expensive, Rigid, Traditional', 'Subjective, Minimal, Arbitrary, Repetitive, Timeless', 'Static, Monotonous, Ambiguous, Redundant, Theoretical', 'B', 'Kriteria indikator kinerja yang andal dalam pedoman evaluasi SAKIP adalah SMART: Specific, Measurable, Achievable, Relevant, dan Time-bound.'],
            ['SKB_TEKNIS', 'Tata Naskah Dinas: Perbedaan Nota Dinas dan Surat Dinas', 'Dalam pedoman Tata Naskah Dinas Instansi Pemerintah (PermenPAN-RB / Peraturan ANRI), perbedaan peruntukan antara Nota Dinas dan Surat Dinas (Surat Keluar) terletak pada...', 'Nota Dinas digunakan untuk komunikasi kedinasan internal antarpejabat di dalam satu lingkungan instansi/unit organisasi, sedangkan Surat Dinas digunakan untuk komunikasi kedinasan kepada pihak eksternal di luar instansi', 'Nota Dinas hanya boleh ditulis tangan dengan pensil, sedangkan Surat Dinas diketik', 'Nota Dinas dikirim ke kementerian luar negeri, sedangkan Surat Dinas untuk rekan satu ruangan', 'Nota Dinas wajib dibubuhi meterai tempel Rp10.000 pada setiap lembarnya', 'Surat Dinas tidak memerlukan nomor surat maupun tanggal penerbitan', 'A', 'Nota Dinas merupakan naskah dinas korespondensi internal antarpejabat dalam satu instansi, sedangkan Surat Dinas ditujukan kepada instansi/pihak luar organisasi.'],
            ['SKB_TEKNIS', 'Pengelolaan Barang Milik Negara/Daerah (BMN/BMD - PP 27/2014 jo. 28/2020)', 'Siklus pengelolaan Barang Milik Negara/Daerah (BMN/BMD) yang tertib dimulai sejak tahap paling hulu agar pengadaan aset tidak mubazir (idle asset), yaitu tahap...', 'Pemusnahan dan Penghapusan', 'Perencanaan Kebutuhan dan Penganggaran (RKBMN/RKBMD) yang selaras dengan standar barang dan standar kebutuhan', 'Pelelangan barang rongsokan tanpa pencatatan', 'Hibah langsung tanpa persetujuan Pengelola Barang', 'Penyimpanan di gudang selama lima tahun tanpa dipakai', 'B', 'Sesuai PP No. 27/2014 jo. PP No. 28/2020, siklus pengelolaan BMN/BMD diawali dari Perencanaan Kebutuhan dan Penganggaran (RKBMN/RKBMD) berpedoman pada Standar Barang dan Standar Kebutuhan (SBSK).'],
            ['SKB_TEKNIS', 'Interoperabilitas & Metadata Satu Data Indonesia', 'Agar kumpulan data statistik maupun geospasial yang diproduksi oleh suatu instansi daerah (Produsen Data) dapat dibagipakaikan lintas kementerian tanpa salah tafsir satuan dan definisi, setiap dataset wajib dilengkapi informasi terstruktur yang mendeskripsikan data tersebut, yang disebut...', 'Watermark Gambar Latar', 'Metadata Baku sesuai standar Pembina Data Nasional (BPS untuk data statistik / BIG untuk data geospasial)', 'Kata sandi terenkripsi pribadi milik operator', 'Catatan kaki tidak resmi di buku tulis staf', 'Lampiran foto gedung kantor produsen data', 'B', 'Empat prinsip utama Satu Data Indonesia (Perpres 39/2019) adalah: Standar Data, Metadata Baku, Interoperabilitas Data, serta Kode Referensi dan/atau Data Induk.'],
            ['SKB_TEKNIS', 'Keselamatan dan Kesehatan Kerja (K3) Perkantoran & Layanan (APAR/Evakuasi)', 'Dalam standar Keselamatan dan Kesehatan Kerja (K3) gedung pelayanan publik, apabila terjadi kebakaran awal akibat korsleting panel peralatan listrik bertegangan (Kebakaran Kelas C), media Alat Pemadam Api Ringan (APAR) yang AMAN digunakan karena tidak menghantarkan arus listrik adalah...', 'Air bertekanan tinggi dari ember atau selang biasa', 'Karbon Dioksida (CO2) atau Dry Chemical Powder (Serbuk Kimia Kering) non-konduktif', 'Busa sabun cair berbahan dasar air murni', 'Minyak tanah atau pelarut organik', 'Kain basah yang disiramkan langsung ke gardu listrik aktif', 'B', 'Kebakaran peralatan listrik bertegangan (Kelas C) pantang disiram air/busa berbasis air karena bersifat konduktor pemicu sengatan listrik fatal; media APAR yang tepat adalah CO2 atau Dry Chemical Powder.'],
            ['SKB_TEKNIS', 'Metode Pengambilan Sampel Audit / Survei (Stratified Random Sampling)', 'Seorang analis kebijakan ingin mengevaluasi efektivitas layanan di provinsi kepulauan yang terdiri atas kategori wilayah Perkotaan Besar, Kabupaten Daratan, dan Kecamatan Kepulauan Terpencil. Agar setiap karakteristik wilayah terwakili secara proporsional tanpa bias ke perkotaan saja, teknik pengambilan sampel probabilitas yang paling tepat digunakan adalah...', 'Convenience Sampling (hanya mewawancarai warga yang kebetulan lewat di depan kantor provinsi)', 'Proportionate Stratified Random Sampling (Pengambilan sampel acak berstrata proporsional berdasarkan kategori karakteristik wilayah)', 'Snowball Sampling terbatas pada satu keluarga', 'Mengambil 100% responden dari satu kelurahan pusat kota saja', 'Menebak hasil survei tanpa turun mengambil sampel data', 'B', 'Stratified Random Sampling membagi populasi heterogen ke dalam strata homogen yang saling lepas (Perkotaan, Daratan, Kepulauan), lalu menarik sampel acak secara proporsional dari tiap strata sehingga keterwakilan terjamin.'],
            ['SKB_TEKNIS', 'Rekonsiliasi Laporan Keuangan & Kas (Ketelitian Data)', 'Apabila pada penutupan buku bulanan ditemukan selisih antara saldo kas menurut pencatatan aplikasi bendahara dengan rekening koran bank pemerintah sebesar Rp1.500.000, langkah teknis pertama yang wajib ditempuh dalam prosedur rekonsiliasi adalah...', 'Mengubah angka saldo di aplikasi secara manual tanpa mencari bukti penyebab selisih agar cepat seimbang', 'Menelusuri mutasi transaksi satu per satu (berita acara rekonsiliasi) untuk mengidentifikasi pos penyebab selisih seperti setoran dalam perjalanan (deposit in transit), biaya/jasa giro bank, atau kesalahan input nominal bukti transaksi', 'Menutupi selisih tersebut menggunakan uang pribadi staf magang', 'Menghapus rekening koran bulan tersebut dari arsip pemeriksaan', 'Menunda pelaporan keuangan sampai tahun anggaran berikutnya berakhir', 'B', 'Prosedur baku rekonsiliasi kas/laporan keuangan menuntut penelusuran bukti mutasi (audit trail) untuk menemukan pos rekonsiliasi secara akurat dan terdokumentasi dalam Berita Acara Rekonsiliasi, bukan manipulasi angka paksa.'],
            ['SKB_TEKNIS', 'Desain Layanan Inklusif & Aksesibilitas Disabilitas (UU No. 8/2016)', 'Sesuai Undang-Undang Nomor 8 Tahun 2016 tentang Penyandang Disabilitas dan standar pelayanan publik ramah kelompok rentan, penyediaan akomodasi yang layak pada fasilitas pelayanan publik fisik maupun digital mencakup...', 'Tangga curam tanpa pegangan tangan dan situs web yang hanya berisi gambar tanpa teks alternatif', 'Jalur landai (ramp) dengan kemiringan aman, guiding block tunanetra, loket prioritas, toilet aksesibel, serta antarmuka layanan digital yang mendukung pembaca layar (screen reader) dan kontras keterbacaan tinggi', 'Kewajiban penyandang disabilitas membawa pendamping berbayar sendiri agar diizinkan masuk gedung', 'Penempatan ruang layanan prioritas lansia dan difabel di lantai 4 tanpa fasilitas lift', 'Penolakan permohonan layanan apabila pemohon memiliki hambatan komunikasi wicara', 'B', 'Pelayanan publik inklusif (UU 8/2016 & Evaluasi Yanlik Ramah Kelompok Rentan KemenPAN-RB) mewajibkan sarana fisik aksesibel (ramp, guiding block, ruang/loket prioritas, toilet disabilitas) dan aksesibilitas digital (WCAG/screen reader).'],

            // 4 Extra Shared SKB_REGULASI
            ['SKB_REGULASI', 'PP No. 11 Tahun 2017 jo. PP No. 17 Tahun 2020 (Cuti PNS)', 'Berdasarkan peraturan manajemen kepegawaian tentang cuti PNS, seorang PNS yang telah bekerja paling singkat 5 (lima) tahun secara terus-menerus berhak mengajukan Cuti Besar paling lama...', '1 (satu) bulan', '3 (tiga) bulan', '6 (enam) bulan', '1 (satu) tahun', '2 (dua) tahun', 'B', 'Cuti Besar diberikan paling lama 3 (tiga) bulan bagi PNS yang telah bekerja paling singkat 5 tahun secara terus-menerus (dengan konsekuensi tidak berhak atas Cuti Tahunan pada tahun berjalan).'],
            ['SKB_REGULASI', 'Pengembangan Kompetensi ASN (Hak Belajar)', 'Dalam manajemen pengembangan kompetensi ASN menuju birokrasi pembelajar (Corporate University / Pembelajaran Terintegrasi dalam UU No. 20 Tahun 2023), pengembangan kompetensi pegawai tidak lagi terbatas pada diklat klasikal tatap muka, melainkan mengutamakan model pembelajaran terintegrasi...', '100% belajar mandiri tanpa bimbingan maupun praktik kerja', 'Pembelajaran terintegrasi di tempat kerja (experiential learning / 70%), pembelajaran sosial melalui coaching & mentoring (20%), dan pelatihan terstruktur klasikal/daring (10%)', 'Hanya melalui studi banding luar negeri setiap triwulan', 'Hanya bagi pejabat struktural menjelang masa pensiun', 'Wajib mengambil cuti di luar tanggungan negara untuk setiap kursus singkat', 'B', 'Model ASN Corporate University menerapkan kerangka pembelajaran 70-20-10 (penugasan kerja nyata, coaching-mentoring rekan/atasan, dan pelatihan formal klasikal/e-learning) secara berkelanjutan sebagaimana diamanatkan kewajiban pembelajaran berkelanjutan UU 20/2023.'],
            ['SKB_REGULASI', 'Peraturan Arsip Nasional & Aplikasi SRIKANDI', 'Aplikasi umum bidang kearsipan dinamis yang ditetapkan pemerintah dalam kerangka SPBE untuk digunakan secara berbagi pakai oleh seluruh kementerian, lembaga, dan pemerintah daerah di Indonesia adalah...', 'SRIKANDI (Sistem Informasi Kearsipan Dinamis Terintegrasi)', 'SPAN Perbendaharaan', 'SIMKAH Pencatatan', 'OSS Perizinan Berusaha', 'Dapodik Pendidikan', 'A', 'SRIKANDI adalah Aplikasi Umum SPBE bidang kearsipan dinamis terintegrasi hasil kolaborasi ANRI, KemenPAN-RB, Komdigi, dan BSSN untuk tata naskah dinas elektronik nasional.'],
            ['SKB_REGULASI', 'Kewajiban Standar Pelayanan (UU 25/2009)', 'Menurut Pasal 21 Undang-Undang Nomor 25 Tahun 2009 tentang Pelayanan Publik, komponen Standar Pelayanan sekurang-kurangnya meliputi komponen yang terkait dengan proses penyampaian pelayanan (service delivery), antara lain...', 'Dasar hukum, jumlah pegawai, dan luas gedung kantor', 'Persyaratan, sistem/mekanisme/prosedur, jangka waktu penyelesaian, biaya/tarif, produk pelayanan, dan penanganan pengaduan/saran/masukan', 'Struktur organisasi internal, anggaran pemeliharaan gedung, dan daftar inventaris ruangan', 'Riwayat pendidikan kepala kantor dan jadwal rapat internal staf', 'Daftar penyedia jasa kebersihan dan keamanan gedung', 'B', 'Enam komponen Service Delivery yang wajib dipublikasikan kepada masyarakat dalam Standar Pelayanan (UU 25/2009 & PermenPAN-RB 15/2014): Persyaratan, Prosedur, Jangka Waktu, Biaya/Tarif, Produk Pelayanan, serta Penanganan Pengaduan.'],

            // 12 Extra Shared SKB_STUDI_KASUS
            ['SKB_STUDI_KASUS', 'Studi Kasus Transparansi Tarif Layanan Nol Rupiah', 'Di sebuah loket pelayanan dokumen kependudukan yang secara regulasi resmi tidak dipungut biaya (Rp0 / Gratis), Anda mendapati seorang oknum petugas honorer memasang kotak kardus bertuliskan "Kas Kebersihan Sukarela Rp20.000" tepat di depan jendela pengambilan dokumen sehingga warga merasa wajib membayar. Tindakan yang harus segera Anda lakukan adalah...', 'Membiarkannya karena tulisan di kotak menyebutkan kata sukarela', 'Menertibkan dan menurunkan kotak pungutan tidak resmi tersebut segera, melaporkan kepada atasan/pengawas internal untuk pembinaan tegas, serta memasang poster pengumuman jelas bahwa seluruh layanan Rp0 (Gratis) beserta kanal pengaduan resmi', 'Meminta bagian dari uang kotak tersebut untuk membeli alat tulis kantor', 'Memindahkan kotak tersebut ke dekat pintu keluar agar tidak terekam kamera pengawas', 'Ikut menyarankan warga memasukkan uang seikhlasnya saat menyerahkan dokumen', 'B', 'Kotak pungutan di loket layanan gratis merupakan bentuk pungutan liar terselubung/maladministrasi yang mencederai integritas pelayanan publik. Wajib segera dihentikan, dilaporkan ke pengawas internal, dan dipertegas transparansi tarif Rp0.'],
            ['SKB_STUDI_KASUS', 'Studi Kasus Kebocoran Kredensial Akun Bersama (Shared Account)', 'Di sebuah unit pelayanan, lima orang petugas loket menggunakan satu username dan password yang sama (`admin_loket`) untuk menyetujui permohonan warga agar tidak repot login bergantian. Akibatnya, ketika ditemukan satu persetujuan dokumen bermasalah pada hari Jumat lalu, jejak log audit tidak dapat mengidentifikasi siapa petugas yang memprosesnya. Perbaikan tata kelola akses yang wajib diterapkan adalah...', 'Mengganti password `admin_loket` setiap bulan tetapi tetap dipakai bersama oleh lima orang', 'Menghapus penggunaan akun bersama (shared account), menerbitkan akun identitas tunggal (unique user ID) berbasis peran (RBAC) bagi masing-masing petugas, dan memastikan audit trail mencatat ID pengguna, waktu, serta tindakan secara nir-sangkal', 'Memasang kamera CCTV menghadap papan ketik agar password terlihat jelas', 'Menghapus fitur log aktivitas dari aplikasi agar ruang penyimpanan hemat', 'Mencatat jadwal piket di buku tulis tanpa mengubah sistem akun aplikasi', 'B', 'Prinsip akuntabilitas dan nir-sangkal (non-repudiation) dalam keamanan informasi SPBE melarang keras akun bersama (shared credentials) pada transaksi operasional; setiap personel wajib memiliki identitas akun unik dengan RBAC.'],
            ['SKB_STUDI_KASUS', 'Studi Kasus Penolakan Permintaan Data Pribadi Tanpa Dasar Hukum', 'Seorang kenalan lama menghubungi Anda secara pribadi dan meminta daftar nama beserta nomor telepon dan alamat lengkap seluruh peserta penerima beasiswa daerah tahun ini untuk ditawarkan produk kursus berbayar miliknya. Sebagai pengelola data di dinas terkait, sikap Anda adalah...', 'Memberikan data tersebut dalam format Excel dengan pesan agar jangan disebarkan ke pihak lain', 'Menolak permintaan tersebut secara tegas dan santun karena data nomor telepon serta alamat lengkap penerima merupakan data pribadi yang dilindungi UU No. 27 Tahun 2022 (UU PDP) dan tidak boleh diserahkan untuk kepentingan komersial pihak ketiga di luar tujuan pemrosesan sah', 'Memberikan separuh daftar saja agar tidak terlalu banyak', 'Menjual daftar tersebut dan menyetorkan uangnya ke kas koperasi pegawai', 'Mengarahkan kenalan tersebut untuk menyalin layar komputer Anda saat jam istirahat', 'B', 'Sesuai UU PDP No. 27/2022, pemrosesan dan pengungkapan data pribadi wajib sesuai tujuan perolehan yang sah (purpose limitation); penyerahan data pribadi warga untuk pemasaran komersial pihak ketiga tanpa persetujuan sah merupakan pelanggaran hukum pidana/administratif.'],
            ['SKB_STUDI_KASUS', 'Studi Kasus Penanganan Berita Bohong (Hoaks) Layanan Instansi', 'Di media sosial lokal beredar pesan berantai yang mengklaim bahwa layanan kesehatan/administrasi di instansi Anda akan ditutup total mulai minggu depan dan warga harus membayar denda jika tidak mengurus hari ini, sehingga memicu kepanikan dan penumpukan massa di lobi kantor. Respons manajemen komunikasi krisis yang tepat adalah...', 'Menutup pintu kantor dan mematikan akun media sosial resmi instansi sampai isu mereda sendiri', 'Segera menerbitkan klarifikasi resmi berbasis fakta (visual stempel HOAKS + informasi jadwal layanan sebenarnya yang tetap buka normal tanpa denda) melalui seluruh kanal resmi instansi, media lokal, dan pengumuman langsung yang menenangkan warga di lobi', 'Memarahi warga yang datang mengantre karena mudah percaya kabar burung', 'Membalas komentar warganet satu per satu dengan perdebatan emosional menggunakan akun pribadi', 'Menunggu rapat evaluasi bulanan tiga minggu lagi baru menyusun siaran pers', 'B', 'Dalam komunikasi krisis publik, disinformasi yang memicu kepanikan layanan wajib ditangani pada golden hour secara cepat, faktual, empatik, dan serentak di kanal digital maupun titik layanan fisik.'],
            ['SKB_STUDI_KASUS', 'Studi Kasus Transisi Pegawai Mutasi Tanpa Serah Terima Dokumen', 'Seorang pejabat pelaksana senior di unit Anda dimutasi ke instansi lain, namun ia belum sempat merapikan arsip kontrak berjalan dan daftar akun pemeliharaan sistem yang selama ini hanya tersimpan di folder lokal komputernya. Agar kesinambungan operasional unit tidak lumpuh, langkah sistematis yang harus difasilitasi adalah...', 'Membiarkan pegawai pengganti memulai semuanya dari nol tanpa melihat riwayat kontrak sebelumnya', 'Menyelenggarakan proses serah terima jabatan/pekerjaan terstruktur menggunakan daftar periksa Berita Acara Serah Terima Arsip, Aset, dan Pengetahuan Kerja (Knowledge Transfer), memigrasikan dokumen kedinasan ke repositori bersama instansi, serta melakukan rotasi kredensial akun sesuai prosedur', 'Menghubungi pegawai lama setiap jam selama setahun penuh tanpa membuat dokumentasi tertulis', 'Memformat ulang komputer kerja pegawai lama sebelum berkas kedinasannya sempat dipindahkan', 'Membatalkan seluruh kontrak kegiatan yang sedang berjalan pada tahun anggaran tersebut', 'B', 'Manajemen pengetahuan (Knowledge Management) dan ketertiban kearsipan mewajibkan serah terima pekerjaan terdokumentasi, sentralisasi arsip kedinasan (bukan di penyimpanan pribadi), serta pembaruan hak akses saat mutasi/pensiun.'],
            ['SKB_STUDI_KASUS', 'Studi Kasus Efisiensi Rapat & Perjalanan Dinas sesuai Prinsip Akuntabel', 'Unit kerja Anda merencanakan kegiatan koordinasi teknis bulanan dengan 10 kantor cabang daerah yang materi pembahasannya berupa pemantauan tabel progres rutin selama 90 menit. Di sisi lain, anggaran efisiensi sedang diperketat untuk diprioritaskan pada pelayanan langsung masyarakat. Rekomendasi pelaksanaan kegiatan yang paling tepat sesuai nilai Akuntabel dan Efisiensi Anggaran adalah...', 'Tetap mengadakan rapat menginap 3 hari di hotel luar kota setiap bulan agar seluruh anggaran perjalanan dinas habis terserap', 'Menyelenggarakan rapat pemantauan bulanan secara daring (telekonferensi terstruktur dengan dasbor berbagi layar) dan mengalokasikan kunjungan lapangan fisik secara selektif hanya untuk cabang yang mengalami kendala kritis yang memerlukan verifikasi langsung', 'Menghapus seluruh kegiatan pemantauan cabang selama setahun penuh sehingga program berjalan tanpa kendali', 'Meminta kepala cabang membiayai tiket perjalanan dinas menggunakan uang pribadi masing-masing', 'Mengubah judul kegiatan menjadi wisata kerja agar tetap bisa berangkat bersama', 'B', 'Prinsip efisiensi, efektivitas, dan akuntabilitas pengelolaan keuangan negara mengutamakan pemanfaatan teknologi informasi (SPBE) untuk koordinasi rutin, sehingga belanja perjalanan dinas difokuskan secara tajam pada pengawasan/intervensi lapangan yang benar-benar esensial.'],
            ['SKB_STUDI_KASUS', 'Studi Kasus Ketidaknetralan ASN di Media Sosial pada Masa Kampanye', 'Pada masa tahapan kampanye pemilihan kepala daerah, seorang rekan ASN di kantor Anda mengunggah foto dirinya mengenakan seragam dinas sambil memperagakan simbol jari dukungan kepada salah satu pasangan calon disertai takarir ajakan memilih. Sebagai rekan kerja yang memahami regulasi disiplin dan netralitas ASN, langkah pencegahan dan penegakan etika yang tepat adalah...', 'Ikut menekan tombol suka (like) dan membagikan unggahan tersebut sebagai bentuk solidaritas teman sekantor', 'Segera mengingatkan rekan tersebut secara langsung mengenai larangan tegas pelanggaran netralitas ASN (UU No. 20/2023 & SKB Pembinaan Netralitas ASN termasuk larangan pose jari/like/share kampanye) agar unggahan dihapus dan tidak berlanjut, serta melapor sesuai mekanisme pengawasan internal bila peringatan diabaikan', 'Membuat unggahan tandingan mengenakan seragam dinas untuk mendukung pasangan calon lawan agar seimbang', 'Menyebarkan tangkapan layar unggahan tersebut ke akun gosip anonim disertai ejekan pribadi', 'Menganggap hal itu sah karena dilakukan menggunakan kuota internet pribadi rekan tersebut', 'B', 'SKB 5 Menteri/Lembaga tentang Pedoman Pembinaan dan Pengawasan Netralitas Pegawai ASN melarang ASN membuat unggahan, komentar, like, share, maupun pose foto yang mengarah pada keberpihakan politik baik di jam kerja maupun luar jam kerja.'],
            ['SKB_STUDI_KASUS', 'Studi Kasus Kegagalan Validasi Input Numerik pada Formulir Anggaran', 'Pada aplikasi penginputan usulan barang daerah, seorang operator salah mengetik jumlah pengadaan kertas dari `100` rim menjadi `100000` rim karena tidak memakai pemisah ribuan, dan sistem langsung meloloskannya tanpa peringatan kewajaran hingga masuk ke rekapitulasi draf awal. Perbaikan pengendalian aplikasi (Application Control) yang harus ditambahkan agar kesalahan serupa dicegah dari hulu adalah...', 'Menghapus seluruh fitur input angka dan meminta operator mengunggah foto tulisan tangan', 'Menerapkan pemformatan ribuan otomatis di antarmuka, validasi batas atas kewajaran (range/threshold check) terhadap pagu/kebutuhan historis disertai peringatan konfirmasi berjenjang (maker-checker-approver) sebelum data masuk rekapitulasi', 'Memberhentikan operator tanpa memperbaiki celah validasi pada sistem aplikasi', 'Membatasi penginputan aplikasi hanya selama 5 menit per minggu', 'Menyembunyikan kolom total harga agar operator tidak pusing melihat angka besar', 'B', 'Dalam pengendalian intern aplikasi (SPIP/COBIT), pencegahan human error dilakukan melalui Input Validation Controls (format angka jelas, range & limit check, reasonableness check) dipadukan otorisasi berjenjang (maker-checker).'],
            ['SKB_STUDI_KASUS', 'Studi Kasus Penanganan Limbah Medis / Bahan Berbahaya di Fasilitas Layanan', 'Di sebuah fasilitas pelayanan kesehatan tingkat pertama, tempat penampungan sementara limbah medis tajam (safety box jarum suntik bekas) sudah terisi mencapai tiga perempat kapasitas (garis batas aman), namun jadwal pengangkutan pihak ketiga berizin baru datang dua hari lagi. Tindakan pengelolaan keselamatan kerja dan lingkungan yang benar adalah...', 'Menekan-nekan isi safety box menggunakan tangan agar muat diisi penuh hingga meluber ke tutupnya', 'Menutup dan menyegel safety box yang sudah mencapai batas 3/4 penuh, menyimpannya di Tempat Penyimpanan Sementara (TPS) Limbah B3 berizin yang terkunci aman, lalu menyiapkan safety box baru untuk pelayanan berikutnya sambil memastikan pengangkutan pihak ketiga berjalan sesuai manifes', 'Membuang jarum suntik bekas ke tempat sampah plastik hitam rumah tangga biasa', 'Membakar safety box secara terbuka di halaman parkir belakang gedung dekat pemukiman warga', 'Mengeluarkan jarum bekas dari safety box untuk dicuci ulang dengan air keran', 'B', 'Sesuai PermenLHK No. P.56/2015 dan standar K3 Fasyankes, safety box wajib ditutup/disegel setelah mencapai 3/4 penuh (dilarang ditekan atau diisi melebihi garis batas karena risiko tertusuk jarum / needle stick injury) dan disimpan di TPS B3 terkunci menunggu pengangkut berizin.'],
            ['SKB_STUDI_KASUS', 'Studi Kasus Evaluasi Duplikasi Aplikasi Sejenis di Instansi (Moratorium Aplikasi)', 'Dalam rapat perencanaan anggaran TIK tahun depan, tiga bidang berbeda di instansi Anda masing-masing mengajukan anggaran pembuatan aplikasi buku tamu dan agenda rapat sendiri-sendiri dengan fungsi yang 90% identik. Mengacu pada kebijakan Arsitektur SPBE dan efisiensi belanja TIK pemerintah, rekomendasi teknis yang wajib diberikan adalah...', 'Menyetujui ketiga usulan aplikasi tersebut agar ketiga vendor rekanan masing-masing bidang sama-sama mendapatkan proyek', 'Menolak pembuatan aplikasi duplikatif baru (clearance SPBE), mengintegrasikan kebutuhan ketiga bidang ke dalam satu Aplikasi Umum/modul terpadu berbagi pakai secara multi-unit, dan mengalihkan anggaran untuk peningkatan keamanan serta kualitas layanan utama publik', 'Membangun ketiga aplikasi dengan bahasa pemrograman berbeda agar tidak terlihat mirip', 'Mengganti sistem buku tamu menjadi pembatasan tamu total sehingga masyarakat dilarang berkunjung', 'Menyerahkan pembuatan aplikasi ke akun media sosial masing-masing kepala bidang', 'B', 'Sesuai Perpres 95/2018 dan kebijakan Clearance Belanja SPBE, pembangunan aplikasi umum/sejenis yang terfragmentasi per bidang dilarang; instansi wajib menerapkan prinsip berbagi pakai (shared services) dan konsolidasi arsitektur.'],
            ['SKB_STUDI_KASUS', 'Studi Kasus Pelayanan Darurat Saat Gangguan Listrik dan Jaringan', 'Hujan badai menyebabkan pemadaman listrik dan terputusnya jaringan serat optik utama di kantor pelayanan kecamatan selama 4 jam, padahal terdapat puluhan warga dari desa jauh yang sudah mengantre membawa berkas lengkap. Langkah manajemen keberlangsungan layanan (Business Continuity) yang paling tepat adalah...', 'Mengusir seluruh warga pulang dan menutup gerbang kantor seketika tanpa kepastian', 'Mengaktifkan prosedur keberlangsungan layanan darurat (genset/UPS & koneksi cadangan seluler bila tersedia); jika sistem pusat tetap luring, melayani penerimaan dan verifikasi kelengkapan berkas warga secara terstruktur menggunakan tanda terima bernomor resmi untuk segera diinput ke sistem begitu jaringan pulih sehingga warga jauh tidak perlu kembali lagi keesokan harinya', 'Meminta warga menunggu berdiri di luar pagar di tengah hujan tanpa penjelasan', 'Menerima berkas tanpa memberikan bukti tanda terima apa pun kepada warga', 'Menyuruh warga mengantarkan sendiri berkasnya ke ibu kota provinsi', 'B', 'Business Continuity Plan (BCP) pada unit pelayanan publik wajib memiliki prosedur fallback manual terkendali (verifikasi berkas + tanda terima resmi + perekaman susulan terverifikasi) agar gangguan teknis tidak mengorbankan warga yang telah datang jauh.'],
            ['SKB_STUDI_KASUS', 'Studi Kasus Perlindungan Pelapor Pelanggaran Internal (Whistleblower)', 'Anda bertugas sebagai pengelola kanal pengaduan internal (Unit Kepatuhan/Inspektorat). Seorang staf melaporkan disertai bukti dokumen kuat mengenai adanya pemotongan honorarium kegiatan lapangan di salah satu bidang, dan meminta identitasnya dirahasiakan. Tak lama kemudian, kepala bidang yang dilaporkan menghubungi Anda secara informal menanyakan siapa nama staf yang melapor ke inspektorat. Sikap profesional yang mutlak harus Anda pegang adalah...', 'Memberitahukan nama pelapor secara bisik-bisik karena kepala bidang tersebut adalah senior Anda', 'Menolak mengungkapkan identitas maupun petunjuk apa pun yang dapat mengarah pada pelapor demi menjamin perlindungan whistleblower sesuai regulasi WBS, serta melanjutkan telaah pembuktian secara objektif dan independen berdasarkan alat bukti dokumen', 'Mengirimkan salinan surat pengaduan lengkap beserta tanda tangan pelapor kepada pihak terlapor', 'Meminta pelapor berdamai berdua saja dengan kepala bidang yang memotong honorarium', 'Menghapus laporan tersebut karena khawatir hubungan pertemanan antarpejabat menjadi renggang', 'B', 'Prinsip fundamental Whistleblowing System (WBS) adalah perlindungan mutlak atas kerahasiaan identitas pelapor beritikad baik dari pihak terlapor guna mencegah intimidasi/retaliasi, sambil memproses substansi bukti secara profesional.'],
        ];

        return array_map(fn ($r) => [
            'kategori' => $r[0],
            'sub_topik' => $r[1],
            'teks_soal' => $r[2],
            'opsi_a' => $r[3],
            'opsi_b' => $r[4],
            'opsi_c' => $r[5],
            'opsi_d' => $r[6],
            'opsi_e' => $r[7],
            'jawaban_benar' => $r[8],
            'pembahasan' => $r[9],
        ], $rows);
    }
}
