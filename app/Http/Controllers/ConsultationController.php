<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ConsultationController extends Controller
{
    // ── GET /consultations ────────────────────────────
    // User: hanya miliknya sendiri
    // Admin: semua konsultasi
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Consultation::with('user')
            ->orderBy('created_at', 'desc');

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        // Filter opsional (untuk admin)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', "%$search%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$search%"));
            });
        }

        $consultations = $query->get()->map(fn($c) => $this->format($c));

        return response()->json([
            'status' => 'success',
            'data'   => $consultations,
        ]);
    }

    // ── POST /consultations ───────────────────────────
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category' => 'required|string|in:Pidana,Perdata,Keluarga,Ketenagakerjaan,Administrasi Negara,Bisnis,Lainnya',
            'question' => 'required|string|min:10',
            'file_url' => 'nullable|url',
            'file_name'=> 'nullable|string|max:255',
        ], [
            'question.min'      => 'Pertanyaan minimal 10 karakter.',
            'category.in'       => 'Kategori tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $consultation = Consultation::create([
            'user_id'   => auth()->id(),
            'category'  => $request->category,
            'question'  => $request->question,
            'file_url'  => $request->file_url,
            'file_name' => $request->file_name,
            'status'    => 'pending',
        ]);

        // Kirim notif ke admin (opsional, atur di .env)
        try {
            $adminEmail = config('app.admin_email');
            if ($adminEmail) {
                Mail::raw(
                    "Konsultasi baru dari {$consultation->user->name}:\n\n{$consultation->question}",
                    fn($m) => $m->to($adminEmail)->subject('[SIGINJAI] Konsultasi Baru - '.$consultation->category)
                );
            }
        } catch (\Exception $e) {
            \Log::warning('[Email] Gagal kirim notif admin: '.$e->getMessage());
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Konsultasi berhasil dikirim.',
            'data'    => $this->format($consultation->load('user')),
        ], 201);
    }

    // ── POST /consultations/{id}/answer ──────────────  [ADMIN]
    public function answer(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'answer' => 'required|string|min:5',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $consultation = Consultation::findOrFail($id);
        $consultation->update([
            'answer'      => $request->answer,
            'status'      => 'answered',
            'answered_at' => now(),
        ]);

        // Kirim email ke user
        try {
            Mail::raw(
                "Halo {$consultation->user->name},\n\nPertanyaan Anda:\n{$consultation->question}\n\nJawaban:\n{$request->answer}\n\nTerima kasih,\nTim SIGINJAI",
                fn($m) => $m->to($consultation->user->email)
                            ->subject('[SIGINJAI] Konsultasi Anda Telah Dijawab')
            );
        } catch (\Exception $e) {
            \Log::warning('[Email] Gagal kirim jawaban ke user: '.$e->getMessage());
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Jawaban berhasil disimpan.',
            'data'    => $this->format($consultation->load('user')),
        ]);
    }

    // ── DELETE /consultations/{id} ────────────────────  [ADMIN]
    public function destroy($id)
    {
        $consultation = Consultation::findOrFail($id);
        $consultation->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Konsultasi berhasil dihapus.',
        ]);
    }

    // ── GET /stats ────────────────────────────────────  [ADMIN]
    public function stats()
    {
        $total    = Consultation::count();
        $answered = Consultation::where('status', 'answered')->count();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'total'    => $total,
                'answered' => $answered,
                'pending'  => $total - $answered,
            ],
        ]);
    }

    // ── Format output ─────────────────────────────────
    private function format(Consultation $c): array
    {
        return [
            'id'          => $c->id,
            'user_id'     => $c->user_id,
            'name'        => $c->user->name  ?? '',
            'email'       => $c->user->email ?? '',
            'category'    => $c->category,
            'question'    => $c->question,
            'answer'      => $c->answer ?? '',
            'file_name'   => $c->file_name ?? '',
            'file_url'    => $c->file_url  ?? '',
            'status'      => $c->status,
            'answered_at' => $c->answered_at?->format('Y-m-d H:i:s'),
            'created_at'  => $c->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
