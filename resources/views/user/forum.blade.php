@extends('layouts.app')
@section('title', 'Forum Publik')
@section('page-title', 'Forum Publik')
@section('page-meta', 'Tanya jawab yang bisa dilihat semua pengguna')

@section('content')
{{-- FORM BUAT PERTANYAAN --}}
<div class="table-card" style="margin-bottom:24px;border-radius:var(--radius-lg);">
  <div style="padding:20px 24px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:12px;">
      <div style="width:40px;height:40px;background:linear-gradient(135deg,#1e8a5e,#156846);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;">💬</div>
      <div>
        <div style="font-size:15px;font-weight:700;color:var(--primary);">Ajukan Pertanyaan ke Forum</div>
        <div style="font-size:12px;color:var(--text-muted);">Pertanyaan akan terlihat oleh semua pengguna</div>
      </div>
    </div>
    <button class="btn btn-success" onclick="toggleForumForm()" id="toggleBtn">✏️ Buat Pertanyaan</button>
  </div>

  <div id="forumFormBody" style="display:none;padding:0 24px 24px;border-top:1px solid var(--border);margin-top:4px;padding-top:20px;">
    <form method="POST" action="{{ route('user.forum.store') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Kategori Hukum</label>
        <select class="form-control {{ $errors->has('category') ? 'is-invalid':'' }}" name="category">
          <option value="">-- Pilih Kategori --</option>
          @foreach(['Pidana','Perdata','Keluarga','Ketenagakerjaan','Administrasi Negara','Bisnis','Lainnya'] as $cat)
            <option value="{{ $cat }}" {{ old('category')===$cat ? 'selected':'' }}>{{ $cat }}</option>
          @endforeach
        </select>
        @error('category')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Pertanyaan Anda</label>
        <textarea class="form-control {{ $errors->has('question') ? 'is-invalid':'' }}" name="question" placeholder="Tuliskan pertanyaan hukum Anda..." style="min-height:100px;">{{ old('question') }}</textarea>
        @error('question')<div class="form-error">{{ $message }}</div>@enderror
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;">
        <button type="button" class="btn btn-secondary" onclick="toggleForumForm()">Batal</button>
        <button type="submit" class="btn btn-primary">📤 Kirim ke Forum</button>
      </div>
    </form>
  </div>
</div>

{{-- FILTER --}}
<div class="section-header">
  <div>
    <div class="section-title">💬 Semua Pertanyaan</div>
    <div class="section-sub">{{ $posts->total() }} pertanyaan di forum</div>
  </div>
  <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
    <input class="search-input" type="text" name="search" placeholder="🔍 Cari..." style="width:180px;" value="{{ request('search') }}">
    <select class="filter-select" name="category" onchange="this.form.submit()">
      <option value="">Semua Kategori</option>
      @foreach(['Pidana','Perdata','Keluarga','Ketenagakerjaan','Administrasi Negara','Bisnis','Lainnya'] as $cat)
        <option value="{{ $cat }}" {{ request('category')===$cat ? 'selected':'' }}>{{ $cat }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Cari</button>
    @if(request()->hasAny(['search','category']))
      <a href="{{ route('user.forum') }}" class="btn btn-secondary btn-sm">Reset</a>
    @endif
  </form>
</div>

{{-- LIST FORUM --}}
@forelse($posts as $p)
<div class="forum-item">
  <div class="forum-meta">
    <span class="forum-category">{{ $p->category }}</span>
    <span class="{{ $p->status==='answered' ? 'forum-status-answered' : 'forum-status-pending' }}">
      {{ $p->status==='answered' ? '✓ Terjawab' : '⏳ Menunggu' }}
    </span>
    <span class="forum-asker">👤 <strong>{{ $p->user->name ?? '-' }}</strong></span>
    <span class="forum-date">📅 {{ $p->created_at->format('d M Y') }}</span>
  </div>

  <div class="forum-question">{!! nl2br(e($p->question)) !!}</div>

  @if($p->status === 'answered')
    <div class="forum-answer-box">
      <div class="forum-answer-label">✅ Jawaban Konsultan — {{ $p->answered_at?->format('d M Y') }}</div>
      <div class="forum-answer-text">{!! nl2br(e($p->answer)) !!}</div>
    </div>
  @else
    <div class="forum-pending-box">⏳ Pertanyaan ini sedang menunggu jawaban dari konsultan.</div>
  @endif

  <div class="forum-actions">
    <button class="btn-toggle-comments" onclick="toggleComments({{ $p->id }})">
      💬 Komentar ({{ $p->comments->count() }})
    </button>
    @if($p->user_id === session('user.id') && $p->status === 'pending')
      <button class="btn btn-secondary btn-sm btn-edit-forum"
        data-id="{{ $p->id }}"
        data-category="{{ $p->category }}"
        data-question="{{ $p->question }}">
        ✏️ Edit
      </button>
    @endif
  </div>

  {{-- KOMENTAR --}}
  <div class="comments-section" id="comments-{{ $p->id }}">
    @forelse($p->comments as $c)
    <div class="comment-item">
      <div class="comment-avatar">{{ strtoupper(substr($c->user->name ?? '?', 0, 1)) }}</div>
      <div class="comment-bubble">
        <div class="comment-name">{{ $c->user->name ?? '-' }}</div>
        <div class="comment-text">{!! nl2br(e($c->comment)) !!}</div>
        <div class="comment-date">{{ $c->created_at->format('d M Y, H:i') }}</div>
        @if($c->user_id === session('user.id'))
          <button class="comment-delete"
            onclick="confirmDelete('{{ route('user.forum.comment.destroy', $c->id) }}', 'Hapus Komentar?', 'Komentar Anda akan dihapus permanen.')"
            title="Hapus">✕</button>
        @endif
      </div>
    </div>
    @empty
    <p style="font-size:13px;color:var(--text-muted);text-align:center;padding:12px;">Belum ada komentar. Jadilah yang pertama!</p>
    @endforelse

    {{-- FORM KOMENTAR --}}
    <form method="POST" action="{{ route('user.forum.comment', $p->id) }}" class="comment-form">
      @csrf
      <textarea class="comment-input" name="comment" placeholder="Tulis komentar Anda..." rows="1" oninput="this.style.height='auto';this.style.height=this.scrollHeight+'px'"></textarea>
      <button type="submit" class="btn btn-primary btn-sm">Kirim</button>
    </form>
  </div>
</div>
@empty
<div class="empty-state"><div class="icon">💬</div><p>Belum ada pertanyaan di forum. Jadilah yang pertama!</p></div>
@endforelse

@if($posts->hasPages())
<div class="pagination">{{ $posts->withQueryString()->links() }}</div>
@endif

{{-- MODAL EDIT PERTANYAAN --}}
<div id="modalEditForum" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;">
  <div style="background:var(--card-bg,#fff);border-radius:12px;padding:28px;width:100%;max-width:520px;margin:16px;box-shadow:0 8px 32px rgba(0,0,0,.18);">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;">
      <div style="font-size:16px;font-weight:700;color:var(--primary);">✏️ Edit Pertanyaan</div>
      <button onclick="closeEditModal()" style="background:none;border:none;font-size:20px;cursor:pointer;color:var(--text-muted);">✕</button>
    </div>
    <form id="editForm" method="POST">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label class="form-label">Kategori Hukum</label>
        <select class="form-control" name="category" id="editCategory">
          @foreach(['Pidana','Perdata','Keluarga','Ketenagakerjaan','Administrasi Negara','Bisnis','Lainnya'] as $cat)
            <option value="{{ $cat }}">{{ $cat }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Pertanyaan Anda</label>
        <textarea class="form-control" name="question" id="editQuestion" style="min-height:120px;"></textarea>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;">
        <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Batal</button>
        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

@endsection

@push('scripts')
<script>
  let formOpen = false;
  function toggleForumForm() {
    formOpen = !formOpen;
    document.getElementById('forumFormBody').style.display = formOpen ? 'block' : 'none';
    document.getElementById('toggleBtn').textContent = formOpen ? '✕ Tutup' : '✏️ Buat Pertanyaan';
    document.getElementById('toggleBtn').style.background = formOpen ? 'var(--text-muted)' : '';
  }

  // Auto-buka form jika ada error validasi
  @if($errors->any()) toggleForumForm(); @endif

  function openEditModal(id, category, question) {
    document.getElementById('editCategory').value = category;
    document.getElementById('editQuestion').value = question;
    document.getElementById('editForm').action = `/forum/${id}`;
    document.getElementById('modalEditForum').style.display = 'flex';
  }

  function closeEditModal() {
    document.getElementById('modalEditForum').style.display = 'none';
  }

  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-edit-forum').forEach(function(btn) {
      btn.addEventListener('click', function() {
        const d = this.dataset;
        openEditModal(d.id, d.category, d.question);
      });
    });
  });
</script>
@endpush