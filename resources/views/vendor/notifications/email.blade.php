<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password - SIGINJAI</title>
</head>
<body style="margin:0;padding:0;background:#f4f7fb;font-family:'Segoe UI',Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f7fb;padding:40px 0;">
  <tr>
    <td align="center">
      <table width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%;">

        {{-- HEADER --}}
        <tr>
          <td align="center" style="padding-bottom:24px;">
            <table cellpadding="0" cellspacing="0">
              <tr>
                <td style="background:#1a3a5c;border-radius:14px;padding:14px 24px;text-align:center;">
                  <span style="font-size:28px;font-weight:900;color:#e8a020;letter-spacing:3px;font-family:Georgia,serif;">SIGINJAI</span>
                  <div style="font-size:11px;color:rgba(255,255,255,0.6);letter-spacing:1px;margin-top:2px;">SISTEM INFORMASI KONSULTASI HUKUM</div>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        {{-- CARD --}}
        <tr>
          <td style="background:#ffffff;border-radius:16px;box-shadow:0 4px 24px rgba(26,58,92,0.10);overflow:hidden;">

            {{-- TOP ACCENT BAR --}}
            <tr>
              <td style="background:linear-gradient(90deg,#1a3a5c,#2d5f8a);height:4px;"></td>
            </tr>

            {{-- ICON --}}
            <tr>
              <td align="center" style="padding:36px 40px 0;">
            <div style="width:72px;height:72px;background:#1a3a5c;border-radius:18px;display:inline-block;line-height:72px;text-align:center;font-size:36px;font-weight:900;color:#e8a020;font-family:Georgia,serif;">SJ</div>              </td>
            </tr>

            {{-- CONTENT --}}
            <tr>
              <td style="padding:24px 40px 36px;">
                <h2 style="margin:0 0 8px;font-size:22px;font-weight:700;color:#1a3a5c;text-align:center;">Reset Password Anda</h2>
                <p style="margin:0 0 24px;font-size:13px;color:#6b7d94;text-align:center;">Permintaan reset password telah diterima</p>

                <p style="margin:0 0 16px;font-size:14px;color:#1a2533;line-height:1.7;">Halo,</p>
                <p style="margin:0 0 24px;font-size:14px;color:#1a2533;line-height:1.7;">
                  Kami menerima permintaan untuk mereset password akun <strong>SIGINJAI</strong> Anda.
                  Klik tombol di bawah ini untuk membuat password baru.
                </p>

                {{-- BUTTON --}}
                <table width="100%" cellpadding="0" cellspacing="0">
                  <tr>
                    <td align="center" style="padding:8px 0 28px;">
                      <a href="{{ $actionUrl }}"
                         style="display:inline-block;background:linear-gradient(135deg,#1a3a5c,#2d5f8a);color:#ffffff;text-decoration:none;font-size:15px;font-weight:700;padding:14px 40px;border-radius:10px;letter-spacing:0.5px;">
                        🔒 Reset Password Sekarang
                      </a>
                    </td>
                  </tr>
                </table>

                {{-- EXPIRE INFO --}}
                <table width="100%" cellpadding="0" cellspacing="0">
                  <tr>
                    <td style="background:#fff8ec;border:1px solid rgba(232,160,32,0.3);border-radius:10px;padding:14px 16px;">
                      <p style="margin:0;font-size:13px;color:#c07a10;font-weight:600;">
                        ⏱️ Link ini akan kadaluarsa dalam <strong>60 menit</strong>.
                      </p>
                    </td>
                  </tr>
                </table>

                <p style="margin:20px 0 0;font-size:13px;color:#6b7d94;line-height:1.7;">
                  Jika Anda tidak merasa meminta reset password, abaikan email ini —
                  akun Anda tetap aman dan tidak ada perubahan yang akan terjadi.
                </p>
              </td>
            </tr>

            {{-- DIVIDER --}}
            <tr>
              <td style="padding:0 40px;">
                <div style="height:1px;background:#e8eef6;"></div>
              </td>
            </tr>

            {{-- URL FALLBACK --}}
            <tr>
              <td style="padding:16px 40px 28px;">
                <p style="margin:0 0 6px;font-size:12px;color:#9eaebe;">
                  Jika tombol di atas tidak berfungsi, salin dan tempel URL berikut ke browser:
                </p>
                <p style="margin:0;font-size:11px;color:#2d5f8a;word-break:break-all;">{{ $actionUrl }}</p>
              </td>
            </tr>

          </td>
        </tr>

        {{-- FOOTER --}}
        <tr>
          <td align="center" style="padding:24px 0 8px;">
            <p style="margin:0 0 4px;font-size:13px;font-weight:700;color:#1a3a5c;">SIGINJAI</p>
            <p style="margin:0;font-size:11px;color:#9eaebe;">Sistem Informasi Konsultasi Hukum</p>
            <p style="margin:8px 0 0;font-size:11px;color:#b0bec5;">© {{ date('Y') }} SIGINJAI. All rights reserved.</p>
          </td>
        </tr>

      </table>
    </td>
  </tr>
</table>
</body>
</html>