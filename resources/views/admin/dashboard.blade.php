@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-meta', 'Panel administrasi SIGINJAI')

@section('content')
<div class="stats-grid">
  <div class="stat-card total">
    <div class="sc-icon">📝</div>
    <div class="sc-num">{{ $total }}</div>
    <div class="sc-label">Total Konsultasi Privat</div>
    <div class="sc-bar"></div>
  </div>
  <div class="stat-card answered">
    <div class="sc-icon">✅</div>
    <div class="sc-num">{{ $answered }}</div>
    <div class="sc-label">Terjawab</div>
    <div class="sc-bar"></div>
  </div>
  <div class="stat-card pending">
    <div class="sc-icon">⏳</div>
    <div class="sc-num">{{ $pending }}</div>
    <div class="sc-label">Belum Terjawab</div>
    <div class="sc-bar"></div>
  </div>
</div>

<div class="table-card">
  <div style="padding:20px 20px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
    <div>
      <div class="section-title">Konsultasi Privat Terbaru</div>
      <div class="section-sub">5 konsultasi terbaru yang masuk</div>
    </div>
    <a href="{{ route('admin.consultations') }}" class="btn btn-secondary btn-sm">Lihat Semua →</a>
  </div>
  <table>
    <thead>
      <tr><th>Nama</th><th>Kategori</th><th>Pertanyaan</th><th>Status</th><th>Tanggal</th></tr>
    </thead>
    <tbody>
      @forelse($recent as $c)
      <tr>
        <td><strong>{{ $c->user->name ?? '-' }}</strong></td>
        <td><span class="category-badge">{{ $c->category }}</span></td>
        <td><span class="truncate">{{ $c->question }}</span></td>
        <td>
          <span class="badge {{ $c->status === 'answered' ? 'badge-answered' : 'badge-pending' }}">
            {{ $c->status === 'answered' ? '✓ Terjawab' : '⏳ Pending' }}
          </span>
        </td>
        <td style="font-size:12px;color:var(--text-muted);">{{ $c->created_at->format('d M Y') }}</td>
      </tr>
      @empty
      <tr><td colspan="5" style="text-align:center;padding:32px;color:var(--text-muted);">Belum ada konsultasi</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
