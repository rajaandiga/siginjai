@extends('layouts.app')
@section('title', 'Konsultasi Privat')
@section('page-title', 'Konsultasi Privat')
@section('page-meta', 'Kelola semua konsultasi privat pengguna')

@section('content')
<div class="table-card">
  <div class="table-toolbar">
    <form method="GET" action="{{ route('admin.consultations') }}" style="display:flex;gap:10px;flex:1;flex-wrap:wrap;">
      <input class="search-input" type="text" name="search" placeholder="🔍 Cari nama atau pertanyaan..." value="{{ request('search') }}">
      <select class="filter-select" name="status" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="pending"  {{ request('status')==='pending'   ? 'selected':'' }}>Belum Dijawab</option>
        <option value="answered" {{ request('status')==='answered'  ? 'selected':'' }}>Sudah Dijawab</option>
      </select>
      <select class="filter-select" name="category" onchange="this.form.submit()">
        <option value="">Semua Kategori</option>
        @foreach(['Pidana','Perdata','Keluarga','Ketenagakerjaan','Administrasi Negara','Bisnis','Lainnya'] as $cat)
          <option value="{{ $cat }}" {{ request('category')===$cat ? 'selected':'' }}>{{ $cat }}</option>
        @endforeach
      </select>
      <button type="submit" class="btn btn-primary btn-sm">Cari</button>
      @if(request()->hasAny(['search','status','category']))
        <a href="{{ route('admin.consultations') }}" class="btn btn-secondary btn-sm">Reset</a>
      @endif
    </form>
  </div>

  <table>
    <thead>
      <tr><th>Nama</th><th>Tanggal</th><th>Kategori</th><th>Pertanyaan</th><th>Lampiran</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      @forelse($consultations as $c)
      @php
        // Normalisasi URL lampiran: mendukung path relatif maupun URL absolut lama
        $lampiranUrl = null;
        if ($c->file_url) {
            $lampiranUrl = str_starts_with($c->file_url, 'http')
                ? $c->file_url
                : asset($c->file_url);
        } elseif ($c->file_path) {
            $lampiranUrl = asset('storage/' . $c->file_path);
        }
      @endphp
      <tr>
        <td>
          <strong>{{ $c->user->name ?? '-' }}</strong><br>
          <span style="font-size:11px;color:var(--text-muted);">{{ $c->user->email ?? '' }}</span>
        </td>
        <td style="font-size:12px;color:var(--text-muted);">{{ $c->created_at->format('d M Y') }}</td>
        <td><span class="category-badge">{{ $c->category }}</span></td>
        <td><span class="truncate">{{ $c->question }}</span></td>
        <td style="max-width:160px;">
          @if($lampiranUrl)
            <a href="{{ $lampiranUrl }}" target="_blank"
               title="{{ $c->file_name ?? 'Lampiran' }}"
               style="display:inline-flex;align-items:center;gap:5px;max-width:100%;font-size:12px;color:var(--primary);font-weight:600;text-decoration:none;overflow:hidden;">
              <span style="flex-shrink:0;">📎</span>
              <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $c->file_name ?? 'Lihat' }}</span>
            </a>
          @else
            <span style="font-size:12px;color:var(--text-light);">—</span>
          @endif
        </td>
        <td>
          <span class="badge {{ $c->status === 'answered' ? 'badge-answered' : 'badge-pending' }}">
            {{ $c->status === 'answered' ? '✓ Terjawab' : '⏳ Pending' }}
          </span>
        </td>
        <td style="white-space:nowrap;">
          <button class="btn btn-primary btn-sm btn-answer-modal"
            data-id="{{ $c->id }}"
            data-name="{{ $c->user->name ?? '' }}"
            data-question="{{ $c->question }}"
            data-category="{{ $c->category }}"
            data-date="{{ $c->created_at->format('d M Y') }}"
            data-answer="{{ $c->answer ?? '' }}"
            data-file-url="{{ $lampiranUrl ?? '' }}"
            data-file-name="{{ $c->file_name ?? '' }}">
            {{ $c->status === 'answered' ? '✏️ Edit' : '💬 Jawab' }}
          </button>
          <button class="btn btn-danger btn-sm"
            onclick="confirmDelete(
              '{{ route('admin.consultations.destroy', $c->id) }}',
              'Hapus Konsultasi?',
              'Konsultasi dari {{ addslashes($c->user->name ?? 'pengguna ini') }} akan dihapus permanen.'
            )">Hapus</button>
        </td>
      </tr>
      @empty
      <tr><td colspan="7"><div class="empty-state"><div class="icon">📭</div><p>Belum ada konsultasi masuk</p></div></td></tr>
      @endforelse
    </tbody>
  </table>

  @if($consultations->hasPages())
  <div style="padding:16px;">{{ $consultations->withQueryString()->links() }}</div>
  @endif
</div>

{{-- MODAL JAWAB --}}
<div class="modal-overlay" id="modalJawab">
  <div class="modal">
    <div class="modal-header">
      <div>
        <div class="modal-title">Jawab Konsultasi Privat</div>
        <div class="modal-subtitle" id="mPenanya"></div>
      </div>
      <button class="btn-close" onclick="closeModal('modalJawab')">✕</button>
    </div>
    <div class="modal-body">
      <div class="question-detail">
        <div class="qd-meta">
          <div class="qd-meta-item"><strong>Tanggal:</strong> <span id="mTanggal"></span></div>
          <div class="qd-meta-item"><strong>Kategori:</strong> <span id="mKategori"></span></div>
        </div>
        <div class="qd-text" id="mPertanyaan"></div>
        <div id="mFile" style="margin-top:10px;"></div>
      </div>
      <form id="answerForm" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label">Jawaban</label>
          <textarea class="form-control" name="answer" id="mJawaban"
                    placeholder="Tuliskan jawaban hukum di sini..."
                    style="min-height:140px;"></textarea>
        </div>
        <div style="display:flex;gap:10px;justify-content:flex-end;">
          <button type="button" class="btn btn-secondary" onclick="closeModal('modalJawab')">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Jawaban</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function openAnswerModal(id, name, question, category, date, answer, fileUrl, fileName) {
  document.getElementById('mPenanya').textContent    = name;
  document.getElementById('mTanggal').textContent    = date;
  document.getElementById('mKategori').textContent   = category;
  document.getElementById('mPertanyaan').textContent = question;
  document.getElementById('mJawaban').value          = answer || '';
  document.getElementById('answerForm').action       = `/admin/consultations/${id}/answer`;
  document.getElementById('mFile').innerHTML = fileUrl
    ? `<a href="${fileUrl}" target="_blank" title="${fileName || 'Lampiran'}"
          style="display:inline-flex;align-items:center;gap:6px;padding:5px 12px;
                 background:rgba(26,58,92,0.08);border-radius:6px;font-size:12px;
                 color:var(--primary);font-weight:600;text-decoration:none;
                 max-width:100%;overflow:hidden;">
          <span style="flex-shrink:0;">📎</span>
          <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${fileName || 'Lihat Lampiran'}</span>
       </a>` : '';
  openModal('modalJawab');
}

document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.btn-answer-modal').forEach(function(btn) {
    btn.addEventListener('click', function() {
      const d = this.dataset;
      openAnswerModal(d.id, d.name, d.question, d.category, d.date, d.answer, d.fileUrl, d.fileName);
    });
  });
});
</script>
@endpush