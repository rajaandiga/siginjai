@extends('layouts.app')
@section('title', 'Konsultasi Hukum')
@section('page-title', 'Konsultasi Hukum')
@section('page-meta', 'Sampaikan pertanyaan hukum Anda secara privat')

@section('content')

{{-- INFO BANNER --}}
<div class="info-banner">
  <div>
    <div class="title">⚖️ Layanan Konsultasi Hukum Privat</div>
    <div class="sub">Pertanyaan Anda dijaga kerahasiaannya dan hanya dapat diakses oleh konsultan hukum kami.</div>
  </div>
  <a href="{{ route('user.history') }}" class="btn-banner">Riwayat Saya →</a>
</div>

{{-- FORM KONSULTASI --}}
<div class="input-card">
  <div class="input-card-header">
    <div class="input-card-icon">✍️</div>
    <div>
      <div class="input-card-title">Form Konsultasi Hukum</div>
      <div class="input-card-sub">Isi formulir di bawah dengan lengkap dan jelas</div>
    </div>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger">
      ❌ {{ $errors->first() }}
    </div>
  @endif

  <form method="POST" action="{{ route('user.consultation.store') }}" enctype="multipart/form-data">
    @csrf

    {{-- KATEGORI --}}
    <div class="form-group">
      <label class="form-label">Kategori Hukum <span style="color:var(--danger);">*</span></label>
      <select class="form-control {{ $errors->has('category') ? 'is-invalid' : '' }}" name="category" required>
        <option value="" disabled {{ old('category') ? '' : 'selected' }}>— Pilih kategori —</option>
        @foreach(['Pidana','Perdata','Keluarga','Ketenagakerjaan','Administrasi Negara','Bisnis','Lainnya'] as $cat)
          <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
        @endforeach
      </select>
      @error('category')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    {{-- URAIAN PERTANYAAN --}}
    <div class="form-group">
      <label class="form-label">Uraian Pertanyaan <span style="color:var(--danger);">*</span></label>
      <textarea class="form-control {{ $errors->has('question') ? 'is-invalid' : '' }}"
                name="question"
                placeholder="Uraikan pertanyaan atau permasalahan hukum Anda secara lengkap dan terperinci..."
                style="min-height:150px;" required>{{ old('question') }}</textarea>
      @error('question')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    {{-- LAMPIRAN --}}
    <div class="form-group">
      <label class="form-label">Form Konsultasi Hukum / Lampiran</label>

      {{-- Catatan lampiran --}}
      <div style="background:linear-gradient(135deg,rgba(26,58,92,0.05),rgba(26,58,92,0.02));border:1px dashed rgba(26,58,92,0.25);border-radius:10px;padding:14px 16px;margin-bottom:12px;">
        <div style="display:flex;align-items:flex-start;gap:10px;">
          <span style="font-size:18px;flex-shrink:0;margin-top:1px;">📎</span>
          <div>
            <div style="font-size:13px;font-weight:600;color:var(--primary);margin-bottom:6px;">Petunjuk Pengiriman Lampiran</div>
            <ul style="font-size:12px;color:var(--text-muted);line-height:1.8;padding-left:16px;margin:0;">
              <li>Format yang diterima: <strong style="color:var(--text);">PDF, DOC, DOCX, JPG, JPEG, PNG</strong></li>
              <li>Ukuran maksimal per file: <strong style="color:var(--text);">5 MB</strong></li>
              <li>Apabila memiliki lebih dari satu dokumen, <strong style="color:var(--text);">gabungkan seluruh berkas menjadi satu file PDF</strong> sebelum diunggah agar konsultan dapat meninjau secara menyeluruh.</li>
              <li>Pastikan dokumen terbaca dengan jelas dan tidak terpotong.</li>
            </ul>
          </div>
        </div>
      </div>

      <input class="form-control {{ $errors->has('lampiran') ? 'is-invalid' : '' }}"
             type="file"
             name="lampiran"
             accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
             style="padding:8px 14px;">
      @error('lampiran')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;font-size:15px;justify-content:center;">
      📤 Kirim Konsultasi
    </button>
  </form>
</div>

@endsection