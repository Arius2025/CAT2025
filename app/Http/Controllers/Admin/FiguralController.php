<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamMode;
use App\Models\Soal;
use App\Services\FiguralGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class FiguralController extends Controller
{
    /**
     * Tampilkan halaman manajemen soal figural (TIU)
     */
    public function index(Request $request)
    {
        // Filter murni soal berjenis Figural / Visual (Deret Angka Pola dikecualikan via scopeOnlyFigural)
        $baseQuery = Soal::query()->onlyFigural();

        if (Schema::hasColumn('soals', 'exam_mode_id') && Schema::hasTable('exam_modes')) {
            $baseQuery->where(function ($q) {
                $q->whereNull('exam_mode_id')
                  ->orWhereHas('examMode', function ($sub) {
                      $sub->where('has_figural', true);
                  });
            });
        }

        // Statistik
        $totalTiu = (clone $baseQuery)->count();
        // Terisi gambar jika gambar_path NOT NULL
        $totalGambar = (clone $baseQuery)->whereNotNull('gambar_path')->count();
        $totalTanpaGambar = max(0, $totalTiu - $totalGambar);

        // Filter pencarian opsional
        $query = (clone $baseQuery)->orderBy('created_at', 'desc');

        if ($request->has('filter')) {
            if ($request->filter === 'ada_gambar') {
                $query->whereNotNull('gambar_path');
            } elseif ($request->filter === 'tanpa_gambar') {
                $query->whereNull('gambar_path');
            }
        }

        $soals = $query->paginate(20);
        $figuralModes = Schema::hasTable('exam_modes')
            ? ExamMode::query()->active()->where('has_figural', true)->orderBy('name')->get(['id', 'name', 'code'])
            : collect();

        return view('admin.figural_soal', compact('soals', 'totalTiu', 'totalGambar', 'totalTanpaGambar', 'figuralModes'));
    }

    /**
     * Upload / Update gambar pada soal beserta opsi A-E
     */
    public function upload(Request $request, $id)
    {
        $fields = ['gambar', 'gambar_a', 'gambar_b', 'gambar_c', 'gambar_d', 'gambar_e'];
        $rules = [];
        foreach ($fields as $f) {
            $rules[$f] = 'nullable|file|mimes:jpeg,png,jpg,svg,webp|max:2048';
        }
        
        $request->validate($rules, [
            'file'  => 'File tidak valid.',
            'mimes' => 'Format gambar harus jpeg, png, jpg, svg, atau webp.',
            'max'   => 'Ukuran gambar maksimal 2MB per file.',
        ]);

        $soal = Soal::findOrFail($id);
        $updatedData = [];
        $hasUploads = false;

        foreach ($fields as $field) {
            if ($request->hasFile($field)) {
                $dbField = $field === 'gambar' ? 'gambar_path' : $field;
                
                // Hapus gambar lama jika ada
                if ($soal->$dbField && Storage::disk('public')->exists($soal->$dbField)) {
                    Storage::disk('public')->delete($soal->$dbField);
                }

                // Simpan gambar baru
                $updatedData[$dbField] = $request->file($field)->store('soal_gambar', 'public');
                $hasUploads = true;
            }
        }

        if ($hasUploads) {
            $soal->update($updatedData);
            return back()->with('success', 'Gambar terbaru berhasil diupload.');
        }

        return back()->with('error', 'Tidak ada file gambar yang diupload.');
    }

    /**
     * Hapus semua gambar dari soal
     */
    public function destroyGambar($id)
    {
        $soal = Soal::findOrFail($id);
        $fields = ['gambar_path', 'gambar_a', 'gambar_b', 'gambar_c', 'gambar_d', 'gambar_e'];

        foreach ($fields as $f) {
            if ($soal->$f && Storage::disk('public')->exists($soal->$f)) {
                Storage::disk('public')->delete($soal->$f);
            }
        }

        $soal->update([
            'gambar_path' => null,
            'gambar_a' => null,
            'gambar_b' => null,
            'gambar_c' => null,
            'gambar_d' => null,
            'gambar_e' => null,
        ]);

        return back()->with('success', 'Semua gambar berhasil dihapus dari soal ini.');
    }

    /**
     * Generate soal figural TIU SVG otomatis secara deterministik (100% gratis, tanpa AI berbayar)
     */
    public function generateBatch(Request $request, FiguralGeneratorService $generator)
    {
        $validated = $request->validate([
            'pattern_type' => 'required|in:mixed,penalaran_matriks,serial_rotasi,analogi_figural,ketidaksamaan,pencerminan',
            'count'        => 'required|integer|min:1|max:30',
            'exam_mode_id' => 'nullable|integer|exists:exam_modes,id',
        ]);

        $created = $generator->generateBatch(
            $validated['pattern_type'],
            (int) $validated['count'],
            $validated['exam_mode_id'] ?? null
        );

        return back()->with('success', count($created) . ' soal TIU Figural SVG berhasil dibuat otomatis beserta opsi gambar A–E, kunci jawaban, dan pembahasan.');
    }

    /**
     * Hapus soal figural lama yang tidak memiliki aset gambar SVG lengkap (belum memakai fitur SVG).
     */
    public function purgeLegacy(Request $request)
    {
        $deleted = self::deleteLegacyNonSvgFiguralQuestions();

        return back()->with(
            'success',
            $deleted > 0
                ? "{$deleted} butir soal figural lama yang belum memakai gambar SVG berhasil dihapus bersih."
                : 'Tidak ditemukan soal figural lama tanpa gambar SVG yang perlu dihapus.'
        );
    }

    /**
     * Shared cleanup helper used by both FiguralController::purgeLegacy and CleanLegacyNonSvgFiguralSeeder.
     */
    public static function deleteLegacyNonSvgFiguralQuestions(): int
    {
        $ids = Soal::query()
            ->onlyFigural()
            ->where(function ($q) {
                $q->whereNull('gambar_path')
                  ->orWhere('gambar_path', '')
                  ->orWhere(function ($nonSvg) {
                      $nonSvg->where('gambar_path', 'NOT LIKE', '%.svg')
                             ->whereNull('gambar_a');
                  });
            })
            ->pluck('id')
            ->all();

        if (empty($ids)) {
            return 0;
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($ids) {
            if (Schema::hasTable('soal_audits')) {
                \Illuminate\Support\Facades\DB::table('soal_audits')->whereIn('soal_id', $ids)->delete();
            }
            if (Schema::hasTable('question_audits')) {
                \Illuminate\Support\Facades\DB::table('question_audits')->whereIn('question_id', $ids)->delete();
            }
            if (Schema::hasTable('question_update_logs')) {
                \Illuminate\Support\Facades\DB::table('question_update_logs')->whereIn('question_id', $ids)->delete();
            }
            if (Schema::hasTable('bookmarks')) {
                \Illuminate\Support\Facades\DB::table('bookmarks')->whereIn('question_id', $ids)->delete();
            }
            if (Schema::hasTable('user_soal_histories')) {
                \Illuminate\Support\Facades\DB::table('user_soal_histories')->whereIn('soal_id', $ids)->delete();
            }
            Soal::whereIn('id', $ids)->delete();
        });

        return count($ids);
    }
}
