@extends('layouts.app')
@section('title', 'Lihat Forum')
@section('page-title', 'Lihat Forum Publik')
@section('page-meta', 'Tampilan forum seperti yang dilihat pengguna')

@section('content')
<div class="section-header" style="margin-bottom:20px;">
  <div>
    <div class="section-title">🌐 Tampilan Forum Publik</div>
    <div class="section-sub">Tampilan forum persis seperti yang dilihat pengguna</div>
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
      <a href="{{ route('admin.forum.view') }}" class="btn btn-secondary btn-sm">Reset</a>
    @endif
  </form>
</div>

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
    <button class="btn btn-primary btn-sm" onclick="openForumModal({{ $p->id }}, '{{ addslashes($p->user->name ?? '') }}', '{{ addslashes($p->question) }}', '{{ $p->category }}', '{{ $p->created_at->format('d M Y') }}', `{{ addslashes($p->answer ?? '') }}`)">
      {{ $p->status==='answered' ? '✏️ Edit Jawaban' : '💬 Jawab' }}
    </button>
    <button class="btn btn-danger btn-sm" onclick="confirmDelete('{{ route('admin.forum.destroy', $p->id) }}', 'Hapus Postingan?', 'Postingan beserta semua komentarnya akan dihapus.')">Hapus</button>
  </div>

  {{-- KOMENTAR --}}
  <div class="comments-section" id="comments-{{ $p->id }}">
    @forelse($p->comments as $c)
    <div class="comment-item">
      <div class="comment-avatar">{{ strtoupper(substr($c->user->name ?? '?', 0, 1)) }}</div>
      <div class="comment-bubble">
        <div class="comment-name">
          {{ $c->user->name ?? '-' }}
          <span style="font-size:10px;color:var(--text-muted);font-weight:400;">({{ $c->user->email ?? '' }})</span>
        </div>
        <div class="comment-text">{!! nl2br(e($c->comment)) !!}</div>
        <div class="comment-date">{{ $c->created_at->format('d M Y, H:i') }}</div>
        <button class="comment-delete"
          onclick="confirmDelete('{{ route('admin.comments.destroy', $c->id) }}', 'Hapus Komentar?', 'Komentar ini akan dihapus permanen.')"
          title="Hapus">✕</button>
      </div>
    </div>
    @empty
    <p style="font-size:13px;color:var(--text-muted);text-align:center;padding:12px;">Belum ada komentar.</p>
    @endforelse
  </div>
</div>
@empty
<div class="empty-state"><div class="icon">💬</div><p>Belum ada postingan di forum</p></div>
@endforelse

@if($posts->hasPages())
<div class="pagination">{{ $posts->withQueryString()->links() }}</div>
@endif

{{-- MODAL JAWAB FORUM --}}
<div class="modal-overlay" id="modalForumJawab">
  <div class="modal">
    <div class="modal-header">
      <div><div class="modal-title">Jawab Pertanyaan Forum</div><div class="modal-subtitle" id="fmPenanya"></div></div>
      <button class="btn-close" onclick="closeModal('modalForumJawab')">✕</button>
    </div>
    <div class="modal-body">
      <div class="question-detail">
        <div class="qd-meta">
          <div class="qd-meta-item"><strong>Kategori:</strong> <span id="fmKategori"></span></div>
          <div class="qd-meta-item"><strong>Tanggal:</strong> <span id="fmTanggal"></span></div>
        </div>
        <div class="qd-text" id="fmPertanyaan"></div>
      </div>
      <form id="forumAnswerForm" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">Jawaban Konsultan</label>
          <textarea class="form-control" name="answer" id="fmJawaban" placeholder="Tuliskan jawaban di sini..." style="min-height:140px;"></textarea>
        </div>
        <div style="display:flex;gap:10px;justify-content:flex-end;">
          <button type="button" class="btn btn-secondary" onclick="closeModal('modalForumJawab')">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Jawaban</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function openForumModal(id, name, question, category, date, answer) {
  document.getElementById('fmPenanya').textContent    = name;
  document.getElementById('fmKategori').textContent   = category;
  document.getElementById('fmTanggal').textContent    = date;
  document.getElementById('fmPertanyaan').textContent = question;
  document.getElementById('fmJawaban').value          = answer || '';
  document.getElementById('forumAnswerForm').action   = `/admin/forum/${id}/answer`;
  openModal('modalForumJawab');
}
</script>
@endpush
