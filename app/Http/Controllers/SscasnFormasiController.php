<?php

namespace App\Http\Controllers;

use App\Models\ExamMode;
use App\Models\SubCategory;
use App\Services\SscasnFormasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class SscasnFormasiController extends Controller
{
    /**
     * Halaman Khusus Portal Informasi, Update Kebijakan & Eksplorasi Formasi SSCASN 2026–2027.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $catalog = SscasnFormasiService::catalog();
        $updates = SscasnFormasiService::updates2027();
        $filterMeta = SscasnFormasiService::filterMeta();
        $activeTarget = SscasnFormasiService::resolveUserTarget($user);

        // Statistik user untuk saran skor di halaman formasi
        $bestScore = (int) (\App\Models\Ujian::where('user_id', $user->id)->where('is_selesai', true)->max('total_score') ?? 0);

        return view('sscasn.formasi', [
            'catalog' => $catalog,
            'updates' => $updates,
            'filterMeta' => $filterMeta,
            'activeTarget' => $activeTarget,
            'bestScore' => $bestScore,
        ]);
    }

    /**
     * Simpan pilihan Target Formasi SSCASN 2027 peserta (Satu Jalur Terintegrasi)
     */
    public function selectTarget(Request $request)
    {
        $validated = $request->validate([
            'formasi_code' => 'required|string|max:80',
            'redirect_to' => 'nullable|in:dashboard,formasi',
        ]);

        $user = Auth::user();
        $assigned = SscasnFormasiService::assignTargetToUser($user, $validated['formasi_code']);

        if (!$assigned) {
            return back()->with('error', 'Data formasi tidak ditemukan dalam katalog SSCASN 2026–2027.');
        }

        $targetRoute = ($validated['redirect_to'] ?? 'dashboard') === 'formasi'
            ? route('sscasn.formasi.index')
            : route('ujian.index');

        return redirect($targetRoute)
            ->with('success', "Target Formasi SSCASN 2026–2027 dikunci ke: {$assigned['jabatan']} ({$assigned['instansi']}). Seluruh simulasi SKD/SKB/PPPK telah diselaraskan.");
    }

    /**
     * Mulai Simulasi 1-Klik langsung dari kartu Target Formasi SSCASN (Tahap SKD atau SKB/PPPK)
     */
    public function startTrack(Request $request)
    {
        $validated = $request->validate([
            'stage' => 'required|in:skd,skb,pppk',
            'paket' => 'nullable|in:A,B,C,D',
        ]);

        $user = Auth::user();
        $target = SscasnFormasiService::resolveUserTarget($user);
        $stage = strtolower($validated['stage']);
        $paket = strtoupper($validated['paket'] ?? 'D');

        $mode = Schema::hasTable('exam_modes')
            ? ExamMode::query()->where('code', $stage)->first()
            : null;

        $subCategoryId = null;
        if ($mode && in_array($stage, ['skb', 'pppk'], true) && Schema::hasTable('sub_categories')) {
            if ($target && !empty($target['sub_category_name'])) {
                $sub = SubCategory::query()
                    ->where('exam_mode_id', $mode->id)
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower($target['sub_category_name'])])
                    ->first();
                $subCategoryId = $sub?->id;
            }
            if (!$subCategoryId && $user->preferred_sub_category_id) {
                $subCategoryId = $user->preferred_sub_category_id;
            }
        }

        // Forward directly into UjianController::buatUjian with prefilled validated request parameters
        $examRequest = Request::create(route('ujian.buat'), 'POST', [
            '_token' => csrf_token(),
            'nama' => $user->name,
            'exam_mode_id' => $mode?->id,
            'sub_category_id' => $subCategoryId,
            'paket' => $paket,
            'confirm_repeat' => '1',
        ]);
        $examRequest->setUserResolver(fn () => $user);
        if ($request->hasSession()) {
            $examRequest->setLaravelSession($request->session());
        }

        return app(UjianController::class)->buatUjian($examRequest);
    }
}
