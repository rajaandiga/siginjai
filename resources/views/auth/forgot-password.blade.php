<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIGINJAI - Lupa Password</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
<style>
  :root{--primary:#1a3a5c;--primary-light:#2d5f8a;--primary-dark:#0f2338;--surface:#f4f7fb;--white:#ffffff;--text:#1a2533;--text-muted:#6b7d94;--success:#1e8a5e;--danger:#c0392b;--border:#d4dde8;--shadow-lg:0 8px 32px rgba(26,58,92,0.18);--radius-lg:16px;}
  *{box-sizing:border-box;margin:0;padding:0;}
  body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--primary-dark) 0%,var(--primary) 50%,var(--primary-light) 100%);position:relative;overflow:hidden;}
  .bg-pattern{position:absolute;inset:0;opacity:0.07;pointer-events:none;}
  .card{background:var(--white);border-radius:var(--radius-lg);padding:40px 44px;width:440px;max-width:96vw;box-shadow:var(--shadow-lg);position:relative;z-index:1;animation:slideUp 0.5s cubic-bezier(0.16,1,0.3,1);}
  @keyframes slideUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
  .logo{display:flex;align-items:center;gap:12px;margin-bottom:28px;}
  .logo-icon{width:48px;height:48px;background:linear-gradient(135deg,var(--primary),var(--primary-light));border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;}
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
  .alert-success{background:rgba(30,138,94,0.08);border:1px solid rgba(30,138,94,0.25);color:var(--success);padding:14px 16px;border-radius:10px;font-size:13px;margin-bottom:20px;line-height:1.6;}
  .alert-success .title{font-weight:700;margin-bottom:4px;}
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
    <div class="logo-icon" style="font-size:22px;">⚖️</div>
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
  <div class="section-title">Lupa Password?</div>
  <div class="section-sub">Masukkan email yang terdaftar. Kami akan mengirimkan link untuk mereset password Anda.</div>

  @if(session('status'))
    <div class="alert-success">
      <div class="title">Tautan Reset Diproses</div>
      {{ session('status') }}
      @if(session('dev_reset_url'))
        <div style="margin-top:14px;padding:12px;background:rgba(26,58,92,0.06);border-radius:8px;font-size:12px;line-height:1.6;border:1px dashed var(--border);">
          <strong style="color:var(--primary);">Mode Pengujian Lokal:</strong><br>
          Karena server email di file <code>.env</code> masih menggunakan driver log lokal, Anda dapat langsung mengklik tautan di bawah ini untuk membuat password baru:<br>
          <a href="{{ session('dev_reset_url') }}" style="display:inline-block;margin-top:6px;color:var(--primary);font-weight:700;text-decoration:underline;word-break:break-all;">
            Buka Halaman Reset Password &rarr;
          </a>
        </div>
      @endif
    </div>
  @else
    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Alamat Email</label>
        <input class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
               type="email" name="email" placeholder="contoh@email.com"
               value="{{ old('email') }}" autofocus>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <button type="submit" class="btn-submit">Kirim Link Reset Password &rarr;</button>
    </form>
  @endif

  <div class="divider"></div>
  <a href="{{ route('login') }}" class="link-back">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
    Kembali ke halaman masuk
  </a>
</div>
</body>
</html>