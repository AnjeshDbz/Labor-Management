<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Labor Management | Log in</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:         #0d0f14;
      --panel:      #121520;
      --card:       #181c27;
      --border:     #232838;
      --amber:      #f5a623;
      --amber-glow: rgba(245,166,35,0.15);
      --text:       #dde1ed;
      --muted:      #dcdcdcff;
      --error:      #e05555;
    }

    html, body {
      height: 100%;
      font-family: 'DM Sans', sans-serif;
      background: var(--bg);
      color: var(--text);
    }

    /* ═══════════════════════════════════
       LAYOUT — desktop two-column
    ═══════════════════════════════════ */
    .page {
      display: flex;
      min-height: 100vh;
    }

    /* ─── LEFT ─────────────────────────── */
    .left {
      flex: 1 1 0;
      position: relative;
      background: var(--panel);
      display: flex;
      flex-direction: column;
      padding: 44px 52px;
      overflow: hidden;
    }

    /* dot-grid background */
    .left::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image: radial-gradient(circle, #2a3045 1px, transparent 1px);
      background-size: 32px 32px;
      opacity: 0.6;
    }

    /* amber glow top right */
    .left::after {
      content: '';
      position: absolute;
      top: -80px;
      right: -80px;
      width: 320px;
      height: 320px;
      background: radial-gradient(circle, rgba(245,166,35,0.08) 0%, transparent 70%);
      pointer-events: none;
    }

    /* watermark */
    .wm {
      font-family: 'Bebas Neue', sans-serif;
      font-size: clamp(120px, 16vw, 220px);
      color: var(--amber);
      opacity: 0.05;
      position: absolute;
      bottom: -30px;
      left: -16px;
      line-height: 1;
      letter-spacing: -4px;
      user-select: none;
      pointer-events: none;
    }

    /* logo */
    .logo {
      position: relative;
      z-index: 2;
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: auto;
    }
    .logo-icon {
      width: 38px; height: 38px;
      background: var(--amber);
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }
    .logo-icon i { color: var(--bg); font-size: 17px; }
    .logo-text {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 22px;
      letter-spacing: 3px;
      color: var(--text);
    }
    .logo-text span { color: var(--amber); }

    /* hero content */
    .hero {
      position: relative;
      z-index: 2;
      padding-top: 60px;
    }

    .accent-line {
      width: 56px; height: 3px;
      background: var(--amber);
      border-radius: 2px;
      margin-bottom: 24px;
    }

    .hero h1 {
      font-family: 'Bebas Neue', sans-serif;
      font-size: clamp(40px, 5.5vw, 72px);
      line-height: 1.0;
      letter-spacing: 1.5px;
      color: var(--text);
      margin-bottom: 18px;
    }

    .hero p {
      font-size: 14px;
      color: var(--muted);
      line-height: 1.75;
      max-width: 380px;
      margin-bottom: 40px;
    }

    .stats {
      display: flex;
      gap: 0;
    }
    .stat {
      padding-right: 32px;
      margin-right: 32px;
      border-right: 1px solid var(--border);
    }
    .stat:last-child { border-right: none; padding-right: 0; margin-right: 0; }
    .stat .val {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 32px;
      color: var(--amber);
      letter-spacing: 1px;
      line-height: 1;
    }
    .stat .lbl {
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 2.5px;
      color: var(--muted);
      margin-top: 4px;
    }

    /* ─── RIGHT ────────────────────────── */
    .right {
      width: 460px;
      flex-shrink: 0;
      background: var(--bg);
      border-left: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 52px 48px;
    }

    /* form header */
    .form-tag {
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 3.5px;
      color: var(--muted);
      margin-bottom: 8px;
    }
    .form-title {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 42px;
      letter-spacing: 2px;
      color: var(--text);
      line-height: 1;
      margin-bottom: 8px;
    }
    .form-desc {
      font-size: 13px;
      color: var(--muted);
      margin-bottom: 36px;
      line-height: 1.6;
    }

    /* fields */
    .field { margin-bottom: 18px; }

    .field label {
      display: block;
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 2.5px;
      color: var(--muted);
      margin-bottom: 7px;
    }

    .field-wrap {
      position: relative;
    }
    .field-wrap input {
      display: block;
      width: 100%;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 9px;
      padding: 13px 44px 13px 16px;
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      color: var(--text);
      outline: none;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .field-wrap input::placeholder { color: var(--muted); opacity: 1; }
    .field-wrap input:focus {
      border-color: var(--amber);
      box-shadow: 0 0 0 3px var(--amber-glow);
    }
    .field-wrap input.is-invalid { border-color: var(--error); }
    .field-wrap .ico {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted);
      font-size: 13px;
      pointer-events: none;
    }
    .invalid-feedback {
      display: block;
      font-size: 12px;
      color: var(--error);
      margin-top: 5px;
    }

    /* remember + submit */
    .row-action {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-top: 28px;
    }

    .remember {
      display: flex;
      align-items: center;
      gap: 9px;
      cursor: pointer;
      font-size: 13px;
      color: var(--muted);
      white-space: nowrap;
      user-select: none;
    }
    .remember input[type="checkbox"] { display: none; }
    .chk-box {
      width: 17px; height: 17px;
      flex-shrink: 0;
      border: 1px solid var(--border);
      border-radius: 4px;
      background: var(--card);
      transition: background 0.2s, border-color 0.2s;
      display: grid;
      place-items: center;
    }
    .chk-box svg { opacity: 0; transition: opacity 0.15s; }
    .remember input:checked + .chk-box {
      background: var(--amber);
      border-color: var(--amber);
    }
    .remember input:checked + .chk-box svg { opacity: 1; }

    .btn-submit {
      flex: 1;
      padding: 13px 24px;
      background: var(--amber);
      color: #0d0f14;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px;
      font-weight: 600;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      border: none;
      border-radius: 9px;
      cursor: pointer;
      transition: background 0.18s, transform 0.12s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    .btn-submit:hover { background: #f9be55; }
    .btn-submit:active { transform: scale(0.98); }

    /* demo creds */
    .demo {
      margin-top: 28px;
      padding: 15px 18px;
      background: var(--card);
      border: 1px dashed var(--border);
      border-radius: 10px;
    }
    .demo-hd {
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 2.5px;
      color: #b87318;
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 7px;
    }
    .cred {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      font-size: 12px;
      color: var(--muted);
      padding: 6px 0;
    }
    .cred + .cred { border-top: 1px solid var(--border); }
    .badge {
      font-size: 9px;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      padding: 3px 10px;
      border-radius: 99px;
      background: rgba(245,166,35,0.12);
      color: var(--amber);
      white-space: nowrap;
      flex-shrink: 0;
    }

    /* ═══════════════════════════════════
       MOBILE — single column
    ═══════════════════════════════════ */
    @media (max-width: 800px) {
      .page { flex-direction: column; }

      .left {
        flex: none;
        padding: 28px 24px 36px;
      }
      .wm { font-size: 110px; bottom: -14px; left: -8px; }
      .logo { margin-bottom: 36px; }
      .hero { padding-top: 0; }
      .hero h1 { font-size: 38px; }
      .hero p  { font-size: 13px; margin-bottom: 28px; }
      .stat .val { font-size: 24px; }
      .stat { padding-right: 20px; margin-right: 20px; }

      .right {
        width: 100%;
        border-left: none;
        border-top: 1px solid var(--border);
        padding: 36px 24px 52px;
        justify-content: flex-start;
      }
    }

    @media (max-width: 420px) {
      .left { padding: 24px 18px 30px; }
      .right { padding: 28px 18px 44px; }
      .hero p { display: none; }

      .row-action {
        flex-direction: column;
        align-items: stretch;
      }
      .btn-submit { justify-content: center; }

      .cred { flex-direction: column; align-items: flex-start; gap: 4px; }
    }
  </style>
</head>
<body>

<div class="page">

  <!-- ══ LEFT PANEL ══════════════════════════════ -->
  <div class="left">
    <div class="wm">LMS</div>

    <div class="logo">
      <div class="logo-icon"><i class="fas fa-hard-hat"></i></div>
      <div class="logo-text">Labor<span>System</span></div>
    </div>

    <div class="hero">
      <div class="accent-line"></div>
      <h1>Workforce<br>Intelligence<br>Platform</h1>
      <p>Real-time visibility into your labor operations — schedules, compliance, payroll and performance, all in one place.</p>
      <div class="stats">
        <div class="stat">
          <div class="val">24/7</div>
          <div class="lbl">Monitoring</div>
        </div>
        <div class="stat">
          <div class="val">99.9%</div>
          <div class="lbl">Uptime</div>
        </div>
        <!-- <div class="stat">
          <div class="val">ISO</div>
          <div class="lbl">Certified</div>
        </div> -->
      </div>
    </div>
  </div>

  <!-- ══ RIGHT PANEL ═════════════════════════════ -->
  <div class="right">
    <p class="form-tag">Labor Management System</p>
    <h2 class="form-title">Sign In</h2>
    <p class="form-desc">Enter your credentials to access the dashboard.</p>

    <form action="{{ route('login') }}" method="post" novalidate>
      @csrf

      <div class="field">
        <label for="login-field">Username or Email</label>
        <div class="field-wrap">
          <input
            type="text"
            id="login-field"
            name="login"
            class="@error('login') is-invalid @enderror"
            placeholder="you@company.com"
            value="{{ old('login') }}"
            required
            autofocus
          >
          <span class="ico"><i class="fas fa-user"></i></span>
        </div>
        @error('login')
          <span class="invalid-feedback">{{ $message }}</span>
        @enderror
      </div>

      <div class="field">
        <label for="password-field">Password</label>
        <div class="field-wrap">
          <input
            type="password"
            id="password-field"
            name="password"
            class="@error('password') is-invalid @enderror"
            placeholder="••••••••"
            required
          >
          <span class="ico"><i class="fas fa-lock"></i></span>
        </div>
        @error('password')
          <span class="invalid-feedback">{{ $message }}</span>
        @enderror
      </div>

      <div class="row-action">
        <label class="remember">
          <input type="checkbox" name="remember" id="remember">
          <span class="chk-box">
            <svg width="9" height="7" viewBox="0 0 9 7" fill="none">
              <path d="M1 3.5L3.5 6L8 1" stroke="#0d0f14" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </span>
          Remember me
        </label>

        <button type="submit" class="btn-submit">
          Sign In <i class="fas fa-arrow-right"></i>
        </button>
      </div>
    </form>

    <div class="demo">
      <div class="demo-hd">
        <i class="fas fa-key"></i> Demo Credentials
      </div>
      <div class="cred">
        <span>admin@example.com / password</span>
        <span class="badge">Admin</span>
      </div>
      <div class="cred">
        <span>supervisor@example.com / password</span>
        <span class="badge">Supervisor</span>
      </div>
    </div>
  </div>

</div>

</body>
</html>