@extends('layouts.app')
@section('title', 'Riwayat Konsultasi')
@section('page-title', 'Riwayat Konsultasi Privat')
@section('page-meta', 'Pertanyaan dan jawaban yang bersifat pribadi')

@section('content')

@if(session('success'))
  <div style="background:#d1fae5;border:1px solid #6ee7b7;color:#065f46;padding:12px 18px;border-radius:8px;margin-bottom:16px;font-size:14px;">
    ✅ {{ session('success') }}
  </div>
@endif
@if(session('error'))
  <div style="background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;padding:12px 18px;border-radius:8px;margin-bottom:16px;font-size:14px;">
    ❌ {{ session('error') }}
  </div>
@endif

@forelse($consultations as $c)
<div class="riwayat-item">
  <div class="ri-header">
    <span class="category-badge">{{ $c->category }}</span>
    <span style="font-size:11px;color:var(--text-muted);">{{ $c->created_at->format('d M Y, H:i') }}</span>
  </div>
  <div class="ri-question">{!! nl2br(e($c->question)) !!}</div>

  @if($c->file_url)
    <div style="margin-top:10px;">
      @php
        $url = $c->file_path ? asset('storage/' . $c->file_path) : ($c->file_url ? (str_starts_with($c->file_url, 'http') ? $c->file_url : asset($c->file_url)) : '');
        $ext = strtolower(pathinfo($c->file_name ?? '', PATHINFO_EXTENSION));
        $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp']);
      @endphp
      @if($isImage)
        <a href="{{ $url }}" target="_blank" rel="noopener"
           style="display:inline-block;border-radius:8px;overflow:hidden;border:1.5px solid var(--border);max-width:320px;">
          <img src="{{ $url }}" alt="{{ $c->file_name }}"
               style="max-width:100%;max-height:200px;object-fit:cover;display:block;">
        </a>
        <div style="margin-top:4px;">
          <a href="{{ $url }}" target="_blank" rel="noopener"
             style="font-size:12px;color:var(--primary);font-weight:600;text-decoration:none;">
            &#128247; Lihat gambar penuh &rarr;
          </a>
        </div>
      @else
        <a href="{{ $url }}" target="_blank" rel="noopener"
           style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;
                  background:rgba(26,58,92,0.07);border:1.5px solid var(--border);
                  border-radius:8px;font-size:12px;color:var(--primary);
                  font-weight:600;text-decoration:none;transition:background 0.2s;"
           onmouseover="this.style.background='rgba(26,58,92,0.14)'"
           onmouseout="this.style.background='rgba(26,58,92,0.07)'">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
          {{ $c->file_name ?? 'Lihat Lampiran' }}
        </a>
      @endif
    </div>
  @endif

  @if($c->status === 'answered')
    <div class="ri-answer">
      <div class="ri-answer-label">&#10003; Dijawab &mdash; {{ $c->answered_at?->format('d M Y') }}</div>
      <div class="ri-answer-text">{!! nl2br(e($c->answer)) !!}</div>
    </div>
  @else
    <div class="ri-no-answer">&#9203; Menunggu jawaban dari konsultan...</div>
    <div style="margin-top:10px;">
      <button class="btn btn-secondary btn-sm btn-edit-konsultasi"
        data-id="{{ $c->id }}"
        data-category="{{ $c->category }}"
        data-question="{{ $c->question }}">
        ✏️ Edit Konsultasi
      </button>
    </div>
  @endif
</div>
@empty
<div class="empty-state">
  <div class="icon">&#128267;</div>
  <p>Anda belum mengajukan pertanyaan</p>
  <a href="{{ route('user.consultation') }}" class="btn btn-primary" style="margin-top:16px;display:inline-flex;">Ajukan Pertanyaan &rarr;</a>
</div>
@endforelse

{{-- MODAL EDIT KONSULTASI --}}
<div id="modalEditKonsultasi" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;">
  <div style="background:var(--card-bg,#fff);border-radius:12px;padding:28px;width:100%;max-width:540px;margin:16px;box-shadow:0 8px 32px rgba(0,0,0,.18);max-height:90vh;overflow-y:auto;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;">
      <div style="font-size:16px;font-weight:700;color:var(--primary);">✏️ Edit Konsultasi</div>
      <button onclick="closeEditKonsultasi()" style="background:none;border:none;font-size:20px;cursor:pointer;color:var(--text-muted);">✕</button>
    </div>
    <form id="editKonsultasiForm" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="form-group">
        <label class="form-label">Kategori Hukum</label>
        <select class="form-control" name="category" id="editKonsultasiCategory">
          @foreach(['Pidana','Perdata','Keluarga','Ketenagakerjaan','Administrasi Negara','Bisnis','Lainnya'] as $cat)
            <option value="{{ $cat }}">{{ $cat }}</option>
          @endforeach
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Pertanyaan</label>
        <textarea class="form-control" name="question" id="editKonsultasiQuestion" style="min-height:120px;"></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Ganti Lampiran <span style="font-size:11px;color:var(--text-muted);">(opsional, kosongkan jika tidak ingin mengubah)</span></label>
        <input class="form-control" type="file" name="lampiran" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" style="padding:8px 14px;">
        <div style="font-size:11px;color:var(--text-muted);margin-top:4px;">Format: PDF, DOC, DOCX, JPG, PNG — Maks. 5MB</div>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
        <button type="button" class="btn btn-secondary" onclick="closeEditKonsultasi()">Batal</button>
        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

@endsection

@push('scripts')
<script>
  function openEditKonsultasi(id, category, question) {
    document.getElementById('editKonsultasiCategory').value = category;
    document.getElementById('editKonsultasiQuestion').value = question;
    document.getElementById('editKonsultasiForm').action = `/history/${id}`;
    document.getElementById('modalEditKonsultasi').style.display = 'flex';
  }
  function closeEditKonsultasi() {
    document.getElementById('modalEditKonsultasi').style.display = 'none';
  }

  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-edit-konsultasi').forEach(function(btn) {
      btn.addEventListener('click', function() {
        const d = this.dataset;
        openEditKonsultasi(d.id, d.category, d.question);
      });
    });
  });
</script>
@endpush