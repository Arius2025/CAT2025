@extends('layouts.app')

@section('content')
@push('styles')
<style>
    .bulk-shell { padding-top: 1rem; padding-bottom: 2.5rem; max-width: 1180px; margin: 0 auto; }

    .bulk-card {
        border-radius: 12px;
        border: 1px solid var(--card-border);
        background: var(--card-bg);
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.05);
        padding: 20px;
        margin-bottom: 16px;
    }

    .bulk-stepper {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 18px;
    }
    .bulk-step-pill {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid var(--card-border);
        background: var(--card-bg);
        color: var(--text-secondary);
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
    }
    .bulk-step-pill.is-active {
        border-color: #1D4ED8;
        background: rgba(29, 78, 216, 0.06);
        color: var(--text-primary);
    }
    .bulk-step-pill.is-done {
        border-color: #059669;
        background: rgba(5, 150, 105, 0.06);
        color: var(--text-primary);
    }
    .bulk-step-badge {
        width: 26px;
        height: 26px;
        border-radius: 7px;
        background: var(--border, #E2E8F0);
        color: var(--text-primary);
        font-size: 0.78rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .bulk-step-pill.is-active .bulk-step-badge { background: #1D4ED8; color: #FFFFFF; }
    .bulk-step-pill.is-done .bulk-step-badge { background: #059669; color: #FFFFFF; }

    .admin-input-label {
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--text-secondary);
        margin-bottom: 5px;
        display: block;
    }

    .admin-form-control {
        border-radius: 8px;
        border: 1px solid var(--border-glass);
        background: var(--input-bg, rgba(255, 255, 255, 0.06));
        color: var(--text-primary);
        padding: 9px 12px;
        font-size: 0.90rem;
    }
    .admin-form-control:focus {
        border-color: #1D4ED8;
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.14);
        outline: none;
    }

    @media (max-width: 767.98px) {
        .bulk-stepper {
            grid-template-columns: 1fr;
            gap: 6px;
        }
        .bulk-card {
            padding: 16px;
        }
    }
</style>
@endpush

@php
    $hasPrompt = is_array($promptPreview) && !empty($promptPreview['prompt']);
    $hasRows = is_array($importPreview) && !empty($importPreview['rows']);
    $activeStage = $hasRows ? 3 : ($hasPrompt ? 2 : 1);
@endphp

<div class="container-fluid px-3 px-md-4 bulk-shell">
    @include('admin.partials._ai_hub_tabs')

    {{-- Compact Header --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h4 fw-bold mb-0" style="color: var(--text-primary);">Generate &amp; Import Soal Massal (Gratis)</h1>
            <div class="small text-secondary">Buat prompt standar BKN 2027, jalankan di ChatGPT/Gemini gratis, lalu tempel JSON hasilnya untuk disimpan ke Bank Soal.</div>
        </div>
        @if($activeStage === 1)
            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold" onclick="document.getElementById('step2Card')?.scrollIntoView({behavior:'smooth'})">
                <i class="fas fa-paste me-1"></i> Sudah Punya JSON? Langsung Tempel
            </button>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3 py-2 px-3 mb-3 small">
            <i class="fas fa-circle-check me-1"></i> <strong>Berhasil:</strong> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 rounded-3 py-2 px-3 mb-3 small">
            <i class="fas fa-circle-exclamation me-1"></i> <strong>Gagal:</strong> {{ session('error') }}
        </div>
    @endif

    {{-- 3-Step Visual Indicator --}}
    <div class="bulk-stepper">
        <a href="#step1Card" class="bulk-step-pill {{ $activeStage === 1 ? 'is-active' : 'is-done' }}">
            <span class="bulk-step-badge">{!! $activeStage > 1 ? '<i class="fas fa-check"></i>' : '1' !!}</span>
            <span>Atur Parameter &amp; Buat Prompt</span>
        </a>
        <a href="#step2Card" class="bulk-step-pill {{ $activeStage === 2 ? 'is-active' : ($activeStage > 2 ? 'is-done' : '') }}">
            <span class="bulk-step-badge">{!! $activeStage > 2 ? '<i class="fas fa-check"></i>' : '2' !!}</span>
            <span>Salin Prompt &amp; Tempel JSON</span>
        </a>
        <a href="#step3Card" class="bulk-step-pill {{ $activeStage === 3 ? 'is-active' : '' }}">
            <span class="bulk-step-badge">3</span>
            <span>Review &amp; Simpan ke Bank Soal</span>
        </a>
    </div>

    {{-- LANGKAH 1: PARAMETER PROMPT (Collapsible when prompt is already generated) --}}
    <div class="bulk-card" id="step1Card">
        <div class="d-flex align-items-center justify-content-between gap-2 {{ $hasPrompt ? 'mb-0' : 'mb-3 pb-2 border-bottom' }}">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary rounded-2">Langkah 1</span>
                <h2 class="h6 fw-bold mb-0" style="color: var(--text-primary);">Parameter Kisi-Kisi Soal</h2>
            </div>
            @if($hasPrompt)
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-toggle="collapse" data-bs-target="#step1FormWrap">
                    <i class="fas fa-sliders me-1"></i> Ubah Parameter
                </button>
            @endif
        </div>

        <div class="collapse {{ $hasPrompt ? '' : 'show' }} {{ $hasPrompt ? 'mt-3 pt-3 border-top' : '' }}" id="step1FormWrap">
            <form action="{{ route('admin.soal.bulk.generate') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <label class="admin-input-label">Mode Ujian</label>
                        <select name="exam_mode_id" id="bulkExamMode" class="form-select admin-form-control">
                            @foreach(($examModes ?? collect()) as $mode)
                                <option value="{{ $mode->id }}" {{ (string) old('exam_mode_id', $defaultExamMode?->id) === (string) $mode->id ? 'selected' : '' }}>
                                    {{ $mode->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="admin-input-label">Kategori Soal</label>
                        <select name="kategori" id="bulkCategory" class="form-select admin-form-control">
                            @foreach(($categoryOptions ?? collect()) as $category)
                                <option value="{{ $category->value }}" {{ (string) old('kategori') === (string) $category->value ? 'selected' : '' }}>
                                    {{ $category->label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="admin-input-label">Jumlah Soal</label>
                        <select name="total_questions" class="form-select admin-form-control">
                            @foreach([10,20,50,100] as $total)
                                <option value="{{ $total }}" {{ (string) old('total_questions', '20') === (string) $total ? 'selected' : '' }}>{{ $total }} Soal</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="admin-input-label">Kesulitan</label>
                        <select name="difficulty" class="form-select admin-form-control">
                            <option value="easy" {{ old('difficulty') === 'easy' ? 'selected' : '' }}>Mudah</option>
                            <option value="medium" {{ old('difficulty', 'medium') === 'medium' ? 'selected' : '' }}>Sedang</option>
                            <option value="hard" {{ old('difficulty') === 'hard' ? 'selected' : '' }}>HOTS / Sukar</option>
                            <option value="mix" {{ old('difficulty') === 'mix' ? 'selected' : '' }}>Campuran</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-5">
                        <label class="admin-input-label">Formasi / Subkategori (Opsional)</label>
                        <select name="sub_category_id" id="bulkSubCategory" class="form-select admin-form-control">
                            <option value="">Umum (Tanpa Subkategori)</option>
                            @foreach(($subCategories ?? collect()) as $sub)
                                <option value="{{ $sub->id }}" {{ (string) old('sub_category_id') === (string) $sub->id ? 'selected' : '' }}>
                                    {{ $sub->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-7">
                        <label class="admin-input-label d-flex justify-content-between align-items-center">
                            <span>Fokus Topik Spesifik (Opsional)</span>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary" id="tiuBadgeHelper" style="font-size: 0.68rem;">Standar 2027</span>
                        </label>
                        <input type="text" name="fokus_topik" id="bulkFokusTopik" value="{{ old('fokus_topik') }}" class="form-control admin-form-control" placeholder="Cth: Penalaran Induktif, Analitis, Tabel Data, Silogisme...">
                    </div>

                    <div class="col-12" id="tiuQuickChipsWrap">
                        <div id="tiuQuickChips" class="d-flex flex-wrap gap-1">
                            <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 rounded-pill chip-tiu" data-topic="Penalaran Induktif Berbasis Fakta &amp; Tren Data (KepmenPAN-RB 674/2026)">
                                <i class="fas fa-lightbulb text-warning me-1"></i> Penalaran Induktif
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 rounded-pill chip-tiu" data-topic="Penalaran Analitis Kondisi Bersyarat (Gunakan daftar bernomor 1) 2) 3) untuk syarat posisi/jadwal)">
                                <i class="fas fa-diagram-project text-primary me-1"></i> Penalaran Analitis
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 rounded-pill chip-tiu" data-topic="Silogisme Logis 2-3 Premis (Universal &amp; Partikular)">
                                <i class="fas fa-brain text-info me-1"></i> Silogisme
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 rounded-pill chip-tiu" data-topic="Analisis Data Tabel (Format Tabel Markdown | Kolom |)">
                                <i class="fas fa-table-list text-success me-1"></i> Tabel Data
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 rounded-pill chip-tiu" data-topic="Perbandingan Kuantitatif Hubungan Nilai P dan Q (atau X dan Y)">
                                <i class="fas fa-scale-balanced text-primary me-1"></i> Perbandingan (P vs Q)
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 rounded-pill chip-tiu" data-topic="Deret Angka Pola 2 Larik, Bertingkat, &amp; Angka Hilang di Tengah">
                                <i class="fas fa-arrow-trend-up text-danger me-1"></i> Deret Angka
                            </button>
                        </div>
                    </div>

                    <div class="col-12 d-none" id="bulkTkpNotice">
                        <div class="p-2 px-3 rounded-2 small" style="background: rgba(217, 119, 6, 0.08); border: 1px solid rgba(217, 119, 6, 0.25); color: var(--text-primary);">
                            <i class="fas fa-circle-info text-warning me-1"></i> <strong>Mode TKP:</strong> Prompt &amp; parser JSON otomatis disesuaikan untuk bobot poin 1–5 per opsi.
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary fw-bold px-4 py-2" style="min-height: 44px; border-radius: 8px;">
                            <i class="fas fa-wand-magic-sparkles me-1"></i> Buat Prompt Terstruktur
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- LANGKAH 2: SALIN PROMPT & TEMPEL JSON (Side-by-side clean workspace) --}}
    <div class="bulk-card" id="step2Card">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary rounded-2">Langkah 2</span>
                <h2 class="h6 fw-bold mb-0" style="color: var(--text-primary);">Salin Prompt ke AI &amp; Tempel JSON Hasilnya</h2>
            </div>
            @if($hasPrompt)
                <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill">Prompt Siap</span>
            @endif
        </div>

        <div class="row g-3">
            {{-- Kiri: Prompt Siap Salin --}}
            <div class="col-lg-6">
                <label class="admin-input-label">2A. Salin Prompt Ini ke ChatGPT / Gemini / Claude</label>
                @if($hasPrompt)
                    <textarea id="bulkGeminiPrompt" class="form-control admin-form-control font-monospace mb-2" rows="11" readonly style="font-size: 0.80rem; line-height: 1.5;">{{ $promptPreview['prompt'] ?? '' }}</textarea>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" id="btnCopyBulkPrompt" class="btn btn-primary fw-bold px-3" onclick="copyBulkGeminiPrompt()">
                            <i class="fas fa-copy me-1"></i> Salin Prompt
                        </button>
                        <button type="button" class="btn btn-outline-secondary fw-bold px-3" onclick="downloadBulkPromptTxt()">
                            <i class="fas fa-file-arrow-down me-1"></i> Unduh .TXT
                        </button>
                    </div>
                @else
                    <div class="p-4 text-center text-secondary rounded-3 border" style="border-style: dashed !important;">
                        <div class="small fw-semibold">Prompt akan muncul di sini setelah Anda menekan <strong>"Buat Prompt Terstruktur"</strong> pada Langkah 1.</div>
                    </div>
                @endif
            </div>

            {{-- Kanan: Paste JSON Result --}}
            <div class="col-lg-6">
                <form action="{{ route('admin.soal.bulk.import.preview') }}" method="POST">
                    @csrf
                    <input type="hidden" name="prompt_token" value="{{ $promptToken }}">
                    <label class="admin-input-label">2B. Tempelkan Respon JSON dari AI</label>
                    <textarea name="import_payload" rows="11" id="bulkImportPayload" class="form-control admin-form-control font-monospace mb-2" placeholder='[{"soal":"...","A":"...","B":"...","C":"...","D":"...","E":"...","jawaban":"A","pembahasan":"..."}]' style="font-size: 0.80rem; line-height: 1.5;">{{ old('import_payload') }}</textarea>
                    <button type="submit" class="btn btn-success w-100 fw-bold py-2" style="min-height: 44px; border-radius: 8px;">
                        <i class="fas fa-check-circle me-1"></i> Validasi JSON &amp; Tampilkan Pratinjau
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- LANGKAH 3: REVIEW & SIMPAN (Only emphasized when rows exist) --}}
    @if($hasRows)
        <div class="bulk-card" id="step3Card">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success rounded-2">Langkah 3</span>
                    <h2 class="h6 fw-bold mb-0" style="color: var(--text-primary);">Pratinjau &amp; Simpan ke Bank Soal</h2>
                </div>
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary rounded-pill">
                    {{ count($importPreview['rows']) }} Butir Terdeteksi
                </span>
            </div>

            <form action="{{ route('admin.soal.bulk.import.store') }}" method="POST">
                @csrf
                <input type="hidden" name="import_token" value="{{ $importToken }}">
                <div class="table-responsive" style="max-height: 440px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 44px;">
                                    <input type="checkbox" class="form-check-input" checked onclick="document.querySelectorAll('.bulk-row-cb').forEach(cb => cb.checked = this.checked)">
                                </th>
                                <th>Pertanyaan</th>
                                <th style="width: 140px;">Kunci / Skor</th>
                                <th>Pembahasan</th>
                                <th style="width: 90px;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($importPreview['rows'] as $index => $row)
                                <tr>
                                    <td>
                                        @if(!empty($row['valid']))
                                            <input type="checkbox" name="apply_rows[{{ $index }}]" value="1" checked class="form-check-input bulk-row-cb">
                                        @else
                                            <i class="fas fa-xmark text-danger"></i>
                                        @endif
                                    </td>
                                    <td class="small fw-semibold">{{ \Illuminate\Support\Str::limit((string) ($row['soal'] ?? ''), 140) ?: '-' }}</td>
                                    <td>
                                        @if(($row['question_type'] ?? 'objective') === 'tkp' && !empty($row['score_map']))
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach(($row['score_map'] ?? []) as $opt => $score)
                                                    <span class="badge bg-light text-dark border">{{ $opt }}:{{ $score }}</span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">Opsi {{ $row['jawaban'] ?: '-' }}</span>
                                        @endif
                                    </td>
                                    <td class="small text-secondary">{{ \Illuminate\Support\Str::limit((string) ($row['pembahasan'] ?? ''), 100) ?: '-' }}</td>
                                    <td>
                                        @if(!empty($row['valid']))
                                            <span class="badge bg-success">Valid</span>
                                        @else
                                            <span class="badge bg-danger">Error</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 pt-3 border-top d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary fw-bold px-4 py-2" style="min-height: 44px; border-radius: 8px;">
                        <i class="fas fa-database me-1"></i> Simpan Soal Terpilih ke Bank Soal
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>

@push('scripts')
<script>
window.bulkCategoryOptions = @json($categoryOptionMap ?? []);
function copyBulkGeminiPrompt() {
    const el = document.getElementById('bulkGeminiPrompt');
    const btn = document.getElementById('btnCopyBulkPrompt');
    if (!el) return;

    const markCopied = () => {
        if (!btn) return;
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check me-1"></i> Tersalin!';
        btn.classList.replace('btn-primary', 'btn-success');
        setTimeout(() => {
            btn.innerHTML = orig;
            btn.classList.replace('btn-success', 'btn-primary');
        }, 2000);
    };

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(el.value).then(markCopied);
    } else {
        el.select();
        document.execCommand('copy');
        markCopied();
    }
}
function downloadBulkPromptTxt() {
    const el = document.getElementById('bulkGeminiPrompt');
    if (!el) return;
    const blob = new Blob([el.value], { type: 'text/plain;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'prompt-soal-cpns-2027.txt';
    document.body.appendChild(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
}
(function() {
    const modeSelect = document.getElementById('bulkExamMode');
    const categorySelect = document.getElementById('bulkCategory');
    const subCategorySelect = document.getElementById('bulkSubCategory');
    const tkpNotice = document.getElementById('bulkTkpNotice');
    const importPayload = document.getElementById('bulkImportPayload');
    if (!modeSelect) return;

    function syncTkpUi() {
        const cat = String(categorySelect?.value || '').toUpperCase();
        const isTkp = cat === 'TKP';
        const isTiu = cat === 'TIU';
        if (tkpNotice) tkpNotice.classList.toggle('d-none', !isTkp);

        const chips = document.getElementById('tiuQuickChipsWrap');
        const badgeHelper = document.getElementById('tiuBadgeHelper');
        if (chips) chips.classList.toggle('d-none', !isTiu);
        if (badgeHelper) badgeHelper.classList.toggle('d-none', !isTiu);

        if (importPayload) {
            importPayload.placeholder = isTkp
                ? '[{"soal":"...","A":"...","B":"...","C":"...","D":"...","E":"...","skor":{"A":4,"B":5,"C":3,"D":2,"E":1},"pembahasan":"..."}]'
                : '[{"soal":"...","A":"...","B":"...","C":"...","D":"...","E":"...","jawaban":"A","pembahasan":"..."}]';
        }
    }

    document.querySelectorAll('.chip-tiu').forEach(btn => {
        btn.addEventListener('click', () => {
            const topic = btn.getAttribute('data-topic');
            const input = document.getElementById('bulkFokusTopik');
            if (input) {
                input.value = topic;
                input.focus();
            }
        });
    });

    function refillCategories() {
        const modeId = String(modeSelect.value || '');
        const items = window.bulkCategoryOptions?.[modeId] || [];
        const current = categorySelect.value;
        categorySelect.innerHTML = '';
        items.forEach((item) => {
            const option = document.createElement('option');
            option.value = item.value;
            option.textContent = item.label;
            if (current === item.value) option.selected = true;
            categorySelect.appendChild(option);
        });
        syncTkpUi();
    }

    async function refillSubCategories() {
        const modeId = String(modeSelect.value || '');
        if (!subCategorySelect || !modeId) return;
        try {
            const res = await fetch(`{{ route('pref.sub-categories') }}?kind=formasi&exam_mode_id=${encodeURIComponent(modeId)}`, { credentials: 'same-origin' });
            const data = await res.json();
            const rows = Array.isArray(data?.data) ? data.data : [];
            const current = subCategorySelect.value;
            subCategorySelect.innerHTML = '<option value="">Umum (Tanpa Subkategori)</option>';
            rows.forEach((item) => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = item.name;
                if (String(current) === String(item.id)) option.selected = true;
                subCategorySelect.appendChild(option);
            });
        } catch (error) {
            console.warn('Gagal memuat subkategori bulk.', error);
        }
    }

    modeSelect.addEventListener('change', () => {
        refillCategories();
        refillSubCategories();
    });
    categorySelect?.addEventListener('change', syncTkpUi);

    refillCategories();
    syncTkpUi();
})();
</script>
@endpush
@endsection
