@extends('layouts.app')

@section('content')
<div class="container-fluid px-2 px-md-4 py-3">
    {{-- Header --}}
    <div class="card border-0 shadow-sm rounded-4 mb-3" style="background: var(--card-bg); border: 1px solid var(--card-border) !important;">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <a href="{{ route('admin.user-access.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-2">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar User
                    </a>
                    <h1 class="h4 fw-bold mb-1" style="color: var(--text-primary);">
                        Riwayat Login &amp; Aktivitas: {{ $targetUser->name }}
                    </h1>
                    <div class="small text-secondary font-monospace">
                        {{ $targetUser->email }}
                        @if($targetUser->isMasterAdmin())
                            · <span class="badge bg-warning text-dark">MASTER ADMIN</span>
                        @endif
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <div class="px-3 py-2 rounded-3 border" style="background: rgba(16, 185, 129, 0.08);">
                        <div class="small text-secondary" style="font-size: 0.72rem;">Total Login</div>
                        <div class="fw-bold fs-5 text-success" style="font-variant-numeric: tabular-nums;">{{ $stats['total_logins'] }}</div>
                    </div>
                    <div class="px-3 py-2 rounded-3 border" style="background: rgba(29, 78, 216, 0.08);">
                        <div class="small text-secondary" style="font-size: 0.72rem;">Total Sesi Ujian</div>
                        <div class="fw-bold fs-5 text-primary" style="font-variant-numeric: tabular-nums;">{{ $stats['total_exams'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Aktivitas --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        @php
            $tabs = [
                'all' => 'Semua Aktivitas',
                'auth' => 'Login & Logout',
                'exam' => 'Mulai & Selesai Ujian',
                'page_visit' => 'Kunjungan Halaman',
                'admin_action' => 'Aksi Admin',
            ];
        @endphp
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.user-access.activity', ['id' => $targetUser->id, 'type' => $key]) }}"
               class="btn btn-sm rounded-pill px-3 py-2 fw-bold {{ $filterType === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="row g-3">
        {{-- Log Aktivitas Detail --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4" style="background: var(--card-bg); border: 1px solid var(--card-border) !important;">
                <div class="card-header bg-transparent border-bottom py-3 px-3 px-md-4">
                    <h2 class="h6 fw-bold mb-0" style="color: var(--text-primary);">
                        <i class="fas fa-timeline me-2 text-primary"></i> Jejak Waktu &amp; Aktivitas
                    </h2>
                </div>
                <div class="card-body p-0">
                    @if($logs instanceof \Illuminate\Pagination\LengthAwarePaginator ? $logs->isEmpty() : collect($logs)->isEmpty())
                        <div class="p-4 text-center text-secondary">
                            <i class="fas fa-clock-rotate-left fa-2x mb-2 opacity-50"></i>
                            <div class="small">Belum ada catatan aktivitas yang terekam untuk filter ini.</div>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($logs as $log)
                                @php
                                    $badgeClass = match($log->event_type) {
                                        'login' => 'bg-success text-white',
                                        'logout' => 'bg-secondary text-white',
                                        'exam_start' => 'bg-primary text-white',
                                        'exam_finish' => 'bg-info text-dark',
                                        'admin_action' => 'bg-warning text-dark',
                                        default => 'bg-light text-dark border',
                                    };
                                @endphp
                                <div class="list-group-item bg-transparent px-3 px-md-4 py-3" style="border-color: var(--card-border);">
                                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-2">
                                        <div class="min-w-0">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                <span class="badge {{ $badgeClass }} rounded-pill" style="font-size: 0.70rem;">
                                                    {{ strtoupper($log->event_type) }}
                                                </span>
                                                <span class="fw-semibold small" style="color: var(--text-primary);">
                                                    {{ $log->description }}
                                                </span>
                                            </div>
                                            <div class="small text-secondary text-break" style="font-size: 0.76rem;">
                                                <i class="fas fa-laptop me-1"></i> {{ $log->deviceLabel() }}
                                                @if($log->ip_address)
                                                    · <span class="font-monospace">{{ $log->ip_address }}</span>
                                                @endif
                                                @if($log->method)
                                                    · <span class="font-monospace">{{ $log->method }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-sm-end flex-shrink-0">
                                            <div class="small fw-bold font-monospace" style="color: var(--text-primary); font-variant-numeric: tabular-nums;">
                                                {{ $log->created_at?->format('d M Y H:i:s') }}
                                            </div>
                                            <div class="small text-secondary" style="font-size: 0.72rem;">
                                                {{ $log->created_at?->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if($logs instanceof \Illuminate\Pagination\LengthAwarePaginator && $logs->hasPages())
                            <div class="p-3 border-top">
                                {{ $logs->links() }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        {{-- Ringkasan Riwayat Ujian Terakhir --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4" style="background: var(--card-bg); border: 1px solid var(--card-border) !important;">
                <div class="card-header bg-transparent border-bottom py-3 px-3">
                    <h2 class="h6 fw-bold mb-0" style="color: var(--text-primary);">
                        <i class="fas fa-clipboard-check me-2 text-success"></i> 15 Sesi Ujian Terakhir
                    </h2>
                </div>
                <div class="card-body p-0">
                    @forelse($examHistory as $ujian)
                        <div class="p-3 border-bottom" style="border-color: var(--card-border) !important;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold small" style="color: var(--text-primary);">Paket {{ $ujian->paket }}</span>
                                <span class="badge {{ $ujian->status === 'selesai' ? 'bg-success' : 'bg-warning text-dark' }}" style="font-size: 0.70rem;">
                                    {{ strtoupper($ujian->status ?? 'aktif') }}
                                </span>
                            </div>
                            <div class="small text-secondary" style="font-size: 0.76rem;">
                                Skor Total: <strong>{{ $ujian->skor_total ?? '-' }}</strong>
                                · {{ $ujian->created_at?->format('d M Y, H:i') }}
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-secondary small">
                            Belum pernah mengikuti ujian.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
