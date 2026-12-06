@push('styles')
<style>
    .guide-shell {
        padding-top: 1.5rem;
        padding-bottom: 4rem;
    }
    .guide-banner {
        background: linear-gradient(140deg, #0B1F3A 0%, #122E54 70%, #183B68 100%);
        color: #FFFFFF;
        border-radius: 20px;
        padding: clamp(1.5rem, 3vw, 2.5rem);
        margin-bottom: 1.75rem;
        border: 1px solid rgba(255, 255, 255, 0.12);
    }
    .guide-card {
        background: var(--card-bg, #FFFFFF);
        border: 1px solid var(--border, #DCE3EC);
        border-radius: 18px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .guide-table th {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-muted);
        border-bottom: 1px solid var(--border);
        padding: 0.75rem;
    }
    .guide-table td {
        padding: 0.85rem 0.75rem;
        border-bottom: 1px solid var(--border);
        color: var(--text-primary);
        vertical-align: middle;
    }
    .guide-kisi-item {
        padding: 1rem 1.15rem;
        border-radius: 12px;
        background: var(--surface-2, #F6F8FB);
        border: 1px solid var(--border, #DCE3EC);
    }
    .guide-new-tag {
        display: inline-block;
        padding: 0.15rem 0.5rem;
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 800;
        background: rgba(183, 139, 32, 0.16);
        color: #B78B20;
        margin-left: 0.35rem;
    }
    body[data-bs-theme="dark"] .guide-new-tag,
    body[data-theme="dark"] .guide-new-tag {
        color: #FDE047;
    }
</style>
@endpush

<div class="container guide-shell">
    <section class="guide-banner">
        <h1 class="fw-800 mb-2" style="font-size: clamp(1.5rem, 3vw, 2.25rem); letter-spacing: -0.02em; color: #FFFFFF;">
            Panduan &amp; Kisi-Kisi Resmi CAT SSCASN 2027
        </h1>
        <p class="mb-4" style="color: #CBD5E1; max-width: 68ch; line-height: 1.65;">
            Acuan struktur ujian, nilai ambang batas (passing grade), dan pembaruan materi Seleksi Kompetensi Dasar (SKD) CPNS berdasarkan Keputusan Menteri PANRB Nomor 674 Tahun 2026.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('ujian.index') }}" class="btn btn-warning fw-bold px-3" style="min-height: 44px; display: inline-flex; align-items: center; border-radius: 10px; color: #0B1F3A;">
                Kembali ke Dashboard
            </a>
            <a href="{{ route('analysis.index') }}" class="btn btn-outline-light fw-semibold px-3" style="min-height: 44px; display: inline-flex; align-items: center; border-radius: 10px;">
                Lihat Analisis Belajar
            </a>
        </div>
    </section>

    <div class="row g-4">
        <div class="col-lg-8">
            <section class="guide-card">
                <h2 class="h5 fw-bold mb-3" style="color: var(--text-primary);">
                    Format Ujian &amp; Nilai Ambang Batas (Kebutuhan Umum)
                </h2>
                <p class="small mb-3" style="color: var(--text-secondary);">
                    Total waktu pengerjaan SKD adalah <strong>100 menit</strong> untuk <strong>110 butir soal</strong> (130 menit bagi peserta penyandang disabilitas netra).
                </p>
                <div class="table-responsive">
                    <table class="table guide-table mb-0">
                        <thead>
                            <tr>
                                <th>Subtes</th>
                                <th>Jumlah Soal</th>
                                <th>Ambang Batas</th>
                                <th>Skor Benar</th>
                                <th>Salah / Kosong</th>
                                <th>Skor Maksimal</th>
                            </tr>
                        </thead>
                        <tbody class="font-monospace tabular-nums">
                            <tr>
                                <td class="fw-bold font-sans">TWK</td>
                                <td>30</td>
                                <td><strong>65</strong></td>
                                <td>+5</td>
                                <td>0</td>
                                <td>150</td>
                            </tr>
                            <tr>
                                <td class="fw-bold font-sans">TIU</td>
                                <td>35</td>
                                <td><strong>80</strong></td>
                                <td>+5</td>
                                <td>0</td>
                                <td>175</td>
                            </tr>
                            <tr>
                                <td class="fw-bold font-sans">TKP</td>
                                <td>45</td>
                                <td><strong>166</strong></td>
                                <td>Bobot 1 sampai 5</td>
                                <td>Kosong: 0</td>
                                <td>225</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="guide-card">
                <h2 class="h5 fw-bold mb-3" style="color: var(--text-primary);">
                    Rincian Kisi-Kisi Materi HOTS &amp; Pembaruan 2027
                </h2>

                <div class="vstack gap-3">
                    <div class="guide-kisi-item">
                        <h3 class="h6 fw-bold mb-2" style="color: var(--text-primary);">1. Tes Wawasan Kebangsaan (TWK: 30 Soal)</h3>
                        <ul class="small mb-0 ps-3" style="color: var(--text-secondary); line-height: 1.7;">
                            <li><strong>Nasionalisme:</strong> Kepentingan nasional, identitas kebangsaan, dan Wawasan Nusantara.</li>
                            <li><strong>Integritas:</strong> Kejujuran, ketangguhan, pencegahan korupsi/gratifikasi, dan etika pejabat publik.</li>
                            <li><strong>Bela Negara:</strong> Peran aktif menghadapi ancaman militer dan non-militer (siber, disinformasi, ketahanan nasional).</li>
                            <li><strong>Empat Konsensus Kebangsaan <span class="guide-new-tag">Nomenklatur Baru</span>:</strong> Studi kasus Pancasila, UUD NRI 1945, NKRI, dan Bhinneka Tunggal Ika.</li>
                            <li><strong>Bahasa Indonesia <span class="guide-new-tag">Nomenklatur Baru</span>:</strong> Kaidah EYD V, kalimat efektif, dan struktur paragraf deduktif-induktif.</li>
                        </ul>
                    </div>

                    <div class="guide-kisi-item">
                        <h3 class="h6 fw-bold mb-2" style="color: var(--text-primary);">2. Tes Intelegensia Umum (TIU: 35 Soal)</h3>
                        <ul class="small mb-0 ps-3" style="color: var(--text-secondary); line-height: 1.7;">
                            <li><strong>Kemampuan Verbal:</strong> Silogisme, <strong>Penalaran Induktif <span class="guide-new-tag">Format Baru</span></strong> (menggantikan analogi kata lama), dan Penalaran Analitis.</li>
                            <li><strong>Kemampuan Numerik:</strong> Berhitung dasar, Deret Angka, <strong>Perbandingan Kuantitatif (2 atau 3 data)</strong>, serta Soal Cerita &amp; Analisis Tabel.</li>
                            <li><strong>Kemampuan Figural:</strong> Serial Gambar, Analogi Gambar, dan <strong>Penalaran Matriks 3x3 <span class="guide-new-tag">Format Baru</span></strong> (menggantikan ketidaksamaan gambar).</li>
                        </ul>
                    </div>

                    <div class="guide-kisi-item">
                        <h3 class="h6 fw-bold mb-2" style="color: var(--text-primary);">3. Tes Karakteristik Pribadi (TKP: 45 Soal)</h3>
                        <ul class="small mb-0 ps-3" style="color: var(--text-secondary); line-height: 1.7;">
                            <li><strong>Pelayanan Publik:</strong> Ramah, tanggap, empati, dan patuh SOP demi kepuasan warga.</li>
                            <li><strong>Jejaring Kerja:</strong> Kolaborasi lintas unit, komunikasi efektif, dan relasi konstruktif.</li>
                            <li><strong>Sosial Budaya:</strong> Adaptasi keberagaman, toleransi, dan kepekaan sosial.</li>
                            <li><strong>TIK / Adaptasi Digital:</strong> Literasi digital, penerapan SPBE, dan keamanan informasi/anti-phishing.</li>
                            <li><strong>Profesionalisme:</strong> Akuntabilitas, disiplin, dan etos kerja di bawah tekanan.</li>
                            <li><strong>Anti-Radikalisme:</strong> Penyaringan informasi, moderasi beragama, dan kesetiaan pada NKRI.</li>
                        </ul>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-lg-4">
            <section class="guide-card">
                <h2 class="h6 fw-bold mb-3" style="color: var(--text-primary);">Strategi Pengerjaan CAT BKN</h2>
                <ol class="small ps-3 mb-0" style="color: var(--text-secondary); line-height: 1.75;">
                    <li class="mb-2"><strong>Jawab seluruh soal TKP:</strong> Tidak ada nilai nol selama opsi dipilih; setiap jawaban memberi bobot 1 sampai 5.</li>
                    <li class="mb-2"><strong>Kelola waktu 100 menit:</strong> Alokasikan sekitar 25 menit untuk TWK, 35 menit untuk TIU, dan 35 menit untuk TKP, dengan 5 menit cadangan meninjau soal ragu-ragu.</li>
                    <li class="mb-2"><strong>Latih format baru TIU:</strong> Biasakan menarik kesimpulan proporsional pada Penalaran Induktif dan membaca pola baris-kolom pada Penalaran Matriks 3x3.</li>
                    <li><strong>Gunakan pintasan papan ketik:</strong> Pada layar simulasi, tekan tombol <kbd>A</kbd>-<kbd>E</kbd> (atau <kbd>1</kbd>-<kbd>5</kbd>) untuk memilih jawaban dan panah kiri/kanan untuk berpindah nomor.</li>
                </ol>
            </section>

            <section class="guide-card">
                <h2 class="h6 fw-bold mb-2" style="color: var(--text-primary);">Status Struktur Sistem</h2>
                @if($schemaReady)
                    <div class="small fw-semibold text-success">
                        <i class="fas fa-circle-check me-1" aria-hidden="true"></i> Database struktur ujian aktif dan siap digunakan.
                    </div>
                @else
                    <div class="small fw-semibold text-warning">
                        <i class="fas fa-triangle-exclamation me-1" aria-hidden="true"></i> Migrasi database struktur ujian diperlukan.
                    </div>
                @endif
            </section>
        </div>
    </div>
</div>
