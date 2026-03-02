@extends('layouts.app')
@section('title', 'Riwayat Konsultasi')
@section('page-title', 'Riwayat Konsultasi Privat')
@section('page-meta', 'Pertanyaan dan jawaban yang bersifat pribadi')

@section('content')
@forelse($consultations as $c)
<div class="riwayat-item">
  <div class="ri-header">
    <span class="category-badge">{{ $c->category }}</span>
    <span style="font-size:11px;color:var(--text-muted);">{{ $c->created_at->format('d M Y, H:i') }}</span>
  </div>
  <div class="ri-question">{{ $c->question }}</div>

  @if($c->file_url)
    <div style="margin-top:10px;">
      @php
        $url = str_starts_with($c->file_url, 'http') ? $c->file_url : asset($c->file_url);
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
      <div class="ri-answer-text">{{ $c->answer }}</div>
    </div>
  @else
    <div class="ri-no-answer">&#9203; Menunggu jawaban dari konsultan...</div>
  @endif
</div>
@empty
<div class="empty-state">
  <div class="icon">&#128267;</div>
  <p>Anda belum mengajukan pertanyaan</p>
  <a href="{{ route('user.consultation') }}" class="btn btn-primary" style="margin-top:16px;display:inline-flex;">Ajukan Pertanyaan &rarr;</a>
</div>
@endforelse
@endsection