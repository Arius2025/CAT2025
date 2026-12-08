@extends('layouts.app')

@section('content')
@push('styles')
<style>
    .sscasn-portal-shell {
        max-width: 1240px;
        padding-top: 1.25rem;
        padding-bottom: 3rem;
    }

    .sscasn-stat-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
    }

    .sscasn-stat-tile {
        padding: 0.95rem 1rem;
        border-radius: 16px;
        background: var(--cat-surface-2, #F8FAFC);
        border: 1px solid var(--cat-border, #DCE5F2);
        min-width: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .sscasn-stat-num {
        font-size: clamp(1.3rem, 3.6vw, 1.65rem);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.02em;
    }
    .sscasn-stat-unit {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--text-muted);
    }
    [data-bs-theme="dark"] .sscasn-stat-tile {
        background: rgba(15, 23, 42, 0.55);
        border-color: rgba(148, 163, 184, 0.16);
    }

    .sscasn-nav-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    .sscasn-tab-btn {
        border: 1px solid var(--cat-border, #DCE5F2);
        background: var(--cat-surface, #FFFFFF);
        color: var(--text-secondary);
        border-radius: 999px;
        padding: 0.5rem 1.05rem;
        font-size: 0.84rem;
        font-weight: 700;
        min-height: 40px;
        transition: all 0.2s ease;
    }
    .sscasn-tab-btn:hover {
        border-color: var(--cat-primary, #1D4ED8);
        color: var(--cat-primary, #1D4ED8);
    }
    .sscasn-tab-btn.active {
        background: var(--cat-primary, #1D4ED8);
        border-color: var(--cat-primary, #1D4ED8);
        color: #FFFFFF;
        box-shadow: 0 6px 16px rgba(29, 78, 216, 0.22);
    }

    .sscasn-policy-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 0.9rem;
    }

    .sscasn-policy-card {
        padding: 1.15rem;
        border-radius: 16px;
        background: var(--cat-surface-2, #F8FAFC);
        border: 1px solid var(--cat-border, #DCE5F2);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 0.75rem;
    }
    [data-bs-theme="dark"] .sscasn-policy-card {
        background: rgba(15, 23, 42, 0.5);
        border-color: rgba(148, 163, 184, 0.16);
    }

    .sscasn-advice-box {
        padding: 0.75rem 0.9rem;
        border-radius: 12px;
        background: rgba(29, 78, 216, 0.06);
        border-left: 3px solid var(--cat-primary, #1D4ED8);
        font-size: 0.82rem;
        line-height: 1.5;
        color: var(--text-primary);
    }
    [data-bs-theme="dark"] .sscasn-advice-box {
        background: rgba(59, 130, 246, 0.12);
    }

    .sscasn-timeline-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 0.85rem;
    }
    .sscasn-timeline-step {
        padding: 1rem;
        border-radius: 14px;
        background: var(--cat-surface-2, #F8FAFC);
        border: 1px solid var(--cat-border, #DCE5F2);
        display: flex;
        gap: 0.8rem;
        align-items: flex-start;
    }
    [data-bs-theme="dark"] .sscasn-timeline-step {
        background: rgba(15, 23, 42, 0.5);
        border-color: rgba(148, 163, 184, 0.16);
    }
    .sscasn-step-num {
        width: 30px;
        height: 30px;
        border-radius: 10px;
        background: var(--cat-primary, #1D4ED8);
        color: #FFFFFF;
        font-weight: 800;
        font-size: 0.82rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sscasn-portal-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 1rem;
    }

    .sscasn-portal-card {
        border-radius: 18px;
        background: var(--card-bg, #FFFFFF);
        border: 1px solid var(--cat-border, #DCE5F2);
        padding: 1.2rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 0.9rem;
        box-shadow: var(--card-shadow);
        transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.22s ease, box-shadow 0.22s ease;
        min-width: 0;
    }
    .sscasn-portal-card:hover {
        transform: translateY(-2px);
        border-color: rgba(29, 78, 216, 0.36);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
    }
    .sscasn-portal-card.is-selected {
        border: 2px solid var(--cat-primary, #1D4ED8);
        box-shadow: 0 10px 26px rgba(29, 78, 216, 0.12);
    }

    .sscasn-meta-pair {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.55rem;
    }
    .sscasn-meta-mini {
        padding: 0.55rem 0.7rem;
        border-radius: 11px;
        background: var(--cat-surface-2, #F8FAFC);
        border: 1px solid var(--cat-border, #DCE5F2);
        font-size: 0.78rem;
        min-width: 0;
    }
    [data-bs-theme="dark"] .sscasn-meta-mini {
        background: rgba(15, 23, 42, 0.52);
        border-color: rgba(148, 163, 184, 0.16);
    }

    .sscasn-req-preview {
        font-size: 0.80rem;
        color: var(--text-secondary);
        line-height: 1.5;
        padding-left: 1.1rem;
        margin: 0;
    }
    .sscasn-req-preview li {
        margin-bottom: 0.25rem;
    }

    @media (max-width: 575.98px) {
        .sscasn-portal-grid {
            grid-template-columns: 1fr;
        }
        .sscasn-meta-pair {
            grid-template-columns: 1fr;
        }
        .sscasn-portal-card {
            padding: 1rem;
        }
    }
</style>
@endpush

<div class="container sscasn-portal-shell">
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-4 py-2 px-3 mb-3 small">
            <i class="fas fa-circle-check me-1"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 rounded-4 py-2 px-3 mb-3 small">
            <i class="fas fa-circle-exclamation me-1"></i> {{ session('error') }}
        </div>
    @endif

    {{-- 1. HERO PORTAL SSCASN 2026-2027 --}}
    <section class="cat-hero-surface mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background: rgba(29, 78, 216, 0.10); color: var(--cat-primary, #1D4ED8); font-size: 0.75rem; font-weight: 800; letter-spacing: 0.04em;">
                    <i class="fas fa-landmark"></i>
                    <span>PORTAL INFORMASI &amp; FORMASI SSCASN 2026–2027</span>
                </div>
                <h1 class="fw-800 mb-2" style="font-size: clamp(1.38rem, 2.7vw, 2.05rem); line-height: 1.24; color: var(--text-primary);">
                    Eksplorasi Formasi, Persyaratan Resmi &amp; Strategi Lolos CASN
                </h1>
                <p class="mb-3" style="color: var(--text-secondary); max-width: 64ch; line-height: 1.65;">
                    {{ $updates['last_updated'] }}. Bandingkan kualifikasi pendidikan, lokasi penempatan detail, persyaratan khusus (IPK, usia, STR, TOEFL), estimasi penghasilan, hingga <strong>saran strategis mentor</strong> sebelum mengunci pilihan formasi.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#eksplorasi-formasi" class="btn-cat-primary">
                        <i class="fas fa-magnifying-glass"></i>
                        <span>Cari &amp; Bandingkan Formasi</span>
                    </a>
                    <a href="{{ route('ujian.index') }}" class="btn-cat-ghost">
                        <i class="fas fa-house"></i>
                        <span>Kembali ke Dashboard</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="sscasn-stat-grid">
                    <div class="sscasn-stat-tile">
                        <div class="small fw-semibold" style="color: var(--text-muted);">Formasi Terdaftar</div>
                        <div class="d-flex align-items-baseline flex-wrap gap-1 mt-1">
                            <span class="sscasn-stat-num tabular-nums" style="color: var(--text-primary);">{{ $filterMeta['total_formasi'] }}</span>
                            <span class="sscasn-stat-unit">Jabatan</span>
                        </div>
                    </div>
                    <div class="sscasn-stat-tile">
                        <div class="small fw-semibold" style="color: var(--text-muted);">Akumulasi Kuota</div>
                        <div class="d-flex align-items-baseline flex-wrap gap-1 mt-1">
                            <span class="sscasn-stat-num tabular-nums" style="color: var(--cat-primary, #1D4ED8);">{{ number_format($filterMeta['total_kuota']) }}</span>
                            <span class="sscasn-stat-unit">Kursi</span>
                        </div>
                    </div>
                    <div class="sscasn-stat-tile">
                        <div class="small fw-semibold" style="color: var(--text-muted);">Skor Tertinggi Anda</div>
                        <div class="d-flex align-items-baseline flex-wrap gap-1 mt-1">
                            <span class="sscasn-stat-num tabular-nums" style="color: var(--success, #059669);">{{ $bestScore }}</span>
                            <span class="sscasn-stat-unit">Poin</span>
                        </div>
                    </div>
                    <div class="sscasn-stat-tile">
                        <div class="small fw-semibold" style="color: var(--text-muted);">Target Aktif</div>
                        <div class="fw-bold mt-1" style="color: var(--text-primary); font-size: 0.84rem; line-height: 1.35; overflow-wrap: break-word;">
                            {{ $activeTarget['jabatan'] ?? 'Belum Dipilih' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. BANNER TARGET FORMASI AKTIF + SARAN PRIBADI --}}
    @if($activeTarget)
        @php
            $isPppkTarget = strtoupper((string) ($activeTarget['jalur'] ?? 'CPNS')) === 'PPPK';
            $targetSafe = (int) ($activeTarget['target_aman_skd'] ?? 415);
            $gap = max(0, $targetSafe - $bestScore);
            $rasioActive = max(1, (int) round(((int) ($activeTarget['pelamar_est'] ?? 100)) / max(1, (int) ($activeTarget['kuota'] ?? 1))));
        @endphp
        <section class="cat-panel mb-4" style="border-width: 1.5px; border-color: rgba(29, 78, 216, 0.32);">
            <div class="row g-3 align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge bg-primary rounded-pill px-3 py-1">TARGET AKTIF ANDA</span>
                        <span class="cat-mode-tag {{ $isPppkTarget ? 'cat-mode-pppk' : 'cat-mode-skd' }}">{{ $activeTarget['jalur'] }} · {{ $activeTarget['jenis_formasi'] }}</span>
                        <span class="small font-monospace" style="color: var(--text-muted);">Kuota {{ $activeTarget['kuota'] }} · Rasio Est. 1:{{ $rasioActive }}</span>
                    </div>
                    <h2 class="h5 fw-800 mb-1" style="color: var(--text-primary);">{{ $activeTarget['jabatan'] }}</h2>
                    <div class="small mb-2" style="color: var(--text-secondary);">
                        <i class="fas fa-building me-1"></i> <strong>{{ $activeTarget['instansi'] }}</strong> · <i class="fas fa-location-dot ms-2 me-1"></i> {{ $activeTarget['lokasi'] }}
                    </div>
                    @if(!empty($activeTarget['saran_strategis']['pesan_utama']))
                        <div class="sscasn-advice-box mt-2">
                            <strong><i class="fas fa-lightbulb me-1 text-primary"></i> Saran Sistem Untuk Anda:</strong>
                            {{ $activeTarget['saran_strategis']['pesan_utama'] }}
                            @if($gap > 0)
                                <div class="mt-1 fw-semibold">Target skor aman Anda adalah <strong>{{ $targetSafe }}</strong> (kurang <strong>{{ $gap }} poin</strong> dari rekor tertinggi Anda saat ini).</div>
                            @else
                                <div class="mt-1 fw-semibold text-success">Skor tertinggi Anda ({{ $bestScore }}) sudah melampaui target aman ({{ $targetSafe }})! Pertahankan konsistensi &amp; fokus ke SKB.</div>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="col-lg-4">
                    <div class="d-grid gap-2">
                        @if($isPppkTarget)
                            <form action="{{ route('sscasn.target.start') }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="stage" value="pppk">
                                <input type="hidden" name="paket" value="D">
                                <button type="submit" class="btn-cat-primary w-100">
                                    <i class="fas fa-play"></i><span>Mulai Simulasi Full PPPK</span>
                                </button>
                            </form>
                        @else
                            <form action="{{ route('sscasn.target.start') }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="stage" value="skd">
                                <input type="hidden" name="paket" value="D">
                                <button type="submit" class="btn-cat-primary w-100">
                                    <i class="fas fa-play"></i><span>Mulai Simulasi SKD (110 Soal)</span>
                                </button>
                            </form>
                            <form action="{{ route('sscasn.target.start') }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="stage" value="skb">
                                <input type="hidden" name="paket" value="D">
                                <button type="submit" class="btn-cat-ghost w-100">
                                    <i class="fas fa-briefcase"></i><span>Mulai SKB ({{ $activeTarget['sub_category_name'] }})</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 3. INFORMASI UPDATE KEBIJAKAN, JADWAL & AMBANG BATAS SSCASN 2026-2027 --}}
    <section class="cat-panel mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="h5 fw-800 mb-1" style="color: var(--text-primary);">Info Update Kebijakan &amp; Panduan SSCASN 2026–2027</h2>
                <div class="small" style="color: var(--text-muted);">Rangkuman perubahan regulasi, alur seleksi, nilai ambang batas resmi, serta catatan pencegahan gugur administrasi (TMS).</div>
            </div>
        </div>

        <div class="sscasn-nav-pills" role="tablist">
            <button type="button" class="sscasn-tab-btn active" onclick="switchSscasnTab('updates', this)">
                <i class="fas fa-bullhorn me-1"></i> Pembaruan Kebijakan 2027
            </button>
            <button type="button" class="sscasn-tab-btn" onclick="switchSscasnTab('timeline', this)">
                <i class="fas fa-calendar-days me-1"></i> Jadwal &amp; Alur Tahapan
            </button>
            <button type="button" class="sscasn-tab-btn" onclick="switchSscasnTab('pg', this)">
                <i class="fas fa-chart-simple me-1"></i> Nilai Ambang Batas Resmi
            </button>
        </div>

        {{-- Tab 1: Updates --}}
        <div id="sscasnTabUpdates" class="sscasn-tab-pane">
            <div class="sscasn-policy-grid">
                @foreach($updates['policy_changes'] as $chg)
                    <div class="sscasn-policy-card">
                        <div>
                            <span class="badge bg-{{ $chg['tone'] }} bg-opacity-10 text-{{ $chg['tone'] }} border border-{{ $chg['tone'] }} mb-2" style="font-size: 0.7rem;">{{ $chg['tag'] }}</span>
                            <h3 class="h6 fw-bold mb-2" style="color: var(--text-primary);">{{ $chg['title'] }}</h3>
                            <p class="small mb-3" style="color: var(--text-secondary); line-height: 1.55;">{{ $chg['summary'] }}</p>
                        </div>
                        <div class="sscasn-advice-box">
                            <strong><i class="fas fa-compass me-1 text-primary"></i> Saran Tindakan:</strong> {{ $chg['action_advice'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Tab 2: Timeline --}}
        <div id="sscasnTabTimeline" class="sscasn-tab-pane d-none">
            <div class="sscasn-timeline-list">
                @foreach($updates['timeline'] as $t)
                    <div class="sscasn-timeline-step">
                        <span class="sscasn-step-num">{{ $t['tahap'] }}</span>
                        <div>
                            <div class="small font-monospace fw-bold text-primary mb-1">{{ $t['estimasi'] }}</div>
                            <div class="fw-bold small mb-1" style="color: var(--text-primary);">{{ $t['fase'] }}</div>
                            <div class="small" style="color: var(--text-secondary); line-height: 1.45;">{{ $t['catatan'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Tab 3: Passing Grades --}}
        <div id="sscasnTabPg" class="sscasn-tab-pane d-none">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Jalur Kebutuhan</th>
                            <th>TWK / Teknis</th>
                            <th>TIU / Manajerial+Sosio</th>
                            <th>TKP / Wawancara</th>
                            <th>Total / Peringkat</th>
                            <th>Durasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($updates['passing_grades'] as $pg)
                            <tr>
                                <td class="fw-bold">{{ $pg['jalur'] }}</td>
                                <td class="font-monospace">{{ $pg['twk'] }}</td>
                                <td class="font-monospace">{{ $pg['tiu'] }}</td>
                                <td class="font-monospace">{{ $pg['tkp'] }}</td>
                                <td class="fw-bold text-primary">{{ $pg['total'] }}</td>
                                <td class="font-monospace">{{ $pg['waktu'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- 4. KATALOG FORMASI LENGKAP ALA SSCASN + PERSYARATAN + SARAN --}}
    <section class="cat-panel" id="eksplorasi-formasi">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="h5 fw-800 mb-1" style="color: var(--text-primary);">Daftar Formasi Lengkap, Persyaratan, Lokasi &amp; Saran</h2>
                <div class="small" style="color: var(--text-muted);">Gunakan filter di bawah layaknya portal SSCASN untuk mencocokkan jurusan, domisili/lokasi penempatan, serta tingkat keketatan.</div>
            </div>
            <span class="cat-badge-soft cat-badge-soft--primary font-monospace" style="padding: 0.4rem 0.85rem; font-size: 0.78rem;" id="sscasnVisibleCountBadge">
                {{ $catalog->count() }} Formasi Ditampilkan
            </span>
        </div>

        <div class="row g-2 mb-4">
            <div class="col-lg-4 col-md-6">
                <input type="text" id="portalSearchInput" class="form-control apple-glass-input" placeholder="Cari jabatan, instansi, prodi, atau kota lokasi..." oninput="filterPortalFormasi()">
            </div>
            <div class="col-lg-2 col-md-6">
                <select id="portalJalurFilter" class="form-select apple-glass-input" onchange="filterPortalFormasi()">
                    <option value="ALL">Semua Jalur</option>
                    @foreach($filterMeta['jalurs'] as $j)
                        <option value="{{ strtoupper($j) }}">{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <select id="portalJenjangFilter" class="form-select apple-glass-input" onchange="filterPortalFormasi()">
                    <option value="ALL">Semua Jenjang</option>
                    <option value="SMA">SMA / SLTA</option>
                    <option value="D3">D3</option>
                    <option value="D4">D4 / Sarjana Terapan</option>
                    <option value="S1">S1</option>
                    <option value="PROFESI">Profesi (Apoteker / Ners / PPG)</option>
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <select id="portalKebutuhanFilter" class="form-select apple-glass-input" onchange="filterPortalFormasi()">
                    <option value="ALL">Semua Jenis Formasi</option>
                    @foreach($filterMeta['jenis_formasis'] as $jf)
                        <option value="{{ strtoupper($jf) }}">{{ $jf }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="sscasn-portal-grid" id="portalFormasiGrid">
            @foreach($catalog as $idx => $f)
                @php
                    $isSelected = ($activeTarget['code'] ?? '') === $f['code'];
                    $rasio = max(1, (int) round(((int) $f['pelamar_est']) / max(1, (int) $f['kuota'])));
                    $searchHaystack = strtolower(implode(' ', [
                        $f['code'],
                        $f['jabatan'],
                        $f['instansi'],
                        $f['lokasi'],
                        $f['pendidikan'],
                        $f['jenis_formasi'],
                        $f['rumpun'] ?? '',
                        implode(' ', $f['lokasi_detail'] ?? []),
                        implode(' ', $f['materi_skb'] ?? []),
                    ]));
                @endphp
                <article class="sscasn-portal-card {{ $isSelected ? 'is-selected' : '' }}"
                         data-jalur="{{ strtoupper($f['jalur']) }}"
                         data-jenjang="{{ strtoupper($f['jenjang'] . ' ' . $f['pendidikan']) }}"
                         data-kebutuhan="{{ strtoupper($f['jenis_formasi']) }}"
                         data-search="{{ $searchHaystack }}">
                    <div>
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <div class="d-flex flex-wrap align-items-center gap-1">
                                <span class="cat-mode-tag {{ $f['jalur'] === 'PPPK' ? 'cat-mode-pppk' : 'cat-mode-skd' }}">{{ $f['jalur'] }}</span>
                                <span class="cat-badge-soft cat-badge-soft--muted">{{ $f['jenis_formasi'] }}</span>
                            </div>
                            <span class="cat-badge-soft {{ $rasio <= 16 ? 'cat-badge-soft--success' : ($rasio >= 30 ? 'cat-badge-soft--danger' : 'cat-badge-soft--warning') }}">
                                Rasio Est. 1:{{ $rasio }} ({{ $f['persaingan'] }})
                            </span>
                        </div>

                        <h3 class="h6 fw-800 mb-1" style="color: var(--text-primary); line-height: 1.35;">{{ $f['jabatan'] }}</h3>
                        <div class="small fw-semibold mb-2" style="color: var(--cat-primary, #1D4ED8);">
                            <i class="fas fa-landmark me-1"></i> {{ $f['instansi'] }}
                        </div>

                        <div class="sscasn-meta-pair mb-2">
                            <div class="sscasn-meta-mini">
                                <div class="text-muted" style="font-size: 0.7rem;">Pendidikan</div>
                                <div class="fw-semibold" style="line-height: 1.4; overflow-wrap: break-word;">{{ $f['pendidikan'] }}</div>
                            </div>
                            <div class="sscasn-meta-mini">
                                <div class="text-muted" style="font-size: 0.7rem;">Lokasi Penempatan</div>
                                <div class="fw-semibold" style="line-height: 1.4; overflow-wrap: break-word;">{{ $f['lokasi'] }}</div>
                            </div>
                            <div class="sscasn-meta-mini">
                                <div class="text-muted" style="font-size: 0.7rem;">Kebutuhan &amp; IPK Min</div>
                                <div class="fw-semibold font-monospace">{{ $f['kuota'] }} kursi · IPK {{ $f['ipk_min'] }}</div>
                            </div>
                            <div class="sscasn-meta-mini">
                                <div class="text-muted" style="font-size: 0.7rem;">Est. THP &amp; Target Aman</div>
                                <div class="fw-semibold font-monospace">Rp {{ number_format($f['gaji_min']/1000000, 1, ',', '.') }}–{{ number_format($f['gaji_max']/1000000, 1, ',', '.') }} jt · <strong>{{ $f['target_aman_skd'] }}</strong></div>
                            </div>
                        </div>

                        <div class="small fw-bold mb-1" style="color: var(--text-primary); font-size: 0.78rem;">Syarat Kunci:</div>
                        <ul class="sscasn-req-preview mb-2">
                            @foreach(array_slice($f['persyaratan_khusus'] ?? [], 0, 2) as $req)
                                <li>{{ \Illuminate\Support\Str::limit($req, 105) }}</li>
                            @endforeach
                        </ul>

                        @if(!empty($f['saran_strategis']['pesan_utama']))
                            <div class="sscasn-advice-box mt-2">
                                <strong><i class="fas fa-lightbulb me-1 text-primary"></i> Saran:</strong>
                                {{ \Illuminate\Support\Str::limit($f['saran_strategis']['pesan_utama'], 135) }}
                            </div>
                        @endif
                    </div>

                    <div class="pt-2 border-top d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color: var(--cat-border) !important;">
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold flex-grow-1 flex-sm-grow-0" style="min-height: 40px;" onclick="openFormasiDetailModal({{ $idx }})">
                            <i class="fas fa-circle-info me-1"></i> Persyaratan &amp; Saran Lengkap
                        </button>
                        <form action="{{ route('sscasn.target.select') }}" method="POST" class="m-0 flex-grow-1 flex-sm-grow-0">
                            @csrf
                            <input type="hidden" name="formasi_code" value="{{ $f['code'] }}">
                            <input type="hidden" name="redirect_to" value="formasi">
                            <button type="submit" class="btn btn-sm {{ $isSelected ? 'btn-success' : 'btn-primary' }} rounded-pill px-3 fw-bold w-100" style="min-height: 40px;">
                                {!! $isSelected ? '<i class="fas fa-check me-1"></i>Target Aktif' : '<i class="fas fa-crosshairs me-1"></i>Kunci Target' !!}
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</div>

{{-- MODAL DETAIL FORMASI SSCASN 2026-2027 LENGKAP + SARAN STRATEGIS --}}
<div class="modal fade" id="formasiDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header border-bottom">
                <div>
                    <span class="badge bg-primary rounded-pill mb-1" id="mFormasiBadge">CPNS · Umum</span>
                    <h5 class="modal-title fw-800" id="mFormasiTitle">Detail Formasi</h5>
                    <div class="small text-muted" id="mFormasiInstansi">Instansi Penyelenggara</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4" id="mFormasiBody"></div>
            <div class="modal-footer border-top d-flex flex-wrap justify-content-between gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                <form action="{{ route('sscasn.target.select') }}" method="POST" class="m-0" id="mFormasiSelectForm">
                    @csrf
                    <input type="hidden" name="formasi_code" id="mFormasiCodeInput" value="">
                    <input type="hidden" name="redirect_to" value="dashboard">
                    <button type="submit" class="btn-cat-primary">
                        <i class="fas fa-check-double"></i><span>Kunci Formasi Ini &amp; Ke Dashboard Ujian</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const SSCASN_CATALOG_DATA = @json($catalog->values());

    function switchSscasnTab(tabKey, btnEl) {
        document.querySelectorAll('.sscasn-tab-btn').forEach(b => b.classList.remove('active'));
        if (btnEl) btnEl.classList.add('active');

        document.getElementById('sscasnTabUpdates').classList.toggle('d-none', tabKey !== 'updates');
        document.getElementById('sscasnTabTimeline').classList.toggle('d-none', tabKey !== 'timeline');
        document.getElementById('sscasnTabPg').classList.toggle('d-none', tabKey !== 'pg');
    }

    function filterPortalFormasi() {
        const q = (document.getElementById('portalSearchInput')?.value || '').trim().toLowerCase();
        const jalur = document.getElementById('portalJalurFilter')?.value || 'ALL';
        const jenjang = document.getElementById('portalJenjangFilter')?.value || 'ALL';
        const kebutuhan = document.getElementById('portalKebutuhanFilter')?.value || 'ALL';

        let visible = 0;
        document.querySelectorAll('#portalFormasiGrid .sscasn-portal-card').forEach(card => {
            const cJalur = card.getAttribute('data-jalur') || '';
            const cJenjang = card.getAttribute('data-jenjang') || '';
            const cKeb = card.getAttribute('data-kebutuhan') || '';
            const cSearch = card.getAttribute('data-search') || '';

            const okJalur = jalur === 'ALL' || cJalur === jalur;
            const okJenjang = jenjang === 'ALL' || cJenjang.includes(jenjang);
            const okKeb = kebutuhan === 'ALL' || cKeb.includes(kebutuhan);
            const okSearch = q === '' || cSearch.includes(q);

            const show = okJalur && okJenjang && okKeb && okSearch;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        const badge = document.getElementById('sscasnVisibleCountBadge');
        if (badge) badge.textContent = visible + ' Formasi Ditampilkan';
    }

    function escapeHtmlPortal(text) {
        return String(text || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function openFormasiDetailModal(index) {
        const item = SSCASN_CATALOG_DATA[index];
        if (!item) return;

        document.getElementById('mFormasiBadge').textContent = `${item.jalur} · ${item.jenis_formasi} · ${item.kode_jabatan || item.code}`;
        document.getElementById('mFormasiTitle').textContent = item.jabatan;
        document.getElementById('mFormasiInstansi').textContent = `${item.instansi} — ${item.unit_penempatan || ''}`;
        document.getElementById('mFormasiCodeInput').value = item.code;

        const lokasiHtml = (item.lokasi_detail || [item.lokasi]).map(l => `<li>${escapeHtmlPortal(l)}</li>`).join('');
        const syaratHtml = (item.persyaratan_khusus || []).map(s => `<li>${escapeHtmlPortal(s)}</li>`).join('');
        const dokHtml = (item.dokumen_wajib || []).map(d => `<span class="badge bg-secondary bg-opacity-10 text-secondary border me-1 mb-1">${escapeHtmlPortal(d)}</span>`).join('');
        const materiHtml = (item.materi_skb || []).map(m => `<li>${escapeHtmlPortal(m)}</li>`).join('');

        const saran = item.saran_strategis || {};
        const rasio = Math.max(1, Math.round((item.pelamar_est || 100) / Math.max(1, item.kuota || 1)));

        document.getElementById('mFormasiBody').innerHTML = `
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 border h-100" style="background: var(--surface-2);">
                        <div class="small text-muted mb-1">Kualifikasi Pendidikan</div>
                        <div class="fw-bold small mb-2">${escapeHtmlPortal(item.pendidikan)}</div>
                        <div class="small text-muted">IPK Minimal: <strong>${escapeHtmlPortal(item.ipk_min)}</strong> · Batas Usia: <strong>${escapeHtmlPortal(item.usia_batas)}</strong></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 border h-100" style="background: var(--surface-2);">
                        <div class="small text-muted mb-1">Kuota, Peluang &amp; Penghasilan</div>
                        <div class="fw-bold small mb-1">Kuota ${item.kuota} Kursi · Est. Pelamar ${Number(item.pelamar_est).toLocaleString('id-ID')} (Rasio 1:${rasio})</div>
                        <div class="small">Penghasilan: <strong>Rp ${(item.gaji_min/1000000).toFixed(1)}–${(item.gaji_max/1000000).toFixed(1)} jt/bln</strong></div>
                        <div class="small text-muted mt-1">${escapeHtmlPortal(item.komponen_penghasilan)}</div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <h6 class="fw-bold mb-1"><i class="fas fa-location-dot text-primary me-1"></i> Rincian Lokasi &amp; Unit Penempatan</h6>
                <div class="small text-muted mb-1">${escapeHtmlPortal(item.lokasi)}</div>
                <ul class="small mb-0">${lokasiHtml}</ul>
            </div>

            <div class="mb-3">
                <h6 class="fw-bold mb-1"><i class="fas fa-clipboard-check text-primary me-1"></i> Persyaratan Khusus &amp; Administrasi</h6>
                <ul class="small mb-2">${syaratHtml}</ul>
                <div class="small fw-semibold mb-1">Dokumen Wajib Unggah SSCASN:</div>
                <div>${dokHtml}</div>
            </div>

            <div class="mb-3">
                <h6 class="fw-bold mb-1"><i class="fas fa-list-check text-primary me-1"></i> Tahapan Tes &amp; Materi Pokok SKB / Kompetensi</h6>
                <div class="small mb-1"><strong>Ambang Batas:</strong> ${escapeHtmlPortal(item.passing_grade)} · <strong>Target Skor Aman:</strong> <span class="text-primary fw-bold">${item.target_aman_skd}</span> (${escapeHtmlPortal(item.target_rincian)})</div>
                <div class="small mb-1"><strong>Format SKB / Seleksi:</strong> ${escapeHtmlPortal(item.jenis_tes_skb)}</div>
                <ul class="small mb-0">${materiHtml}</ul>
            </div>

            <div class="p-3 rounded-4 border border-primary border-opacity-25" style="background: rgba(29, 78, 216, 0.06);">
                <h6 class="fw-800 text-primary mb-2"><i class="fas fa-lightbulb me-1"></i> Saran Strategis Mentor CAT 2027</h6>
                <p class="small mb-2"><strong>Strategi Penempatan &amp; Peluang:</strong> ${escapeHtmlPortal(saran.pesan_utama)}</p>
                <p class="small mb-2"><strong>Prioritas Belajar Materi:</strong> ${escapeHtmlPortal(saran.fokus_materi)}</p>
                <p class="small mb-0"><strong>Peringatan Verifikasi Berkas (Anti-TMS):</strong> ${escapeHtmlPortal(saran.warning_admin)}</p>
            </div>
        `;

        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('formasiDetailModal'));
        modal.show();
    }
</script>
@endpush
@endsection

@section('mobileDock')
@include('partials.mobile_dock_form', [
    'slots' => [
        [
            'label' => 'Formasi',
            'icon' => 'fa-briefcase',
            'href' => route('sscasn.formasi.index'),
            'active' => true,
        ],
        [
            'label' => 'Mulai',
            'icon' => 'fa-play',
            'href' => route('ujian.index', ['start' => 1]),
            'style' => 'cta',
            'aria' => 'Mulai Simulasi CAT',
        ],
        [
            'label' => 'Analisis',
            'icon' => 'fa-chart-pie',
            'href' => route('analysis.index'),
        ],
    ],
])
@endsection
