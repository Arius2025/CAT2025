@push('styles')
<style>
    /* Civic Institutional Design System — CAT SSCASN 2027 (Zero-Slop, Zero-Overflow Mobile-First) */
    :root {
        --civic-navy: #0F2942;
        --civic-navy-2: #1E3A5F;
        --civic-blue: #1D4ED8;
        --civic-ink: #0F172A;
        --civic-muted: #475569;
        --civic-gold: #B45309;
        --civic-gold-soft: rgba(180, 83, 9, 0.10);
        --civic-surface: #FFFFFF;
        --civic-surface-alt: #F8FAFC;
        --civic-border: #DCE3EC;
        --civic-border-strong: #CBD5E1;
        --civic-shadow: 0 1px 4px rgba(15, 23, 42, 0.05);
    }

    body[data-bs-theme="dark"],
    body[data-theme="dark"] {
        --civic-navy: #0D1829;
        --civic-navy-2: #16263F;
        --civic-blue: #3B82F6;
        --civic-ink: #F8FAFC;
        --civic-muted: #94A3B8;
        --civic-gold: #F59E0B;
        --civic-gold-soft: rgba(245, 158, 11, 0.14);
        --civic-surface: #111827;
        --civic-surface-alt: #1E293B;
        --civic-border: #263348;
        --civic-border-strong: #334155;
        --civic-shadow: 0 2px 10px rgba(0, 0, 0, 0.30);
    }

    .cat-dash {
        padding-top: 1.15rem;
        padding-bottom: 2.75rem;
        max-width: 1220px;
    }

    /* 1. Airy Adaptive Command Hero (Matches Light & Dark Themes — Fluid & Welcoming) */
    .cat-command-hero {
        margin-bottom: 1.35rem;
    }

    .cat-hero-heading {
        font-size: clamp(1.38rem, 2.6vw, 1.95rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.24;
        color: var(--text-primary);
        margin: 0 0 0.45rem;
    }

    .cat-hero-lead {
        font-size: 0.92rem;
        line-height: 1.65;
        color: var(--text-secondary);
        max-width: 62ch;
        margin: 0 0 1rem;
    }

    .cat-pg-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem 1.1rem;
        padding: 0.7rem 1rem;
        border-radius: 14px;
        background: var(--cat-surface-2, #F8FAFC);
        border: 1px solid var(--cat-border, #DCE5F2);
        margin-bottom: 1.2rem;
        font-size: 0.79rem;
        color: var(--text-secondary);
    }
    [data-bs-theme="dark"] .cat-pg-strip {
        background: rgba(15, 23, 42, 0.52);
        border-color: rgba(148, 163, 184, 0.16);
    }

    .cat-pg-item {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-family: 'JetBrains Mono', monospace;
        font-variant-numeric: tabular-nums;
    }

    .cat-pg-item strong {
        color: var(--cat-primary, #1D4ED8);
        font-weight: 800;
    }

    .cat-telemetry-box {
        background: var(--cat-surface, #FFFFFF);
        border: 1px solid var(--cat-border, #DCE5F2);
        border-radius: 16px;
        overflow: hidden;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }
    [data-bs-theme="dark"] .cat-telemetry-box {
        background: rgba(15, 23, 42, 0.62);
        border-color: rgba(148, 163, 184, 0.18);
    }

    .cat-telemetry-cell {
        padding: 0.95rem 1.05rem;
        border-right: 1px solid var(--cat-border, #DCE5F2);
        border-bottom: 1px solid var(--cat-border, #DCE5F2);
        text-decoration: none;
        color: inherit;
        min-width: 0;
        transition: background-color 0.18s ease;
    }
    .cat-telemetry-cell:hover {
        background: var(--cat-primary-soft);
    }
    .cat-telemetry-cell:nth-child(2n) { border-right: none; }
    .cat-telemetry-cell:nth-last-child(-n+2) { border-bottom: none; }

    .cat-telemetry-label {
        font-size: 0.74rem;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 0.25rem;
    }

    .cat-telemetry-val {
        font-family: 'JetBrains Mono', monospace;
        font-variant-numeric: tabular-nums;
        font-size: clamp(1.25rem, 2.2vw, 1.65rem);
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1.15;
    }

    /* Panels & Cards */
    .cat-panel {
        background: var(--civic-surface);
        border: 1px solid var(--civic-border);
        border-radius: 14px;
        padding: 1.25rem;
        box-shadow: var(--civic-shadow);
        max-width: 100%;
        overflow: hidden;
    }

    .cat-panel-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .cat-panel-title {
        font-size: 1.02rem;
        font-weight: 800;
        color: var(--civic-ink);
        margin: 0;
    }

    .cat-panel-meta {
        font-size: 0.76rem;
        color: var(--civic-muted);
    }

    /* Active Session Banner */
    .cat-active-strip {
        background: var(--civic-surface);
        border: 1.5px solid var(--civic-gold);
        border-radius: 14px;
        padding: 1rem 1.15rem;
        margin-bottom: 1.25rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
    }

    /* SSCASN 2027 Unified Track Section */
    .sscasn-track-card {
        background: var(--civic-surface);
        border: 1.5px solid var(--civic-border-strong);
        border-radius: 14px;
        padding: 1.25rem;
        margin-bottom: 1.25rem;
        box-shadow: var(--civic-shadow);
    }

    .sscasn-active-banner {
        padding: 1.15rem;
        border-radius: 16px;
        background: var(--cat-surface-2, #F8FAFC);
        border: 1px solid var(--cat-border, #DCE5F2);
    }
    [data-bs-theme="dark"] .sscasn-active-banner {
        background: rgba(15, 23, 42, 0.55);
    }

    .sscasn-catalog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 0.9rem;
    }

    .sscasn-item-card {
        padding: 1.05rem;
        border-radius: 16px;
        background: var(--cat-surface-2, #F8FAFC);
        border: 1px solid var(--cat-border, #DCE5F2);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 0.75rem;
        min-width: 0;
        transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.2s ease, box-shadow 0.2s ease;
    }
    [data-bs-theme="dark"] .sscasn-item-card {
        background: rgba(15, 23, 42, 0.50);
    }
    .sscasn-item-card:hover {
        transform: translateY(-2px);
        border-color: rgba(29, 78, 216, 0.35);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    }
    .sscasn-item-card.is-selected {
        border: 2px solid var(--cat-primary, #1D4ED8);
        background: var(--cat-primary-soft);
    }

    /* Ledger Items (STRICT ZERO-OVERFLOW ARCHITECTURE) */
    .cat-ledger-item {
        padding: 1rem 1.05rem;
        border-radius: 14px;
        background: var(--cat-surface-2, #F8FAFC);
        border: 1px solid var(--cat-border, #DCE5F2);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        max-width: 100%;
        overflow: hidden;
        transition: border-color 0.2s ease;
    }
    [data-bs-theme="dark"] .cat-ledger-item {
        background: rgba(15, 23, 42, 0.50);
    }
    .cat-ledger-item:hover {
        border-color: rgba(29, 78, 216, 0.28);
    }

    .cat-ledger-info {
        flex: 1 1 auto;
        min-width: 0;
    }

    .cat-ledger-actions {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Feature & Utility Links */
    .cat-feature-pair {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 0.8rem;
        margin-bottom: 0.9rem;
    }

    .cat-feature-card {
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        padding: 1.05rem;
        border-radius: 16px;
        background: var(--cat-surface-2, #F8FAFC);
        border: 1px solid var(--cat-border, #DCE5F2);
        text-decoration: none;
        color: var(--text-primary);
        transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.2s ease, box-shadow 0.2s ease;
        min-width: 0;
    }
    [data-bs-theme="dark"] .cat-feature-card {
        background: rgba(15, 23, 42, 0.50);
    }
    .cat-feature-card:hover {
        transform: translateY(-2px);
        border-color: var(--cat-primary, #1D4ED8);
        box-shadow: 0 8px 20px rgba(29, 78, 216, 0.08);
        color: var(--text-primary);
    }

    .cat-feature-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: var(--cat-primary-soft);
        color: var(--cat-primary, #1D4ED8);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .cat-utility-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.65rem;
    }

    .cat-utility-link {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        min-height: 44px;
        padding: 0.6rem 0.85rem;
        border-radius: 12px;
        border: 1px solid var(--cat-border, #DCE5F2);
        background: var(--cat-surface, #FFFFFF);
        color: var(--text-primary);
        text-decoration: none;
        font-size: 0.84rem;
        font-weight: 700;
        min-width: 0;
        transition: all 0.18s ease;
    }
    .cat-utility-link span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cat-utility-link:hover {
        border-color: var(--civic-border-strong);
        background: var(--civic-surface-alt);
        color: var(--civic-ink);
    }

    /* Bank Soal Meters */
    .cat-meter-row {
        padding: 0.75rem 0.9rem;
        border-radius: 10px;
        background: var(--civic-surface-alt);
        border: 1px solid var(--civic-border);
    }
    .cat-meter-track {
        height: 7px;
        border-radius: 999px;
        background: var(--civic-border);
        overflow: hidden;
        margin: 0.45rem 0;
    }
    .cat-meter-fill {
        height: 100%;
        border-radius: 999px;
        background: var(--civic-blue);
    }

    .cat-mode-tag {
        display: inline-flex;
        align-items: center;
        padding: 0.18rem 0.5rem;
        border-radius: 6px;
        font-size: 0.70rem;
        font-weight: 800;
        border: 1px solid transparent;
    }
    .cat-mode-skd { background: rgba(29, 78, 216, 0.10); color: #1D4ED8; border-color: rgba(29, 78, 216, 0.24); }
    .cat-mode-skb { background: rgba(180, 83, 9, 0.12); color: #B45309; border-color: rgba(180, 83, 9, 0.28); }
    .cat-mode-pppk { background: rgba(5, 150, 105, 0.12); color: #059669; border-color: rgba(5, 150, 105, 0.26); }

    body[data-bs-theme="dark"] .cat-mode-skd,
    body[data-theme="dark"] .cat-mode-skd { background: rgba(96, 165, 250, 0.15); color: #93C5FD; border-color: rgba(96, 165, 250, 0.30); }
    body[data-bs-theme="dark"] .cat-mode-skb,
    body[data-theme="dark"] .cat-mode-skb { background: rgba(251, 191, 36, 0.15); color: #FDE047; border-color: rgba(251, 191, 36, 0.30); }
    body[data-bs-theme="dark"] .cat-mode-pppk,
    body[data-theme="dark"] .cat-mode-pppk { background: rgba(52, 211, 153, 0.15); color: #6EE7B7; border-color: rgba(52, 211, 153, 0.30); }

    .cat-empty-box {
        padding: 1.5rem 1rem;
        text-align: center;
        border-radius: 12px;
        border: 1px dashed var(--civic-border-strong);
        background: var(--civic-surface-alt);
        color: var(--civic-muted);
    }

    /* Mobile Strict Layout (< 576px: Stack Ledger Cards So Zero Buttons Overflow!) */
    @media (max-width: 575.98px) {
        .cat-dash { padding-top: 0.75rem; }
        .cat-command-hero { padding: 1.15rem; }
        .cat-panel, .sscasn-track-card { padding: 1rem; }
        .cat-ledger-item {
            flex-direction: column;
            align-items: stretch;
            gap: 0.75rem;
        }
        .cat-ledger-actions {
            width: 100%;
            justify-content: stretch;
        }
        .cat-ledger-actions > a,
        .cat-ledger-actions > button {
            flex: 1 1 auto;
            justify-content: center;
            text-align: center;
        }
        .cat-utility-list {
            grid-template-columns: 1fr;
        }
        .sscasn-catalog-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@php
    $sscasnRows = collect($sscasnCatalog ?? \App\Services\SscasnFormasiService::catalog());
    $activeTarget = $userTargetFormasi ?? \App\Services\SscasnFormasiService::resolveUserTarget(auth()->user());
@endphp

<div class="container cat-dash">
    {{-- Flash Alerts --}}
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3 py-2 px-3 mb-3 small">
            <i class="fas fa-circle-check me-1"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 rounded-3 py-2 px-3 mb-3 small">
            <i class="fas fa-circle-exclamation me-1"></i> {{ session('error') }}
        </div>
    @endif

    {{-- Alert Master Admin (Jika ada persetujuan user pending) --}}
    @if(auth()->user()?->isMasterAdmin() && (int) ($masterAdminAlerts['pending_users'] ?? 0) > 0)
        <div class="cat-active-strip" role="status">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <div class="cat-feature-icon flex-shrink-0" aria-hidden="true"><i class="fas fa-user-clock"></i></div>
                <div class="min-w-0">
                    <div class="fw-bold" style="color: var(--civic-ink);">
                        {{ (int) ($masterAdminAlerts['pending_users'] ?? 0) }} pendaftaran akun menunggu persetujuan
                    </div>
                    <div class="small" style="color: var(--civic-muted);">
                        Aktifkan akun peserta melalui halaman Pengguna.
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.user-access.index', ['status' => 'pending']) }}" class="btn-cat-primary">
                Tinjau Akun
            </a>
        </div>
    @endif

    {{-- 1. Command Header --}}
    <section class="cat-command-hero cat-hero-surface" aria-label="Ringkasan kesiapan ujian">
        <div class="row align-items-center g-3 g-lg-4">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background: var(--cat-primary-soft); color: var(--cat-primary); font-size: 0.74rem; font-weight: 800; letter-spacing: 0.04em;">
                    <i class="fas fa-graduation-cap" aria-hidden="true"></i>
                    <span>CAT SSCASN 2027 · KEPMENPAN-RB 674/2026</span>
                </div>
                <h1 class="cat-hero-heading">
                    Selamat Datang, {{ Auth::user()->name }}
                </h1>
                <p class="cat-hero-lead">
                    Simulasi terpadu Satu Jalur SSCASN 2026–2027: pilih formasi tujuan dengan syarat &amp; lokasi lengkap, pantau kesiapan perankingan, dan latih SKD, SKB, maupun PPPK dalam satu alur.
                </p>

                <div class="cat-pg-strip" aria-label="Ambang batas nilai SKD resmi">
                    <span class="cat-pg-item">TWK 30 <strong>PG 65</strong></span>
                    <span class="cat-pg-item">TIU 35 <strong>PG 80</strong></span>
                    <span class="cat-pg-item">TKP 45 <strong>PG 166</strong></span>
                    <span class="cat-pg-item">Waktu <strong>100m</strong></span>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <button class="btn-cat-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalMulai">
                        <i class="fas fa-play" aria-hidden="true"></i>
                        <span>Mulai Simulasi CAT</span>
                    </button>
                    <a href="{{ route('sscasn.formasi.index') }}" class="btn-cat-ghost">
                        <i class="fas fa-briefcase" aria-hidden="true"></i>
                        <span>Portal Formasi &amp; Update 2027</span>
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="cat-telemetry-box">
                    <div class="cat-telemetry-cell">
                        <div class="cat-telemetry-label">Soal Diselesaikan</div>
                        <div class="cat-telemetry-val">{{ number_format($stats['total_soal_selesai']) }}</div>
                    </div>
                    <div class="cat-telemetry-cell">
                        <div class="cat-telemetry-label">Skor Tertinggi</div>
                        <div class="cat-telemetry-val">{{ $stats['skor_tertinggi'] }}</div>
                    </div>
                    <a href="{{ route('bookmark.index') }}" class="cat-telemetry-cell">
                        <div class="cat-telemetry-label">Soal Disimpan</div>
                        <div class="cat-telemetry-val">{{ number_format($stats['bookmark_count'] ?? 0) }}</div>
                    </a>
                    <div class="cat-telemetry-cell">
                        <div class="cat-telemetry-label">Rata-rata Skor</div>
                        <div class="cat-telemetry-val">{{ $stats['rata_rata'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Priority Active Session Strip (Jika Ada Ujian Belum Selesai) --}}
    @php
        $activeExam = $progresUjian->first();
    @endphp
    @if($activeExam)
        @php
            $mins = floor($activeExam->sisa_waktu / 60);
            $secs = $activeExam->sisa_waktu % 60;
            $modeName = (\Illuminate\Support\Facades\Schema::hasColumn('ujians', 'exam_mode_id') && $activeExam->examMode) ? $activeExam->examMode->name : 'SKD';
            $subName = (\Illuminate\Support\Facades\Schema::hasColumn('ujians', 'sub_category_id') && $activeExam->subCategory) ? $activeExam->subCategory->name : null;
        @endphp
        <section class="cat-active-strip" aria-label="Sesi ujian sedang berjalan">
            <div class="min-w-0">
                <span class="badge bg-warning text-dark mb-1">SESI BERJALAN</span>
                <h2 class="h6 fw-bold mb-1" style="color: var(--civic-ink);">
                    Paket {{ $activeExam->paket }} · {{ $modeName }}{{ $subName ? ' (' . $subName . ')' : '' }}
                </h2>
                <div class="small font-monospace tabular-nums" style="color: var(--civic-muted);">
                    Sisa waktu: <strong class="text-danger">{{ $mins }}m {{ $secs }}d</strong>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 w-100 w-sm-auto" style="max-width: 100%;">
                <a href="{{ route('ujian.show', $activeExam->id) }}" class="btn-cat-primary flex-grow-1 flex-sm-grow-0">
                    <span>Lanjutkan Ujian</span>
                </a>
                <form action="{{ route('ujian.destroy', $activeExam->id) }}" method="POST" class="m-0" onsubmit="return confirm('Batalkan dan hapus sesi aktif ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger" aria-label="Hapus sesi aktif" title="Hapus sesi aktif" style="min-width: 44px; min-height: 44px; border-radius: 10px;">
                        <i class="fas fa-trash" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </section>
    @endif

    {{-- 3. SATU JALUR FORMASI SSCASN 2027 (Integrated Target + 1-Click SKD/SKB/PPPK Track) --}}
    <section class="sscasn-track-card" id="jalur-sscasn" aria-label="Jalur Formasi SSCASN 2027">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary rounded-pill px-2 py-1">SSCASN 2026–2027</span>
                    <h2 class="cat-panel-title">Target Formasi &amp; Simulasi Satu Jalur</h2>
                </div>
                <div class="small mt-1" style="color: var(--civic-muted);">
                    Pilih formasi incaran Anda (lengkap dengan lokasi, syarat IPK/STR/TOEFL, &amp; saran strategis) agar SKD, SKB, dan evaluasi skor tersambung otomatis.
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('sscasn.formasi.index') }}" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold">
                    <i class="fas fa-newspaper me-1"></i> Portal Info, Syarat &amp; Update 2027
                </a>
                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#sscasnExplorerCollapse" aria-expanded="{{ $activeTarget ? 'false' : 'true' }}">
                    <i class="fas fa-magnifying-glass me-1"></i> {{ $activeTarget ? 'Ganti Formasi Cepat' : 'Tutup / Buka Pilihan Cepat' }}
                </button>
            </div>
        </div>

        @if($activeTarget)
            @php
                $isPppkTarget = strtoupper((string) ($activeTarget['jalur'] ?? 'CPNS')) === 'PPPK';
                $targetSafeScore = (int) ($activeTarget['target_aman_skd'] ?? 415);
                $userBestScore = (int) ($stats['skor_tertinggi'] ?? 0);
                $readinessPct = $targetSafeScore > 0 ? min(100, (int) round(($userBestScore / $targetSafeScore) * 100)) : 0;
                $rasioKeketatan = max(1, (int) round(((int) ($activeTarget['pelamar_est'] ?? 100)) / max(1, (int) ($activeTarget['kuota'] ?? 1))));
            @endphp
            <div class="sscasn-active-banner mb-3">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-7">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="cat-mode-tag {{ $isPppkTarget ? 'cat-mode-pppk' : 'cat-mode-skd' }}">{{ $activeTarget['jalur'] ?? 'CPNS' }} · {{ $activeTarget['jenis_formasi'] ?? 'Umum' }}</span>
                            <span class="small font-monospace" style="color: var(--civic-muted);">Kuota: <strong>{{ $activeTarget['kuota'] ?? '-' }}</strong> · Est. Keketatan 1:{{ $rasioKeketatan }}</span>
                        </div>
                        <h3 class="h5 fw-bold mb-1" style="color: var(--civic-ink);">{{ $activeTarget['jabatan'] }}</h3>
                        <div class="small fw-semibold mb-1" style="color: var(--civic-muted);">
                            <i class="fas fa-building me-1"></i> {{ $activeTarget['instansi'] }} · {{ $activeTarget['pendidikan'] }}
                        </div>
                        <div class="small mb-2" style="color: var(--civic-muted);">
                            <i class="fas fa-location-dot me-1 text-primary"></i> <strong>Lokasi:</strong> {{ $activeTarget['lokasi'] ?? 'Nasional' }}
                            @if(!empty($activeTarget['ipk_min']))
                                · <strong>IPK Min:</strong> {{ $activeTarget['ipk_min'] }}
                            @endif
                            @if(!empty($activeTarget['usia_batas']))
                                · <strong>Usia:</strong> {{ $activeTarget['usia_batas'] }}
                            @endif
                        </div>
                        <div class="small mb-2" style="color: var(--civic-muted);">
                            Estimasi Penghasilan (THP): <strong style="color: var(--civic-ink);">Rp {{ number_format(($activeTarget['gaji_min'] ?? 0) / 1000000, 1, ',', '.') }} jt – Rp {{ number_format(($activeTarget['gaji_max'] ?? 0) / 1000000, 1, ',', '.') }} jt/bln</strong>
                        </div>
                        @if(!empty($activeTarget['saran_strategis']['pesan_utama']))
                            <div class="p-2 px-3 rounded-3 mt-2 small" style="background: var(--cat-primary-soft); border-left: 3px solid var(--cat-primary); color: var(--text-primary); line-height: 1.5;">
                                <strong><i class="fas fa-lightbulb me-1 text-primary"></i> Saran Mentor:</strong>
                                {{ \Illuminate\Support\Str::limit($activeTarget['saran_strategis']['pesan_utama'], 175) }}
                                <a href="{{ route('sscasn.formasi.index') }}" class="fw-bold text-decoration-none ms-1">Baca syarat &amp; saran lengkap →</a>
                            </div>
                        @endif
                        @if(!empty($activeTarget['materi_skb']) && is_array($activeTarget['materi_skb']))
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                @foreach($activeTarget['materi_skb'] as $pokok)
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border" style="font-weight: 600;">{{ $pokok }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-5">
                        <div class="p-3 rounded-3 border" style="background: var(--civic-surface); border-color: var(--civic-border) !important;">
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="fw-bold" style="color: var(--civic-ink);">Kesiapan Skor vs Target Aman</span>
                                <span class="font-monospace fw-bold tabular-nums" style="color: var(--civic-blue);">{{ $userBestScore }} / {{ $targetSafeScore }}</span>
                            </div>
                            <div class="cat-meter-track">
                                <div class="cat-meter-fill" style="width: {{ $readinessPct }}%;"></div>
                            </div>
                            <div class="small mb-3" style="color: var(--civic-muted); font-size: 0.76rem;">
                                {{ $userBestScore >= $targetSafeScore ? 'Skor tertinggi Anda sudah berada di zona aman perankingan formasi ini.' : 'Tingkatkan latihan agar menembus batas aman lolos perankingan 3x kuota.' }}
                            </div>

                            <div class="d-grid gap-2">
                                @if($isPppkTarget)
                                    <form action="{{ route('sscasn.target.start') }}" method="POST" class="m-0">
                                        @csrf
                                        <input type="hidden" name="stage" value="pppk">
                                        <input type="hidden" name="paket" value="D">
                                        <button type="submit" class="btn btn-primary w-100 fw-bold" style="border-radius: 9px;">
                                            <i class="fas fa-play me-1"></i> Mulai Simulasi Full PPPK Formasi Ini
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('sscasn.target.start') }}" method="POST" class="m-0">
                                        @csrf
                                        <input type="hidden" name="stage" value="skd">
                                        <input type="hidden" name="paket" value="D">
                                        <button type="submit" class="btn btn-primary w-100 fw-bold" style="border-radius: 9px;">
                                            <i class="fas fa-play me-1"></i> Tahap 1: Mulai Full SKD (110 Soal)
                                        </button>
                                    </form>
                                    <form action="{{ route('sscasn.target.start') }}" method="POST" class="m-0">
                                        @csrf
                                        <input type="hidden" name="stage" value="skb">
                                        <input type="hidden" name="paket" value="D">
                                        <button type="submit" class="btn btn-outline-primary w-100 fw-bold" style="border-radius: 9px;">
                                            <i class="fas fa-briefcase me-1"></i> Tahap 2: Mulai SKB {{ $activeTarget['sub_category_name'] ?? 'Bidang' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Pencarian & Pilihan Formasi SSCASN 2027 --}}
        <div class="collapse {{ $activeTarget ? '' : 'show' }}" id="sscasnExplorerCollapse">
            <div class="row g-2 mb-3">
                <div class="col-md-8">
                    <input type="text" id="sscasnSearchInput" class="form-control" placeholder="Cari jabatan, instansi, atau jurusan (cth: Informatika, Farmasi, BPK, Perawat, Imigrasi)..." oninput="filterSscasnCards()" style="border-radius: 9px;">
                </div>
                <div class="col-md-4">
                    <select id="sscasnJalurFilter" class="form-select" onchange="filterSscasnCards()" style="border-radius: 9px;">
                        <option value="ALL">Semua Jalur (CPNS &amp; PPPK)</option>
                        <option value="CPNS">Jalur CPNS (SKD + SKB)</option>
                        <option value="PPPK">Jalur PPPK (Teknis, Manajerial, Sosio)</option>
                    </select>
                </div>
            </div>

            <div class="sscasn-catalog-grid" id="sscasnCatalogGrid">
                @foreach($sscasnRows as $f)
                    @php
                        $isSelected = ($activeTarget['code'] ?? '') === $f['code'];
                    @endphp
                    <div class="sscasn-item-card {{ $isSelected ? 'is-selected' : '' }}"
                         data-jalur="{{ strtoupper($f['jalur']) }}"
                         data-search="{{ strtolower($f['jabatan'] . ' ' . $f['instansi'] . ' ' . $f['pendidikan'] . ' ' . ($f['lokasi'] ?? '') . ' ' . $f['sub_category_name']) }}">
                        <div>
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                <span class="cat-mode-tag {{ $f['jalur'] === 'PPPK' ? 'cat-mode-pppk' : 'cat-mode-skd' }}">{{ $f['jalur'] }} · {{ $f['jenis_formasi'] ?? 'Umum' }}</span>
                                <span class="small font-monospace tabular-nums" style="color: var(--civic-muted); font-size: 0.74rem;">Kuota {{ $f['kuota'] }} · Target {{ $f['target_aman_skd'] }}</span>
                            </div>
                            <div class="fw-bold mb-1" style="color: var(--civic-ink); font-size: 0.94rem;">{{ $f['jabatan'] }}</div>
                            <div class="small mb-1" style="color: var(--civic-muted); font-size: 0.80rem;">{{ $f['instansi'] }}</div>
                            <div class="small mb-1" style="color: var(--civic-muted); font-size: 0.76rem;">
                                <i class="fas fa-location-dot me-1"></i> {{ \Illuminate\Support\Str::limit($f['lokasi'] ?? 'Nasional', 55) }}
                            </div>
                            <div class="small" style="color: var(--civic-muted); font-size: 0.76rem;">
                                <i class="fas fa-graduation-cap me-1"></i> {{ \Illuminate\Support\Str::limit($f['pendidikan'], 65) }} @if(!empty($f['ipk_min'])) · IPK {{ $f['ipk_min'] }} @endif
                            </div>
                        </div>

                        <div class="pt-2 border-top d-flex align-items-center justify-content-between gap-2" style="border-color: var(--civic-border) !important;">
                            <a href="{{ route('sscasn.formasi.index') }}#eksplorasi-formasi" class="small fw-bold text-decoration-none">
                                Syarat &amp; Saran →
                            </a>
                            <form action="{{ route('sscasn.target.select') }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="formasi_code" value="{{ $f['code'] }}">
                                <button type="submit" class="btn btn-sm {{ $isSelected ? 'btn-success' : 'btn-outline-primary' }} fw-bold px-3 rounded-pill">
                                    {!! $isSelected ? '<i class="fas fa-check me-1"></i>Aktif' : 'Pilih Jalur' !!}
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Workspace & Bank Soal Readiness --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-7">
            <section class="cat-panel h-100" aria-label="Ruang latihan peserta">
                <div class="cat-panel-head">
                    <h2 class="cat-panel-title">Evaluasi &amp; Peningkatan Skor</h2>
                    <span class="cat-panel-meta">Menu peserta</span>
                </div>

                <div class="cat-feature-pair">
                    <a href="{{ route('analysis.index') }}" class="cat-feature-card">
                        <span class="cat-feature-icon" aria-hidden="true"><i class="fas fa-chart-pie"></i></span>
                        <div>
                            <div class="fw-bold mb-1">Analisis Kemampuan</div>
                            <div class="small" style="color: var(--civic-muted); line-height: 1.45;">
                                Akurasi per sub-topik TWK, TIU, TKP, dan bidang teknis untuk memetakan kelemahan.
                            </div>
                        </div>
                    </a>
                    <a href="{{ route('coach.index') }}" class="cat-feature-card">
                        <span class="cat-feature-icon" aria-hidden="true"><i class="fas fa-user-graduate"></i></span>
                        <div>
                            <div class="fw-bold mb-1">Mentor Belajar</div>
                            <div class="small" style="color: var(--civic-muted); line-height: 1.45;">
                                Rekomendasi latihan harian terarah berdasarkan target formasi dan histori skor.
                            </div>
                        </div>
                    </a>
                </div>

                <div class="cat-utility-list">
                    <a href="{{ route('ujian.dashboard') }}" class="cat-utility-link">
                        <i class="fas fa-ranking-star text-primary" aria-hidden="true"></i>
                        <span>Ranking Mandiri</span>
                    </a>
                    <a href="{{ route('ujian.leaderboard') }}" class="cat-utility-link">
                        <i class="fas fa-trophy text-warning" aria-hidden="true"></i>
                        <span>Klasemen Nasional</span>
                    </a>
                    <a href="{{ route('bookmark.index') }}" class="cat-utility-link">
                        <i class="fas fa-bookmark text-success" aria-hidden="true"></i>
                        <span>Soal Disimpan</span>
                    </a>
                    <a href="{{ route('guide.index') }}" class="cat-utility-link">
                        <i class="fas fa-book-open text-secondary" aria-hidden="true"></i>
                        <span>Kisi-Kisi 2027</span>
                    </a>
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="cat-panel h-100" aria-label="Ketersediaan bank soal 2027">
                <div class="cat-panel-head">
                    <h2 class="cat-panel-title">Rotasi Bank Soal SKD</h2>
                    <span class="cat-panel-meta">Anti-soal berulang</span>
                </div>

                @if(isset($bankSoalStats) && count($bankSoalStats) > 0)
                    <div class="vstack gap-2">
                        @foreach($bankSoalStats as $kat => $s)
                            @php
                                $total = (int) ($s['total'] ?? 0);
                                $used = (int) ($s['used'] ?? 0);
                                $fresh = (int) ($s['fresh'] ?? 0);
                                $pct = $total > 0 ? max(0, min(100, (int) round(($fresh / $total) * 100))) : 0;
                            @endphp
                            <div class="cat-meter-row">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <span class="fw-bold small" style="color: var(--civic-ink);">{{ $kat }}</span>
                                    <span class="small font-monospace tabular-nums" style="color: var(--civic-muted); font-size: 0.76rem;">
                                        {{ $fresh }} belum diuji / {{ $total }} soal
                                    </span>
                                </div>
                                <div class="cat-meter-track" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                                    <div class="cat-meter-fill" style="width: {{ $pct }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="p-2 px-3 rounded-3 mt-3 small" style="background: var(--civic-gold-soft); color: var(--civic-ink); line-height: 1.5;">
                    <strong>Standar 2027:</strong> TIU mencakup Penalaran Induktif, Analitis, Tabel/Grafik, &amp; Matriks 3×3; TWK mencakup Empat Konsensus Kebangsaan &amp; Bahasa Indonesia.
                </div>
            </section>
        </div>
    </div>

    {{-- 5. Activity Ledger (Sesi Aktif & Riwayat Simulasi — Zero Mobile Overflow) --}}
    <div class="row g-3">
        <div class="col-lg-6">
            <section class="cat-panel h-100" aria-label="Daftar sesi ujian aktif">
                <div class="cat-panel-head">
                    <h2 class="cat-panel-title">Sesi Belum Selesai</h2>
                    <span class="cat-panel-meta font-monospace tabular-nums">{{ $progresUjian->count() }} sesi</span>
                </div>

                @if($progresUjian->isEmpty())
                    <div class="cat-empty-box">
                        <div class="fw-bold small mb-1" style="color: var(--civic-ink);">Tidak ada sesi yang tertunda</div>
                        <div class="small mb-3">Mulai simulasi baru melalui target formasi atau pilihan paket.</div>
                        <button class="btn-cat-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalMulai">
                            Mulai Simulasi CAT
                        </button>
                    </div>
                @else
                    <div class="vstack gap-2">
                        @foreach($progresUjian as $ujian)
                            @php
                                $mins = floor($ujian->sisa_waktu / 60);
                                $secs = $ujian->sisa_waktu % 60;
                                $modeName = (\Illuminate\Support\Facades\Schema::hasColumn('ujians', 'exam_mode_id') && $ujian->examMode) ? $ujian->examMode->name : 'SKD';
                                $subName = (\Illuminate\Support\Facades\Schema::hasColumn('ujians', 'sub_category_id') && $ujian->subCategory) ? $ujian->subCategory->name : null;
                                $modeCode = strtolower((string) ($ujian->examMode->code ?? 'skd'));
                                $badgeClass = $modeCode === 'skb' ? 'cat-mode-skb' : ($modeCode === 'pppk' ? 'cat-mode-pppk' : 'cat-mode-skd');
                            @endphp
                            <div class="cat-ledger-item">
                                <div class="cat-ledger-info">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span class="cat-mode-tag {{ $badgeClass }}">{{ $modeName }}</span>
                                        <span class="small font-monospace" style="color: var(--civic-muted);">Paket {{ $ujian->paket }}</span>
                                        @if($subName)
                                            <span class="small text-truncate" style="color: var(--civic-muted);">· {{ $subName }}</span>
                                        @endif
                                    </div>
                                    <div class="fw-bold text-break" style="color: var(--civic-ink);">{{ $ujian->nama_peserta }}</div>
                                    <div class="small font-monospace tabular-nums mt-1" style="color: var(--civic-muted);">
                                        Sisa waktu: <strong class="text-danger">{{ $mins }}m {{ $secs }}d</strong>
                                    </div>
                                </div>
                                <div class="cat-ledger-actions">
                                    <a href="{{ route('ujian.show', $ujian->id) }}" class="btn btn-primary fw-bold px-3" style="min-height: 42px; display: inline-flex; align-items: center; border-radius: 9px;">
                                        Lanjutkan
                                    </a>
                                    <form action="{{ route('ujian.destroy', $ujian->id) }}" method="POST" class="m-0" onsubmit="return confirm('Hapus progres ujian ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" style="min-width: 42px; min-height: 42px; border-radius: 9px;" aria-label="Batalkan sesi ujian" title="Hapus sesi">
                                            <i class="fas fa-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div class="col-lg-6" id="riwayat-section">
            <section class="cat-panel h-100" aria-label="Riwayat simulasi terakhir">
                <div class="cat-panel-head">
                    <h2 class="cat-panel-title">Riwayat Simulasi Terakhir</h2>
                    <span class="cat-panel-meta font-monospace">5 terbaru</span>
                </div>

                @if($recentActivity->isEmpty())
                    <div class="cat-empty-box">
                        <div class="fw-bold small mb-1" style="color: var(--civic-ink);">Belum ada riwayat simulasi</div>
                        <div class="small">Selesaikan satu sesi ujian untuk melihat skor, status ambang batas, dan pembahasan lengkap.</div>
                    </div>
                @else
                    <div class="vstack gap-2">
                        @foreach($recentActivity as $act)
                            @php
                                $modeName = (\Illuminate\Support\Facades\Schema::hasColumn('ujians', 'exam_mode_id') && $act->examMode) ? $act->examMode->name : 'SKD';
                                $modeCode = strtolower((string) ($act->examMode->code ?? 'skd'));
                                $badgeClass = $modeCode === 'skb' ? 'cat-mode-skb' : ($modeCode === 'pppk' ? 'cat-mode-pppk' : 'cat-mode-skd');
                                $isLulus = (bool) $act->is_lulus;
                                $pkgLabel = $act->package_label ?? ('Paket ' . $act->paket);
                                $badgeText = $act->status_badge_text ?? ($isLulus ? 'LULUS AMBANG BATAS' : 'BELUM MEMENUHI PG');
                            @endphp
                            <div class="cat-ledger-item">
                                <div class="cat-ledger-info">
                                    <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                        <span class="cat-mode-tag {{ $badgeClass }}">{{ $modeName }}</span>
                                        <span class="small font-monospace" style="color: var(--civic-muted); font-size: 0.76rem;">{{ $pkgLabel }}</span>
                                        <span class="badge {{ $isLulus ? 'bg-success bg-opacity-10 text-success border border-success' : 'bg-warning bg-opacity-15 text-warning border border-warning' }}" style="font-size: 0.68rem;">
                                            {{ $badgeText }}
                                        </span>
                                    </div>
                                    <div class="fw-bold font-monospace tabular-nums" style="color: var(--civic-ink); font-size: 0.96rem;">
                                        Skor Total: {{ $act->total_skor }}
                                    </div>
                                    @if($modeCode === 'skd' && ($act->skor_twk > 0 || $act->skor_tiu > 0 || $act->skor_tkp > 0))
                                        <div class="small font-monospace tabular-nums mt-1" style="color: var(--civic-muted); font-size: 0.74rem;">
                                            TWK {{ (int) $act->skor_twk }} · TIU {{ (int) $act->skor_tiu }} · TKP {{ (int) $act->skor_tkp }}
                                        </div>
                                    @endif
                                    <div class="small mt-1" style="color: var(--civic-muted); font-size: 0.75rem;">
                                        Selesai: {{ $act->updated_at->format('d/m/Y H:i') }}
                                    </div>
                                </div>
                                <div class="cat-ledger-actions">
                                    <a href="{{ route('ujian.hasil', $act->id) }}" class="btn btn-outline-primary fw-bold px-3" style="min-height: 40px; display: inline-flex; align-items: center; border-radius: 9px; font-size: 0.84rem;">
                                        Rincian &amp; Pembahasan
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function filterSscasnCards() {
        const q = (document.getElementById('sscasnSearchInput')?.value || '').trim().toLowerCase();
        const jalur = document.getElementById('sscasnJalurFilter')?.value || 'ALL';
        document.querySelectorAll('#sscasnCatalogGrid .sscasn-item-card').forEach((card) => {
            const cJalur = card.getAttribute('data-jalur') || '';
            const cSearch = card.getAttribute('data-search') || '';
            const okJalur = (jalur === 'ALL' || cJalur === jalur);
            const okSearch = (q === '' || cSearch.includes(q));
            card.style.display = (okJalur && okSearch) ? '' : 'none';
        });
    }

    (function() {
        try {
            const url = new URL(window.location.href);
            const shouldAutoOpen = url.searchParams.get('start') === '1'
                || @json(session()->has('error') && str_contains(strtolower((string) session('error')), 'soal'))
                || @json($errors->any());
            if (shouldAutoOpen) {
                const el = document.getElementById('modalMulai');
                if (el && window.bootstrap?.Modal) {
                    bootstrap.Modal.getOrCreateInstance(el).show();
                }
                url.searchParams.delete('start');
                window.history.replaceState({}, document.title, url.toString());
            }
        } catch (e) {}
    })();
</script>
@endpush
