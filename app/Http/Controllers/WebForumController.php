<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\ForumPost;
use Illuminate\Http\Request;

class WebForumController extends Controller
{
    // ── Admin ───────────────────────────────────────
    public function adminIndex(Request $request)
    {
        $query = ForumPost::with(['user','comments'])->latest();
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('question','like',"%$s%")
                ->orWhereHas('user', fn($u) => $u->where('name','like',"%$s%")));
        }
        $posts = $query->paginate(20);
        return view('admin.forum', compact('posts'));
    }

    public function adminView(Request $request)
    {
        $query = ForumPost::with(['user','comments.user'])->latest();
        if ($request->filled('category')) $query->where('category', $request->category);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('question','like',"%$s%")
                ->orWhereHas('user', fn($u) => $u->where('name','like',"%$s%")));
        }
        $posts = $query->paginate(10);
        return view('admin.forum-view', compact('posts'));
    }

    public function answer(Request $request, $id)
    {
        $request->validate(['answer' => 'required|string|min:5']);
        ForumPost::findOrFail($id)->update(['answer' => $request->answer, 'status' => 'answered', 'answered_at' => now()]);
        return back()->with('success', 'Jawaban berhasil disimpan.');
    }

    public function destroy($id)
    {
        ForumPost::findOrFail($id)->delete();
        return back()->with('success', 'Postingan berhasil dihapus.');
    }

    public function destroyComment($id)
    {
        Comment::findOrFail($id)->delete();
        return back()->with('success', 'Komentar berhasil dihapus.');
    }

    // ── User ────────────────────────────────────────
    public function userIndex(Request $request)
    {
        $query = ForumPost::with(['user','comments'])->latest();
        if ($request->filled('category')) $query->where('category', $request->category);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('question','like',"%$s%")
                ->orWhereHas('user', fn($u) => $u->where('name','like',"%$s%")));
        }
        $posts = $query->paginate(10);
        return view('user.forum', compact('posts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'question' => 'required|string|min:10',
        ], ['question.min' => 'Pertanyaan minimal 10 karakter.']);

        ForumPost::create([
            'user_id'  => session('user.id'),
            'category' => $request->category,
            'question' => $request->question,
            'status'   => 'pending',
        ]);

        return back()->with('success', 'Pertanyaan berhasil dikirim ke forum!');
    }

    public function storeComment(Request $request, $id)
    {
        $request->validate(['comment' => 'required|string|min:1']);
        Comment::create([
            'forum_post_id' => $id,
            'user_id'       => session('user.id'),
            'comment'       => $request->comment,
        ]);
        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function destroyOwnComment($id)
    {
        $comment = Comment::findOrFail($id);
        if ($comment->user_id !== session('user.id')) abort(403);
        $comment->delete();
        return back()->with('success', 'Komentar berhasil dihapus.');
    }

    public function update(Request $request, $id)
    {
        $post = ForumPost::findOrFail($id);

        // Hanya pemilik yang bisa edit
        if ($post->user_id !== session('user.id')) abort(403);

        // Tidak bisa edit jika sudah dijawab
        if ($post->status === 'answered') {
            return back()->with('error', 'Pertanyaan yang sudah dijawab tidak dapat diedit.');
        }

        $request->validate([
            'category' => 'required|string',
            'question' => 'required|string|min:10',
        ], ['question.min' => 'Pertanyaan minimal 10 karakter.']);

        $post->update([
            'category' => $request->category,
            'question' => $request->question,
        ]);

        return back()->with('success', 'Pertanyaan berhasil diperbarui.');
    }
}