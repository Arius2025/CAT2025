<div class="d-flex flex-wrap gap-2 mb-3 pb-2 border-bottom" style="border-color: var(--card-border) !important;">
    <a href="{{ route('admin.soal-bank.index') }}"
       class="btn btn-sm rounded-pill px-3 fw-bold {{ request()->routeIs('admin.soal-bank.*') || request()->routeIs('admin.soal.edit') ? 'btn-primary' : 'btn-outline-secondary' }}">
        <i class="fas fa-book me-1"></i> Bank Soal
    </a>
    <a href="{{ route('admin.soal.create') }}"
       class="btn btn-sm rounded-pill px-3 fw-bold {{ request()->routeIs('admin.soal.create') ? 'btn-primary' : 'btn-outline-secondary' }}">
        <i class="fas fa-plus me-1"></i> Buat Soal
    </a>
    <a href="{{ route('admin.soal-figural.index') }}"
       class="btn btn-sm rounded-pill px-3 fw-bold {{ request()->routeIs('admin.soal-figural.*') ? 'btn-primary' : 'btn-outline-secondary' }}">
        <i class="fas fa-shapes me-1"></i> Figural SVG
    </a>
    <a href="{{ route('admin.audit-soal.index') }}"
       class="btn btn-sm rounded-pill px-3 fw-bold {{ request()->routeIs('admin.audit-soal.*') || request()->routeIs('admin.question-quality.*') ? 'btn-primary' : 'btn-outline-secondary' }}">
        <i class="fas fa-shield-halved me-1"></i> Audit AI
    </a>
</div>
