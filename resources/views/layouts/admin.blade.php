<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Admin Panel | Portfolio Afifah')</title>
  <style>
    :root {
      --primary: #8865b5;
      --primary-hover: #724ea1;
      --dark: #392b50;
      --dark-deep: #292038;
      --light: #f1ebf8;
      --bg: #fcfbff;
      --surface: #ffffff;
      --text: #716b7b;
      --border: #e6ddf2;
      --sidebar-w: 260px;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: var(--bg);
      color: var(--dark);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .app-shell {
      display: flex;
      flex: 1;
      min-height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      width: var(--sidebar-w);
      background: var(--surface);
      border-right: 1px solid var(--border);
      padding: 22px 16px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      z-index: 120;
      transition: transform 0.28s ease;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 6px 10px 18px;
      border-bottom: 1px solid var(--border);
      margin-bottom: 16px;
      text-decoration: none;
      color: var(--dark);
    }

    .brand-badge {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      background: var(--primary);
      color: #fff;
      display: grid;
      place-items: center;
      font-weight: 800;
      font-size: 14px;
    }

    .brand-title {
      font-size: 16px;
      font-weight: 800;
      line-height: 1.2;
    }

    .brand-sub {
      font-size: 11.5px;
      color: var(--text);
    }

    .nav-group-label {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: var(--text);
      padding: 0 12px 8px;
    }

    .sidebar-nav {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    .sidebar-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 12px;
      border-radius: 11px;
      text-decoration: none;
      color: var(--dark);
      font-size: 13.5px;
      font-weight: 600;
      transition: background 0.2s ease, color 0.2s ease;
    }

    .sidebar-link:hover,
    .sidebar-link.active {
      background: var(--light);
      color: var(--primary);
    }

    .sidebar-footer {
      padding-top: 14px;
      border-top: 1px solid var(--border);
      font-size: 12px;
      color: var(--text);
    }

    .logout-form {
      margin-top: 14px;
    }

    .logout-btn {
      width: 100%;
      justify-content: center;
      padding: 9px 12px;
    }

    /* Main Column (Navbar + Content + Footer) */
    .main-col {
      flex: 1;
      margin-left: var(--sidebar-w);
      display: flex;
      flex-direction: column;
      min-width: 0;
    }

    /* Navbar */
    .navbar {
      height: 66px;
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--border);
      padding: 0 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 90;
    }

    .nav-left {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .burger-btn {
      display: none;
      width: 38px;
      height: 38px;
      border-radius: 10px;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--dark);
      font-size: 18px;
      cursor: pointer;
    }

    .nav-page-title {
      font-size: 16px;
      font-weight: 800;
      color: var(--dark);
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .btn {
      padding: 9px 16px;
      border-radius: 10px;
      border: none;
      font-weight: 700;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      transition: background 0.2s ease, transform 0.2s ease;
    }

    .btn:hover {
      transform: translateY(-1px);
    }

    .btn-primary {
      background: var(--primary);
      color: #fff;
    }

    .btn-primary:hover {
      background: var(--primary-hover);
    }

    .btn-outline {
      background: var(--light);
      color: var(--dark);
    }

    .btn-danger {
      background: #fdecef;
      color: #b4233c;
      padding: 6px 12px;
      font-size: 12px;
    }

    /* Content Area */
    .content-area {
      flex: 1;
      padding: 28px;
      max-width: 1180px;
      width: 100%;
    }

    /* Footer */
    .admin-footer {
      background: var(--dark-deep);
      color: #cbbdd9;
      padding: 18px 28px;
      font-size: 12.5px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
    }

    .overlay-backdrop {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(41, 32, 56, 0.45);
      z-index: 110;
    }

    .overlay-backdrop.show {
      display: block;
    }

    @media (max-width: 900px) {
      .sidebar {
        transform: translateX(-100%);
      }
      .sidebar.open {
        transform: translateX(0);
      }
      .main-col {
        margin-left: 0;
      }
      .burger-btn {
        display: inline-grid;
        place-items: center;
      }
      .navbar, .content-area, .admin-footer {
        padding-left: 18px;
        padding-right: 18px;
      }
    }
  </style>
  @stack('styles')
</head>
<body>
  <div class="overlay-backdrop" id="sidebar-backdrop"></div>

  <div class="app-shell">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
      <div>
        <a href="{{ route('admin.dashboard') }}" class="brand">
          <div class="brand-badge">NA</div>
          <div>
            <div class="brand-title">Afifah Admin</div>
            <div class="brand-sub">Portfolio CMS</div>
          </div>
        </a>

<div class="nav-group-label">Menu Konten</div>
        <nav class="sidebar-nav">
          <a href="{{ route('admin.profile.index') }}" class="sidebar-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
            Profil
          </a>
          <a href="{{ route('admin.experiences.index') }}" class="sidebar-link {{ request()->routeIs('admin.experiences.*') ? 'active' : '' }}">
              Experience
            </a>
          <a href="{{ route('admin.projects.index') }}" class="sidebar-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
            Project Experience
          </a>
          <a href="{{ route('admin.competencies.index') }}" class="sidebar-link {{ request()->routeIs('admin.competencies.*') ? 'active' : '' }}">
            Competencies
          </a>
          <a href="{{ route('admin.achievements.index') }}" class="sidebar-link {{ request()->routeIs('admin.achievements.*') ? 'active' : '' }}">
            Awards & Certs
          </a>
          <a href="{{ route('admin.activities.index') }}" class="sidebar-link {{ request()->routeIs('admin.activities.*') ? 'active' : '' }}">
            Activity
          </a>
          <a href="{{ route('admin.analytics.index') }}" class="sidebar-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
            Analytics Kunjungan
          </a>
        </nav>
      </div>

      <div class="sidebar-footer">
        <div><strong>Status:</strong> Local / CMS Ready</div>
        <div style="margin-top: 4px;">Palet Warna: Ungu Pastel</div>
        <form action="{{ route('logout') }}"
              method="POST"
              class="logout-form js-confirm-logout"
              data-confirm-message="Yakin ingin keluar dari panel admin?">
          @csrf
          <button type="submit" class="btn btn-danger logout-btn">Keluar</button>
        </form>
      </div>
    </aside>

    <!-- Main Column -->
    <div class="main-col">
      <!-- Navbar -->
      <header class="navbar">
        <div class="nav-left">
          <button type="button" class="burger-btn" id="burger-btn" aria-label="Buka menu sidebar">☰</button>
          <div class="nav-page-title">@yield('page_title', 'Dashboard Admin')</div>
        </div>

        <div class="nav-actions">
          <a href="{{ route('portfolio.home') }}" target="_blank" class="btn btn-outline">Lihat Web Publik ↗</a>
        </div>
      </header>

      <!-- Content -->
      <main class="content-area">
        @yield('content')
      </main>

      <!-- Footer -->
      <footer class="admin-footer">
        <span>© {{ date('Y') }} Nur Afifah Uswatun Khasanah — Admin Panel</span>
        <span>Laravel Portfolio Management</span>
      </footer>
    </div>
  </div>

  <script>
    const sidebar = document.getElementById('sidebar');
    const burgerBtn = document.getElementById('burger-btn');
    const backdrop = document.getElementById('sidebar-backdrop');
    const sidebarLinks = document.querySelectorAll('.sidebar-link');

    function toggleSidebar(force) {
      const open = typeof force === 'boolean' ? force : !sidebar.classList.contains('open');
      sidebar.classList.toggle('open', open);
      backdrop.classList.toggle('show', open);
    }

    burgerBtn?.addEventListener('click', () => toggleSidebar());
    backdrop?.addEventListener('click', () => toggleSidebar(false));

    sidebarLinks.forEach(link => {
      link.addEventListener('click', () => {
        sidebarLinks.forEach(l => l.classList.remove('active'));
        link.classList.add('active');
        if (window.innerWidth <= 900) toggleSidebar(false);
      });
    });
  </script>
  @vite('resources/js/admin.js')
  @stack('scripts')
</body>
</html>