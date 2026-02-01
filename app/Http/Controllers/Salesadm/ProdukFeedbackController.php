<?php

namespace App\Http\Controllers\Salesadm;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\ProdukAdminFeedback;
use App\Models\ProdukHistory;
use App\Models\ProdukSalesRevision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdukFeedbackController extends Controller
{
    public function show(Request $request, Produk $produk)
    {
        $produk->load(['kategori']);

        $adminFeedbacks = ProdukAdminFeedback::with('admin')
            ->where('produk_id', $produk->id)
            ->latest()
            ->get();

        $salesRevisions = ProdukSalesRevision::with(['sales', 'adminFeedback'])
            ->where('produk_id', $produk->id)
            ->latest()
            ->get();

        $histories = ProdukHistory::with('user')
            ->where('produk_id', $produk->id)
            ->latest()
            ->limit(50)
            ->get();

        return view('salesadm.produk.feedback', compact('produk', 'adminFeedbacks', 'salesRevisions', 'histories'));
    }

    public function submitAdminFeedback(Request $request, Produk $produk)
    {
        $user = $request->user();
        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'catatan_evaluasi' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', 'in:pending,acc,reject'],
            'checklist' => ['nullable', 'array'],
            'checklist.*.label' => ['required_with:checklist', 'string', 'max:255'],
            'checklist.*.passed' => ['nullable'],
            'checklist.*.note' => ['nullable', 'string', 'max:500'],
        ]);

        $before = [
            'status' => $produk->status,
            'catatan_admin' => $produk->catatan_admin,
        ];

        return DB::transaction(function () use ($validated, $produk, $user, $before) {
            $checklist = $validated['checklist'] ?? null;
            if (is_array($checklist)) {
                foreach ($checklist as $k => $item) {
                    $checklist[$k]['passed'] = isset($item['passed']) ? (bool) $item['passed'] : false;
                }
            }

            $feedback = ProdukAdminFeedback::create([
                'produk_id' => $produk->id,
                'admin_id' => $user->id,
                'catatan_evaluasi' => $validated['catatan_evaluasi'] ?? null,
                'checklist' => $checklist,
            ]);

            $after = $before;

            if (($validated['status'] ?? null) !== null) {
                $produk->update([
                    'status' => $validated['status'],
                    'catatan_admin' => $validated['catatan_evaluasi'] ?? null,
                ]);

                $after['status'] = $produk->status;
                $after['catatan_admin'] = $produk->catatan_admin;
            }

            ProdukHistory::create([
                'produk_id' => $produk->id,
                'user_id' => $user->id,
                'role' => $user->role,
                'action' => 'admin_feedback',
                'before' => $before,
                'after' => $after,
                'note' => $validated['catatan_evaluasi'] ?? null,
            ]);

            return redirect()
                ->route('salesadm.produk.feedback', $produk)
                ->with('status', 'Feedback admin berhasil disimpan');
        });
    }

    public function submitSalesRevision(Request $request, Produk $produk)
    {
        $user = $request->user();
        if (!$user || $user->role !== 'salesadm') {
            abort(403);
        }

        $validated = $request->validate([
            'admin_feedback_id' => ['nullable', 'exists:produk_admin_feedbacks,id'],
            'catatan_revisi' => ['required', 'string', 'max:2000'],
            'perubahan' => ['nullable', 'array'],
            'perubahan.*.field' => ['nullable', 'string', 'max:100'],
            'perubahan.*.before' => ['nullable'],
            'perubahan.*.after' => ['nullable'],
        ]);

        $before = [
            'status' => $produk->status,
        ];

        return DB::transaction(function () use ($validated, $produk, $user, $before) {
            ProdukSalesRevision::create([
                'produk_id' => $produk->id,
                'sales_id' => $user->id,
                'admin_feedback_id' => $validated['admin_feedback_id'] ?? null,
                'catatan_revisi' => $validated['catatan_revisi'],
                'perubahan' => $validated['perubahan'] ?? null,
            ]);

            $produk->update([
                'status' => 'pending',
            ]);

            $after = [
                'status' => $produk->status,
            ];

            ProdukHistory::create([
                'produk_id' => $produk->id,
                'user_id' => $user->id,
                'role' => $user->role,
                'action' => 'sales_revision',
                'before' => $before,
                'after' => $after,
                'note' => $validated['catatan_revisi'],
            ]);

            return redirect()
                ->route('salesadm.produk.feedback', $produk)
                ->with('status', 'Revisi berhasil dikirim ke admin');
        });
    }
}
