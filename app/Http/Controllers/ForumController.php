<?php

namespace App\Http\Controllers;

use App\Models\ForumPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ForumController extends Controller
{
    // ── GET /forum ────────────────────────────────────
    // Publik: semua user bisa lihat
    public function index(Request $request)
    {
        $query = ForumPost::with(['user', 'comments'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', "%$search%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$search%"));
            });
        }

        $posts = $query->get()->map(fn($p) => $this->format($p));

        return response()->json([
            'status' => 'success',
            'data'   => $posts,
        ]);
    }

    // ── POST /forum ───────────────────────────────────
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category' => 'required|string|in:Pidana,Perdata,Keluarga,Ketenagakerjaan,Administrasi Negara,Bisnis,Lainnya',
            'question' => 'required|string|min:10',
        ], [
            'question.min' => 'Pertanyaan minimal 10 karakter.',
            'category.in'  => 'Kategori tidak valid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $post = ForumPost::create([
            'user_id'  => auth()->id(),
            'category' => $request->category,
            'question' => $request->question,
            'status'   => 'pending',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Pertanyaan berhasil dikirim ke forum.',
            'data'    => $this->format($post->load(['user', 'comments'])),
        ], 201);
    }

    // ── POST /forum/{id}/answer ───────────────────────  [ADMIN]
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

        $post = ForumPost::findOrFail($id);
        $post->update([
            'answer'      => $request->answer,
            'status'      => 'answered',
            'answered_at' => now(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Jawaban berhasil disimpan.',
            'data'    => $this->format($post->load(['user', 'comments'])),
        ]);
    }

    // ── DELETE /forum/{id} ────────────────────────────  [ADMIN]
    public function destroy($id)
    {
        $post = ForumPost::findOrFail($id);
        $post->delete(); // comments ikut terhapus (cascade)

        return response()->json([
            'status'  => 'success',
            'message' => 'Postingan forum berhasil dihapus.',
        ]);
    }

    // ── Format output ─────────────────────────────────
    private function format(ForumPost $p): array
    {
        return [
            'id'            => $p->id,
            'user_id'       => $p->user_id,
            'name'          => $p->user->name  ?? '',
            'email'         => $p->user->email ?? '',
            'category'      => $p->category,
            'question'      => $p->question,
            'answer'        => $p->answer ?? '',
            'status'        => $p->status,
            'answered_at'   => $p->answered_at?->format('Y-m-d H:i:s'),
            'comment_count' => $p->comments->count(),
            'created_at'    => $p->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
