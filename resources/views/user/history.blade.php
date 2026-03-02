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

  @if($c->status === 'answered')
    <div class="ri-answer">
      <div class="ri-answer-label">✅ Dijawab — {{ $c->answered_at?->format('d M Y') }}</div>
      <div class="ri-answer-text">{{ $c->answer }}</div>
    </div>
  @else
    <div class="ri-no-answer">⏳ Menunggu jawaban dari konsultan...</div>
  @endif
</div>
@empty
<div class="empty-state">
  <div class="icon">📭</div>
  <p>Anda belum mengajukan pertanyaan</p>
  <a href="{{ route('user.consultation') }}" class="btn btn-primary" style="margin-top:16px;display:inline-flex;">Ajukan Pertanyaan →</a>
</div>
@endforelse
@endsection
