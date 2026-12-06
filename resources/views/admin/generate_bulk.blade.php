@extends('layouts.app')

@section('content')
@push('styles')
<style>
    .admin-shell { padding-top: 1rem; padding-bottom: 2.5rem; }

    /* Luxury Admin Hero */
    .admin-page-hero {
        border-radius: 26px;
        border: 1px solid var(--border-glass);
        background:
            radial-gradient(circle at 10% 10%, rgba(197, 155, 39, 0.16), transparent 45%),
            radial-gradient(circle at 90% 10%, rgba(59, 130, 246, 0.18), transparent 45%),
            linear-gradient(135deg, rgba(15, 23, 42, 0.90), rgba(11, 37, 69, 0.94));
        box-shadow: var(--shadow-premium);
        padding: 32px 28px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }

    [data-bs-theme="light"] .admin-page-hero {
        border-color: rgba(197, 155, 39, 0.25);
        background:
            radial-gradient(circle at 10% 10%, rgba(197, 155, 39, 0.14), transparent 45%),
            radial-gradient(circle at 90% 10%, rgba(19, 62, 135, 0.08), transparent 45%),
            linear-gradient(135deg, #ffffff 0%, #f8f9fc 100%);
        box-shadow: 0 16px 40px rgba(11, 37, 69, 0.06);
    }

    .admin-hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 12px;
        border-radius: 999px;
        background: rgba(197, 155, 39, 0.14);
        border: 1px solid rgba(197, 155, 39, 0.32);
        color: #d97706;
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        margin-bottom: 10px;
    }
    [data-bs-theme="dark"] .admin-hero-kicker { color: #fbbf24; }

    .admin-card {
        border-radius: 22px;
        border: 1px solid var(--card-border);
        background: var(--card-bg);
        box-shadow: var(--shadow-soft);
        backdrop-filter: blur(16px);
        padding: 24px;
        margin-bottom: 20px;
    }

    .admin-section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(197, 155, 39, 0.15);
    }

    .admin-step-num {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: rgba(197, 155, 39, 0.15);
        border: 1px solid rgba(197, 155, 39, 0.35);
        color: #d97706;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
    }
    [data-bs-theme="dark"] .admin-step-num { color: #fbbf24; }

    .admin-input-label {
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--text-secondary);
        margin-bottom: 6px;
        display: block;
    }

    .admin-form-control {
        border-radius: 12px;
        border: 1px solid var(--border-glass);
        background: var(--input-bg, rgba(255, 255, 255, 0.06));
        color: var(--text-primary);
        font-family: inherit;
        padding: 10px 14px;
        transition: all 0.2s ease;
    }
    .admin-form-control:focus {
        border-color: #C59B27;
        box-shadow: 0 0 0 3px rgba(197, 155, 39, 0.20);
        outline: none;
    }
</style>
@endpush

<div class="admin-shell">
    @include('admin.partials._ai_hub_tabs')
    {{-- Page Hero --}}
    <div class="admin-page-hero">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="admin-hero-kicker">
                    <i class="fas fa-microchip"></i> Workflow Massal AI (ChatGPT / Gemini / Claude)
                </div>
                <h1 class="apple-title fs-2 fw-800 mb-1" style="color: var(--text-primary); font-family: 'Plus Jakarta Sans', sans-serif;">
                    Generate & Import Soal Massal
                </h1>
                <div class="apple-subtitle" style="max-width: 720px;">
                    Rancang prompt naskah bank soal terstandar regulasi &amp; kisi-kisi resmi <strong>CASN 2027 (KemenPAN-RB &amp; BKN)</strong>, salin ke AI eksternal (ChatGPT, Gemini, Claude), lalu paste format JSON hasilnya untuk divalidasi otomatis dan diimpor langsung ke bank soal.
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <span class="apple-pill success small" style="background: rgba(16,185,129,0.15); color: #10b981; border: 1px solid rgba(16,185,129,0.3); font-weight: 700;">
                        <i class="fas fa-shield-halved me-1"></i>Protokol Zero-Defect (Anti-Kesalahan) Aktif
                    </span>
                    <span class="apple-pill info small" style="background: rgba(59,130,246,0.15); color: #3b82f6; border: 1px solid rgba(59,130,246,0.3); font-weight: 700;">
                        <i class="fas fa-calculator me-1"></i>Metode Reverse-Solving Proofing
                    </span>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.soal.index') }}" class="apple-glass-btn apple-btn-outline px-3 py-2">
                    <i class="fas fa-wand-magic-sparkles me-1"></i> Generate Langsung (Groq)
                </a>
                <a href="{{ route('admin.soal.pdf') }}" class="apple-glass-btn apple-btn-outline px-3 py-2">
                    <i class="fas fa-file-pdf me-1"></i> Dari Berkas PDF
                </a>
                <a href="{{ route('admin.audit-soal.index') }}" class="apple-glass-btn apple-btn-gold px-3 py-2">
                    <i class="fas fa-shield-halved me-1"></i> Audit Soal AI
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert apple-alert border-0 mb-3" style="background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.25) !important;">
            <i class="fas fa-circle-check text-success me-2"></i> <strong>Berhasil:</strong> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert apple-alert border-0 mb-3" style="background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.25) !important;">
            <i class="fas fa-circle-exclamation text-danger me-2"></i> <strong>Gagal:</strong> {{ session('error') }}
        </div>
    @endif

    {{-- Baris Pertama: Input Parameter & Output Prompt --}}
    <div class="row g-4">
        {{-- Section A: Input Parameter --}}
        <div class="col-xl-5">
            <div class="admin-card h-100">
                <div class="admin-section-header">
                    <div class="admin-step-num">A</div>
                    <div>
                        <h2 class="h6 fw-800 mb-0" style="color: var(--text-primary);">Langkah 1: Parameter Prompt</h2>
                        <small class="text-secondary">Atur spesifikasi kisi-kisi dan jumlah soal</small>
                    </div>
                </div>

                <form action="{{ route('admin.soal.bulk.generate') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="admin-input-label">Mode Ujian</label>
                            <select name="exam_mode_id" id="bulkExamMode" class="form-select admin-form-control">
                                @foreach(($examModes ?? collect()) as $mode)
                                    <option value="{{ $mode->id }}" {{ (string) old('exam_mode_id', $defaultExamMode?->id) === (string) $mode->id ? 'selected' : '' }}>
                                        {{ $mode->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="admin-input-label">Kategori Soal</label>
                            <select name="kategori" id="bulkCategory" class="form-select admin-form-control">
                                @foreach(($categoryOptions ?? collect()) as $category)
                                    <option value="{{ $category->value }}" {{ (string) old('kategori') === (string) $category->value ? 'selected' : '' }}>
                                        {{ $category->label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <div id="bulkTkpNotice" class="p-3 rounded-3 d-none" style="background: rgba(197, 155, 39, 0.08); border: 1px solid rgba(197, 155, 39, 0.25);">
                                <div class="fw-bold small text-warning"><i class="fas fa-info-circle me-1"></i> Mode TKP Aktif:</div>
                                <div class="small text-secondary mt-1">Soal TKP memakai pembobotan 1-5 poin per opsi. Prompt dan parser JSON akan otomatis disesuaikan.</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="admin-input-label">Formasi / Subkategori</label>
                            <select name="sub_category_id" id="bulkSubCategory" class="form-select admin-form-control">
                                <option value="">Tanpa subkategori spesifik (Umum)</option>
                                @foreach(($subCategories ?? collect()) as $sub)
                                    <option value="{{ $sub->id }}" {{ (string) old('sub_category_id') === (string) $sub->id ? 'selected' : '' }}>
                                        {{ $sub->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="admin-input-label">Target Jumlah Soal</label>
                            <select name="total_questions" class="form-select admin-form-control">
                                @foreach([10,20,50,100] as $total)
                                    <option value="{{ $total }}" {{ (string) old('total_questions', '20') === (string) $total ? 'selected' : '' }}>{{ $total }} Butir Soal</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="admin-input-label">Tingkat Kesulitan</label>
                            <select name="difficulty" class="form-select admin-form-control">
                                <option value="easy" {{ old('difficulty') === 'easy' ? 'selected' : '' }}>Mudah (Easy)</option>
                                <option value="medium" {{ old('difficulty', 'medium') === 'medium' ? 'selected' : '' }}>Sedang (Medium)</option>
                                <option value="hard" {{ old('difficulty') === 'hard' ? 'selected' : '' }}>HOTS / Sukar (Hard)</option>
                                <option value="mix" {{ old('difficulty') === 'mix' ? 'selected' : '' }}>Campuran (Mix)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="admin-input-label d-flex justify-content-between align-items-center">
                                <span>Fokus Topik Spesifik (Opsional)</span>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary" id="tiuBadgeHelper" style="font-size: 0.68rem; font-weight: 700;">Format TIU 2027</span>
                            </label>
                            <input type="text" name="fokus_topik" id="bulkFokusTopik" value="{{ old('fokus_topik') }}" class="form-control admin-form-control" placeholder="Cth: Penalaran Induktif, Analitis, Tabel Data, Silogisme, Integritas...">
                            
                            {{-- Quick Chips for TIU 2027 Formats (KepmenPAN-RB 674/2026) --}}
                            <div id="tiuQuickChips" class="d-flex flex-wrap gap-1 mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 text-start rounded-pill chip-tiu" data-topic="Penalaran Induktif Berbasis Fakta &amp; Tren Data (KepmenPAN-RB 674/2026)">
                                    <i class="fas fa-lightbulb text-warning me-1"></i> Penalaran Induktif
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 text-start rounded-pill chip-tiu" data-topic="Penalaran Analitis Kondisi Bersyarat (Gunakan daftar bernomor 1) 2) 3) untuk syarat posisi/jadwal)">
                                    <i class="fas fa-diagram-project text-primary me-1"></i> Penalaran Analitis
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 text-start rounded-pill chip-tiu" data-topic="Silogisme Logis 2-3 Premis (Universal &amp; Partikular)">
                                    <i class="fas fa-brain text-info me-1"></i> Silogisme
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 text-start rounded-pill chip-tiu" data-topic="Analisis Data Tabel (Format Tabel Markdown | Kolom |)">
                                    <i class="fas fa-table-list text-success me-1"></i> Tabel Data
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 text-start rounded-pill chip-tiu" data-topic="Perbandingan Kuantitatif Hubungan Nilai P dan Q (atau X dan Y)">
                                    <i class="fas fa-scale-balanced text-primary me-1"></i> Perbandingan (P vs Q)
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 text-start rounded-pill chip-tiu" data-topic="Deret Angka Pola 2 Larik, Bertingkat, &amp; Angka Hilang di Tengah">
                                    <i class="fas fa-arrow-trend-up text-danger me-1"></i> Deret Angka
                                </button>
                            </div>
                        </div>
                        <div class="col-12 pt-2">
                            <button type="submit" class="apple-glass-btn apple-btn-primary w-100 py-3 fw-bold">
                                <i class="fas fa-wand-magic-sparkles me-2"></i> Buat Prompt Terstruktur
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Section B: Output Prompt AI --}}
        <div class="col-xl-7" id="prompt-output">
            <div class="admin-card h-100">
                <div class="admin-section-header">
                    <div class="admin-step-num">B</div>
                    <div class="flex-grow-1">
                        <h2 class="h6 fw-800 mb-0" style="color: var(--text-primary);">Langkah 2: Salin Prompt ke AI</h2>
                        <small class="text-secondary">Copy dan tempelkan ke ChatGPT, Gemini, Claude, dsb.</small>
                    </div>
                    <span class="badge {{ $promptPreview ? 'bg-success bg-opacity-10 text-success border border-success' : 'bg-secondary bg-opacity-10 text-secondary' }} px-3 py-2 rounded-pill">
                        {{ $promptPreview ? 'Prompt Siap Disalin' : 'Menunggu Parameter' }}
                    </span>
                </div>

                @if(is_array($promptPreview))
                    <div class="p-2 px-3 mb-3 rounded-3 small d-flex align-items-center gap-2" style="background: rgba(16,185,129,0.08); border-left: 3px solid #10b981; color: var(--text-primary);">
                        <i class="fas fa-check-double text-success"></i>
                        <span><strong>Prompt Diperkuat:</strong> Protokol <em>Reverse-Solving</em> aktif (kunci dihitung dahulu sebelum narasi), eliminasi ambiguitas 4 distraktor, dan permutasi skor TKP 1–5 terkunci presisi.</span>
                    </div>
                    <textarea id="bulkGeminiPrompt" class="form-control admin-form-control font-monospace" rows="14" readonly style="font-size: 0.85rem; line-height: 1.5; background: rgba(0,0,0,0.04);">{{ $promptPreview['prompt'] ?? '' }}</textarea>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="button" class="apple-glass-btn apple-btn-primary px-4" onclick="copyBulkGeminiPrompt()">
                            <i class="fas fa-copy me-2"></i> Salin Prompt (Clipboard)
                        </button>
                        <button type="button" class="apple-glass-btn apple-btn-outline px-3" onclick="downloadBulkPromptTxt()">
                            <i class="fas fa-file-arrow-down me-2"></i> Unduh Berkas .TXT
                        </button>
                    </div>
                @else
                    <div class="p-5 text-center text-secondary rounded-3" style="background: rgba(0,0,0,0.02); border: 2px dashed rgba(197, 155, 39, 0.2);">
                        <i class="fas fa-file-lines fa-3x mb-3 text-secondary opacity-50"></i>
                        <div class="fw-bold fs-6">Prompt Belum Dihasilkan</div>
                        <div class="small mt-1">Pilih parameter di sebelah kiri lalu klik tombol "Buat Prompt Terstruktur" untuk menghasilkan teks instruksi lengkap.</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Baris Kedua: Import JSON & Review Data --}}
    <div class="row g-4 mt-2">
        {{-- Section C: Input JSON --}}
        <div class="col-xl-5">
            <div class="admin-card h-100">
                <div class="admin-section-header">
                    <div class="admin-step-num">C</div>
                    <div>
                        <h2 class="h6 fw-800 mb-0" style="color: var(--text-primary);">Langkah 3: Tempelkan JSON Hasil AI</h2>
                        <small class="text-secondary">Paste respon JSON mentah dari AI di bawah ini</small>
                    </div>
                </div>

                <form action="{{ route('admin.soal.bulk.import.preview') }}" method="POST">
                    @csrf
                    <input type="hidden" name="prompt_token" value="{{ $promptToken }}">
                    <textarea name="import_payload" rows="12" id="bulkImportPayload" class="form-control admin-form-control font-monospace" placeholder='[{"soal":"...","A":"...","B":"...","C":"...","D":"...","E":"...","jawaban":"A","pembahasan":"..."}]' style="font-size: 0.85rem; line-height: 1.5;">{{ old('import_payload') }}</textarea>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="submit" class="apple-glass-btn apple-btn-primary flex-grow-1 py-2">
                            <i class="fas fa-magnifying-glass-arrow-right me-2"></i> Validasi JSON & Parsing
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Section D: Preview Data Sebelum Simpan --}}
        <div class="col-xl-7">
            <div class="admin-card h-100">
                <div class="admin-section-header">
                    <div class="admin-step-num">D</div>
                    <div class="flex-grow-1">
                        <h2 class="h6 fw-800 mb-0" style="color: var(--text-primary);">Langkah 4: Review & Komit Database</h2>
                        <small class="text-secondary">Pastikan butir soal valid sebelum masuk ke bank soal</small>
                    </div>
                    <span class="badge {{ !empty($importPreview['rows']) ? 'bg-primary bg-opacity-10 text-primary border border-primary' : 'bg-secondary bg-opacity-10 text-secondary' }} px-3 py-2 rounded-pill">
                        {{ !empty($importPreview['rows']) ? count($importPreview['rows']) . ' Butir Soal Terdeteksi' : 'Belum Ada Data' }}
                    </span>
                </div>

                @if(is_array($importPreview) && !empty($importPreview['rows']))
                    <form action="{{ route('admin.soal.bulk.import.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="import_token" value="{{ $importToken }}">
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table align-middle apple-glass-table mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 40px;">Pilih</th>
                                        <th>Stem Pertanyaan</th>
                                        <th style="width: 130px;">Kunci / Skor</th>
                                        <th>Ulasan Pembahasan</th>
                                        <th style="width: 90px;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($importPreview['rows'] as $index => $row)
                                        <tr>
                                            <td>
                                                @if(!empty($row['valid']))
                                                    <input type="checkbox" name="apply_rows[{{ $index }}]" value="1" checked class="form-check-input">
                                                @else
                                                    <i class="fas fa-times text-danger"></i>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="fw-semibold small">{{ \Illuminate\Support\Str::limit((string) ($row['soal'] ?? ''), 120) ?: '-' }}</div>
                                            </td>
                                            <td>
                                                @if(($row['question_type'] ?? 'objective') === 'tkp' && !empty($row['score_map']))
                                                    <div class="d-flex flex-wrap gap-1">
                                                        @foreach(($row['score_map'] ?? []) as $opt => $score)
                                                            <span class="badge bg-light text-dark border">{{ $opt }}:{{ $score }}</span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary fw-bold">Opsi {{ $row['jawaban'] ?: '-' }}</span>
                                                @endif
                                            </td>
                                            <td class="small text-secondary">{{ \Illuminate\Support\Str::limit((string) ($row['pembahasan'] ?? ''), 90) ?: '-' }}</td>
                                            <td>
                                                @if(!empty($row['valid']))
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">Valid</span>
                                                @else
                                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Error</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
                            <button type="submit" class="apple-glass-btn apple-btn-primary px-4 py-2">
                                <i class="fas fa-database me-2"></i> Simpan ke Bank Soal
                            </button>
                        </div>
                    </form>
                @else
                    <div class="p-5 text-center text-secondary rounded-3" style="background: rgba(0,0,0,0.02); border: 2px dashed rgba(197, 155, 39, 0.2);">
                        <i class="fas fa-table-list fa-3x mb-3 text-secondary opacity-50"></i>
                        <div class="fw-bold fs-6">Tabel Validasi Kosong</div>
                        <div class="small mt-1">Setelah menempelkan respon JSON dari AI pada Langkah 3, klik "Validasi JSON" untuk meninjau data di sini.</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
window.bulkCategoryOptions = @json($categoryOptionMap ?? []);
function copyBulkGeminiPrompt() {
    const el = document.getElementById('bulkGeminiPrompt');
    if (!el) return;
    navigator.clipboard.writeText(el.value).then(() => {
        alert('Prompt berhasil disalin ke clipboard!');
    });
}
function downloadBulkPromptTxt() {
    const el = document.getElementById('bulkGeminiPrompt');
    if (!el) return;
    const blob = new Blob([el.value], { type: 'text/plain;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'generate-soal-massal-ai.txt';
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
        
        const chips = document.getElementById('tiuQuickChips');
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
            subCategorySelect.innerHTML = '<option value="">Tanpa subkategori spesifik (Umum)</option>';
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
