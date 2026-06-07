<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PGH — Staff Portal</title>
  <style>
    /* ===================================================================
       Design tokens — inlined (LAN: no CDN)
       =================================================================== */
    *, *::before, *::after { box-sizing: border-box; }
    html, body { margin: 0; padding: 0; height: 100%; }
    button, input { font: inherit; color: inherit; }
    ::selection { background: oklch(64% 0.12 178 / 0.2); color: oklch(98% 0.008 100); }

    :root {
      /* ink scale — dark-first, warm-neutral */
      --ink-5:  oklch(36% 0.009 110);
      --ink-6:  oklch(46% 0.010 110);
      --ink-7:  oklch(56% 0.011 110);
      --ink-8:  oklch(66% 0.012 110);
      --ink-9:  oklch(76% 0.014 110);
      --ink-10: oklch(86% 0.014 105);
      --ink-11: oklch(93% 0.012 100);
      --ink-12: oklch(98% 0.008 100);

      /* surfaces */
      --panel:   oklch(15% 0.004 196);
      --panel-2: oklch(17.5% 0.005 196);
      --field:   oklch(20% 0.006 196);

      /* hairlines */
      --hair:        oklch(100% 0 0 / 0.08);
      --hair-strong: oklch(100% 0 0 / 0.14);

      /* accent — clinical teal */
      --accent:       oklch(64% 0.12 178);
      --accent-hover: oklch(69% 0.12 178);
      --accent-press: oklch(58% 0.11 178);
      --accent-fg:    oklch(16% 0.03 196);
      --accent-soft:  oklch(64% 0.12 178 / 0.12);
      --accent-line:  oklch(64% 0.12 178 / 0.35);

      /* semantic */
      --negative:     oklch(68% 0.19 25);
      --negative-dim: oklch(68% 0.19 25 / 0.14);
      --warn:         oklch(80% 0.14 80);

      /* motion */
      --ease-out:  cubic-bezier(0.20, 0, 0, 1);
      --dur-fast:  120ms;

      /* type */
      --font-sans: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
      --font-mono: 'Consolas', 'SF Mono', 'Menlo', ui-monospace, monospace;

      /* radius */
      --radius-sm: 2px;
      --radius-md: 4px;
    }

    /* ===================================================================
       Layout
       =================================================================== */
    body {
      font-family: var(--font-sans);
      font-size: 14px;
      line-height: 1.5;
      color: var(--ink-11);
      background: var(--panel);
      -webkit-font-smoothing: antialiased;
      overflow: hidden;
    }

    .stage {
      height: 100vh;
      display: grid;
      grid-template-columns: 1.15fr 0.85fr;
      background: var(--panel);
    }

    @media (max-width: 940px) {
      body { overflow: auto; }
      .stage { grid-template-columns: 1fr; height: auto; min-height: 100vh; }
    }

    /* ===================================================================
       Brand zone (left)
       =================================================================== */
    .brand {
      position: relative;
      overflow: hidden;
      border-right: 1px solid var(--hair-strong);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: clamp(40px, 5.2vw, 76px);
      background: var(--panel);
    }

    /* faint structural column rules */
    .brand__rules {
      position: absolute; inset: 0; pointer-events: none;
      background-image: linear-gradient(90deg, var(--hair) 1px, transparent 1px);
      background-size: 25% 100%;
      opacity: 0.5;
      mask-image: linear-gradient(180deg, transparent, #000 22%, #000 78%, transparent);
    }

    /* oversized structural cross — cropped bottom-right */
    .brand__glyph {
      position: absolute; right: -70px; bottom: -70px;
      width: 340px; height: 340px; pointer-events: none;
      color: oklch(100% 0 0 / 0.05);
    }
    .brand__glyph svg { width: 100%; height: 100%; }

    /* only direct content children stack in z */
    .brand > .lockup,
    .brand > .hero,
    .brand > .brand__foot { position: relative; z-index: 1; }

    /* lockup */
    .lockup { display: flex; align-items: center; gap: 14px; }
    .mark {
      width: 46px; height: 46px; flex: none;
      border: 1px solid var(--accent-line);
      background: var(--accent-soft);
      display: grid; place-items: center;
      border-radius: var(--radius-md);
    }
    .mark svg { width: 24px; height: 24px; color: var(--accent); }
    .lockup b {
      font-weight: 600; font-size: 14px; letter-spacing: 0.01em;
      color: var(--ink-12); display: block;
    }
    .lockup span {
      font-family: var(--font-mono); font-size: 11px;
      letter-spacing: 0.18em; text-transform: uppercase;
      color: var(--ink-7); display: block; margin-top: 4px;
    }

    /* hero */
    .hero { max-width: 600px; }
    .hero .eyebrow { color: var(--accent); margin-bottom: 24px; display: block; }
    .hero h1 {
      color: var(--ink-12);
      font-size: clamp(34px, 4.4vw, 58px);
      font-weight: 600; line-height: 1.02; letter-spacing: -0.028em;
      margin: 0; text-wrap: balance;
    }
    .hero .rule {
      width: 100%; height: 1px;
      background: var(--hair-strong);
      margin: 34px 0 24px;
    }
    .hero p {
      color: var(--ink-8); font-size: 15px; line-height: 1.6;
      margin: 0; max-width: 440px;
    }
    .hero p b { color: var(--ink-10); font-weight: 500; }

    /* eyebrow — reusable */
    .eyebrow {
      font-family: var(--font-mono);
      font-size: 11px; font-weight: 500;
      letter-spacing: 0.08em; text-transform: uppercase;
      color: var(--ink-6);
    }

    /* brand foot */
    .brand__foot {
      display: flex; align-items: center; gap: 10px;
      font-family: var(--font-mono);
      font-size: 11.5px; letter-spacing: 0.04em;
      color: var(--ink-6);
    }
    .brand__foot svg { width: 13px; height: 13px; }
    .brand__foot .dot {
      width: 5px; height: 5px;
      border-radius: 50%;
      background: var(--accent);
      flex: none;
    }

    /* ===================================================================
       Auth zone (right)
       =================================================================== */
    .auth {
      position: relative;
      background: var(--panel-2);
      display: flex; align-items: center; justify-content: center;
      padding: clamp(36px, 5vw, 60px);
    }

    .form { width: 100%; max-width: 352px; }
    .form > .eyebrow { color: var(--ink-6); display: block; }
    .form h2 {
      font-size: 27px; font-weight: 600; letter-spacing: -0.02em;
      color: var(--ink-12); margin: 16px 0 0;
    }
    .form .sub { color: var(--ink-7); font-size: 14px; margin: 8px 0 0; }

    /* fields */
    .fields { margin-top: 34px; display: flex; flex-direction: column; gap: 20px; }
    .field { display: flex; flex-direction: column; gap: 9px; }
    .field__top {
      display: flex; justify-content: space-between; align-items: baseline;
    }
    .field__top label {
      font-family: var(--font-mono); font-size: 11px; font-weight: 500;
      letter-spacing: 0.12em; text-transform: uppercase; color: var(--ink-7);
    }

    /* input wrapper */
    .input-wrap {
      display: flex; align-items: center;
      background: var(--field);
      border: 1px solid var(--hair-strong);
      border-radius: var(--radius-md);
      transition: border-color var(--dur-fast) var(--ease-out),
                  box-shadow var(--dur-fast) var(--ease-out);
    }
    .input-wrap:hover { border-color: oklch(100% 0 0 / 0.22); }
    .input-wrap:focus-within {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px var(--accent-soft);
    }
    .input-wrap.err { border-color: var(--negative); }
    .input-wrap.err:focus-within { box-shadow: 0 0 0 3px var(--negative-dim); }

    .input-wrap .lead {
      display: grid; place-items: center;
      width: 42px; flex: none; color: var(--ink-6);
      transition: color var(--dur-fast) var(--ease-out);
    }
    .input-wrap:focus-within .lead { color: var(--accent); }
    .input-wrap.err .lead { color: var(--negative); }
    .input-wrap .lead svg { width: 16px; height: 16px; }

    .input-wrap input {
      flex: 1; min-width: 0;
      border: none; outline: none; background: transparent;
      padding: 13px 12px 13px 0;
      font-size: 14px; color: var(--ink-12);
      font-variant-numeric: tabular-nums;
    }
    .input-wrap input::placeholder { color: var(--ink-5); }

    .eye-btn {
      flex: none; width: 42px; align-self: stretch;
      border: none; background: transparent;
      color: var(--ink-6); cursor: pointer;
      display: grid; place-items: center;
      transition: color var(--dur-fast) var(--ease-out);
    }
    .eye-btn:hover { color: var(--ink-9); }
    .eye-btn svg { width: 16px; height: 16px; }

    /* inline messages */
    .msg {
      font-size: 11.5px; display: flex; align-items: center;
      gap: 6px; font-family: var(--font-mono); letter-spacing: 0.02em;
    }
    .msg svg { width: 13px; height: 13px; flex: none; }
    .msg.error { color: var(--negative); }
    .msg.warn  { color: var(--warn); }

    /* remember-me row */
    .row {
      display: flex; align-items: center;
      justify-content: space-between; margin-top: 22px;
    }
    .check {
      display: inline-flex; align-items: center;
      gap: 9px; cursor: pointer; user-select: none;
    }
    .check input[type="checkbox"] {
      position: absolute; opacity: 0; width: 0; height: 0;
    }
    .check__box {
      width: 17px; height: 17px;
      border-radius: var(--radius-sm);
      border: 1px solid var(--hair-strong);
      background: var(--field);
      display: grid; place-items: center;
      transition: all var(--dur-fast) var(--ease-out);
      flex: none;
    }
    .check__box svg {
      width: 11px; height: 11px;
      color: var(--accent-fg); opacity: 0;
      transition: opacity var(--dur-fast);
    }
    .check input:checked + .check__box {
      background: var(--accent); border-color: var(--accent);
    }
    .check input:checked + .check__box svg { opacity: 1; }
    .check input:focus-visible + .check__box {
      box-shadow: 0 0 0 3px var(--accent-soft);
    }
    .check__label { font-size: 13px; color: var(--ink-9); }

    /* submit button */
    .btn {
      margin-top: 26px; width: 100%; height: 48px; border: none;
      border-radius: var(--radius-md);
      background: var(--accent); color: var(--accent-fg);
      font-size: 14px; font-weight: 600; letter-spacing: 0.02em;
      cursor: pointer;
      display: inline-flex; align-items: center; justify-content: center; gap: 9px;
      transition: background var(--dur-fast) var(--ease-out),
                  transform  var(--dur-fast) var(--ease-out);
    }
    .btn:hover:not(:disabled) { background: var(--accent-hover); }
    .btn:active:not(:disabled) {
      background: var(--accent-press); transform: translateY(1px);
    }
    .btn:focus-visible {
      outline: none;
      box-shadow: 0 0 0 2px var(--panel-2), 0 0 0 4px var(--accent-line);
    }
    .btn:disabled { cursor: default; opacity: 0.7; }
    .btn svg { width: 16px; height: 16px; }

    /* spinner */
    .spinner {
      width: 15px; height: 15px; border-radius: 50%;
      border: 2px solid oklch(0% 0 0 / 0.25);
      border-top-color: var(--accent-fg);
      animation: spin 0.7s linear infinite; display: none;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* divider + foot */
    .divider { height: 1px; background: var(--hair); margin: 28px 0 18px; }
    .foot { font-size: 12.5px; color: var(--ink-6); line-height: 1.55; }
    .foot a {
      color: var(--ink-9);
      text-decoration: underline; text-underline-offset: 2px;
      text-decoration-color: var(--hair-strong);
    }
    .foot a:hover { text-decoration-color: var(--accent); }

    /* demo quick-fill */
    .demo-section { margin-top: 28px; }
    .demo-label {
      font-family: var(--font-mono); font-size: 10px; font-weight: 500;
      letter-spacing: 0.12em; text-transform: uppercase; color: var(--ink-5);
      display: flex; align-items: center; gap: 8px; margin-bottom: 12px;
    }
    .demo-label::before, .demo-label::after {
      content: ''; flex: 1; height: 1px; background: var(--hair);
    }
    .demo-roles {
      display: grid; grid-template-columns: repeat(3, 1fr); gap: 7px;
    }
    .demo-btn {
      border: 1px solid var(--hair-strong);
      background: transparent;
      border-radius: var(--radius-md);
      padding: 8px 6px;
      cursor: pointer;
      display: flex; flex-direction: column;
      align-items: center; gap: 3px;
      transition: border-color var(--dur-fast) var(--ease-out),
                  background var(--dur-fast) var(--ease-out);
    }
    .demo-btn:hover {
      border-color: var(--accent-line);
      background: var(--accent-soft);
    }
    .demo-btn:active { background: oklch(64% 0.12 178 / 0.18); }
    .demo-btn .role-name {
      font-size: 11.5px; font-weight: 500; color: var(--ink-9);
    }
    .demo-btn .role-id {
      font-family: var(--font-mono); font-size: 9.5px;
      color: var(--ink-5); letter-spacing: 0.04em;
    }

    /* server-side error (Laravel session) */
    .server-error {
      display: flex; align-items: center; gap: 8px;
      margin-top: 20px; padding: 10px 12px;
      background: var(--negative-dim);
      border: 1px solid oklch(68% 0.19 25 / 0.3);
      border-radius: var(--radius-md);
      font-size: 12px; font-family: var(--font-mono);
      letter-spacing: 0.02em; color: var(--negative);
    }
    .server-error svg { width: 13px; height: 13px; flex: none; }

    @media (max-width: 940px) {
      .brand { display: none; }
    }
  </style>
</head>
<body>

<div class="stage">

  {{-- ═══ BRAND ZONE (left) ═══ --}}
  <aside class="brand">

    {{-- faint structural column rules --}}
    <div class="brand__rules" aria-hidden="true"></div>

    {{-- oversized structural cross, cropped bottom-right --}}
    <div class="brand__glyph" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.5">
        <path d="M9.5 2.5h5a1 1 0 0 1 1 1V8.5H20.5a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H15.5V20.5a1 1 0 0 1-1 1h-5a1 1 0 0 1-1-1V15.5H3.5a1 1 0 0 1-1-1v-5a1 1 0 0 1 1-1H8.5V3.5a1 1 0 0 1 1-1Z"/>
      </svg>
    </div>

    {{-- lockup --}}
    <div class="lockup">
      <div class="mark">
        <svg viewBox="0 0 24 24" fill="currentColor">
          <path d="M9.5 2.5h5a1 1 0 0 1 1 1V8.5H20.5a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H15.5V20.5a1 1 0 0 1-1 1h-5a1 1 0 0 1-1-1V15.5H3.5a1 1 0 0 1-1-1v-5a1 1 0 0 1 1-1H8.5V3.5a1 1 0 0 1 1-1Z"/>
        </svg>
      </div>
      <div>
        <b>Pinnacle General Hospital</b>
        <span>PGH &middot; Staff Portal</span>
      </div>
    </div>

    {{-- hero --}}
    <div class="hero">
      <span class="eyebrow">Secure staff portal</span>
      <h1>Pinnacle General Hospital</h1>
      <div class="rule"></div>
      <p>Sign in to access <b>patient records</b>, <b>clinical workflows</b>, and the <b>Receptionist, Doctor, Nurse &amp; OT</b> portals. Authorized personnel only.</p>
    </div>

    {{-- foot --}}
    <div class="brand__foot">
      <span class="dot"></span>
      <span>AUTHORIZED PERSONNEL ONLY &middot; ALL ACCESS IS LOGGED</span>
    </div>

  </aside>

  {{-- ═══ AUTH ZONE (right) ═══ --}}
  <main class="auth">
    <form class="form" id="login-form" action="{{ url('/admin/login_users') }}" method="post" novalidate>
      @csrf

      <span class="eyebrow">Staff access</span>
      <h2>Sign in</h2>
      <p class="sub">Use your hospital-issued credentials to continue.</p>

      <div class="fields">

        {{-- User ID --}}
        <div class="field">
          <div class="field__top">
            <label for="uid">User ID</label>
          </div>
          <div class="input-wrap" id="uid-wrap">
            <span class="lead">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
              </svg>
            </span>
            <input
              id="uid"
              type="text"
              name="user_id"
              placeholder="e.g. AD-M-001"
              autocomplete="username"
              spellcheck="false"
              value="{{ old('user_id') }}"
            >
          </div>
          <div class="msg error" id="uid-err" style="display:none">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4m0 4h.01"/>
            </svg>
            <span id="uid-err-text"></span>
          </div>
        </div>

        {{-- Password --}}
        <div class="field">
          <div class="field__top">
            <label for="pw">Password</label>
          </div>
          <div class="input-wrap" id="pw-wrap">
            <span class="lead">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
            </span>
            <input
              id="pw"
              type="password"
              name="password"
              placeholder="••••••••"
              autocomplete="current-password"
            >
            <button type="button" class="eye-btn" id="eye-btn" aria-label="Show password" onclick="togglePw()">
              {{-- eye icon --}}
              <svg id="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>
              </svg>
            </button>
          </div>
          <div class="msg error" id="pw-err" style="display:none">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4m0 4h.01"/>
            </svg>
            <span id="pw-err-text"></span>
          </div>
          <div class="msg warn" id="caps-warn" style="display:none">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="m12 4 8 8h-5v4H9v-4H4l8-8Z"/><path d="M9 20h6"/>
            </svg>
            Caps Lock is on
          </div>
        </div>

      </div>

      {{-- Remember me --}}
      <div class="row">
        <label class="check">
          <input type="checkbox" name="remember" id="remember" checked>
          <span class="check__box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="m20 6-11 11-5-5"/>
            </svg>
          </span>
          <span class="check__label">Keep me signed in</span>
        </label>
      </div>

      {{-- Submit --}}
      <button type="submit" class="btn" id="submit-btn" name="login">
        <span id="btn-label">Sign in</span>
        <div class="spinner" id="btn-spinner"></div>
        <svg id="btn-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 12h14m-6-6 6 6-6 6"/>
        </svg>
      </button>

      {{-- Server-side error from Laravel --}}
      @if(session('msg'))
      <div class="server-error">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4m0 4h.01"/>
        </svg>
        {{ session('msg') }}
      </div>
      @endif

      <div class="divider"></div>

      {{-- Demo quick-fill --}}
      <div class="demo-section">
        <div class="demo-label">Demo access</div>
        <div class="demo-roles">
          <button type="button" class="demo-btn" onclick="fillDemo('AD-M-001','admin123')">
            <span class="role-name">Admin</span>
            <span class="role-id">AD-M-001</span>
          </button>
          <button type="button" class="demo-btn" onclick="fillDemo('D-M-001','demo1234')">
            <span class="role-name">Doctor</span>
            <span class="role-id">D-M-001</span>
          </button>
          <button type="button" class="demo-btn" onclick="fillDemo('R-M-001','demo1234')">
            <span class="role-name">Reception</span>
            <span class="role-id">R-M-001</span>
          </button>
          <button type="button" class="demo-btn" onclick="fillDemo('N-M-001','demo1234')">
            <span class="role-name">Nurse</span>
            <span class="role-id">N-M-001</span>
          </button>
          <button type="button" class="demo-btn" onclick="fillDemo('OT-M-001','demo1234')">
            <span class="role-name">OT</span>
            <span class="role-id">OT-M-001</span>
          </button>
          <button type="button" class="demo-btn" onclick="fillDemo('AC-M-001','demo1234')">
            <span class="role-name">Accounts</span>
            <span class="role-id">AC-M-001</span>
          </button>
        </div>
      </div>

    </form>
  </main>

</div>

<script>
  // Prevent back navigation
  function disableBack() { window.history.forward(); }
  setTimeout(disableBack, 0);
  window.onunload = function () { null; };

  // ── Demo quick-fill ───────────────────────────────────────────────
  function fillDemo(id, pw) {
    var uidField = document.getElementById('uid');
    var pwField  = document.getElementById('pw');
    uidField.value = id;
    pwField.value  = pw;
    // ensure error states clear
    clearErr('uid'); clearErr('pw');
    // focus sign-in button so user just hits Enter
    document.getElementById('submit-btn').focus();
  }

  // ── Password show / hide ──────────────────────────────────────────
  var pwVisible = false;
  var EYE_ON  = '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>';
  var EYE_OFF = '<path d="M10.7 5.1A10.6 10.6 0 0 1 12 5c6.5 0 10 7 10 7a18 18 0 0 1-2.2 3.2M6.6 6.6A18 18 0 0 0 2 12s3.5 7 10 7a10.6 10.6 0 0 0 4.6-1"/><path d="m9.9 9.9a3 3 0 0 0 4.2 4.2"/><path d="M2 2l20 20"/>';
  function togglePw() {
    pwVisible = !pwVisible;
    document.getElementById('pw').type = pwVisible ? 'text' : 'password';
    document.getElementById('eye-icon').innerHTML = pwVisible ? EYE_OFF : EYE_ON;
    document.getElementById('eye-btn').setAttribute('aria-label', pwVisible ? 'Hide password' : 'Show password');
  }

  // ── Caps Lock detection ───────────────────────────────────────────
  document.getElementById('pw').addEventListener('keyup', function(e) {
    if (e.getModifierState) {
      document.getElementById('caps-warn').style.display =
        e.getModifierState('CapsLock') ? 'flex' : 'none';
    }
  });
  document.getElementById('pw').addEventListener('keydown', function(e) {
    if (e.getModifierState) {
      document.getElementById('caps-warn').style.display =
        e.getModifierState('CapsLock') ? 'flex' : 'none';
    }
  });

  // ── Client-side validation ────────────────────────────────────────
  function showErr(field, text) {
    document.getElementById(field + '-wrap').classList.add('err');
    document.getElementById(field + '-err').style.display = 'flex';
    document.getElementById(field + '-err-text').textContent = text;
  }
  function clearErr(field) {
    document.getElementById(field + '-wrap').classList.remove('err');
    document.getElementById(field + '-err').style.display = 'none';
  }

  document.getElementById('uid').addEventListener('input', function() { clearErr('uid'); });
  document.getElementById('pw').addEventListener('input',  function() { clearErr('pw');  });

  document.getElementById('login-form').addEventListener('submit', function(e) {
    var uid = document.getElementById('uid').value.trim();
    var pw  = document.getElementById('pw').value;
    var ok  = true;

    clearErr('uid'); clearErr('pw');

    if (!uid) { showErr('uid', 'User ID required.'); ok = false; }
    if (!pw)  { showErr('pw',  'Password required.'); ok = false; }
    else if (pw.length < 4) { showErr('pw', 'Password too short.'); ok = false; }

    if (!ok) { e.preventDefault(); return; }

    // loading state
    document.getElementById('btn-label').textContent = 'Verifying…';
    document.getElementById('btn-arrow').style.display = 'none';
    document.getElementById('btn-spinner').style.display = 'block';
    document.getElementById('submit-btn').disabled = true;
  });
</script>

</body>
</html>
