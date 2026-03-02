<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIGINJAI - Masuk</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
<style>
  :root { --primary:#1a3a5c;--primary-light:#2d5f8a;--primary-dark:#0f2338;--accent:#e8a020;--accent-light:#f5c05a;--surface:#f4f7fb;--white:#ffffff;--text:#1a2533;--text-muted:#6b7d94;--success:#1e8a5e;--danger:#c0392b;--border:#d4dde8;--shadow-lg:0 8px 32px rgba(26,58,92,0.18);--radius-lg:16px; }
  * { box-sizing:border-box;margin:0;padding:0; }
  body { font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--primary-dark) 0%,var(--primary) 50%,var(--primary-light) 100%);position:relative;overflow:hidden; }
  .bg-pattern { position:absolute;inset:0;opacity:0.07;pointer-events:none; }
  .auth-card { background:var(--white);border-radius:var(--radius-lg);padding:40px 44px;width:440px;max-width:96vw;box-shadow:var(--shadow-lg);position:relative;z-index:1;animation:slideUp 0.6s cubic-bezier(0.16,1,0.3,1); }
  @keyframes slideUp { from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)} }
  .auth-logo { display:flex;align-items:center;gap:12px;margin-bottom:28px; }
  .auth-logo-icon { width:48px;height:48px;background:linear-gradient(135deg,var(--primary),var(--primary-light));border-radius:12px;display:flex;align-items:center;justify-content:center;color:white; }
  .brand { font-family:'DM Serif Display',serif;font-size:22px;color:var(--primary);letter-spacing:1px; }
  .tagline { font-size:11px;color:var(--text-muted);font-weight:500; }
  .tab-switch { display:flex;background:var(--surface);border-radius:8px;padding:4px;margin-bottom:24px; }
  .tab-btn { flex:1;padding:8px;border:none;background:transparent;border-radius:6px;font-family:inherit;font-size:13px;font-weight:600;color:var(--text-muted);cursor:pointer;transition:all 0.2s; }
  .tab-btn.active { background:var(--white);color:var(--primary);box-shadow:0 1px 3px rgba(26,58,92,0.08); }
  .form-group { margin-bottom:16px; }
  .form-label { display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:6px;letter-spacing:0.5px;text-transform:uppercase; }
  .form-input { width:100%;padding:11px 14px;border:1.5px solid var(--border);border-radius:8px;font-family:inherit;font-size:14px;color:var(--text);background:var(--white);transition:border-color 0.2s,box-shadow 0.2s;outline:none; }
  .form-input:focus { border-color:var(--primary-light);box-shadow:0 0 0 3px rgba(45,95,138,0.1); }
  .form-input.is-invalid { border-color:var(--danger); }
  .invalid-feedback { font-size:12px;color:var(--danger);margin-top:5px; }
  .btn-submit { width:100%;padding:12px;background:linear-gradient(135deg,var(--primary),var(--primary-light));color:white;border:none;border-radius:8px;font-family:inherit;font-size:14px;font-weight:700;cursor:pointer;transition:all 0.2s; }
  .btn-submit:hover { transform:translateY(-1px);box-shadow:0 4px 16px rgba(26,58,92,0.3); }
  .alert-success { background:rgba(30,138,94,0.08);border:1px solid rgba(30,138,94,0.25);color:var(--success);padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:16px; }
  .auth-subtitle { font-size:13px;color:var(--text-muted);margin-bottom:24px; }
  .tab-content { display:none; }
  .tab-content.active { display:block; }
  .password-wrap { position:relative; }
  .password-wrap .form-input { padding-right:42px; }
  .toggle-pw { position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted);padding:4px;display:flex;align-items:center;justify-content:center;transition:color 0.2s; }
  .toggle-pw:hover { color:var(--primary); }
  .toggle-pw svg { width:18px;height:18px;pointer-events:none; }
  .pw-strength { height:3px;border-radius:4px;margin-top:6px;background:var(--border);transition:all 0.3s; }
  .pw-strength-bar { height:100%;border-radius:4px;transition:all 0.3s;width:0%; }
  .pw-hint { font-size:11px;color:var(--text-muted);margin-top:4px; }
  .link-forgot { font-size:13px;color:var(--text-muted);text-decoration:none;font-weight:500;transition:color 0.2s; }
  .link-forgot:hover { color:var(--primary); }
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

<div class="auth-card">
  <div class="auth-logo">
    <div class="auth-logo-icon" style="font-size:22px;">⚖️</div>
    <div>
      <div class="brand">SIGINJAI</div>
      <div class="tagline">Sistem Informasi Konsultasi Hukum</div>
    </div>
  </div>

  @if(session('success'))
    <div class="alert-success">&#10003; {{ session('success') }}</div>
  @endif

  <div class="tab-switch">
    <button class="tab-btn active" id="btn-login">Masuk</button>
    <button class="tab-btn" id="btn-register">Daftar</button>
  </div>

  {{-- LOGIN --}}
  <div class="tab-content active" id="tab-login">
    <p class="auth-subtitle">Masuk dengan email Anda</p>
    <form method="POST" action="{{ route('login.post') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Email</label>
        <input class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
               type="email" name="email" placeholder="contoh@gmail.com"
               value="{{ old('email') }}" autocomplete="email"
               pattern="[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}"
               title="Masukkan email yang valid. Contoh: nama@gmail.com"
               oninput="validateEmail(this)" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="invalid-feedback" id="emailLoginHint" style="display:none;">
          Format email tidak valid. Contoh: nama[at]gmail.com
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="password-wrap">
          <input class="form-input" type="password" name="password" id="loginPw" placeholder="••••••••" autocomplete="current-password">
          <button type="button" class="toggle-pw" data-target="loginPw" aria-label="Tampilkan password">
            <svg id="loginPw-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>
      <button type="submit" class="btn-submit">Masuk &rarr;</button>
      <div style="text-align:center;margin-top:14px;">
        <a href="{{ route('password.request') }}" class="link-forgot">Lupa password?</a>
      </div>
    </form>
  </div>

  {{-- REGISTER --}}
  <div class="tab-content" id="tab-register">
    <p class="auth-subtitle">Buat akun baru dengan email Anda</p>
    <form method="POST" action="{{ route('register') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
               type="text" name="name" placeholder="Nama Lengkap Anda" value="{{ old('name') }}">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
               type="email" name="email" placeholder="contoh@gmail.com"
               value="{{ old('email') }}" autocomplete="email"
               pattern="[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}"
               title="Masukkan email yang valid. Contoh: nama@gmail.com"
               oninput="validateEmail(this)" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="invalid-feedback" id="emailRegHint" style="display:none;">
          Format email tidak valid. Contoh: nama[at]gmail.com
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="password-wrap">
          <input class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                 type="password" name="password" id="regPw" placeholder="Min. 6 karakter"
                 oninput="checkStrength(this.value)" autocomplete="new-password">
          <button type="button" class="toggle-pw" data-target="regPw" aria-label="Tampilkan password">
            <svg id="regPw-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
        <div class="pw-strength"><div class="pw-strength-bar" id="pwBar"></div></div>
        <div class="pw-hint" id="pwHint"></div>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Konfirmasi Password</label>
        <div class="password-wrap">
          <input class="form-input" type="password" name="password_confirmation"
                 id="regPwConfirm" placeholder="Ulangi password" autocomplete="new-password">
          <button type="button" class="toggle-pw" data-target="regPwConfirm" aria-label="Tampilkan password">
            <svg id="regPwConfirm-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>
      <button type="submit" class="btn-submit">Daftar Sekarang &rarr;</button>
    </form>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {

    const eyeOpen  = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;
    const eyeClosed = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`;

    function switchTab(tab) {
      document.querySelectorAll('.tab-btn').forEach((b,i) =>
        b.classList.toggle('active', (i===0&&tab==='login')||(i===1&&tab==='register')));
      document.getElementById('tab-login').classList.toggle('active',    tab==='login');
      document.getElementById('tab-register').classList.toggle('active', tab==='register');
    }

    document.getElementById('btn-login').addEventListener('click', function() { switchTab('login'); });
    document.getElementById('btn-register').addEventListener('click', function() { switchTab('register'); });

    document.querySelectorAll('.toggle-pw').forEach(function(btn) {
      btn.addEventListener('click', function() {
        const inputId = this.getAttribute('data-target');
        const input = document.getElementById(inputId);
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        this.innerHTML = show ? eyeClosed : eyeOpen;
      });
    });

    function validateEmail(input) {
      const pattern = /^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/;
      const valid   = pattern.test(input.value);
      const hintId  = input.closest('#tab-login') ? 'emailLoginHint' : 'emailRegHint';
      const hint    = document.getElementById(hintId);
      if (!valid && input.value.length > 0) {
        input.classList.add('is-invalid');
        if (hint) hint.style.display = 'block';
      } else {
        input.classList.remove('is-invalid');
        if (hint) hint.style.display = 'none';
      }
    }

    document.querySelectorAll('input[type="email"]').forEach(function(el) {
      el.addEventListener('input', function() { validateEmail(this); });
    });

    document.querySelectorAll('form').forEach(function(form) {
      form.addEventListener('submit', function(e) {
        const emailInput = this.querySelector('input[type="email"]');
        if (emailInput) {
          const pattern = /^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/;
          if (!pattern.test(emailInput.value)) {
            e.preventDefault();
            emailInput.classList.add('is-invalid');
            emailInput.focus();
            const hintId = emailInput.closest('#tab-login') ? 'emailLoginHint' : 'emailRegHint';
            const hint   = document.getElementById(hintId);
            if (hint) hint.style.display = 'block';
          }
        }
      });
    });

    const regPw = document.getElementById('regPw');
    if (regPw) regPw.addEventListener('input', function() { checkStrength(this.value); });

    function checkStrength(val) {
      const bar  = document.getElementById('pwBar');
      const hint = document.getElementById('pwHint');
      let score = 0;
      if (val.length >= 6)  score++;
      if (val.length >= 10) score++;
      if (/[A-Z]/.test(val))        score++;
      if (/[0-9]/.test(val))        score++;
      if (/[^A-Za-z0-9]/.test(val)) score++;
      const levels = [
        { w:'0%',   color:'',        text:'' },
        { w:'25%',  color:'#c0392b', text:'Terlalu lemah' },
        { w:'50%',  color:'#e67e22', text:'Cukup' },
        { w:'75%',  color:'#e8a020', text:'Kuat' },
        { w:'100%', color:'#1e8a5e', text:'Sangat kuat' },
      ];
      const lv = val.length === 0 ? levels[0] : levels[Math.min(score, 4)];
      bar.style.width      = lv.w;
      bar.style.background = lv.color;
      hint.textContent     = lv.text;
      hint.style.color     = lv.color;
    }

    @if($errors->any() && old('name'))
      switchTab('register');
    @endif

  });
</script>