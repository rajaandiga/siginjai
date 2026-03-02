<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIGINJAI - Reset Password</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
<style>
  :root{--primary:#1a3a5c;--primary-light:#2d5f8a;--primary-dark:#0f2338;--surface:#f4f7fb;--white:#ffffff;--text:#1a2533;--text-muted:#6b7d94;--success:#1e8a5e;--danger:#c0392b;--warning:#e67e22;--accent:#e8a020;--border:#d4dde8;--shadow-lg:0 8px 32px rgba(26,58,92,0.18);--radius-lg:16px;}
  *{box-sizing:border-box;margin:0;padding:0;}
  body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--primary-dark) 0%,var(--primary) 50%,var(--primary-light) 100%);position:relative;overflow:hidden;}
  .bg-pattern{position:absolute;inset:0;opacity:0.07;pointer-events:none;}
  .card{background:var(--white);border-radius:var(--radius-lg);padding:40px 44px;width:440px;max-width:96vw;box-shadow:var(--shadow-lg);position:relative;z-index:1;animation:slideUp 0.5s cubic-bezier(0.16,1,0.3,1);}
  @keyframes slideUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
  .logo{display:flex;align-items:center;gap:12px;margin-bottom:28px;}
  .logo-icon{width:48px;height:48px;background:linear-gradient(135deg,var(--primary),var(--primary-light));border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-size:22px;}
  .brand{font-family:'DM Serif Display',serif;font-size:22px;color:var(--primary);letter-spacing:1px;}
  .tagline{font-size:11px;color:var(--text-muted);font-weight:500;}
  .section-icon{width:64px;height:64px;background:rgba(26,58,92,0.08);border:2px solid rgba(26,58,92,0.15);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;}
  .section-title{font-size:20px;font-weight:700;color:var(--primary);text-align:center;margin-bottom:8px;}
  .section-sub{font-size:13px;color:var(--text-muted);text-align:center;margin-bottom:28px;line-height:1.6;}
  .form-group{margin-bottom:16px;}
  .form-label{display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:6px;letter-spacing:0.5px;text-transform:uppercase;}
  .form-input{width:100%;padding:11px 14px;border:1.5px solid var(--border);border-radius:8px;font-family:inherit;font-size:14px;color:var(--text);background:var(--white);transition:border-color 0.2s,box-shadow 0.2s;outline:none;}
  .form-input:focus{border-color:var(--primary-light);box-shadow:0 0 0 3px rgba(45,95,138,0.1);}
  .form-input.is-invalid{border-color:var(--danger);}
  .invalid-feedback{font-size:12px;color:var(--danger);margin-top:5px;}
  .btn-submit{width:100%;padding:12px;background:linear-gradient(135deg,var(--primary),var(--primary-light));color:white;border:none;border-radius:8px;font-family:inherit;font-size:14px;font-weight:700;cursor:pointer;transition:all 0.2s;}
  .btn-submit:hover{transform:translateY(-1px);box-shadow:0 4px 16px rgba(26,58,92,0.3);}
  .password-wrap{position:relative;}
  .password-wrap .form-input{padding-right:42px;}
  .toggle-pw{position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted);padding:4px;display:flex;align-items:center;justify-content:center;transition:color 0.2s;}
  .toggle-pw:hover{color:var(--primary);}
  .toggle-pw svg{width:18px;height:18px;pointer-events:none;}
  .pw-strength{height:3px;border-radius:4px;margin-top:6px;background:var(--border);}
  .pw-strength-bar{height:100%;border-radius:4px;transition:all 0.3s;width:0%;}
  .pw-hint{font-size:11px;color:var(--text-muted);margin-top:4px;}
  .requirements{background:var(--surface);border-radius:8px;padding:12px 14px;margin-top:8px;}
  .req-item{font-size:12px;color:var(--text-muted);display:flex;align-items:center;gap:6px;margin-bottom:4px;}
  .req-item:last-child{margin-bottom:0;}
  .req-item.met{color:var(--success);}
  .req-item .dot{width:6px;height:6px;border-radius:50%;background:var(--border);flex-shrink:0;}
  .req-item.met .dot{background:var(--success);}
  .alert-error{background:#fef2f2;border:1px solid #fecaca;color:var(--danger);padding:12px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;}
  .link-back{display:flex;align-items:center;justify-content:center;gap:6px;margin-top:20px;font-size:13px;color:var(--text-muted);text-decoration:none;font-weight:600;transition:color 0.2s;}
  .link-back:hover{color:var(--primary);}
  .divider{height:1px;background:var(--border);margin:20px 0;}
</style>
</head>
<body>
<div class="bg-pattern">
  <svg viewBox="0 0 800 600" width="100%" height="100%" preserveAspectRatio="xMidYMid slice">
    <defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5"/></pattern></defs>
    <rect width="100%" height="100%" fill="url(#grid)"/>
    <circle cx="200" cy="150" r="200" fill="white" opacity="0.3"/>
    <circle cx="650" cy="450" r="250" fill="white" opacity="0.2"/>
  </svg>
</div>

<div class="card">
  <div class="logo">
    <div class="logo-icon">⚖️</div>
    <div>
      <div class="brand">SIGINJAI</div>
      <div class="tagline">Sistem Informasi Konsultasi Hukum</div>
    </div>
  </div>

  <div class="section-icon">
    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
      <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
    </svg>
  </div>
  <div class="section-title">Buat Password Baru</div>
  <div class="section-sub">Password baru minimal 8 karakter. Gunakan kombinasi huruf, angka, dan simbol agar lebih aman.</div>

  @if($errors->any())
    <div class="alert-error">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div class="form-group">
      <label class="form-label">Email</label>
      <input class="form-input {{ $errors->has('email') ? 'is-invalid':'' }}"
             type="email" name="email" placeholder="contoh@email.com"
             value="{{ old('email', $email ?? '') }}" readonly
             style="background:var(--surface);">
      @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label class="form-label">Password Baru</label>
      <div class="password-wrap">
        <input class="form-input {{ $errors->has('password') ? 'is-invalid':'' }}"
               type="password" name="password" id="newPw"
               placeholder="Min. 8 karakter"
               oninput="checkReqs(this.value)"
               autocomplete="new-password">
        <button type="button" class="toggle-pw" onclick="togglePw('newPw', this)" aria-label="Tampilkan password">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        </button>
      </div>
      <div class="pw-strength"><div class="pw-strength-bar" id="pwBar"></div></div>
      <div class="requirements">
        <div class="req-item" id="req-len"><div class="dot"></div>Minimal 8 karakter</div>
        <div class="req-item" id="req-upper"><div class="dot"></div>Mengandung huruf kapital</div>
        <div class="req-item" id="req-num"><div class="dot"></div>Mengandung angka</div>
      </div>
      @error('password')<div class="invalid-feedback" style="margin-top:6px;">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label class="form-label">Konfirmasi Password</label>
      <div class="password-wrap">
        <input class="form-input" type="password" name="password_confirmation"
               id="confirmPw" placeholder="Ulangi password baru"
               autocomplete="new-password">
        <button type="button" class="toggle-pw" onclick="togglePw('confirmPw', this)" aria-label="Tampilkan password">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        </button>
      </div>
    </div>

    <button type="submit" class="btn-submit">Simpan Password Baru &rarr;</button>
  </form>

  <div class="divider"></div>
  <a href="{{ route('login') }}" class="link-back">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
    Kembali ke halaman masuk
  </a>
</div>

<script>
  const eyeOpen  = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;
  const eyeClosed = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`;

  function togglePw(id, btn) {
    const el = document.getElementById(id);
    const show = el.type === 'password';
    el.type = show ? 'text' : 'password';
    btn.innerHTML = show ? eyeClosed : eyeOpen;
  }

  function checkReqs(val) {
    const bar = document.getElementById('pwBar');
    const reqs = {
      len:   val.length >= 8,
      upper: /[A-Z]/.test(val),
      num:   /[0-9]/.test(val),
    };
    Object.keys(reqs).forEach(k => {
      document.getElementById('req-' + k).classList.toggle('met', reqs[k]);
    });
    const score = Object.values(reqs).filter(Boolean).length;
    const levels = [
      { w:'0%',   color:'' },
      { w:'33%',  color:'#c0392b' },
      { w:'66%',  color:'#e67e22' },
      { w:'100%', color:'#1e8a5e' },
    ];
    const lv = val.length === 0 ? levels[0] : levels[score];
    bar.style.width      = lv.w;
    bar.style.background = lv.color;
  }
</script>
</body>
</html>