{{-- Toolbar Bantu Format Soal: Tabel (Paste Excel), Grafik (Chart-to-SVG), & Template Logika --}}
<div class="mb-2">
    <div class="d-flex flex-wrap gap-2 mb-2">
        <button type="button" class="btn btn-sm btn-outline-primary rounded-2 fw-bold" data-bs-toggle="collapse" data-bs-target="#visualTableBuilder" aria-expanded="false">
            <i class="fas fa-table me-1"></i> Sisipkan Tabel (Paste Excel)
        </button>
        <button type="button" class="btn btn-sm btn-outline-success rounded-2 fw-bold" data-bs-toggle="collapse" data-bs-target="#chartToSvgBuilder" aria-expanded="false">
            <i class="fas fa-chart-column me-1"></i> Buat Grafik (Chart-to-SVG)
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-2 fw-bold" onclick="insertStemTemplate('silogisme')">
            <i class="fas fa-diagram-project me-1"></i> Silogisme
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-2 fw-bold" onclick="insertStemTemplate('perbandingan')">
            <i class="fas fa-scale-balanced me-1"></i> X vs Y
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-2 fw-bold" onclick="insertStemTemplate('analogi')">
            <i class="fas fa-link me-1"></i> Analogi
        </button>
        <button type="button" class="btn btn-sm btn-dark rounded-2 fw-bold ms-auto" onclick="toggleLiveSoalPreview()">
            <i class="fas fa-eye me-1"></i> Pratinjau Tampilan Peserta
        </button>
    </div>

    {{-- Live Preview Box --}}
    <div id="liveSoalPreviewWrap" class="d-none mb-3 p-3 rounded-3 bg-white border" style="color: #0F172A !important;">
        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
            <span class="small fw-bold text-primary"><i class="fas fa-desktop me-1"></i> Pratinjau di Layar Ujian Peserta</span>
            <button type="button" class="btn-close btn-sm" onclick="toggleLiveSoalPreview()" aria-label="Tutup"></button>
        </div>
        <div id="liveSoalPreviewContent" style="font-size: 0.96rem; line-height: 1.65; color: #0F172A;"></div>
    </div>

    {{-- 1. Visual Table Builder (Paste Excel / TSV / CSV) --}}
    <div class="collapse mb-3" id="visualTableBuilder">
        <div class="p-3 rounded-3" style="background: rgba(29, 78, 216, 0.05); border: 1px solid rgba(29, 78, 216, 0.22);">
            <div class="fw-bold small mb-1" style="color: var(--text-primary);">
                <i class="fas fa-file-excel text-success me-1"></i> Konverter Tabel Otomatis (Copy-Paste dari Excel / Google Sheets)
            </div>
            <div class="small text-secondary mb-2">
                Salin sel tabel dari Excel/Sheets lalu tempel di bawah (atau pisahkan kolom dengan koma). Baris pertama otomatis menjadi header.
            </div>
            <textarea id="rawTablePasteInput" rows="4" class="form-control admin-form-control mb-2" placeholder="Tahun&#9;Produksi (Ton)&#9;Ekspor (Ton)&#10;2023&#9;120&#9;80&#10;2024&#9;150&#9;110"></textarea>
            <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-sm btn-primary fw-bold px-3" onclick="convertAndInsertTable()">
                    <i class="fas fa-plus me-1"></i> Masukkan Tabel ke Soal
                </button>
            </div>
        </div>
    </div>

    {{-- 2. Chart-to-SVG Generator (Bar / Line / Pie - 100% Gratis) --}}
    <div class="collapse mb-3" id="chartToSvgBuilder">
        <div class="p-3 rounded-3" style="background: rgba(5, 150, 105, 0.05); border: 1px solid rgba(5, 150, 105, 0.25);">
            <div class="fw-bold small mb-2" style="color: var(--text-primary);">
                <i class="fas fa-chart-pie text-success me-1"></i> Pembuat Grafik Vektor SVG Otomatis (Tanpa AI Berbayar)
            </div>
            <div class="row g-2 mb-2">
                <div class="col-12 col-md-4">
                    <label class="small fw-bold text-secondary">Jenis Grafik</label>
                    <select id="chartSvgType" class="form-select admin-form-control form-select-sm" onchange="renderChartSvgPreview()">
                        <option value="bar">Diagram Batang (Bar)</option>
                        <option value="line">Grafik Garis (Line)</option>
                        <option value="pie">Diagram Lingkaran (Pie)</option>
                    </select>
                </div>
                <div class="col-12 col-md-8">
                    <label class="small fw-bold text-secondary">Judul Grafik</label>
                    <input type="text" id="chartSvgTitle" class="form-control admin-form-control form-control-sm" value="Data Produksi Tahunan (Ton)" oninput="renderChartSvgPreview()">
                </div>
            </div>
            <div class="mb-2">
                <label class="small fw-bold text-secondary">Data (Format: Label, Nilai — satu baris satu data)</label>
                <textarea id="chartSvgData" rows="4" class="form-control admin-form-control form-control-sm font-monospace" oninput="renderChartSvgPreview()">2021, 120
2022, 165
2023, 140
2024, 210
2025, 250</textarea>
            </div>
            <div id="chartSvgPreviewBox" class="p-2 bg-white rounded-3 border text-center mb-2 overflow-auto"></div>
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <small class="text-secondary" id="chartSvgStatus">Klik tombol di kanan untuk melampirkan grafik SVG ke gambar soal.</small>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearAttachedChartSvg()">Hapus Lampiran</button>
                    <button type="button" class="btn btn-sm btn-success fw-bold px-3" onclick="attachChartSvgToSoal()">
                        <i class="fas fa-paperclip me-1"></i> Pasang Grafik ke Soal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="generated_chart_svg" id="generatedChartSvg" value="">

    @if(!empty($soal?->gambar_path))
        <div id="existingSoalImagePreview" class="mb-2 p-2 rounded-3 border bg-light text-center">
            <div class="small fw-bold text-secondary mb-1">Gambar Soal Terpasang Saat Ini:</div>
            <img src="{{ asset('storage/' . $soal->gambar_path) }}" alt="Gambar Soal" class="img-fluid rounded" style="max-height: 220px;">
        </div>
    @endif
    <div id="newChartAttachedBadge" class="alert alert-success py-2 px-3 small d-none mb-2">
        <i class="fas fa-circle-check me-1"></i> Grafik SVG baru siap disimpan ke gambar soal saat Anda menekan tombol Simpan.
    </div>
</div>

@push('scripts')
<script>
    function insertStemTemplate(type) {
        const ta = document.getElementById('teksSoalTextarea');
        if (!ta) return;
        const templates = {
            silogisme: "Premis 1: Semua ...\nPremis 2: Sebagian ...\n\nKesimpulan yang paling tepat adalah ...",
            perbandingan: "Diketahui:\nX = ...\nY = ...\n\nManakah hubungan yang benar antara kuantitas X dan Y berikut berdasarkan informasi yang diberikan?",
            analogi: "Kata1 : Kata2 = Kata3 : ...\n\nPilihlah pasangan kata yang memiliki hubungan setara."
        };
        const tpl = templates[type] || '';
        ta.value = ta.value.trim() ? (ta.value.trim() + "\n\n" + tpl) : tpl;
        ta.focus();
    }

    function convertAndInsertTable() {
        const rawEl = document.getElementById('rawTablePasteInput');
        const ta = document.getElementById('teksSoalTextarea');
        if (!rawEl || !ta) return;

        const lines = rawEl.value.trim().split(/\r?\n/).filter(l => l.trim() !== '');
        if (lines.length < 2) {
            alert('Minimal masukkan 2 baris (1 baris judul kolom dan 1 baris data).');
            return;
        }

        const sep = lines[0].includes('\t') ? '\t' : (lines[0].includes(';') ? ';' : ',');
        const rows = lines.map(line => line.split(sep).map(cell => cell.trim()));
        const colCount = Math.max(...rows.map(r => r.length));

        const mdLines = [];
        rows.forEach((cols, idx) => {
            while (cols.length < colCount) cols.push('-');
            mdLines.push('| ' + cols.join(' | ') + ' |');
            if (idx === 0) {
                mdLines.push('| ' + Array(colCount).fill('---').join(' | ') + ' |');
            }
        });

        const tableMd = mdLines.join('\n');
        ta.value = ta.value.trim() ? (ta.value.trim() + "\n\n" + tableMd) : tableMd;
        rawEl.value = '';
        const collapseEl = document.getElementById('visualTableBuilder');
        if (collapseEl && window.bootstrap) {
            bootstrap.Collapse.getOrCreateInstance(collapseEl).hide();
        }
        ta.focus();
    }

    function escapeXml(str) {
        return String(str).replace(/[<>&'"]/g, c => ({'<':'&lt;','>':'&gt;','&':'&amp;',"'":'&apos;','"':'&quot;'}[c]));
    }

    function buildChartSvgMarkup() {
        const type = document.getElementById('chartSvgType')?.value || 'bar';
        const title = document.getElementById('chartSvgTitle')?.value || 'Grafik Data';
        const raw = document.getElementById('chartSvgData')?.value || '';
        const rows = raw.trim().split(/\r?\n/).map(line => {
            const parts = line.split(/[,;\t]/);
            return {
                label: (parts[0] || '').trim(),
                value: parseFloat((parts[1] || '0').trim()) || 0
            };
        }).filter(r => r.label !== '');

        if (rows.length === 0) return '';

        const colors = ['#1D4ED8', '#059669', '#D97706', '#DC2626', '#7C3AED', '#0891B2', '#475569'];
        const W = 540, H = 290;

        if (type === 'pie') {
            const total = rows.reduce((s, r) => s + Math.max(0, r.value), 0) || 1;
            const cx = 150, cy = 160, r = 92;
            let startAngle = -Math.PI / 2;
            let slices = '';
            let legend = '';

            rows.forEach((item, i) => {
                const val = Math.max(0, item.value);
                const sliceAngle = (val / total) * Math.PI * 2;
                const endAngle = startAngle + sliceAngle;
                const x1 = cx + r * Math.cos(startAngle);
                const y1 = cy + r * Math.sin(startAngle);
                const x2 = cx + r * Math.cos(endAngle);
                const y2 = cy + r * Math.sin(endAngle);
                const largeArc = sliceAngle > Math.PI ? 1 : 0;
                const color = colors[i % colors.length];
                const pct = ((val / total) * 100).toFixed(1);

                slices += `<path d="M ${cx} ${cy} L ${x1.toFixed(1)} ${y1.toFixed(1)} A ${r} ${r} 0 ${largeArc} 1 ${x2.toFixed(1)} ${y2.toFixed(1)} Z" fill="${color}" stroke="#FFFFFF" stroke-width="2"/>`;
                const ly = 74 + (i * 26);
                legend += `<rect x="285" y="${ly - 11}" width="13" height="13" rx="3" fill="${color}"/>`;
                legend += `<text x="305" y="${ly}" font-family="sans-serif" font-size="12" fill="#0F172A" font-weight="600">${escapeXml(item.label)}: ${val} (${pct}%)</text>`;
                startAngle = endAngle;
            });

            return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${W} ${H}" width="100%">`
                 + `<rect x="0" y="0" width="${W}" height="${H}" rx="10" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="1.5"/>`
                 + `<text x="${W/2}" y="30" font-family="sans-serif" font-size="15" font-weight="bold" fill="#0F172A" text-anchor="middle">${escapeXml(title)}</text>`
                 + slices + legend + `</svg>`;
        }

        const padL = 55, padR = 25, padT = 50, padB = 48;
        const chartW = W - padL - padR;
        const chartH = H - padT - padB;
        const maxVal = Math.max(...rows.map(r => r.value), 1) * 1.15;

        let grid = '';
        for (let g = 0; g <= 4; g++) {
            const gy = padT + (chartH - (g / 4) * chartH);
            const gVal = Math.round((g / 4) * maxVal);
            grid += `<line x1="${padL}" y1="${gy.toFixed(1)}" x2="${W - padR}" y2="${gy.toFixed(1)}" stroke="#E2E8F0" stroke-width="1"/>`;
            grid += `<text x="${padL - 8}" y="${(gy + 4).toFixed(1)}" font-family="sans-serif" font-size="11" fill="#64748B" text-anchor="end">${gVal}</text>`;
        }

        let content = '';
        if (type === 'line') {
            const pts = rows.map((r, i) => {
                const x = padL + (rows.length === 1 ? chartW / 2 : (i / (rows.length - 1)) * chartW);
                const y = padT + chartH - ((r.value / maxVal) * chartH);
                return { x, y, label: r.label, value: r.value };
            });
            const poly = pts.map(p => `${p.x.toFixed(1)},${p.y.toFixed(1)}`).join(' ');
            content += `<polyline fill="none" stroke="#1D4ED8" stroke-width="3" points="${poly}"/>`;
            pts.forEach(p => {
                content += `<circle cx="${p.x.toFixed(1)}" cy="${p.y.toFixed(1)}" r="5" fill="#1D4ED8" stroke="#FFFFFF" stroke-width="2"/>`;
                content += `<text x="${p.x.toFixed(1)}" y="${(p.y - 10).toFixed(1)}" font-family="sans-serif" font-size="11" font-weight="bold" fill="#0F172A" text-anchor="middle">${p.value}</text>`;
                content += `<text x="${p.x.toFixed(1)}" y="${H - 20}" font-family="sans-serif" font-size="11" fill="#334155" text-anchor="middle">${escapeXml(p.label)}</text>`;
            });
        } else {
            const slotW = chartW / rows.length;
            const barW = Math.min(48, slotW * 0.58);
            rows.forEach((r, i) => {
                const barH = (r.value / maxVal) * chartH;
                const x = padL + (i * slotW) + ((slotW - barW) / 2);
                const y = padT + chartH - barH;
                const color = colors[i % colors.length];
                content += `<rect x="${x.toFixed(1)}" y="${y.toFixed(1)}" width="${barW.toFixed(1)}" height="${barH.toFixed(1)}" rx="4" fill="${color}"/>`;
                content += `<text x="${(x + barW/2).toFixed(1)}" y="${(y - 6).toFixed(1)}" font-family="sans-serif" font-size="11" font-weight="bold" fill="#0F172A" text-anchor="middle">${r.value}</text>`;
                content += `<text x="${(x + barW/2).toFixed(1)}" y="${H - 20}" font-family="sans-serif" font-size="11" fill="#334155" text-anchor="middle">${escapeXml(r.label)}</text>`;
            });
        }

        return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${W} ${H}" width="100%">`
             + `<rect x="0" y="0" width="${W}" height="${H}" rx="10" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="1.5"/>`
             + `<text x="${W/2}" y="28" font-family="sans-serif" font-size="15" font-weight="bold" fill="#0F172A" text-anchor="middle">${escapeXml(title)}</text>`
             + grid
             + `<line x1="${padL}" y1="${padT}" x2="${padL}" y2="${padT + chartH}" stroke="#94A3B8" stroke-width="1.5"/>`
             + `<line x1="${padL}" y1="${padT + chartH}" x2="${W - padR}" y2="${padT + chartH}" stroke="#94A3B8" stroke-width="1.5"/>`
             + content + `</svg>`;
    }

    function renderChartSvgPreview() {
        const box = document.getElementById('chartSvgPreviewBox');
        if (!box) return;
        const svg = buildChartSvgMarkup();
        box.innerHTML = svg || '<span class="small text-muted">Masukkan minimal 1 data grafik.</span>';
    }

    function attachChartSvgToSoal() {
        const svg = buildChartSvgMarkup();
        const hidden = document.getElementById('generatedChartSvg');
        const badge = document.getElementById('newChartAttachedBadge');
        if (!svg || !hidden) return;
        hidden.value = svg;
        if (badge) badge.classList.remove('d-none');
        const collapseEl = document.getElementById('chartToSvgBuilder');
        if (collapseEl && window.bootstrap) {
            bootstrap.Collapse.getOrCreateInstance(collapseEl).hide();
        }
    }

    function clearAttachedChartSvg() {
        const hidden = document.getElementById('generatedChartSvg');
        const badge = document.getElementById('newChartAttachedBadge');
        if (hidden) hidden.value = '';
        if (badge) badge.classList.add('d-none');
    }

    function toggleLiveSoalPreview() {
        const wrap = document.getElementById('liveSoalPreviewWrap');
        const out = document.getElementById('liveSoalPreviewContent');
        const ta = document.getElementById('teksSoalTextarea');
        const hiddenSvg = document.getElementById('generatedChartSvg')?.value || '';
        if (!wrap || !out || !ta) return;

        if (!wrap.classList.contains('d-none')) {
            wrap.classList.add('d-none');
            return;
        }

        const esc = s => String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
        let text = ta.value.trim();
        let html = '';

        // Quick table preview
        const lines = text.split(/\r?\n/);
        const tableLines = lines.filter(l => (l.match(/\|/g) || []).length >= 2);
        if (tableLines.length >= 2) {
            const parsed = [];
            tableLines.forEach(raw => {
                const l = raw.trim();
                if (/^\|?[\s\-:|]+\|?$/.test(l) && l.includes('-')) return;
                parsed.push(l.replace(/^\|+|\|+$/g, '').split('|').map(c => c.trim()));
            });
            if (parsed.length >= 2) {
                html += '<div class="table-responsive my-2"><table class="table table-bordered table-sm mb-0"><thead class="table-light"><tr>';
                parsed[0].forEach(h => { html += `<th>${esc(h)}</th>`; });
                html += '</tr></thead><tbody>';
                parsed.slice(1).forEach(r => {
                    html += '<tr>';
                    parsed[0].forEach((_, i) => { html += `<td>${esc(r[i] || '')}</td>`; });
                    html += '</tr>';
                });
                html += '</tbody></table></div>';
            }
        }

        if (!html) {
            // Check bulleted/numbered conditions
            const listItems = lines.filter(l => /^(?:[-*•]|(?:\(?\d+\s*[).]))\s+/.test(l.trim()));
            if (listItems.length >= 2) {
                html = lines.map(l => {
                    const t = l.trim();
                    if (/^(?:[-*•]|(?:\(?\d+\s*[).]))\s+/.test(t)) {
                        return `<div class="d-flex gap-2 my-1"><span class="badge bg-dark">•</span><span>${esc(t.replace(/^(?:[-*•]|(?:\(?\d+\s*[).]))\s+/, ''))}</span></div>`;
                    }
                    return `<div>${esc(l)}</div>`;
                }).join('');
            } else {
                html = esc(text).replace(/\n/g, '<br>');
            }
        }

        if (hiddenSvg) {
            html += `<div class="mt-3 text-center">${hiddenSvg}</div>`;
        }

        out.innerHTML = html || '<span class="text-muted">Tulis teks soal terlebih dahulu...</span>';
        wrap.classList.remove('d-none');
    }

    document.addEventListener('DOMContentLoaded', renderChartSvgPreview);
</script>
@endpush
