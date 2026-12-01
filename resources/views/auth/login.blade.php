<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="theme-color" content="#f2f4ef" />
  <title>Masuk - Finance App</title>
  <style>
    :root {
      color-scheme: light;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      color: #19251f;
      background: #f2f4ef;
      font-synthesis: none;
      text-rendering: optimizeLegibility;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    * { box-sizing: border-box; }

    body {
      min-width: 320px;
      min-height: 100vh;
      min-height: 100svh;
      margin: 0;
      display: grid;
      place-items: center;
      padding: 32px;
      background:
        radial-gradient(ellipse at 12% 8%, rgba(214, 234, 202, .5), transparent 34%),
        radial-gradient(ellipse at 92% 94%, rgba(226, 232, 214, .55), transparent 32%),
        #f2f4ef;
    }

    button, input { font: inherit; }

    .auth-shell {
      width: min(1120px, 100%);
      min-height: 680px;
      display: grid;
      grid-template-columns: 1.02fr .98fr;
      overflow: hidden;
      background: #fff;
      border: 1px solid rgba(24, 49, 39, .08);
      border-radius: 28px;
      box-shadow: 0 32px 90px rgba(34, 48, 38, .12), 0 4px 12px rgba(34, 48, 38, .04);
    }

    .brand-panel {
      position: relative;
      isolation: isolate;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      overflow: hidden;
      padding: 54px 58px 44px;
      color: #f5f8f2;
      background: linear-gradient(145deg, #173b31 0%, #102e27 58%, #0d2823 100%);
    }

    .brand-panel::before {
      position: absolute;
      z-index: -1;
      inset: 0;
      content: "";
      opacity: .12;
      background-image: linear-gradient(rgba(228, 245, 222, .16) 1px, transparent 1px), linear-gradient(90deg, rgba(228, 245, 222, .16) 1px, transparent 1px);
      background-size: 46px 46px;
      mask-image: linear-gradient(135deg, black, transparent 78%);
    }

    .brand-panel::after {
      position: absolute;
      z-index: -1;
      right: -180px;
      bottom: 75px;
      width: 450px;
      height: 450px;
      content: "";
      border: 1px solid rgba(217, 241, 203, .1);
      border-radius: 50%;
      box-shadow: 0 0 0 48px rgba(217, 241, 203, .025), 0 0 0 96px rgba(217, 241, 203, .02);
    }

    .brand-lockup { display: flex; align-items: center; gap: 12px; }

    .brand-mark {
      width: 42px;
      height: 42px;
      display: grid;
      place-items: center;
      color: #173b31;
      background: #d9efc9;
      border-radius: 13px;
    }

    .brand-name { font-size: 16px; font-weight: 700; letter-spacing: -.03em; }
    .brand-caption { margin-top: 2px; color: rgba(237, 245, 233, .62); font-size: 11px; letter-spacing: .08em; text-transform: uppercase; }

    .brand-copy { max-width: 430px; margin: 54px 0 34px; }

    .eyebrow {
      margin: 0 0 16px;
      color: #cde7b7;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .15em;
      text-transform: uppercase;
    }

    .brand-copy h1 {
      margin: 0;
      font-size: clamp(34px, 4vw, 48px);
      font-weight: 600;
      line-height: 1.13;
      letter-spacing: -.055em;
    }

    .brand-copy h1 span { color: #cde7b7; }
    .brand-copy p:last-child { max-width: 355px; margin: 20px 0 0; color: rgba(239, 246, 235, .72); font-size: 14px; line-height: 1.8; }

    .visual-card {
      position: relative;
      align-self: flex-start;
      width: min(100%, 390px);
      min-height: 150px;
      padding: 19px 20px 14px;
      border: 1px solid rgba(235, 246, 229, .14);
      border-radius: 18px;
      background: linear-gradient(135deg, rgba(255, 255, 255, .1), rgba(255, 255, 255, .035));
      box-shadow: 0 16px 40px rgba(5, 23, 19, .16);
      backdrop-filter: blur(12px);
    }

    .visual-card-heading { display: flex; align-items: center; justify-content: space-between; color: rgba(239, 246, 235, .72); font-size: 11px; }
    .visual-status { display: inline-flex; align-items: center; gap: 7px; color: #d4efc1; font-size: 10px; }
    .visual-status::before { width: 6px; height: 6px; content: ""; border-radius: 50%; background: #d4efc1; box-shadow: 0 0 12px rgba(212, 239, 193, .7); }
    .visual-chart { display: block; width: 100%; height: 77px; margin-top: 12px; overflow: visible; }
    .visual-footer { display: flex; align-items: center; gap: 7px; margin-top: 4px; color: rgba(239, 246, 235, .68); font-size: 10px; }
    .visual-footer svg { color: #d4efc1; }

    .form-panel { display: grid; place-items: center; padding: 64px 68px; }
    .form-wrap { width: min(100%, 390px); }
    .form-kicker { margin: 0 0 12px; color: #6e826f; font-size: 11px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
    .form-heading { margin: 0; color: #17251e; font-size: 32px; font-weight: 650; line-height: 1.2; letter-spacing: -.045em; }
    .form-intro { margin: 10px 0 32px; color: #718078; font-size: 14px; line-height: 1.7; }
    .field { margin-top: 20px; }
    .field-label { display: block; margin-bottom: 9px; color: #33423a; font-size: 12px; font-weight: 650; }
    .input-wrap { position: relative; }

    .field-icon {
      position: absolute;
      top: 50%;
      left: 15px;
      width: 18px;
      height: 18px;
      color: #8a9a8d;
      transform: translateY(-50%);
      pointer-events: none;
    }

    .text-input {
      width: 100%;
      height: 52px;
      padding: 0 15px 0 44px;
      color: #1d2b23;
      font-size: 13px;
      border: 1px solid #dce4dc;
      border-radius: 11px;
      outline: none;
      background: #fbfcfa;
      transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
    }

    .text-input::placeholder { color: #a5b0a7; }
    .text-input:hover { border-color: #bccbbd; }
    .text-input:focus { border-color: #54816a; background: #fff; box-shadow: 0 0 0 4px rgba(69, 123, 92, .12); }
    .text-input.has-error { border-color: #d57973; }
    .password-input { padding-right: 82px; }

    .password-toggle {
      position: absolute;
      top: 50%;
      right: 13px;
      padding: 6px 2px;
      color: #63786a;
      font-size: 11px;
      font-weight: 650;
      border: 0;
      background: transparent;
      cursor: pointer;
      transform: translateY(-50%);
    }

    .password-toggle:hover { color: #224b36; }
    .password-toggle:focus-visible, .register-link:focus-visible, .submit-button:focus-visible, .remember-input:focus-visible { outline: 3px solid rgba(73, 125, 91, .3); outline-offset: 3px; }
    .field-error { margin: 7px 0 0; color: #ae3d38; font-size: 11px; line-height: 1.5; }

    .form-options { display: flex; align-items: center; justify-content: space-between; margin: 19px 0 25px; }
    .remember-label { display: inline-flex; align-items: center; gap: 9px; color: #607067; font-size: 12px; cursor: pointer; }
    .remember-input { width: 16px; height: 16px; margin: 0; accent-color: #315e43; border-radius: 4px; }

    .submit-button {
      width: 100%;
      min-height: 52px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      color: #f8fbf5;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: .01em;
      border: 1px solid #214b35;
      border-radius: 11px;
      background: linear-gradient(135deg, #315f43, #234b35);
      box-shadow: 0 8px 18px rgba(37, 81, 55, .16);
      cursor: pointer;
      transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
    }

    .submit-button:hover { transform: translateY(-1px); background: linear-gradient(135deg, #396e4e, #29583d); box-shadow: 0 11px 22px rgba(37, 81, 55, .21); }
    .submit-button:active { transform: translateY(0); }

    .register-note { margin: 25px 0 0; color: #7a8980; font-size: 12px; text-align: center; }
    .register-link { margin-left: 4px; color: #315e43; font-weight: 700; text-decoration: none; }
    .register-link:hover { color: #1e432e; text-decoration: underline; text-underline-offset: 3px; }

    .secure-note { display: flex; align-items: center; justify-content: center; gap: 7px; margin-top: 42px; color: #94a097; font-size: 10px; }
    .secure-note svg { color: #66866d; }

    @media (max-width: 850px) {
      body { padding: 22px; }
      .auth-shell { min-height: 620px; grid-template-columns: .95fr 1.05fr; }
      .brand-panel { padding: 42px 36px 34px; }
      .form-panel { padding: 48px 38px; }
      .brand-copy h1 { font-size: clamp(32px, 4.5vw, 42px); }
    }

    @media (max-width: 680px) {
      body { display: block; padding: 16px; }
      .auth-shell { width: min(480px, 100%); min-height: 0; margin: 0 auto; display: flex; flex-direction: column; border-radius: 22px; }
      .brand-panel { min-height: 220px; padding: 25px 26px 29px; }
      .brand-mark { width: 38px; height: 38px; border-radius: 12px; }
      .brand-copy { margin: 30px 0 0; }
      .brand-copy .eyebrow { margin-bottom: 9px; font-size: 9px; }
      .brand-copy h1 { max-width: 340px; font-size: clamp(27px, 7vw, 34px); }
      .brand-copy p:last-child, .visual-card { display: none; }
      .form-panel { display: block; padding: 34px 26px 28px; }
      .form-heading { font-size: 29px; }
      .form-intro { margin-bottom: 25px; }
      .secure-note { margin-top: 31px; }
    }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
    }
  </style>
</head>
<body>
  <main class="auth-shell">
    <section class="brand-panel" aria-label="Tentang Finance App">
      <div class="brand-lockup">
        <div class="brand-mark" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none">
            <path d="M4 18.5V11m5 7.5V5.5m5 13v-5m5 5V8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" />
            <path d="M3 20.5h18" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
          </svg>
        </div>
        <div>
          <div class="brand-name">Finance App</div>
          <div class="brand-caption">Ruang kerja keuangan</div>
        </div>
      </div>

      <div class="brand-copy">
        <p class="eyebrow">Lebih terarah setiap hari</p>
        <h1>Atur keuangan.<br /><span>Jalani dengan tenang.</span></h1>
        <p>Kelola aktivitas keuangan dalam satu ruang yang tertata, jelas, dan mudah diakses.</p>
      </div>

      <div class="visual-card" aria-hidden="true">
        <div class="visual-card-heading">
          <span>Alur keuangan yang tertata</span>
          <span class="visual-status">Siap digunakan</span>
        </div>
        <svg class="visual-chart" viewBox="0 0 350 78" fill="none" preserveAspectRatio="none">
          <defs>
            <linearGradient id="chartArea" x1="175" y1="8" x2="175" y2="78" gradientUnits="userSpaceOnUse">
              <stop stop-color="#CDE7B7" stop-opacity=".26" />
              <stop offset="1" stop-color="#CDE7B7" stop-opacity="0" />
            </linearGradient>
          </defs>
          <path d="M0 61C26 57 34 42 59 47C83 52 90 59 116 46C143 32 151 39 178 34C202 29 213 14 239 24C262 33 271 43 294 29C315 17 330 20 350 8V78H0V61Z" fill="url(#chartArea)" />
          <path d="M0 61C26 57 34 42 59 47C83 52 90 59 116 46C143 32 151 39 178 34C202 29 213 14 239 24C262 33 271 43 294 29C315 17 330 20 350 8" stroke="#D5EDC4" stroke-width="2.4" stroke-linecap="round" />
          <circle cx="239" cy="24" r="4" fill="#173B31" stroke="#D5EDC4" stroke-width="2" />
        </svg>
        <div class="visual-footer">
          <svg viewBox="0 0 16 16" width="13" height="13" fill="none"><path d="m3.5 8.2 2.8 2.7 6.2-6.1" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
          <span>Ringkasan, pencatatan, dan pemantauan dalam satu tempat</span>
        </div>
      </div>
    </section>

    <section class="form-panel" aria-labelledby="login-heading">
      <div class="form-wrap">
        <p class="form-kicker">Portal keuangan</p>
        <h2 class="form-heading" id="login-heading">Selamat datang kembali</h2>
        <p class="form-intro">Masuk untuk melanjutkan pengelolaan keuangan Anda.</p>

        <form method="POST" action="{{ route('login.post') }}">
          @csrf

          <div class="field">
            <label for="email" class="field-label">Alamat email</label>
            <div class="input-wrap">
              <svg class="field-icon" viewBox="0 0 20 20" fill="none" aria-hidden="true"><rect x="2.5" y="4" width="15" height="12" rx="2.5" stroke="currentColor" stroke-width="1.5" /><path d="m3.5 5.5 6.5 5 6.5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
              <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                inputmode="email"
                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                @error('email') aria-describedby="email-error" @enderror
                class="text-input @error('email') has-error @enderror"
                placeholder="nama@perusahaan.com"
              />
            </div>
            @error('email')
              <p class="field-error" id="email-error" role="alert">{{ $message }}</p>
            @enderror
          </div>

          <div class="field">
            <label for="password" class="field-label">Kata sandi</label>
            <div class="input-wrap">
              <svg class="field-icon" viewBox="0 0 20 20" fill="none" aria-hidden="true"><rect x="3" y="8.5" width="14" height="9" rx="2" stroke="currentColor" stroke-width="1.5" /><path d="M6 8.5V6a4 4 0 1 1 8 0v2.5M10 12v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" /></svg>
              <input
                type="password"
                id="password"
                name="password"
                required
                autocomplete="current-password"
                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                @error('password') aria-describedby="password-error" @enderror
                class="text-input password-input @error('password') has-error @enderror"
                placeholder="Masukkan kata sandi"
              />
              <button class="password-toggle" type="button" id="password-toggle" aria-controls="password" aria-label="Tampilkan kata sandi">Tampilkan</button>
            </div>
            @error('password')
              <p class="field-error" id="password-error" role="alert">{{ $message }}</p>
            @enderror
          </div>

          <div class="form-options">
            <label class="remember-label" for="remember">
              <input class="remember-input" type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} />
              <span>Ingat saya</span>
            </label>
          </div>

          <button class="submit-button" type="submit">
            <span>Masuk ke akun</span>
            <svg viewBox="0 0 20 20" width="17" height="17" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
          </button>

          <p class="register-note">Belum punya akun?<a class="register-link" href="{{ route('register') }}">Buat akun</a></p>
        </form>

        <div class="secure-note">
          <svg viewBox="0 0 16 16" width="13" height="13" fill="none" aria-hidden="true"><path d="M4 6.8V5.3a4 4 0 0 1 8 0v1.5m-8 0h8a1.5 1.5 0 0 1 1.5 1.5v4A1.5 1.5 0 0 1 12 13.8H4A1.5 1.5 0 0 1 2.5 12.3v-4A1.5 1.5 0 0 1 4 6.8Z" stroke="currentColor" stroke-width="1.3" /><path d="M8 9.3v2" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" /></svg>
          <span>Akses aman untuk akun Anda</span>
        </div>
      </div>
    </section>
  </main>

  <script>
    const passwordField = document.getElementById('password');
    const passwordToggle = document.getElementById('password-toggle');

    passwordToggle.addEventListener('click', () => {
      const isPasswordHidden = passwordField.type === 'password';
      passwordField.type = isPasswordHidden ? 'text' : 'password';
      passwordToggle.textContent = isPasswordHidden ? 'Sembunyikan' : 'Tampilkan';
      passwordToggle.setAttribute('aria-label', isPasswordHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
  </script>
</body>
</html>
