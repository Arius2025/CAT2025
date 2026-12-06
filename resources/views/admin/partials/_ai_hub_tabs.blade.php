<div class="d-flex flex-wrap gap-2 mb-3 pb-2 border-bottom" style="border-color: var(--card-border) !important;">
    <a href="{{ route('admin.soal.index') }}"
       class="btn btn-sm rounded-pill px-3 fw-bold {{ request()->routeIs('admin.soal.index') || request()->routeIs('admin.generate_soal') ? 'btn-primary' : 'btn-outline-secondary' }}">
        <i class="fas fa-wand-magic-sparkles me-1"></i> Generate AI
    </a>
    <a href="{{ route('admin.soal.bulk.index') }}"
       class="btn btn-sm rounded-pill px-3 fw-bold {{ request()->routeIs('admin.soal.bulk*') ? 'btn-primary' : 'btn-outline-secondary' }}">
        <i class="fas fa-layer-group me-1"></i> Generate Massal
    </a>
    <a href="{{ route('admin.soal.pdf') }}"
       class="btn btn-sm rounded-pill px-3 fw-bold {{ request()->routeIs('admin.soal.pdf*') ? 'btn-primary' : 'btn-outline-secondary' }}">
        <i class="fas fa-file-pdf me-1"></i> Dari PDF
    </a>
</div>
