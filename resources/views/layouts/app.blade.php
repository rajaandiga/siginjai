<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>SIGINJAI - @yield('title', 'Konsultasi Hukum')</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
<link rel="icon" type="image/x-icon" href="/favicon.ico">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">

<style>
  :root {
    --primary: #1a3a5c; --primary-light: #2d5f8a; --primary-dark: #0f2338;
    --accent: #e8a020; --accent-light: #f5c05a; --accent-dark: #c07a10;
    --surface: #f4f7fb; --surface-2: #e8eef6; --white: #ffffff;
    --text: #1a2533; --text-muted: #6b7d94; --text-light: #9eaebe;
    --success: #1e8a5e; --danger: #c0392b; --warning: #e67e22;
    --border: #d4dde8; --sidebar-w: 260px;
    --shadow-sm: 0 1px 3px rgba(26,58,92,0.08);
    --shadow: 0 4px 16px rgba(26,58,92,0.12);
    --shadow-lg: 0 8px 32px rgba(26,58,92,0.18);
    --radius: 10px; --radius-lg: 16px;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--surface); color: var(--text); min-height: 100vh; display: flex; }

  /* SIDEBAR */
  .sidebar { width: var(--sidebar-w); background: var(--primary-dark); display: flex; flex-direction: column; flex-shrink: 0; box-shadow: 4px 0 20px rgba(0,0,0,0.15); position: fixed; top: 0; left: 0; height: 100vh; z-index: 100; }
  .sidebar-logo { padding: 24px 20px 20px; border-bottom: 1px solid rgba(255,255,255,0.08); }
  .sidebar-logo .brand { font-family: 'DM Serif Display', serif; font-size: 20px; color: var(--white); letter-spacing: 1px; }
  .sidebar-logo .tagline { font-size: 10px; color: rgba(255,255,255,0.45); margin-top: 2px; }
  .role-badge { display: inline-block; margin-top: 8px; padding: 3px 10px; border-radius: 20px; font-size: 10px; font-weight: 700; }
  .role-badge.admin { background: rgba(232,160,32,0.2); border: 1px solid rgba(232,160,32,0.4); color: var(--accent-light); }
  .role-badge.user  { background: rgba(30,138,94,0.2); border: 1px solid rgba(30,138,94,0.4); color: #5dd9a0; }
  .sidebar-user { padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; gap: 10px; }
  .user-avatar { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; color: white; flex-shrink: 0; }
  .user-avatar.admin { background: linear-gradient(135deg, var(--accent), var(--accent-dark)); }
  .user-avatar.user  { background: linear-gradient(135deg, #1e8a5e, #156846); }
  .user-info .name  { font-size: 13px; font-weight: 600; color: var(--white); }
  .user-info .email { font-size: 11px; color: rgba(255,255,255,0.4); }
  .sidebar-nav { flex: 1; padding: 12px; overflow-y: auto; }
  .nav-section-label { font-size: 10px; font-weight: 700; color: rgba(255,255,255,0.3); letter-spacing: 1.5px; text-transform: uppercase; padding: 8px 8px 4px; margin-top: 8px; }
  .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; color: rgba(255,255,255,0.55); font-size: 13.5px; font-weight: 500; cursor: pointer; transition: all 0.2s; margin-bottom: 2px; text-decoration: none; }
  .nav-item:hover { background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.9); }
  .nav-item.active { background: linear-gradient(135deg,rgba(232,160,32,0.2),rgba(232,160,32,0.1)); color: var(--accent-light); border: 1px solid rgba(232,160,32,0.25); }
  .nav-item .icon { width: 18px; text-align: center; font-size: 16px; flex-shrink: 0; }
  .nav-badge { margin-left: auto; background: var(--danger); color: white; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 10px; }

  /* JDIH Button — special style */
  .nav-item-jdih { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; color: rgba(255,255,255,0.75); font-size: 13.5px; font-weight: 600; cursor: pointer; transition: all 0.2s; margin-bottom: 2px; text-decoration: none; background: rgba(232,160,32,0.1); border: 1px solid rgba(232,160,32,0.2); }
  .nav-item-jdih:hover { background: rgba(232,160,32,0.22); color: var(--accent-light); border-color: rgba(232,160,32,0.4); }
  .nav-item-jdih .icon { width: 18px; text-align: center; font-size: 16px; flex-shrink: 0; }
  .nav-divider { height: 1px; background: rgba(255,255,255,0.07); margin: 10px 0; }

  .sidebar-footer { padding: 12px; border-top: 1px solid rgba(255,255,255,0.08); }
  .btn-logout { display: flex; align-items: center; gap: 10px; width: 100%; padding: 10px 12px; border-radius: 8px; color: rgba(255,120,100,0.7); font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s; border: 1px solid rgba(255,120,100,0.2); background: transparent; font-family: inherit; }
  .btn-logout:hover { background: rgba(255,100,80,0.1); color: #ff8070; }

  /* MAIN */
  .main { flex: 1; display: flex; flex-direction: column; margin-left: var(--sidebar-w); min-height: 100vh; }
  .topbar { background: var(--white); border-bottom: 1px solid var(--border); padding: 16px 28px; display: flex; align-items: center; justify-content: space-between; box-shadow: var(--shadow-sm); position: sticky; top: 0; z-index: 50; }
  .topbar-title { font-size: 17px; font-weight: 700; color: var(--primary); }
  .topbar-meta  { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
  .topbar-date  { font-size: 12px; color: var(--text-muted); background: var(--surface); padding: 6px 12px; border-radius: 6px; }
  .content { flex: 1; padding: 28px; }

  /* CARDS & TABLES */
  .stats-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 18px; margin-bottom: 28px; }
  .stat-card { background: var(--white); border-radius: var(--radius-lg); padding: 24px; box-shadow: var(--shadow-sm); border: 1px solid var(--border); position: relative; overflow: hidden; transition: transform 0.2s,box-shadow 0.2s; }
  .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
  .stat-card .sc-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 16px; }
  .stat-card.total   .sc-icon { background: rgba(26,58,92,0.1); }
  .stat-card.answered .sc-icon { background: rgba(30,138,94,0.1); }
  .stat-card.pending  .sc-icon { background: rgba(232,160,32,0.1); }
  .stat-card .sc-num  { font-size: 32px; font-weight: 800; color: var(--primary); line-height: 1; }
  .stat-card.answered .sc-num { color: var(--success); }
  .stat-card.pending  .sc-num { color: var(--warning); }
  .stat-card .sc-label { font-size: 13px; color: var(--text-muted); margin-top: 4px; font-weight: 500; }
  .stat-card .sc-bar  { position: absolute; bottom: 0; left: 0; right: 0; height: 3px; }
  .stat-card.total    .sc-bar { background: linear-gradient(90deg,var(--primary),var(--primary-light)); }
  .stat-card.answered .sc-bar { background: linear-gradient(90deg,var(--success),#2ec47a); }
  .stat-card.pending  .sc-bar { background: linear-gradient(90deg,var(--warning),var(--accent)); }
  .table-card { background: var(--white); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); border: 1px solid var(--border); overflow: hidden; margin-bottom: 20px; }
  .table-toolbar { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
  .search-input  { flex: 1; min-width: 160px; padding: 8px 14px; border: 1.5px solid var(--border); border-radius: 8px; font-family: inherit; font-size: 13px; color: var(--text); outline: none; transition: border-color 0.2s; }
  .search-input:focus { border-color: var(--primary-light); }
  .filter-select { padding: 8px 12px; border: 1.5px solid var(--border); border-radius: 8px; font-family: inherit; font-size: 13px; color: var(--text); outline: none; background: white; cursor: pointer; }
  table { width: 100%; border-collapse: collapse; }
  th { background: var(--surface); padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.7px; border-bottom: 1px solid var(--border); }
  td { padding: 13px 16px; font-size: 13.5px; border-bottom: 1px solid var(--surface-2); vertical-align: middle; }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: var(--surface); }
  .truncate { max-width: 220px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; }

  /* BADGES & BUTTONS */
  .badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
  .badge-pending  { background: rgba(232,160,32,0.12); color: var(--warning); border: 1px solid rgba(232,160,32,0.3); }
  .badge-answered { background: rgba(30,138,94,0.1); color: var(--success); border: 1px solid rgba(30,138,94,0.25); }
  .category-badge { display: inline-flex; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; background: rgba(26,58,92,0.08); color: var(--primary); }
  .btn { padding: 8px 16px; border-radius: 8px; font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }
  .btn-primary { background: linear-gradient(135deg,var(--primary),var(--primary-light)); color: white; }
  .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(26,58,92,0.25); }
  .btn-success { background: var(--success); color: white; }
  .btn-success:hover { background: #156846; }
  .btn-danger  { background: rgba(192,57,43,0.1); color: var(--danger); border: 1px solid rgba(192,57,43,0.25); }
  .btn-danger:hover  { background: rgba(192,57,43,0.18); }
  .btn-secondary { background: var(--surface-2); color: var(--text-muted); border: 1.5px solid var(--border); }
  .btn-secondary:hover { border-color: var(--primary-light); color: var(--primary); background: white; }
  .btn-sm { padding: 5px 12px; font-size: 12px; }

  /* FORM */
  .form-group { margin-bottom: 18px; }
  .form-label { display: block; font-size: 12px; font-weight: 600; color: var(--text-muted); margin-bottom: 6px; letter-spacing: 0.5px; text-transform: uppercase; }
  .form-control { width: 100%; padding: 11px 14px; border: 1.5px solid var(--border); border-radius: 8px; font-family: inherit; font-size: 14px; color: var(--text); background: var(--white); transition: border-color 0.2s, box-shadow 0.2s; outline: none; }
  .form-control:focus { border-color: var(--primary-light); box-shadow: 0 0 0 3px rgba(45,95,138,0.1); }
  .form-control[readonly] { background: var(--surface); }
  textarea.form-control { resize: vertical; min-height: 120px; }
  .form-error { font-size: 12px; color: var(--danger); margin-top: 5px; }

  /* ALERTS */
  .alert { padding: 12px 16px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
  .alert-success { background: rgba(30,138,94,0.08); border: 1px solid rgba(30,138,94,0.25); color: var(--success); }
  .alert-danger   { background: #fef2f2; border: 1px solid #fecaca; color: var(--danger); }

  /* MODAL */
  .modal-overlay { position: fixed; inset: 0; background: rgba(10,20,40,0.55); backdrop-filter: blur(4px); z-index: 1000; display: flex; align-items: center; justify-content: center; padding: 20px; opacity: 0; pointer-events: none; transition: opacity 0.3s; }
  .modal-overlay.open { opacity: 1; pointer-events: all; }
  .modal { background: var(--white); border-radius: var(--radius-lg); width: 620px; max-width: 100%; max-height: 90vh; overflow-y: auto; box-shadow: var(--shadow-lg); transform: translateY(20px) scale(0.98); transition: transform 0.3s cubic-bezier(0.16,1,0.3,1); }
  .modal-overlay.open .modal { transform: translateY(0) scale(1); }
  .modal-header { padding: 24px 28px 0; display: flex; align-items: flex-start; justify-content: space-between; }
  .modal-title  { font-size: 18px; font-weight: 700; color: var(--primary); }
  .modal-subtitle { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
  .btn-close { background: var(--surface); border: none; width: 32px; height: 32px; border-radius: 8px; cursor: pointer; font-size: 16px; display: flex; align-items: center; justify-content: center; }
  .btn-close:hover { background: var(--border); }
  .modal-body   { padding: 20px 28px 28px; }
  .modal-footer { padding: 0 28px 24px; display: flex; gap: 10px; justify-content: flex-end; }

  /* FORUM */
  .forum-item { background: var(--white); border-radius: var(--radius-lg); padding: 22px 24px; margin-bottom: 16px; border: 1px solid var(--border); box-shadow: var(--shadow-sm); transition: box-shadow 0.2s; }
  .forum-item:hover { box-shadow: var(--shadow); }
  .forum-meta { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 12px; }
  .forum-category { font-size: 11px; font-weight: 700; color: var(--primary); background: rgba(26,58,92,0.08); padding: 3px 10px; border-radius: 20px; }
  .forum-status-answered { background: rgba(30,138,94,0.1); color: var(--success); border: 1px solid rgba(30,138,94,0.25); font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 20px; }
  .forum-status-pending  { background: rgba(232,160,32,0.12); color: var(--warning); border: 1px solid rgba(232,160,32,0.3); font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 20px; }
  .forum-asker { font-size: 12px; color: var(--text-muted); }
  .forum-date  { font-size: 11px; color: var(--text-muted); }
  .forum-question { font-size: 14px; color: var(--text); line-height: 1.6; margin-bottom: 14px; font-weight: 500; }
  .forum-answer-box { background: linear-gradient(135deg,rgba(30,138,94,0.06),rgba(30,138,94,0.02)); border-left: 3px solid var(--success); padding: 14px 16px; border-radius: 0 10px 10px 0; margin-bottom: 14px; }
  .forum-answer-label { font-size: 11px; font-weight: 700; color: var(--success); margin-bottom: 8px; letter-spacing: 0.5px; text-transform: uppercase; }
  .forum-answer-text  { font-size: 13.5px; color: var(--text); line-height: 1.7; }
  .forum-pending-box  { background: rgba(232,160,32,0.07); border-left: 3px solid var(--accent); padding: 10px 14px; border-radius: 0 8px 8px 0; font-size: 13px; color: var(--warning); font-weight: 500; margin-bottom: 14px; }
  .forum-actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; border-top: 1px solid var(--surface-2); padding-top: 12px; }
  .btn-toggle-comments { background: none; border: 1px solid var(--border); color: var(--text-muted); padding: 5px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; cursor: pointer; font-family: inherit; transition: all 0.2s; }
  .btn-toggle-comments:hover { background: var(--primary); color: white; border-color: var(--primary); }

  /* COMMENTS */
  .comments-section { margin-top: 14px; border-top: 1px solid var(--surface-2); padding-top: 14px; display: none; }
  .comments-section.open { display: block; }
  .comment-item { display: flex; gap: 12px; margin-bottom: 14px; }
  .comment-avatar { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg,var(--primary),var(--primary-light)); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: white; flex-shrink: 0; }
  .comment-bubble { flex: 1; background: var(--surface); border-radius: 0 10px 10px 10px; padding: 10px 14px; position: relative; }
  .comment-name { font-size: 12px; font-weight: 700; color: var(--primary); margin-bottom: 4px; }
  .comment-text { font-size: 13px; color: var(--text); line-height: 1.5; }
  .comment-date { font-size: 10px; color: var(--text-light); margin-top: 4px; }
  .comment-delete { position: absolute; top: 8px; right: 10px; background: none; border: none; color: var(--text-light); cursor: pointer; font-size: 12px; }
  .comment-delete:hover { color: var(--danger); }
  .comment-form { display: flex; gap: 10px; align-items: flex-end; margin-top: 12px; }
  .comment-input { flex: 1; padding: 10px 14px; border: 1.5px solid var(--border); border-radius: 8px; font-family: inherit; font-size: 13px; color: var(--text); outline: none; resize: none; }
  .comment-input:focus { border-color: var(--primary-light); }

  /* RIWAYAT */
  .riwayat-item { background: var(--white); border-radius: var(--radius); padding: 20px; margin-bottom: 14px; border: 1px solid var(--border); box-shadow: var(--shadow-sm); }
  .riwayat-item:hover { box-shadow: var(--shadow); }
  .ri-header   { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; flex-wrap: wrap; gap: 8px; }
  .ri-question { font-size: 14px; color: var(--text); line-height: 1.6; margin-bottom: 12px; }
  .ri-answer   { background: linear-gradient(135deg,rgba(30,138,94,0.06),rgba(30,138,94,0.02)); border-left: 3px solid var(--success); padding: 12px 14px; border-radius: 0 8px 8px 0; }
  .ri-answer-label { font-size: 11px; font-weight: 700; color: var(--success); margin-bottom: 6px; letter-spacing: 0.5px; text-transform: uppercase; }
  .ri-answer-text  { font-size: 13.5px; color: var(--text); line-height: 1.6; }
  .ri-no-answer    { background: rgba(232,160,32,0.07); border-left: 3px solid var(--accent); padding: 10px 14px; border-radius: 0 8px 8px 0; font-size: 13px; color: var(--warning); font-weight: 500; }

  /* DETAIL BOX */
  .question-detail { background: var(--surface); border-radius: 10px; padding: 16px; margin-bottom: 20px; border-left: 3px solid var(--primary); }
  .qd-meta { display: flex; gap: 16px; margin-bottom: 10px; flex-wrap: wrap; }
  .qd-meta-item { font-size: 12px; color: var(--text-muted); }
  .qd-meta-item strong { color: var(--text); }
  .qd-text { font-size: 14px; color: var(--text); line-height: 1.6; }

  /* INFO BANNER */
  .info-banner { background: linear-gradient(135deg,var(--primary),var(--primary-light)); border-radius: var(--radius-lg); padding: 20px 24px; margin-bottom: 22px; display: flex; align-items: center; justify-content: space-between; gap: 16px; box-shadow: var(--shadow); }
  .info-banner .title { font-size: 15px; font-weight: 700; color: white; margin-bottom: 3px; }
  .info-banner .sub   { font-size: 12px; color: rgba(255,255,255,0.75); }
  .btn-banner { background: var(--accent); color: white; border: none; padding: 10px 22px; border-radius: 8px; font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none; transition: all 0.2s; }
  .btn-banner:hover { background: var(--accent-dark); }

  /* SECTION */
  .section-title { font-size: 16px; font-weight: 700; color: var(--primary); }
  .section-sub   { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
  .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; flex-wrap: wrap; gap: 12px; }

  /* EMPTY STATE */
  .empty-state { text-align: center; padding: 48px 20px; color: var(--text-muted); }
  .empty-state .icon { font-size: 48px; margin-bottom: 16px; opacity: 0.4; }
  .empty-state p { font-size: 14px; }

  /* CONFIRM */
  .confirm-overlay { position: fixed; inset: 0; background: rgba(10,20,40,0.6); z-index: 2000; display: flex; align-items: center; justify-content: center; padding: 20px; opacity: 0; pointer-events: none; transition: opacity 0.2s; }
  .confirm-overlay.open { opacity: 1; pointer-events: all; }
  .confirm-box { background: white; border-radius: var(--radius-lg); padding: 28px 32px; max-width: 400px; width: 100%; box-shadow: var(--shadow-lg); text-align: center; }
  .confirm-icon  { font-size: 40px; margin-bottom: 12px; }
  .confirm-title { font-size: 18px; font-weight: 700; color: var(--text); margin-bottom: 8px; }
  .confirm-sub   { font-size: 14px; color: var(--text-muted); margin-bottom: 24px; line-height: 1.5; }
  .confirm-actions { display: flex; gap: 10px; justify-content: center; }

  /* TOAST */
  .toast { position: fixed; bottom: 28px; right: 28px; z-index: 9999; background: var(--primary-dark); color: white; padding: 14px 20px; border-radius: 10px; font-size: 13.5px; font-weight: 600; box-shadow: var(--shadow-lg); transform: translateY(20px); opacity: 0; transition: all 0.3s; pointer-events: none; }
  .toast.show { transform: translateY(0); opacity: 1; }
  .toast.success { border-left: 4px solid var(--success); }
  .toast.error   { border-left: 4px solid var(--danger); }

  /* PAGINATION */
  .pagination { display: flex; gap: 6px; justify-content: center; margin-top: 20px; flex-wrap: wrap; }
  .pagination a, .pagination span { padding: 7px 13px; border-radius: 8px; font-size: 13px; font-weight: 600; border: 1.5px solid var(--border); color: var(--text-muted); text-decoration: none; transition: all 0.2s; }
  .pagination a:hover { border-color: var(--primary); color: var(--primary); }
  .pagination .active span { background: var(--primary); color: white; border-color: var(--primary); }
  .pagination .disabled span { opacity: 0.4; cursor: not-allowed; }

  /* INPUT CARD */
  .input-card { background: var(--white); border-radius: var(--radius-lg); padding: 28px; box-shadow: var(--shadow-sm); border: 1px solid var(--border); max-width: 700px; }
  .input-card-header { display: flex; align-items: center; gap: 14px; margin-bottom: 28px; padding-bottom: 20px; border-bottom: 1px solid var(--border); }
  .input-card-icon  { width: 48px; height: 48px; background: linear-gradient(135deg,var(--primary),var(--primary-light)); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
  .input-card-title { font-size: 18px; font-weight: 700; color: var(--primary); }
  .input-card-sub   { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

  ::-webkit-scrollbar { width: 6px; }
  ::-webkit-scrollbar-track { background: transparent; }
  ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
  ::-webkit-scrollbar-thumb:hover { background: var(--text-light); }

  .btn-toggle-sidebar {
    display: none;
    background: none;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    padding: 6px 11px;
    font-size: 18px;
    line-height: 1;
    cursor: pointer;
    color: var(--primary);
    transition: background 0.2s, border-color 0.2s;
  }
  .btn-toggle-sidebar:hover {
    background: var(--surface-2);
    border-color: var(--primary);
  }
  .sidebar-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(10, 20, 40, 0.5);
    z-index: 999;
  }
  @media (max-width: 768px) {
    .btn-toggle-sidebar { display: flex; align-items: center; justify-content: center; }
    .sidebar {
      transform: translateX(-100%);
      transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      z-index: 1000;
    }
    .sidebar.open {
      transform: translateX(0);
    }
    .sidebar-backdrop.open {
      display: block;
    }
    .main {
      margin-left: 0;
    }
    .topbar-date {
      display: none;
    }
    .topbar {
      padding: 12px 16px;
    }
    .content {
      padding: 16px;
    }
    .stats-grid {
      grid-template-columns: 1fr;
    }
    .table-card {
      overflow-x: auto;
    }
  }
</style>
@stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<div class="sidebar">
  <div class="sidebar-logo">
    <div class="brand">SIGINJAI</div>
    <div class="tagline">Konsultasi Hukum</div>
    @if(session('user.role') === 'admin')
      <div class="role-badge admin">ADMIN</div>
    @else
      <div class="role-badge user">PENGGUNA</div>
    @endif
  </div>
  <div class="sidebar-user">
    <div class="user-avatar {{ session('user.role') }}">{{ strtoupper(substr(session('user.name','?'), 0, 1)) }}</div>
    <div class="user-info">
      <div class="name">{{ session('user.name') }}</div>
      <div class="email">{{ session('user.email') }}</div>
    </div>
  </div>
  <nav class="sidebar-nav">
    @if(session('user.role') === 'admin')
      <div class="nav-section-label">Menu Utama</div>
      <a href="{{ route('admin.dashboard') }}"      class="nav-item {{ request()->routeIs('admin.dashboard')     ? 'active' : '' }}"><span class="icon">📊</span> Dashboard</a>
      <a href="{{ route('admin.consultations') }}"  class="nav-item {{ request()->routeIs('admin.consultations*') ? 'active' : '' }}"><span class="icon">📋</span> Konsultasi Privat</a>
      <a href="{{ route('admin.forum') }}"          class="nav-item {{ request()->routeIs('admin.forum') && !request()->routeIs('admin.forum.view') ? 'active' : '' }}"><span class="icon">💬</span> Kelola Forum</a>
      <a href="{{ route('admin.forum.view') }}"     class="nav-item {{ request()->routeIs('admin.forum.view')     ? 'active' : '' }}"><span class="icon">🌐</span> Lihat Forum</a>
      <a href="{{ route('admin.export') }}"         class="nav-item {{ request()->routeIs('admin.export') ? 'active' : '' }}"><span class="icon">📥</span> Export Rekap</a>

    @else
      <div class="nav-section-label">Menu</div>
      <a href="{{ route('user.consultation') }}" class="nav-item {{ request()->routeIs('user.consultation')  ? 'active' : '' }}"><span class="icon">✍️</span> Input Pertanyaan</a>
      <a href="{{ route('user.history') }}"      class="nav-item {{ request()->routeIs('user.history')       ? 'active' : '' }}"><span class="icon">🕐</span> Riwayat Konsultasi</a>
      <a href="{{ route('user.forum') }}"        class="nav-item {{ request()->routeIs('user.forum*')        ? 'active' : '' }}"><span class="icon">💬</span> Forum Tanya Jawab</a>

      <div class="nav-divider"></div>
      <div class="nav-section-label">Referensi Hukum</div>
      <a href="https://jdih.bps.go.id/public/" target="_blank" class="nav-item-jdih">
        <span class="icon">📚</span> JDIH BPS
        <svg style="margin-left:auto;opacity:0.6;" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
      </a>
    @endif
  </nav>
  <div class="sidebar-footer">
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn-logout"><span>🚪</span> Keluar</button>
    </form>
  </div>
</div>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

{{-- MAIN --}}
<div class="main">
  <div class="topbar">
    <div style="display:flex;align-items:center;gap:12px;">
      <button type="button" class="btn-toggle-sidebar" id="sidebarToggle" aria-label="Buka Menu">☰</button>
      <div>
        <div class="topbar-title">@yield('page-title', 'SIGINJAI')</div>
        <div class="topbar-meta">@yield('page-meta', 'Sistem Informasi Konsultasi Hukum')</div>
      </div>
    </div>
    <div class="topbar-date" id="topbarDate"></div>
  </div>
  <div class="content">
    @if(session('success'))
      <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger">❌ {{ session('error') }}</div>
    @endif
    @yield('content')
  </div>
</div>

{{-- CONFIRM DIALOG --}}
<div class="confirm-overlay" id="confirmOverlay">
  <div class="confirm-box">
    <div class="confirm-icon">🗑️</div>
    <div class="confirm-title" id="confirmTitle">Hapus Data?</div>
    <div class="confirm-sub" id="confirmSub">Tindakan ini tidak bisa dibatalkan.</div>
    <div class="confirm-actions">
      <button class="btn btn-secondary" onclick="closeConfirm()">Batal</button>
      <form id="confirmForm" method="POST" style="display:inline;">
        @csrf @method('DELETE')
        <button type="submit" class="btn" style="background:var(--danger);color:white;">Ya, Hapus</button>
      </form>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
  // Topbar date
  function updateDate() {
    const el = document.getElementById('topbarDate');
    if (el) el.textContent = new Date().toLocaleDateString('id-ID', {weekday:'long',year:'numeric',month:'long',day:'numeric'});
  }
  updateDate(); setInterval(updateDate, 60000);

  // Toast
  function showToast(msg, type='success') {
    const t = document.getElementById('toast');
    t.textContent = (type==='success' ? '✅ ' : '❌ ') + msg;
    t.className = `toast ${type} show`;
    setTimeout(() => t.classList.remove('show'), 3500);
  }

  // Auto-show toast dari session flash
  @if(session('success')) showToast("{{ addslashes(session('success')) }}", 'success'); @endif
  @if(session('error'))   showToast("{{ addslashes(session('error')) }}",   'error');   @endif

  // Confirm dialog
  function confirmDelete(url, title, sub) {
    document.getElementById('confirmTitle').textContent = title || 'Hapus Data?';
    document.getElementById('confirmSub').textContent   = sub   || 'Tindakan ini tidak bisa dibatalkan.';
    document.getElementById('confirmForm').action       = url;
    document.getElementById('confirmOverlay').classList.add('open');
  }
  function closeConfirm() {
    document.getElementById('confirmOverlay').classList.remove('open');
  }

  // Modal
  function openModal(id)  { document.getElementById(id).classList.add('open'); }
  function closeModal(id) { document.getElementById(id).classList.remove('open'); }

  // Toggle comments
  function toggleComments(id) {
    const el = document.getElementById('comments-' + id);
    el.classList.toggle('open');
  }

  // Sidebar Mobile Toggle
  const sidebarEl = document.querySelector('.sidebar');
  const backdropEl = document.getElementById('sidebarBackdrop');
  const toggleBtnEl = document.getElementById('sidebarToggle');
  if (toggleBtnEl && sidebarEl && backdropEl) {
    toggleBtnEl.addEventListener('click', function() {
      sidebarEl.classList.toggle('open');
      backdropEl.classList.toggle('open');
    });
    backdropEl.addEventListener('click', function() {
      sidebarEl.classList.remove('open');
      backdropEl.classList.remove('open');
    });
  }

  // Auto-dismiss alerts
  setTimeout(() => {
    document.querySelectorAll('.alert').forEach(el => {
      el.style.transition = 'opacity 0.5s';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 500);
    });
  }, 4000);
</script>
@stack('scripts')
</body>
</html>