<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\ForumPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    // ── GET /forum/{id}/comments ──────────────────────
    public function index($postId)
    {
        $post = ForumPost::findOrFail($postId);

        $comments = $post->comments()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(fn($c) => $this->format($c));

        return response()->json([
            'status' => 'success',
            'data'   => $comments,
        ]);
    }

    // ── POST /forum/{id}/comments ─────────────────────
    public function store(Request $request, $postId)
    {
        $post = ForumPost::findOrFail($postId);

        $validator = Validator::make($request->all(), [
            'comment' => 'required|string|min:1|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $comment = Comment::create([
            'forum_post_id' => $post->id,
            'user_id'       => auth()->id(),
            'comment'       => $request->comment,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Komentar berhasil ditambahkan.',
            'data'    => $this->format($comment->load('user')),
        ], 201);
    }

    // ── DELETE /comments/{id} ─────────────────────────
    // Hanya pemilik komentar yang boleh hapus
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $user    = auth()->user();

        // Cek kepemilikan — hanya pemilik yang bisa hapus
        if ($comment->user_id !== $user->id) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Anda tidak berhak menghapus komentar ini.',
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Komentar berhasil dihapus.',
        ]);
    }

    // ── DELETE /comments/{id}/admin ───────────────────  [ADMIN]
    // Admin bisa hapus komentar siapapun
    public function adminDestroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Komentar berhasil dihapus.',
        ]);
    }

    // ── Format output ─────────────────────────────────
    private function format(Comment $c): array
    {
        return [
            'id'           => $c->id,
            'forum_post_id'=> $c->forum_post_id,
            'user_id'      => $c->user_id,
            'name'         => $c->user->name  ?? '',
            'email'        => $c->user->email ?? '',
            'comment'      => $c->comment,
            'created_at'   => $c->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
