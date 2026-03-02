@extends('layouts.app')
@section('title', 'Export Rekap')
@section('page-title', 'Export Rekap Konsultasi')
@section('page-meta', 'Unduh data konsultasi privat dalam format spreadsheet')

@section('content')
<div style="max-width:700px;">

  {{-- STATISTIK SINGKAT --}}
  <div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px;">
    <div class="stat-card total">
      <div class="sc-icon">📝</div>
      <div class="sc-num">{{ $totalAll }}</div>
      <div class="sc-label">Total Konsultasi</div>
      <div class="sc-bar"></div>
    </div>
    <div class="stat-card answered">
      <div class="sc-icon">✅</div>
      <div class="sc-num">{{ $totalAnswered }}</div>
      <div class="sc-label">Terjawab</div>
      <div class="sc-bar"></div>
    </div>
    <div class="stat-card pending">
      <div class="sc-icon">⏳</div>
      <div class="sc-num">{{ $totalPending }}</div>
      <div class="sc-label">Belum Dijawab</div>
      <div class="sc-bar"></div>
    </div>
  </div>

  {{-- FORM EXPORT --}}
  <div class="input-card">
    <div class="input-card-header">
      <div class="input-card-icon" style="background:linear-gradient(135deg,#1e8a5e,#156846);">📊</div>
      <div>
        <div class="input-card-title">Unduh Rekap Konsultasi</div>
        <div class="input-card-sub">File akan diunduh dalam format .xlsx (Excel)</div>
      </div>
    </div>

    <form method="POST" action="{{ route('admin.export') }}" id="exportForm">
      @csrf

      {{-- FILTER TANGGAL --}}
      <div style="background:var(--surface);border-radius:10px;padding:18px;margin-bottom:18px;">
        <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:14px;">
          📅 Filter Tanggal
        </div>

        {{-- SHORTCUT PRESET --}}
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
          <button type="button" class="preset-btn" onclick="setPreset('this_month')">Bulan Ini</button>
          <button type="button" class="preset-btn" onclick="setPreset('last_month')">Bulan Lalu</button>
          <button type="button" class="preset-btn" onclick="setPreset('this_year')">Tahun Ini</button>
          <button type="button" class="preset-btn" onclick="setPreset('last_3_months')">3 Bulan Terakhir</button>
          <button type="button" class="preset-btn preset-all active" onclick="setPreset('all')" id="btnAll">Semua Data</button>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">Dari Tanggal</label>
            <input class="form-control" type="date" name="date_from" id="dateFrom"
                   value="{{ old('date_from') }}"
                   @if($firstDate) min="{{ \Carbon\Carbon::parse($firstDate)->format('Y-m-d') }}" @endif>
            @error('date_from')<div class="form-error">{{ $message }}</div>@enderror
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">Sampai Tanggal</label>
            <input class="form-control" type="date" name="date_to" id="dateTo"
                   value="{{ old('date_to') }}"
                   max="{{ now()->format('Y-m-d') }}">
            @error('date_to')<div class="form-error">{{ $message }}</div>@enderror
          </div>
        </div>

        <div id="dateRangeInfo" style="margin-top:10px;font-size:12px;color:var(--primary);font-weight:600;display:none;">
          📋 <span id="dateRangeText"></span>
        </div>
      </div>

      {{-- FILTER TAMBAHAN --}}
      <div style="background:var(--surface);border-radius:10px;padding:18px;margin-bottom:20px;">
        <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:14px;">
          🔽 Filter Tambahan (Opsional)
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">Status</label>
            <select class="form-control" name="status">
              <option value="">Semua Status</option>
              <option value="answered" {{ old('status')==='answered' ? 'selected':'' }}>Terjawab</option>
              <option value="pending"  {{ old('status')==='pending'  ? 'selected':'' }}>Belum Dijawab</option>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label">Kategori</label>
            <select class="form-control" name="category">
              <option value="">Semua Kategori</option>
              @foreach(['Pidana','Perdata','Keluarga','Ketenagakerjaan','Administrasi Negara','Bisnis','Lainnya'] as $cat)
                <option value="{{ $cat }}" {{ old('category')===$cat ? 'selected':'' }}>{{ $cat }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>

      {{-- PREVIEW INFO --}}
      <div id="previewBox" style="background:linear-gradient(135deg,rgba(26,58,92,0.06),rgba(26,58,92,0.02));border:1px solid rgba(26,58,92,0.15);border-radius:10px;padding:14px 16px;margin-bottom:20px;display:none;">
        <div style="font-size:12px;font-weight:700;color:var(--primary);margin-bottom:6px;">📄 File yang akan diunduh:</div>
        <div style="font-size:13px;color:var(--text);font-family:monospace;" id="previewFileName">rekap_konsultasi_private.xlsx</div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">Kolom: No, Nama, Email, Tanggal, Kategori, Pertanyaan, Lampiran, Status, Jawaban, Tanggal Dijawab</div>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%;padding:14px;font-size:15px;" id="btnExport">
        📥 Unduh Spreadsheet
      </button>

      @if($totalAll === 0)
        <p style="text-align:center;font-size:13px;color:var(--text-muted);margin-top:12px;">
          ⚠️ Belum ada data konsultasi untuk diekspor.
        </p>
      @endif
    </form>
  </div>

  {{-- INFO KOLOM --}}
  <div style="background:var(--white);border-radius:var(--radius-lg);padding:20px 24px;border:1px solid var(--border);box-shadow:var(--shadow-sm);margin-top:16px;">
    <div style="font-size:14px;font-weight:700;color:var(--primary);margin-bottom:12px;">📋 Isi Spreadsheet</div>
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px;">
      @foreach(['No','Nama','Email','Tanggal','Kategori','Pertanyaan','Lampiran','Status','Jawaban','Tanggal Dijawab'] as $i => $col)
      <div style="display:flex;align-items:center;gap:8px;padding:8px 12px;background:var(--surface);border-radius:8px;">
        <span style="width:22px;height:22px;background:var(--primary);color:white;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;flex-shrink:0;">{{ $i+1 }}</span>
        <span style="font-size:13px;color:var(--text);font-weight:500;">{{ $col }}</span>
      </div>
      @endforeach
    </div>
  </div>

</div>
@endsection

@push('styles')
<style>
  .preset-btn {
    padding: 5px 14px; border-radius: 20px; font-family: inherit; font-size: 12px;
    font-weight: 600; cursor: pointer; border: 1.5px solid var(--border);
    background: white; color: var(--text-muted); transition: all 0.2s;
  }
  .preset-btn:hover, .preset-btn.active {
    background: var(--primary); color: white; border-color: var(--primary);
  }
  .preset-btn.preset-all.active {
    background: var(--text-muted); border-color: var(--text-muted);
  }
</style>
@endpush

@push('scripts')
<script>
  const today     = new Date();
  const fmt       = d => d.toISOString().split('T')[0];
  const monthName = m => ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'][m];

  function setPreset(type) {
    const from = document.getElementById('dateFrom');
    const to   = document.getElementById('dateTo');
    document.querySelectorAll('.preset-btn').forEach(b => b.classList.remove('active'));

    let fromVal = '', toVal = '';

    if (type === 'this_month') {
      fromVal = fmt(new Date(today.getFullYear(), today.getMonth(), 1));
      toVal   = fmt(new Date(today.getFullYear(), today.getMonth()+1, 0));
      event.target.classList.add('active');
    } else if (type === 'last_month') {
      fromVal = fmt(new Date(today.getFullYear(), today.getMonth()-1, 1));
      toVal   = fmt(new Date(today.getFullYear(), today.getMonth(), 0));
      event.target.classList.add('active');
    } else if (type === 'this_year') {
      fromVal = fmt(new Date(today.getFullYear(), 0, 1));
      toVal   = fmt(new Date(today.getFullYear(), 11, 31));
      event.target.classList.add('active');
    } else if (type === 'last_3_months') {
      fromVal = fmt(new Date(today.getFullYear(), today.getMonth()-3, 1));
      toVal   = fmt(today);
      event.target.classList.add('active');
    } else {
      fromVal = ''; toVal = '';
      document.getElementById('btnAll').classList.add('active');
    }

    from.value = fromVal;
    to.value   = toVal;
    updatePreview();
  }

  function updatePreview() {
    const from = document.getElementById('dateFrom').value;
    const to   = document.getElementById('dateTo').value;
    const info = document.getElementById('dateRangeInfo');
    const text = document.getElementById('dateRangeText');
    const prev = document.getElementById('previewBox');
    const name = document.getElementById('previewFileName');

    prev.style.display = 'block';

    if (from && to) {
      const f = new Date(from), t = new Date(to);
      text.textContent = `${f.getDate()} ${monthName(f.getMonth())} ${f.getFullYear()} — ${t.getDate()} ${monthName(t.getMonth())} ${t.getFullYear()}`;
      info.style.display = 'block';
      name.textContent = `rekap_konsultasi_${from.replace(/-/g,'')}-${to.replace(/-/g,'')}.xlsx`;
    } else if (from) {
      const f = new Date(from);
      text.textContent = `Dari ${f.getDate()} ${monthName(f.getMonth())} ${f.getFullYear()}`;
      info.style.display = 'block';
      name.textContent = `rekap_konsultasi_dari_${from.replace(/-/g,'')}.xlsx`;
    } else if (to) {
      const t = new Date(to);
      text.textContent = `Sampai ${t.getDate()} ${monthName(t.getMonth())} ${t.getFullYear()}`;
      info.style.display = 'block';
      name.textContent = `rekap_konsultasi_sampai_${to.replace(/-/g,'')}.xlsx`;
    } else {
      info.style.display = 'none';
      name.textContent = 'rekap_konsultasi_private.xlsx';
    }
  }

  // Sinkronisasi tanggal min/max
  document.getElementById('dateFrom').addEventListener('change', function() {
    document.getElementById('dateTo').min = this.value;
    document.querySelectorAll('.preset-btn').forEach(b => b.classList.remove('active'));
    updatePreview();
  });
  document.getElementById('dateTo').addEventListener('change', function() {
    document.getElementById('dateFrom').max = this.value;
    document.querySelectorAll('.preset-btn').forEach(b => b.classList.remove('active'));
    updatePreview();
  });

  // Loading state saat download
  document.getElementById('exportForm').addEventListener('submit', function() {
    const btn = document.getElementById('btnExport');
    btn.disabled    = true;
    btn.textContent = '⏳ Menyiapkan file...';
    setTimeout(() => {
      btn.disabled    = false;
      btn.textContent = '📥 Unduh Spreadsheet';
    }, 4000);
  });

  // Init preview
  updatePreview();
</script>
@endpush