<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin | Portfolio</title>
  <style>
    :root {
      --bg: #fcfbff;
      --surface: #ffffff;
      --light: #f1ebf8;
      --border: #e6ddf2;
      --primary: #8865b5;
      --primary-hover: #7451a1;
      --dark: #392b50;
      --text: #6b5d82;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      min-height: 100vh;
      font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      background:
        radial-gradient(circle at 15% 15%, rgba(136, 101, 181, 0.14), transparent 45%),
        radial-gradient(circle at 85% 85%, rgba(136, 101, 181, 0.11), transparent 45%),
        var(--bg);
      color: var(--dark);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .login-card {
      width: 100%;
      max-width: 420px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 24px;
      padding: 32px 28px;
      box-shadow: 0 20px 54px rgba(57, 43, 80, 0.08);
    }

    .login-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: var(--light);
      color: var(--primary);
      border: 1px solid rgba(136, 101, 181, 0.28);
      font-size: 11.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      padding: 5px 12px;
      border-radius: 999px;
      margin-bottom: 14px;
    }

    .login-title {
      font-size: 23px;
      font-weight: 800;
      letter-spacing: -0.02em;
      color: var(--dark);
      margin-bottom: 6px;
    }

    .login-sub {
      font-size: 13.5px;
      color: var(--text);
      line-height: 1.55;
      margin-bottom: 22px;
    }

    .alert-error {
      background: #fff1f3;
      border: 1px solid rgba(217, 72, 98, 0.35);
      color: #8e152b;
      padding: 12px 14px;
      border-radius: 12px;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 18px;
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 6px;
      margin-bottom: 16px;
    }

    label {
      font-size: 13px;
      font-weight: 700;
      color: var(--dark);
    }

    .input-wrap {
      position: relative;
    }

    input[type="email"],
    input[type="password"],
    input[type="text"] {
      width: 100%;
      padding: 11px 14px;
      border-radius: 12px;
      border: 1px solid var(--border);
      background: var(--bg);
      color: var(--dark);
      font-size: 14px;
      font-family: inherit;
      transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
    }

    input[type="password"],
    input[name="password"].is-visible {
      padding-right: 44px;
    }

    input:focus {
      outline: none;
      background: #fff;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(136, 101, 181, 0.15);
    }

    .toggle-pass {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background: transparent;
      color: var(--text);
      font-size: 12px;
      font-weight: 700;
      cursor: pointer;
      padding: 4px 6px;
    }

    .toggle-pass:hover {
      color: var(--primary);
    }

    .remember-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 20px;
      font-size: 13px;
      color: var(--text);
    }

    .remember-label {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-weight: 600;
      color: var(--dark);
      cursor: pointer;
    }

    input[type="checkbox"] {
      width: 16px;
      height: 16px;
      accent-color: var(--primary);
      cursor: pointer;
    }

    .btn-submit {
      width: 100%;
      padding: 12px 18px;
      border: none;
      border-radius: 12px;
      background: var(--primary);
      color: #fff;
      font-size: 14px;
      font-weight: 800;
      cursor: pointer;
      transition: background 0.2s ease, transform 0.15s ease;
    }

    .btn-submit:hover {
      background: var(--primary-hover);
      transform: translateY(-1px);
    }

    .back-link {
      display: block;
      text-align: center;
      margin-top: 18px;
      font-size: 13px;
      font-weight: 600;
      color: var(--text);
      text-decoration: none;
    }

    .back-link:hover {
      color: var(--primary);
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="login-badge">Admin Area</div>
    <h1 class="login-title">Masuk ke Panel Admin</h1>
    <p class="login-sub">Akses khusus pengelola untuk memperbarui data profil, pengalaman, proyek, kompetensi, prestasi, dan kegiatan.</p>

    @if($errors->any())
      <div class="alert-error">
        {{ $errors->first() }}
      </div>
    @endif

    <form action="{{ route('login.attempt') }}" method="POST">
      @csrf

      <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus />
      </div>

      <div class="field">
        <label for="password">Password</label>
        <div class="input-wrap">
          <input id="password" type="password" name="password" class="is-visible" placeholder="••••••••" required />
          <button type="button" class="toggle-pass" id="toggle-password">Lihat</button>
        </div>
      </div>

      <div class="remember-row">
        <label class="remember-label">
          <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} />
          <span>Ingat saya</span>
        </label>
      </div>

      <button type="submit" class="btn-submit">Masuk</button>
    </form>

    <a href="{{ route('portfolio.home') }}" class="back-link">← Kembali ke Halaman Portfolio</a>
  </div>

  <script>
    const passInput = document.getElementById('password');
    const toggleBtn = document.getElementById('toggle-password');

    toggleBtn?.addEventListener('click', () => {
      const isHidden = passInput.type === 'password';
      passInput.type = isHidden ? 'text' : 'password';
      toggleBtn.textContent = isHidden ? 'Sembunyikan' : 'Lihat';
    });
  </script>
</body>
</html>