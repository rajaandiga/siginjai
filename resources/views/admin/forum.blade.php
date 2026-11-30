@extends('layouts.app')
@section('title', 'Kelola Forum')
@section('page-title', 'Kelola Forum Publik')
@section('page-meta', 'Jawab dan kelola postingan forum')

@section('content')
<div class="table-card">
  <div class="table-toolbar">
    <form method="GET" style="display:flex;gap:10px;flex:1;flex-wrap:wrap;">
      <input class="search-input" type="text" name="search" placeholder="🔍 Cari pertanyaan forum..." value="{{ request('search') }}">
      <select class="filter-select" name="status" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="pending"  {{ request('status')==='pending'  ? 'selected':'' }}>Belum Dijawab</option>
        <option value="answered" {{ request('status')==='answered' ? 'selected':'' }}>Sudah Dijawab</option>
      </select>
      <button type="submit" class="btn btn-primary btn-sm">Cari</button>
      @if(request()->hasAny(['search','status']))
        <a href="{{ route('admin.forum') }}" class="btn btn-secondary btn-sm">Reset</a>
      @endif
    </form>
  </div>

  <table>
    <thead>
      <tr><th>Nama</th><th>Tanggal</th><th>Kategori</th><th>Pertanyaan</th><th>Komentar</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      @forelse($posts as $p)
      <tr>
        <td><strong>{{ $p->user->name ?? '-' }}</strong></td>
        <td style="font-size:12px;color:var(--text-muted);">{{ $p->created_at->format('d M Y') }}</td>
        <td><span class="category-badge">{{ $p->category }}</span></td>
        <td><span class="truncate">{{ $p->question }}</span></td>
        <td style="text-align:center;">{{ $p->comments->count() }}</td>
        <td><span class="badge {{ $p->status==='answered' ? 'badge-answered' : 'badge-pending' }}">{{ $p->status==='answered' ? '✓ Terjawab' : '⏳ Pending' }}</span></td>
        <td style="white-space:nowrap;">
          <button class="btn btn-primary btn-sm btn-forum-modal"
            data-id="{{ $p->id }}"
            data-name="{{ $p->user->name ?? '' }}"
            data-question="{{ $p->question }}"
            data-category="{{ $p->category }}"
            data-date="{{ $p->created_at->format('d M Y') }}"
            data-answer="{{ $p->answer ?? '' }}">
            {{ $p->status==='answered' ? '✏️ Edit' : '💬 Jawab' }}
          </button>
          <button class="btn btn-danger btn-sm" onclick="confirmDelete('{{ route('admin.forum.destroy', $p->id) }}', 'Hapus Postingan?', 'Postingan beserta semua komentarnya akan dihapus.')">Hapus</button>
        </td>
      </tr>
      @empty
      <tr><td colspan="7"><div class="empty-state"><div class="icon">💬</div><p>Belum ada postingan forum</p></div></td></tr>
      @endforelse
    </tbody>
  </table>

  @if($posts->hasPages())
  <div style="padding:16px;">{{ $posts->withQueryString()->links() }}</div>
  @endif
</div>

{{-- MODAL JAWAB FORUM --}}
<div class="modal-overlay" id="modalForumJawab">
  <div class="modal">
    <div class="modal-header">
      <div>
        <div class="modal-title">Jawab Pertanyaan Forum</div>
        <div class="modal-subtitle" id="fmPenanya"></div>
      </div>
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

document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.btn-forum-modal').forEach(function(btn) {
    btn.addEventListener('click', function() {
      const d = this.dataset;
      openForumModal(d.id, d.name, d.question, d.category, d.date, d.answer);
    });
  });
});
</script>
@endpush
