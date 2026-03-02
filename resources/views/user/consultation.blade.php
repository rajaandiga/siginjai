@extends('layouts.app')
@section('title', 'Input Pertanyaan')
@section('page-title', 'Input Pertanyaan')
@section('page-meta', 'Konsultasikan permasalahan hukum Anda')

@push('styles')
<style>
  .file-upload-zone {
    border: 2px dashed var(--border);
    border-radius: 10px;
    padding: 28px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
    background: var(--surface);
    user-select: none;
  }
  .file-upload-zone:hover,
  .file-upload-zone.drag-over {
    border-color: var(--primary-light);
    background: rgba(45,95,138,0.04);
  }
  .fuz-icon { font-size: 36px; margin-bottom: 10px; line-height: 1; }
  .fuz-text { font-size: 14px; color: var(--text-muted); }
  .fuz-text strong { color: var(--primary); }
  .fuz-sub  { font-size: 12px; color: var(--text-light); margin-top: 4px; }
  .file-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    background: var(--surface);
    border-radius: 8px;
    border: 1px solid var(--border);
  }
  .file-item-icon   { font-size: 20px; flex-shrink: 0; }
  .file-item-name   { font-size: 13px; font-weight: 600; color: var(--text); flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .file-item-size   { font-size: 11px; color: var(--text-muted); white-space: nowrap; }
  .file-item-remove { background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 16px; padding: 2px 6px; border-radius: 4px; line-height: 1; }
  .file-item-remove:hover { color: var(--danger); background: rgba(192,57,43,0.08); }
</style>
@endpush

@section('content')
<div class="info-banner">
  <div>
    <div class="title">💡 Cek Forum dulu sebelum bertanya!</div>
    <div class="sub">Pertanyaanmu mungkin sudah dijawab di Forum Publik</div>
  </div>
  <a href="{{ route('user.forum') }}" class="btn-banner">Lihat Forum →</a>
</div>

<div class="input-card">
  <div class="input-card-header">
    <div class="input-card-icon">⚖️</div>
    <div>
      <div class="input-card-title">Konsultasi Hukum Privat</div>
      <div class="input-card-sub">Pertanyaan & jawaban bersifat pribadi — hanya Anda dan konsultan yang bisa melihat</div>
    </div>
  </div>

  {{-- ✅ PERBAIKAN 1: tambah enctype="multipart/form-data" agar file bisa dikirim --}}
  <form method="POST" action="{{ route('user.consultation.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
      <label class="form-label">Nama Lengkap</label>
      <input class="form-control" type="text" value="{{ session('user.name') }}" readonly style="background:var(--surface);">
    </div>

    <div class="form-group">
      <label class="form-label">Kategori Hukum</label>
      <select class="form-control {{ $errors->has('category') ? 'is-invalid' : '' }}" name="category">
        <option value="">-- Pilih Kategori --</option>
        @foreach(['Pidana','Perdata','Keluarga','Ketenagakerjaan','Administrasi Negara','Bisnis','Lainnya'] as $cat)
          <option value="{{ $cat }}" {{ old('category')===$cat ? 'selected':'' }}>{{ $cat }}</option>
        @endforeach
      </select>
      @error('category')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label class="form-label">Uraian Pertanyaan</label>
      <textarea class="form-control {{ $errors->has('question') ? 'is-invalid' : '' }}" name="question"
        placeholder="Tuliskan pertanyaan atau permasalahan hukum Anda secara jelas dan detail..."
        style="min-height:160px;">{{ old('question') }}</textarea>
      @error('question')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    {{-- ✅ PERBAIKAN 2: tambah input file --}}
    <div class="form-group">
      <label class="form-label">Lampiran <span style="font-weight:400;color:var(--text-light);">(Opsional)</span></label>
      <div class="file-upload-zone" id="dropZone" onclick="document.getElementById('fileInput').click()">
        {{-- ✅ PENTING: name="lampiran" harus sama persis dengan $request->file('lampiran') di controller --}}
        <input type="file" name="lampiran" id="fileInput"
          accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
          style="display:none;"
          onchange="handleFileSelect(this)">
        <div class="fuz-icon">📎</div>
        <div class="fuz-text" id="fuzText">Klik untuk pilih file atau seret ke sini</div>
        <div class="fuz-sub">PDF, DOC, DOCX, JPG, PNG — Maks. 5MB</div>
      </div>

      {{-- Preview file yang dipilih --}}
      <div id="filePreview" style="display:none;margin-top:10px;">
        <div class="file-item">
          <span class="file-item-icon" id="fileIcon">📎</span>
          <span class="file-item-name" id="fileName"></span>
          <span class="file-item-size" id="fileSize"></span>
          <button type="button" class="file-item-remove" onclick="clearFile()">✕</button>
        </div>
      </div>

      @error('lampiran')<div class="form-error">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="btn btn-primary" style="padding:13px 28px;font-size:15px;">
      Kirim Pertanyaan Privat →
    </button>
  </form>
</div>
@endsection

@push('scripts')
<script>
  // Drag & drop support
  const dropZone = document.getElementById('dropZone');

  dropZone.addEventListener('dragover', function(e) {
    e.preventDefault();
    dropZone.style.borderColor = 'var(--primary-light)';
    dropZone.style.background  = 'rgba(45,95,138,0.04)';
  });
  dropZone.addEventListener('dragleave', function() {
    dropZone.style.borderColor = '';
    dropZone.style.background  = '';
  });
  dropZone.addEventListener('drop', function(e) {
    e.preventDefault();
    dropZone.style.borderColor = '';
    dropZone.style.background  = '';
    const files = e.dataTransfer.files;
    if (files.length) {
      // Assign ke input file
      const dt = new DataTransfer();
      dt.items.add(files[0]);
      document.getElementById('fileInput').files = dt.files;
      showFilePreview(files[0]);
    }
  });

  function handleFileSelect(input) {
    if (input.files.length) showFilePreview(input.files[0]);
  }

  function showFilePreview(file) {
    // Validasi ukuran (5MB)
    if (file.size > 5 * 1024 * 1024) {
      alert('File terlalu besar! Maksimal 5MB.');
      clearFile();
      return;
    }

    const icons = { pdf:'📄', doc:'📝', docx:'📝', jpg:'🖼️', jpeg:'🖼️', png:'🖼️' };
    const ext   = file.name.split('.').pop().toLowerCase();

    document.getElementById('fileIcon').textContent = icons[ext] || '📎';
    document.getElementById('fileName').textContent = file.name;
    document.getElementById('fileSize').textContent = formatSize(file.size);
    document.getElementById('filePreview').style.display = 'block';
    document.getElementById('fuzText').textContent = 'File dipilih ✓';
  }

  function clearFile() {
    document.getElementById('fileInput').value = '';
    document.getElementById('filePreview').style.display = 'none';
    document.getElementById('fuzText').textContent = 'Klik untuk pilih file atau seret ke sini';
  }

  function formatSize(bytes) {
    if (bytes < 1024)        return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
  }
</script>
@endpush