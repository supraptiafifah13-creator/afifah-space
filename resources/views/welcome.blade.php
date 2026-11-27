<!DOCTYPE html>
<html lang="en">
@php
  $profile = $profile ?? null;
  $fullName = (string) ($profile?->full_name ?? '');
  $shortName = (string) ($profile?->short_name ?? '');
  $headlineRole = (string) ($profile?->headline_role ?? '');
  $email = (string) ($profile?->email ?? '');
  $phone = (string) ($profile?->phone ?? '');
  $nameParts = preg_split('/\s+/', trim($fullName), -1, PREG_SPLIT_NO_EMPTY) ?: [];
  $nameLine1 = implode(' ', array_slice($nameParts, 0, 2));
  $nameLine2 = implode(' ', array_slice($nameParts, 2));
  $profileInitials = strtoupper(implode('', array_map(
      fn ($part) => mb_substr($part, 0, 1),
      array_slice($nameParts, 0, 2)
  )));
  $profileLanguages = preg_split(
      '/\s*·\s*|\r\n|\r|\n/u',
      trim((string) ($profile?->languages_text ?? '')),
      -1,
      PREG_SPLIT_NO_EMPTY
  ) ?: [];
  $educationSummary = implode(' · ', array_filter([
      $profile?->education_school,
      $profile?->education_years,
  ]));
@endphp
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ trim($fullName . ' | ' . $headlineRole, ' |') }}</title>
  @vite('resources/css/portfolio-hero-stats.css')
  @vite('resources/css/portfolio-achievements.css')
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%238865b5'/%3E%3Ctext x='50%25' y='54%25' dominant-baseline='middle' text-anchor='middle' fill='white' font-family='Arial, sans-serif' font-size='28' font-weight='bold'%3E{{ rawurlencode($profileInitials) }}%3C/text%3E%3C/svg%3E" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    :root {
      --primary: #8865b5;
      --primary-hover: #734ea3;
      --primary-soft: rgba(136, 101, 181, 0.12);
      --primary-border: rgba(136, 101, 181, 0.25);
      --dark: #392b50;
      --dark-deep: #292038;
      --light: #f1ebf8;
      --bg: #fcfbff;
      --surface: #ffffff;
      --text: #716b7b;
      --text-strong: #29243a;
      --border: #ebe3f5;
      --shadow-sm: 0 6px 24px rgba(57, 43, 80, 0.05);
      --shadow-md: 0 18px 44px rgba(57, 43, 80, 0.09);
      --shadow-lg: 0 26px 60px rgba(57, 43, 80, 0.14);
      --radius-sm: 12px;
      --radius-md: 18px;
      --radius-lg: 26px;
      --radius-xl: 34px;
      --ease-spring: cubic-bezier(0.22, 1, 0.36, 1);
      --ease-bounce: cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      scroll-behavior: smooth;
    }

    html {
      scroll-padding-top: 96px;
    }

    body {
      font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
      background: var(--bg);
      color: var(--text-strong);
      line-height: 1.65;
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
    }

    code, pre, .mono {
      font-family: 'JetBrains Mono', monospace;
    }

    /* Scroll Progress Bar */
    .scroll-progress {
      position: fixed;
      top: 0;
      left: 0;
      height: 3.5px;
      width: 0%;
      background: linear-gradient(90deg, var(--primary), #b38ee6, var(--dark));
      z-index: 200;
      transition: width 0.08s linear;
      box-shadow: 0 0 12px rgba(136, 101, 181, 0.55);
    }

    /* Keyframe Animations */
    @keyframes floatSlow {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-12px) rotate(0.8deg); }
    }

    @keyframes floatReverse {
      0%, 100% { transform: translateY(0px) scale(1); }
      50% { transform: translateY(10px) scale(1.03); }
    }

    @keyframes orbDriftA {
      0%, 100% { transform: translate(0px, 0px) scale(1); }
      33% { transform: translate(35px, -25px) scale(1.06); }
      66% { transform: translate(-22px, 20px) scale(0.96); }
    }

    @keyframes orbDriftB {
      0%, 100% { transform: translate(0px, 0px) scale(1); }
      50% { transform: translate(-40px, -28px) scale(1.08); }
    }

    @keyframes pulseDot {
      0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(136, 101, 181, 0.65); }
      70% { transform: scale(1.08); box-shadow: 0 0 0 9px rgba(136, 101, 181, 0); }
      100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(136, 101, 181, 0); }
    }

    @keyframes spinSlow {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    @keyframes heroEntrance {
      from {
        opacity: 0;
        transform: translateY(24px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes shimmerSweep {
      0% { transform: translateX(-120%) skewX(-18deg); }
      100% { transform: translateX(240%) skewX(-18deg); }
    }

    /* Reveal Animations */
    .reveal {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.75s var(--ease-spring), transform 0.75s var(--ease-spring);
      will-change: opacity, transform;
    }

    .reveal.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    .stagger-child {
      opacity: 0;
      transform: translateY(22px) scale(0.985);
      transition: opacity 0.65s var(--ease-spring), transform 0.65s var(--ease-spring);
      transition-delay: var(--stagger-delay, 0ms);
      will-change: opacity, transform;
    }

    .is-visible .stagger-child,
    .stagger-child.is-visible {
      opacity: 1;
      transform: translateY(0) scale(1);
    }

    /* Ambient Background */
    .ambient-bg {
      position: fixed;
      inset: 0;
      pointer-events: none;
      z-index: -2;
      background-image:
        radial-gradient(circle at 1px 1px, rgba(136, 101, 181, 0.13) 1px, transparent 0);
      background-size: 28px 28px;
      mask-image: linear-gradient(to bottom, rgba(0,0,0,0.75), rgba(0,0,0,0.12));
    }

    .glow-orb {
      position: fixed;
      border-radius: 50%;
      filter: blur(85px);
      pointer-events: none;
      z-index: -1;
      opacity: 0.45;
      will-change: transform;
    }

    .glow-orb.one {
      width: 440px;
      height: 440px;
      background: #dfd0f2;
      top: -120px;
      right: -90px;
      animation: orbDriftA 15s ease-in-out infinite;
    }

    .glow-orb.two {
      width: 360px;
      height: 360px;
      background: #eadff7;
      bottom: 8%;
      left: -110px;
      animation: orbDriftB 18s ease-in-out infinite;
    }

    /* Navigation */
    .nav-wrap {
      position: sticky;
      top: 14px;
      z-index: 100;
      padding: 0 6%;
      transition: transform 0.35s var(--ease-spring);
    }

    nav {
      max-width: 1240px;
      margin: 0 auto;
      height: 68px;
      padding: 0 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: rgba(255, 255, 255, 0.82);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid rgba(136, 101, 181, 0.18);
      border-radius: 20px;
      box-shadow: var(--shadow-sm);
      transition: box-shadow 0.3s ease, background 0.3s ease, transform 0.3s var(--ease-spring);
    }

    nav.scrolled {
      background: rgba(255, 255, 255, 0.94);
      box-shadow: var(--shadow-md);
      border-color: rgba(136, 101, 181, 0.28);
    }

    .logo {
      font-size: 19px;
      font-weight: 800;
      color: var(--dark);
      text-decoration: none;
      letter-spacing: -0.02em;
      display: inline-flex;
      align-items: center;
      gap: 9px;
      transition: transform 0.3s var(--ease-bounce);
    }

    .logo:hover {
      transform: scale(1.03);
    }

    .logo-mark {
      width: 34px;
      height: 34px;
      border-radius: 10px;
      background: linear-gradient(135deg, var(--primary), var(--dark));
      color: #fff;
      display: grid;
      place-items: center;
      font-size: 13px;
      font-weight: 800;
      box-shadow: 0 6px 14px rgba(136, 101, 181, 0.32);
      transition: transform 0.45s var(--ease-bounce);
    }

    .logo:hover .logo-mark {
      transform: rotate(12deg) scale(1.06);
    }

    .logo span {
      color: var(--primary);
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 6px;
      list-style: none;
    }

    .nav-links a {
      position: relative;
      text-decoration: none;
      color: #5d5668;
      font-size: 13.5px;
      font-weight: 600;
      padding: 8px 13px;
      border-radius: 10px;
      transition: color 0.25s ease, background 0.25s ease, transform 0.25s var(--ease-spring);
    }

    .nav-links a:hover,
    .nav-links a.active {
      color: var(--primary);
      background: var(--light);
    }

    .nav-links a::after {
      content: '';
      position: absolute;
      left: 50%;
      bottom: 4px;
      width: 0;
      height: 2.5px;
      border-radius: 99px;
      background: var(--primary);
      transform: translateX(-50%);
      transition: width 0.3s var(--ease-spring);
    }

    .nav-links a:hover::after,
    .nav-links a.active::after {
      width: 18px;
    }

    .nav-cta {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 9px 16px;
      border-radius: 11px;
      background: var(--primary);
      color: #fff;
      font-size: 13px;
      font-weight: 700;
      text-decoration: none;
      transition: transform 0.3s var(--ease-bounce), background 0.25s ease, box-shadow 0.25s ease;
    }

    .nav-cta:hover {
      background: var(--dark);
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(57, 43, 80, 0.2);
    }

    .nav-lang {
      padding: 8px 12px;
      border: 1px solid var(--primary-border);
      border-radius: 10px;
      background: var(--surface);
      color: var(--primary);
      font: inherit;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      transition: background 0.25s ease, color 0.25s ease;
    }

    .nav-lang:hover {
      background: var(--light);
      color: var(--dark);
    }

    .menu-toggle {
      display: none;
      width: 40px;
      height: 40px;
      border-radius: 11px;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--dark);
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: transform 0.25s ease, background 0.25s ease;
    }

    .menu-toggle:hover {
      background: var(--light);
      transform: scale(1.04);
    }

    .mobile-drawer {
      display: none;
      max-width: 1240px;
      margin: 10px auto 0;
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(16px);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 16px 20px;
      box-shadow: var(--shadow-md);
      animation: heroEntrance 0.3s var(--ease-spring);
    }

    .mobile-drawer.open {
      display: block;
    }

    .mobile-drawer ul {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .mobile-drawer a {
      display: block;
      padding: 10px 14px;
      border-radius: 10px;
      text-decoration: none;
      color: var(--dark);
      font-weight: 600;
      font-size: 14px;
      transition: background 0.2s ease, padding-left 0.25s ease;
    }

    .mobile-drawer a:hover {
      background: var(--light);
      color: var(--primary);
      padding-left: 18px;
    }

    /* Layout Container */
    .container {
      max-width: 1200px;
      margin: 0 auto;
    }

    section {
      padding: 88px 6%;
    }

    .section-header {
      max-width: 680px;
      margin: 0 auto 52px;
      text-align: center;
    }

    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--primary);
      background: var(--light);
      border: 1px solid var(--primary-border);
      padding: 6px 14px;
      border-radius: 999px;
      margin-bottom: 14px;
      transition: transform 0.3s var(--ease-bounce);
    }

    .eyebrow:hover {
      transform: translateY(-2px);
    }

    .section-header h2 {
      font-size: clamp(28px, 3.6vw, 42px);
      font-weight: 800;
      color: var(--dark);
      letter-spacing: -0.025em;
      line-height: 1.18;
      margin-bottom: 12px;
    }

    .section-header p {
      color: var(--text);
      font-size: 15.5px;
    }

    /* Buttons */
    .btn {
      position: relative;
      overflow: hidden;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      padding: 13px 22px;
      border-radius: 12px;
      font-size: 14px;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
      border: 1px solid transparent;
      transition: transform 0.32s var(--ease-bounce), background 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease, color 0.25s ease;
    }

    .btn-primary::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 45%;
      height: 100%;
      background: rgba(255, 255, 255, 0.26);
      transform: translateX(-160%) skewX(-20deg);
      transition: transform 0.65s var(--ease-spring);
    }

    .btn-primary:hover::after {
      transform: translateX(290%) skewX(-20deg);
    }

    .btn-primary {
      background: var(--primary);
      color: #fff;
      box-shadow: 0 10px 24px rgba(136, 101, 181, 0.28);
    }

    .btn-primary:hover {
      background: var(--dark);
      transform: translateY(-3px) scale(1.015);
      box-shadow: 0 14px 28px rgba(57, 43, 80, 0.24);
    }

    .btn-outline {
      background: rgba(255, 255, 255, 0.85);
      border-color: var(--primary-border);
      color: var(--dark);
    }

    .btn-outline:hover {
      background: var(--light);
      border-color: var(--primary);
      color: var(--primary);
      transform: translateY(-3px);
    }

    .btn-ghost {
      background: var(--light);
      color: var(--primary);
      border-color: transparent;
    }

    .btn-ghost:hover {
      background: #e6dcf4;
      transform: translateY(-2px);
    }

    /* Hero Section */
    .hero {
      margin-top: -24px;
      padding-top: 70px;
      padding-bottom: 72px;
    }

    .hero-grid {
      display: grid;
      grid-template-columns: 1.25fr 0.85fr;
      gap: 48px;
      align-items: center;
    }

    .hero-anim-1 { animation: heroEntrance 0.7s var(--ease-spring) both; }
    .hero-anim-2 { animation: heroEntrance 0.7s var(--ease-spring) 0.1s both; }
    .hero-anim-3 { animation: heroEntrance 0.7s var(--ease-spring) 0.18s both; }
    .hero-anim-4 { animation: heroEntrance 0.7s var(--ease-spring) 0.26s both; }
    .hero-anim-5 { animation: heroEntrance 0.7s var(--ease-spring) 0.34s both; }

    .status-pill {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      padding: 7px 14px;
      border-radius: 999px;
      background: var(--surface);
      border: 1px solid var(--border);
      box-shadow: var(--shadow-sm);
      font-size: 12.5px;
      font-weight: 600;
      color: var(--dark);
      margin-bottom: 20px;
      transition: transform 0.3s var(--ease-bounce);
    }

    .status-pill:hover {
      transform: translateY(-2px);
    }

    .status-dot {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: var(--primary);
      animation: pulseDot 2.1s infinite;
    }

    .hero h1 {
      font-size: clamp(34px, 4.6vw, 54px);
      font-weight: 800;
      letter-spacing: -0.03em;
      line-height: 1.12;
      color: var(--dark);
      margin-bottom: 14px;
    }

    .hero h1 span {
      background: linear-gradient(120deg, var(--primary), #9d79ca, var(--dark));
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .hero-role {
      font-family: 'JetBrains Mono', monospace;
      font-size: 13.5px;
      font-weight: 600;
      color: var(--primary);
      background: var(--light);
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 7px 14px;
      border-radius: 10px;
      border: 1px solid var(--primary-border);
      margin-bottom: 20px;
      min-height: 35px;
    }

    .type-cursor {
      display: inline-block;
      width: 2px;
      height: 15px;
      background: var(--primary);
      animation: blinkCursor 0.85s steps(1) infinite;
    }

    @keyframes blinkCursor {
      0%, 49% { opacity: 1; }
      50%, 100% { opacity: 0; }
    }

    .hero-bio {
      color: var(--text);
      font-size: 15.5px;
      line-height: 1.8;
      margin-bottom: 24px;
      max-width: 640px;
    }

    .hero-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 10px 18px;
      margin-bottom: 28px;
      font-size: 13.5px;
      color: var(--text);
    }

    .hero-meta span {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 4px 10px;
      border-radius: 8px;
      background: rgba(241, 235, 248, 0.55);
      transition: transform 0.25s var(--ease-bounce), background 0.25s ease;
    }

    .hero-meta span:hover {
      transform: translateY(-2px);
      background: var(--light);
    }

    .hero-meta svg {
      color: var(--primary);
      flex-shrink: 0;
    }

    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-bottom: 22px;
    }

    .social-row {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .social-chip {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 14px;
      border-radius: 11px;
      background: var(--surface);
      border: 1px solid var(--border);
      color: var(--dark);
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
      transition: transform 0.3s var(--ease-bounce), border-color 0.25s ease, color 0.25s ease, box-shadow 0.25s ease;
    }

    .social-chip:hover {
      transform: translateY(-3px);
      border-color: var(--primary);
      color: var(--primary);
      box-shadow: var(--shadow-sm);
    }

    /* Photo Card */
    .photo-showcase {
      position: relative;
      display: flex;
      justify-content: center;
      animation: floatSlow 6.5s ease-in-out infinite;
    }

    .photo-backdrop {
      position: absolute;
      width: 88%;
      height: 92%;
      top: 22px;
      right: 4%;
      border-radius: var(--radius-xl);
      background: linear-gradient(145deg, #e7daf4, #c6ace3);
      z-index: 0;
      animation: floatReverse 7.5s ease-in-out infinite;
    }

    .photo-ring {
      position: absolute;
      width: 110px;
      height: 110px;
      border-radius: 50%;
      border: 1.5px dashed rgba(136, 101, 181, 0.45);
      top: -18px;
      left: 6px;
      z-index: 0;
      animation: spinSlow 24s linear infinite;
    }

    .photo-card {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 390px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius-xl);
      padding: 14px;
      box-shadow: var(--shadow-lg);
      transition: transform 0.4s var(--ease-spring), box-shadow 0.4s ease;
    }

    .photo-card:hover {
      transform: translateY(-4px) scale(1.01);
      box-shadow: 0 30px 66px rgba(57, 43, 80, 0.17);
    }

    .photo-frame {
      position: relative;
      width: 100%;
      aspect-ratio: 4 / 4.6;
      border-radius: 24px;
      overflow: hidden;
      background: linear-gradient(155deg, var(--light), #e2d4f3);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .photo-frame img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center top;
      display: block;
      transition: transform 0.65s var(--ease-spring);
    }

    .photo-card:hover .photo-frame img {
      transform: scale(1.04);
    }

    .photo-placeholder {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 24px;
      gap: 10px;
    }

    .photo-monogram {
      width: 86px;
      height: 86px;
      border-radius: 24px;
      background: var(--surface);
      color: var(--primary);
      display: grid;
      place-items: center;
      font-size: 28px;
      font-weight: 800;
      box-shadow: var(--shadow-sm);
      border: 1px solid var(--primary-border);
      animation: floatSlow 5s ease-in-out infinite;
    }

    .photo-placeholder strong {
      font-size: 14px;
      color: var(--dark);
    }

    .photo-placeholder small {
      font-size: 12px;
      color: var(--text);
      max-width: 230px;
    }

    .photo-caption {
      padding: 14px 8px 4px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .photo-caption .name {
      font-size: 14px;
      font-weight: 800;
      color: var(--dark);
    }

    .photo-caption .sub {
      font-size: 12px;
      color: var(--text);
    }

    .gpa-badge {
      background: var(--light);
      color: var(--primary);
      border: 1px solid var(--primary-border);
      padding: 6px 11px;
      border-radius: 11px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      font-weight: 700;
      white-space: nowrap;
      transition: transform 0.25s var(--ease-bounce);
    }

    .gpa-badge:hover {
      transform: scale(1.06);
    }

    /* Bento About Section */
    .bento-grid {
      display: grid;
      grid-template-columns: 1.35fr 0.65fr;
      gap: 22px;
    }

    .bento-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 30px;
      box-shadow: var(--shadow-sm);
      transition: transform 0.35s var(--ease-spring), box-shadow 0.35s ease, border-color 0.3s ease;
    }

    .bento-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-md);
      border-color: var(--primary-border);
    }

    .bento-card h3 {
      font-size: 20px;
      font-weight: 800;
      color: var(--dark);
      margin-bottom: 14px;
    }

    .bento-card p {
      color: var(--text);
      font-size: 15px;
      line-height: 1.85;
    }

    .bento-side {
      display: flex;
      flex-direction: column;
      gap: 22px;
    }

    .metric-box {
      background: linear-gradient(145deg, var(--surface), var(--light));
      border: 1px solid var(--primary-border);
      border-radius: var(--radius-lg);
      padding: 24px;
      box-shadow: var(--shadow-sm);
      transition: transform 0.35s var(--ease-spring), box-shadow 0.35s ease;
    }

    .metric-box:hover {
      transform: translateY(-5px) scale(1.01);
      box-shadow: var(--shadow-md);
    }

    .metric-value {
      font-family: 'JetBrains Mono', monospace;
      font-size: 30px;
      font-weight: 700;
      color: var(--primary);
      line-height: 1.15;
      margin-bottom: 6px;
    }

    .metric-label {
      font-size: 13.5px;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 4px;
    }

    .metric-sub {
      font-size: 12.5px;
      color: var(--text);
    }

    .lang-list {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-top: 8px;
    }

    .lang-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 11px 14px;
      border-radius: 12px;
      background: var(--bg);
      border: 1px solid var(--border);
      font-size: 13.5px;
      transition: transform 0.25s var(--ease-spring), border-color 0.25s ease, background 0.25s ease;
    }

    .lang-item:hover {
      transform: translateX(4px);
      border-color: var(--primary-border);
      background: var(--light);
    }

    .lang-item strong {
      color: var(--dark);
    }

    .lang-item span {
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      font-weight: 600;
      color: var(--primary);
    }

    /* Experience Section */
    .exp-list {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .exp-empty {
      padding: 24px;
      border: 1px dashed var(--border);
      border-radius: var(--radius-lg);
      color: var(--text);
      text-align: center;
    }

    .exp-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 26px 28px;
      box-shadow: var(--shadow-sm);
      transition: transform 0.35s var(--ease-spring), border-color 0.25s ease, box-shadow 0.35s ease;
    }

    .exp-card:hover {
      transform: translateY(-4px);
      border-color: var(--primary-border);
      box-shadow: var(--shadow-md);
    }

    .exp-top {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: flex-start;
      gap: 14px;
      margin-bottom: 14px;
    }

    .exp-role {
      font-size: 19px;
      font-weight: 800;
      color: var(--dark);
    }

    .exp-org {
      font-size: 14px;
      font-weight: 600;
      color: var(--primary);
      margin-top: 2px;
    }

    .exp-period {
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      font-weight: 600;
      color: var(--dark);
      background: var(--light);
      border: 1px solid var(--primary-border);
      padding: 6px 12px;
      border-radius: 999px;
    }

    .exp-bullets {
      list-style: none;
      display: grid;
      gap: 9px;
      margin-top: 12px;
    }

    .exp-bullets li {
      position: relative;
      padding-left: 20px;
      color: var(--text);
      font-size: 14.5px;
      transition: transform 0.25s ease, color 0.25s ease;
    }

    .exp-bullets li:hover {
      transform: translateX(4px);
      color: var(--text-strong);
    }

    .exp-bullets li::before {
      content: "";
      position: absolute;
      left: 0;
      top: 9px;
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: var(--primary);
      transition: transform 0.25s var(--ease-bounce);
    }

    .exp-bullets li:hover::before {
      transform: scale(1.4);
    }

    /* Activities Section */
    .activity-grid {
      display: flex;
      flex-direction: row;
      gap: 18px;
      overflow-x: auto;
      overscroll-behavior-x: contain;
      padding: 4px 4px 14px;
      scroll-snap-type: x mandatory;
      scrollbar-color: rgba(136, 101, 181, 0.45) transparent;
      scrollbar-width: thin;
    }

    .activity-grid::-webkit-scrollbar {
      height: 8px;
    }

    .activity-grid::-webkit-scrollbar-track {
      background: rgba(136, 101, 181, 0.08);
      border-radius: 999px;
    }

    .activity-grid::-webkit-scrollbar-thumb {
      background: rgba(136, 101, 181, 0.42);
      border: 2px solid transparent;
      border-radius: 999px;
      background-clip: padding-box;
    }

    .activity-card {
      flex: 0 0 clamp(280px, 36vw, 390px);
      min-width: 0;
      padding: 20px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-sm);
      cursor: pointer;
      scroll-snap-align: start;
      transition: transform 0.35s var(--ease-spring), border-color 0.25s ease, box-shadow 0.35s ease;
    }

    .activity-card:hover {
      transform: translateY(-4px);
      border-color: var(--primary-border);
      box-shadow: var(--shadow-md);
    }

    .activity-card:focus-visible {
      outline: 3px solid rgba(136, 101, 181, 0.45);
      outline-offset: 3px;
    }

    .activity-card-image {
      display: block;
      width: 100%;
      height: 175px;
      object-fit: cover;
      border: 1px solid var(--border);
      border-radius: 14px;
      margin-bottom: 16px;
    }

    .activity-top {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 9px;
    }

    .activity-number {
      flex: 0 0 auto;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 30px;
      height: 30px;
      padding: 0 8px;
      border-radius: 10px;
      color: var(--primary);
      background: var(--light);
      border: 1px solid var(--primary-border);
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      font-weight: 700;
    }

    .activity-title {
      min-width: 0;
      color: var(--dark);
      font-size: 16px;
      font-weight: 800;
      line-height: 1.4;
    }

    .activity-meta {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 7px;
      margin: 0 0 11px;
    }

    .activity-date {
      padding: 5px 11px;
      color: var(--primary);
      background: var(--light);
      border: 1px solid var(--primary-border);
      border-radius: 999px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      font-weight: 600;
    }

    .activity-organization {
      padding: 5px 11px;
      color: var(--dark);
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
    }

    .activity-description {
      color: var(--text);
      font-size: 13px;
      line-height: 1.65;
      text-align: justify;
      white-space: pre-line;
      display: -webkit-box;
      -webkit-box-orient: vertical;
      -webkit-line-clamp: 3;
      overflow: hidden;
    }

    .activity-modal-card {
      max-width: 760px;
    }

    .activity-modal-number {
      display: inline-flex;
      margin-bottom: 8px;
      color: var(--primary);
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      font-weight: 700;
    }

    .activity-modal-images {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr));
      gap: 12px;
      margin: 0 0 18px;
    }

    .activity-modal-images:empty {
      display: none;
    }

    .activity-modal-images img {
      width: 100%;
      max-height: 360px;
      object-fit: contain;
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: 14px;
    }

    .activity-modal-description {
      color: var(--text);
      font-size: 14px;
      line-height: 1.8;
      text-align: justify;
      white-space: pre-line;
    }

    .activity-empty {
      grid-column: 1 / -1;
      padding: 24px;
      border: 1px dashed var(--border);
      border-radius: var(--radius-lg);
      color: var(--text);
      text-align: center;
    }

    .exp-collapse-wrap {
      display: none;
    }

    .exp-collapse-wrap.expanded {
      display: grid;
      gap: 9px;
      margin-top: 9px;
      animation: heroEntrance 0.35s var(--ease-spring);
    }

    .toggle-details-btn {
      margin-top: 14px;
      background: none;
      border: none;
      color: var(--primary);
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 4px 0;
      transition: transform 0.25s var(--ease-bounce), color 0.2s ease;
    }

    .toggle-details-btn:hover {
      color: var(--dark);
      transform: translateX(3px);
    }

    .toggle-details-btn svg {
      transition: transform 0.3s var(--ease-spring);
    }

    .toggle-details-btn.open svg {
      transform: rotate(180deg);
    }

    /* Filter Bar */
    .filter-bar {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 10px;
      margin-bottom: 34px;
    }

    .filter-btn {
      padding: 9px 16px;
      border-radius: 999px;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--text);
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      transition: transform 0.28s var(--ease-bounce), background 0.2s ease, color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .filter-btn:hover {
      border-color: var(--primary);
      color: var(--primary);
      transform: translateY(-2px);
    }

    .filter-btn.active {
      background: var(--primary);
      color: #fff;
      border-color: var(--primary);
      box-shadow: 0 8px 18px rgba(136, 101, 181, 0.25);
      transform: translateY(-2px);
    }

    /* Projects Grid */
    .projects-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
    }

    .project-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 26px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      box-shadow: var(--shadow-sm);
      transition: transform 0.38s var(--ease-spring), box-shadow 0.38s ease, border-color 0.28s ease;
    }

    .project-card.hidden {
      display: none;
    }

    .project-card:hover {
      transform: translateY(-7px);
      box-shadow: var(--shadow-md);
      border-color: var(--primary-border);
    }

    .project-cover {
      display: block;
      width: 100%;
      height: auto;
      max-height: 360px;
      margin-bottom: 18px;
      border-radius: 12px;
      object-fit: contain;
      background: var(--bg);
    }

    .project-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 14px;
    }

    .project-num {
      font-family: 'JetBrains Mono', monospace;
      font-size: 13px;
      font-weight: 700;
      color: var(--primary);
      background: var(--light);
      padding: 5px 10px;
      border-radius: 8px;
      transition: transform 0.3s var(--ease-bounce);
    }

    .project-card:hover .project-num {
      transform: scale(1.08);
    }

    .project-year {
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      color: var(--text);
    }

    .project-card h3 {
      font-size: 18.5px;
      font-weight: 800;
      color: var(--dark);
      margin-bottom: 5px;
      line-height: 1.3;
    }

    .project-role {
      font-size: 12.5px;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 12px;
    }

    .project-desc {
      font-size: 14px;
      color: var(--text);
      line-height: 1.72;
      margin-bottom: 18px;
    }

    .tech-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      margin-bottom: 20px;
    }

    .tech-tag {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      font-weight: 500;
      color: var(--dark);
      background: var(--bg);
      border: 1px solid var(--border);
      padding: 4px 9px;
      border-radius: 7px;
      transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }

    .project-card:hover .tech-tag {
      border-color: rgba(136, 101, 181, 0.32);
    }

    .project-footer {
      padding-top: 14px;
      border-top: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .detail-link {
      background: none;
      border: none;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 13px;
      font-weight: 700;
      color: var(--primary);
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: transform 0.25s var(--ease-bounce), color 0.2s ease;
    }

    .detail-link:hover {
      color: var(--dark);
      transform: translateX(4px);
    }

    /* Competencies Grid */
    .comp-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .comp-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius-md);
      padding: 22px;
      box-shadow: var(--shadow-sm);
      transition: transform 0.35s var(--ease-spring), border-color 0.25s ease, box-shadow 0.35s ease;
    }

    .comp-card:hover {
      transform: translateY(-5px);
      border-color: var(--primary-border);
      box-shadow: var(--shadow-md);
    }

    .comp-card h3 {
      font-size: 15.5px;
      font-weight: 800;
      color: var(--dark);
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .comp-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--primary);
      flex-shrink: 0;
      transition: transform 0.3s var(--ease-bounce);
    }

    .comp-card:hover .comp-dot {
      transform: scale(1.45);
    }

    .chip-group {
      display: flex;
      flex-wrap: wrap;
      gap: 7px;
    }

    .chip {
      font-size: 12px;
      font-weight: 600;
      color: var(--text-strong);
      background: var(--bg);
      border: 1px solid var(--border);
      padding: 5px 10px;
      border-radius: 8px;
      transition: transform 0.22s var(--ease-bounce), background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }

    .chip:hover {
      background: var(--light);
      color: var(--primary);
      border-color: var(--primary-border);
      transform: translateY(-2px);
    }

    .soft-card {
      margin-top: 22px;
      background: linear-gradient(135deg, var(--surface), var(--light));
      border: 1px solid var(--primary-border);
      border-radius: var(--radius-lg);
      padding: 24px 28px;
      box-shadow: var(--shadow-sm);
      transition: transform 0.35s var(--ease-spring);
    }

    .soft-card:hover {
      transform: translateY(-3px);
    }

    .soft-card h3 {
      font-size: 16px;
      font-weight: 800;
      color: var(--dark);
      margin-bottom: 14px;
    }

    .soft-competency-group + .soft-competency-group {
      margin-top: 18px;
    }

    .soft-competency-group h4 {
      font-size: 14px;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 10px;
    }

    /* Awards & Certifications */
    .split-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 24px;
    }

    .panel-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 28px;
      box-shadow: var(--shadow-sm);
      transition: transform 0.35s var(--ease-spring), box-shadow 0.35s ease;
    }

    .panel-card:hover {
      box-shadow: var(--shadow-md);
    }

    .panel-title {
      font-size: 19px;
      font-weight: 800;
      color: var(--dark);
      margin-bottom: 18px;
      padding-bottom: 12px;
      border-bottom: 1px solid var(--border);
    }

    .stack-items {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .item-row {
      padding: 15px 17px;
      border-radius: 14px;
      background: var(--bg);
      border: 1px solid var(--border);
      transition: transform 0.3s var(--ease-spring), border-color 0.25s ease, background 0.25s ease;
    }

    .item-row:hover {
      transform: translateX(5px);
      border-color: var(--primary-border);
      background: var(--surface);
    }

    .item-head {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 10px;
      margin-bottom: 5px;
    }

    .item-head strong {
      font-size: 14.5px;
      color: var(--dark);
    }

    .item-badge {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      font-weight: 700;
      color: var(--primary);
      background: var(--light);
      padding: 3px 8px;
      border-radius: 6px;
      white-space: nowrap;
    }

    .item-row p {
      font-size: 13px;
      color: var(--text);
      line-height: 1.65;
    }

    /* Contact Section */
    .contact-box {
      background: linear-gradient(135deg, var(--dark), #4b3869);
      color: #fff;
      border-radius: var(--radius-xl);
      padding: 54px 36px;
      text-align: center;
      box-shadow: var(--shadow-lg);
      position: relative;
      overflow: hidden;
    }

    .contact-box::before {
      content: "";
      position: absolute;
      width: 320px;
      height: 320px;
      border-radius: 50%;
      background: rgba(136, 101, 181, 0.28);
      top: -110px;
      right: -80px;
      pointer-events: none;
      animation: orbDriftA 14s ease-in-out infinite;
    }

    .contact-box::after {
      content: "";
      position: absolute;
      width: 240px;
      height: 240px;
      border-radius: 50%;
      background: rgba(241, 235, 248, 0.08);
      bottom: -90px;
      left: -60px;
      pointer-events: none;
      animation: orbDriftB 16s ease-in-out infinite;
    }

    .contact-box h2 {
      position: relative;
      z-index: 1;
      font-size: clamp(28px, 3.5vw, 40px);
      font-weight: 800;
      margin-bottom: 12px;
      letter-spacing: -0.02em;
    }

    .contact-box p {
      position: relative;
      z-index: 1;
      color: #e4daf2;
      max-width: 580px;
      margin: 0 auto 28px;
      font-size: 15px;
    }

    .contact-actions {
      position: relative;
      z-index: 1;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 12px;
    }

    .btn-light-outline {
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      border: 1px solid rgba(255, 255, 255, 0.28);
    }

    .btn-light-outline:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-3px);
    }

    /* Footer */
    footer {
      background: var(--dark-deep);
      color: #cbbdd9;
      padding: 26px 6%;
      text-align: center;
      font-size: 13px;
    }

    /* Modal */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(41, 32, 56, 0.56);
      backdrop-filter: blur(6px);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      z-index: 300;
    }

    .modal-backdrop.open {
      display: flex;
    }

    .modal-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      max-width: 620px;
      width: 100%;
      max-height: 86vh;
      overflow-y: auto;
      padding: 28px;
      box-shadow: var(--shadow-lg);
      animation: heroEntrance 0.28s var(--ease-spring);
    }

    .modal-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 16px;
      margin-bottom: 14px;
    }

    .modal-close {
      width: 36px;
      height: 36px;
      border-radius: 10px;
      border: 1px solid var(--border);
      background: var(--bg);
      color: var(--dark);
      font-size: 18px;
      cursor: pointer;
      flex-shrink: 0;
      transition: transform 0.25s var(--ease-bounce), background 0.2s ease, color 0.2s ease;
    }

    .modal-close:hover {
      background: var(--primary);
      color: #fff;
      transform: rotate(90deg);
    }

    /* Toast */
    .toast {
      position: fixed;
      bottom: 24px;
      right: 24px;
      background: var(--dark);
      color: #fff;
      padding: 12px 18px;
      border-radius: 12px;
      font-size: 13px;
      font-weight: 600;
      box-shadow: var(--shadow-lg);
      transform: translateY(80px);
      opacity: 0;
      transition: transform 0.35s var(--ease-spring), opacity 0.3s ease;
      z-index: 400;
    }

    .toast.show {
      transform: translateY(0);
      opacity: 1;
    }

    /* Responsive */
    @media (max-width: 1024px) {
      .hero-grid,
      .bento-grid {
        grid-template-columns: 1fr;
      }

      .projects-grid,
      .comp-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .photo-card {
        max-width: 340px;
      }
    }

    @media (max-width: 768px) {
      .nav-links,
      .nav-cta {
        display: none;
      }

      .menu-toggle {
        display: inline-flex;
      }

      section {
        padding: 68px 5%;
      }

      .projects-grid,
      .comp-grid {
        grid-template-columns: 1fr;
      }

      .contact-box {
        padding: 40px 22px;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
      }
      .reveal, .stagger-child {
        opacity: 1 !important;
        transform: none !important;
      }
    }

    .editorial-grid {
      background-size: 38px 38px;
      background-image:
        linear-gradient(to right, rgba(136, 101, 181, 0.045) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(136, 101, 181, 0.045) 1px, transparent 1px);
    }

  </style>
</head>
<body>
  <div class="scroll-progress" id="scroll-progress"></div>
  <div class="ambient-bg"></div>
  <div class="glow-orb one"></div>
  <div class="glow-orb two"></div>

  <!-- Navigation -->
  <div class="nav-wrap">
    <nav id="navbar">
      <a href="#top" class="logo">
        <span class="logo-mark">{{ $profileInitials }}</span>
        <span>{{ $shortName }}<span>.</span></span>
      </a>

      <ul class="nav-links">
        <li><a href="#about">About</a></li>
        <li><a href="#experience">Experience</a></li>
        <li><a href="#activities">Activities</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="#competencies">Competencies</a></li>
        <li><a href="#achievements">Awards & Certs</a></li>
      </ul>

      <a href="#contact" class="nav-cta">Contact Me</a>

      <button type="button" class="nav-lang" id="language-toggle" aria-label="Switch language to Indonesian">ID</button>

      <button class="menu-toggle" id="menu-toggle" aria-label="Toggle navigation menu" aria-expanded="false">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
          <line x1="3" y1="6" x2="21" y2="6"></line>
          <line x1="3" y1="12" x2="21" y2="12"></line>
          <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
      </button>
    </nav>

    <div class="mobile-drawer" id="mobile-drawer">
      <ul>
        <li><a href="#about">About</a></li>
        <li><a href="#experience">Experience</a></li>
        <li><a href="#activities">Activities</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="#competencies">Competencies</a></li>
        <li><a href="#achievements">Awards & Certifications</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>

  <main id="top">
    <!-- Hero -->
    <section class="hero editorial-grid pt-32 pb-20 sm:pt-36 sm:pb-24 px-5 sm:px-8">
      <div class="container hero-grid">
        <div>
          <div class="status-pill hero-anim-1">
            <span class="status-dot"></span>
            <span><span>Open to</span> {{ $headlineRole }} <span>Roles</span></span>
          </div>

          <h1 class="hero-anim-2">
            {{ $nameLine1 }}<br />
            <span>{{ $nameLine2 }}</span>
          </h1>

          <div class="hero-role hero-anim-3">
            <span id="typewriter-role">{{ $headlineRole }}</span>
            <span class="type-cursor"></span>
          </div>

          <p class="hero-bio hero-anim-4">
            {{ $profile?->summary ?? '' }}
          </p>

          <div class="hero-meta hero-anim-4">
            <span>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              {{ $profile?->location ?? '' }}
            </span>
            <span>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.81.32 1.61.59 2.38a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.77.27 1.57.47 2.38.59A2 2 0 0 1 22 16.92z"/></svg>
              {{ $phone }}
            </span>
            <span>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
              {{ $email }}
            </span>
          </div>

          <div class="hero-actions hero-anim-5">
            <a href="#projects" class="btn btn-primary">Explore Projects</a>
            <button type="button" class="btn btn-outline" id="copy-email-hero" data-email="{{ $email }}">Copy Email</button>
            @if($profile?->cv_path)
              <a href="{{ asset('storage/' . $profile->cv_path) }}" class="btn btn-outline" target="_blank" rel="noopener noreferrer">Lihat CV</a>
            @else
              <button type="button" class="btn btn-outline" disabled title="Unggah CV melalui Admin Profil terlebih dahulu">Lihat CV</button>
            @endif
          </div>

          <div class="hero-stats hero-anim-5" aria-label="Portfolio statistics">
            <a class="hero-stat" href="#experience" aria-label="Experience: {{ $experiences->count() }}">
              <span class="hero-stat-count">{{ $experiences->count() }}</span>
              <span class="hero-stat-label">Experience</span>
            </a>
            <a class="hero-stat" href="#projects" aria-label="Projects: {{ $projects->count() }}">
              <span class="hero-stat-count">{{ $projects->count() }}</span>
              <span class="hero-stat-label">Projects</span>
            </a>
            <a class="hero-stat" href="#achievements" aria-label="Achievements: {{ $achievements->count() }}">
              <span class="hero-stat-count">{{ $achievements->count() }}</span>
              <span class="hero-stat-label">Achievements</span>
            </a>
            <a class="hero-stat" href="#achievements" aria-label="Certifications: {{ $certifications->count() }}">
              <span class="hero-stat-count">{{ $certifications->count() }}</span>
              <span class="hero-stat-label">Certifications</span>
            </a>
            <a class="hero-stat" href="#achievements" aria-label="Training: {{ $trainings->count() }}">
              <span class="hero-stat-count">{{ $trainings->count() }}</span>
              <span class="hero-stat-label">Training</span>
            </a>
            <a class="hero-stat" href="#activities" aria-label="Activities: {{ $activities->count() }}">
              <span class="hero-stat-count">{{ $activities->count() }}</span>
              <span class="hero-stat-label">Activities</span>
            </a>
          </div>

          <div class="social-row hero-anim-5">
            @if($profile?->github_url)
              <a href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer" class="social-chip">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
                GitHub Repositories
              </a>
            @endif
            @if($profile?->linkedin_url)
              <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="social-chip">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3A2 2 0 0 1 21 5V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V5A2 2 0 0 1 5 3H19M18.5 18.5V13.2A3.26 3.26 0 0 0 15.24 9.94C14.39 9.94 13.4 10.46 12.92 11.24V10.13H10.13V18.5H12.92V13.57C12.92 12.8 13.54 12.17 14.31 12.17A1.4 1.4 0 0 1 15.71 13.57V18.5H18.5M6.88 8.56A1.68 1.68 0 0 0 8.56 6.88C8.56 5.95 7.81 5.19 6.88 5.19A1.69 1.69 0 0 0 5.19 6.88C5.19 7.81 5.95 8.56 6.88 8.56M8.27 18.5V10.13H5.5V18.5H8.27Z"/></svg>
                LinkedIn Profile
              </a>
            @endif
          </div>
        </div>

        <!-- Photo Frame -->
        <div class="photo-showcase hero-anim-3">
          <div class="photo-ring"></div>
          <div class="photo-backdrop"></div>
          <div class="photo-card">
            <div class="photo-frame">
              @if($profile?->photo_path)
                <img
                  id="profile-photo"
                  src="{{ asset('storage/' . $profile->photo_path) }}"
                  alt="{{ $fullName }}"
                />
              @else
                <div class="photo-placeholder">
                  <div class="photo-monogram">{{ $profileInitials }}</div>
                  @if($shortName)
                    <strong>{{ $shortName }}</strong>
                  @endif
                </div>
              @endif
            </div>

            <div class="photo-caption">
              <div>
                <div class="name">{{ $fullName }}</div>
                <div class="sub">{{ $educationSummary }}</div>
              </div>
              <div class="gpa-badge">GPA {{ $profile?->gpa ?? '' }}</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- About & Education -->
    <section id="about">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">Profile Summary & Education</span>
          <h2>Building Practical & Reliable Systems</h2>
          <p>Combining fullstack engineering, applied machine learning, and structured execution to deliver dependable software solutions.</p>
        </div>

        <div class="bento-grid reveal">
          <div class="bento-card stagger-child" style="--stagger-delay: 0ms;">
            <h3>About Me</h3>
            <p>
              {{ $profile?->about_paragraph_1 ?? '' }}
            </p>
          </div>

          <div class="bento-side">
            <div class="metric-box stagger-child" style="--stagger-delay: 100ms;">
              <div class="metric-value">{{ $profile?->gpa ?? '' }}</div>
              <div class="metric-label">{{ $profile?->education_degree ?? '' }}</div>
              <div class="metric-sub">{{ $educationSummary }}</div>
            </div>

            <div class="bento-card stagger-child" style="padding: 22px; --stagger-delay: 180ms;">
              <h3 style="font-size: 16px; margin-bottom: 6px;">Language Proficiency</h3>
              <div class="lang-list">
                @foreach($profileLanguages as $language)
                  <div class="lang-item"><strong>{{ trim($language) }}</strong></div>
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Experience -->
    <section id="experience">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">Work & Research Experience</span>
          <h2>Experience</h2>
        </div>

        <div class="exp-list reveal">
          @forelse($experiences as $index => $experience)
            @php
              $responsibilityLines = preg_split(
                  '/\r\n|\r|\n/u',
                  trim((string) $experience->responsibilities),
                  -1,
                  PREG_SPLIT_NO_EMPTY
              ) ?: [];
              $visibleResponsibilities = array_slice($responsibilityLines, 0, 3);
              $additionalResponsibilities = array_slice($responsibilityLines, 3);
              $detailsId = 'experience-more-' . $experience->id;
            @endphp

            <article class="exp-card stagger-child" style="--stagger-delay: {{ $index * 110 }}ms;">
              <div class="exp-top">
                <div>
                  <div class="exp-role">{{ $experience->role }}</div>
                  <div class="exp-org">{{ $experience->organization }}</div>
                </div>
                <span class="exp-period">{{ $experience->period }}</span>
              </div>

              @if($visibleResponsibilities)
                <ul class="exp-bullets">
                  @foreach($visibleResponsibilities as $responsibility)
                    <li>{{ trim($responsibility) }}</li>
                  @endforeach
                </ul>
              @endif

              @if($additionalResponsibilities)
                <div class="exp-collapse-wrap" id="{{ $detailsId }}">
                  <ul class="exp-bullets">
                    @foreach($additionalResponsibilities as $responsibility)
                      <li>{{ trim($responsibility) }}</li>
                    @endforeach
                  </ul>
                </div>
                <button type="button" class="toggle-details-btn" data-target="{{ $detailsId }}" aria-expanded="false">
                  <span>Show more responsibilities</span>
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
              @endif
            </article>
          @empty
            <p class="exp-empty">No experience records have been added yet.</p>
          @endforelse
        </div>
      </div>
    </section>

    <!-- Activities -->
    <section id="activities">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">Events & Community</span>
          <h2>Activities</h2>
          <p>Events, volunteering, and other activities managed through the admin panel.</p>
        </div>

        <div class="activity-grid reveal" aria-label="Activity cards">
          @forelse($activities as $index => $activity)
            @php
              $activityImageUrls = array_map(
                  fn ($imagePath) => asset('storage/' . $imagePath),
                  $activity->allImagePaths()
              );
            @endphp
            <article class="activity-card stagger-child"
                     role="button"
                     tabindex="0"
                     aria-haspopup="dialog"
                     aria-label="View activity details: {{ $activity->title }}"
                     data-number="{{ $index + 1 }}"
                     data-title="{{ $activity->title }}"
                     data-organization="{{ $activity->organization }}"
                     data-year-or-date="{{ $activity->year_or_date }}"
                     data-description="{{ $activity->description }}"
                     data-image-urls="{{ json_encode($activityImageUrls, JSON_UNESCAPED_SLASHES) }}"
                     style="--stagger-delay: {{ $index * 90 }}ms;">
              @if($activityImageUrls)
                <img class="activity-card-image" src="{{ $activityImageUrls[0] }}" alt="{{ $activity->title }}" loading="lazy" />
              @endif
              <div class="activity-top">
                <span class="activity-number">{{ $index + 1 }}</span>
                <h3 class="activity-title">{{ $activity->title }}</h3>
              </div>
              <div class="activity-meta">
                @if($activity->year_or_date)
                  <span class="activity-date">{{ $activity->year_or_date }}</span>
                @endif
                @if($activity->organization)
                  <span class="activity-organization">{{ $activity->organization }}</span>
                @endif
              </div>
              <p class="activity-description">{{ $activity->description }}</p>
            </article>
          @empty
            <p class="activity-empty">No activities have been added yet.</p>
          @endforelse
        </div>
      </div>
    </section>

    <!-- Projects -->
    <section id="projects">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">Selected Portfolio</span>
          <h2>Project Experience</h2>
          <p>Applications and AI-enabled systems built across mobile, web, GIS, computer vision, and NLP.</p>
        </div>

        <div class="filter-bar reveal" role="tablist" aria-label="Filter projects by domain">
          <button type="button" class="filter-btn active" data-filter="all">All ({{ count($projectCards) }})</button>
          @foreach($categoryOptions as $category => $label)
            <button type="button" class="filter-btn" data-filter="{{ $category }}">{{ $label }} ({{ $projectCategoryCounts[$category] }})</button>
          @endforeach
        </div>

        <div class="projects-grid reveal" id="projects-grid"></div>
      </div>
    </section>

    <!-- Competencies -->
    <section id="competencies">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">Technical & Non-Technical</span>
          <h2>Competencies</h2>
          <p>Competencies and skills managed through the admin panel.</p>
        </div>

        <div class="comp-grid reveal">
          @forelse($technicalCompetencies as $index => $competency)
            @php
              $skills = preg_split('/\s*,\s*/u', trim((string) $competency->skills), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            @endphp
            <div class="comp-card stagger-child" style="--stagger-delay: {{ $index * 60 }}ms;">
              <h3><span class="comp-dot"></span>{{ $competency->category_title }}</h3>
              <div class="chip-group">
                @foreach($skills as $skill)
                  <span class="chip">{{ $skill }}</span>
                @endforeach
              </div>
            </div>
          @empty
            <p class="exp-empty">No technical competencies have been added yet.</p>
          @endforelse
        </div>

        <div class="soft-card reveal">
          <h3>Non-Technical Competencies</h3>
          @forelse($softCompetencies as $competency)
            @php
              $skills = preg_split('/\s*,\s*/u', trim((string) $competency->skills), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            @endphp
            <div class="soft-competency-group">
              <h4>{{ $competency->category_title }}</h4>
              <div class="chip-group">
                @foreach($skills as $skill)
                  <span class="chip">{{ $skill }}</span>
                @endforeach
              </div>
            </div>
          @empty
            <p class="exp-empty">No non-technical competencies have been added yet.</p>
          @endforelse
        </div>
      </div>
    </section>

    <!-- Achievements & Certifications -->
    <section id="achievements">
      <div class="container">
        <div class="section-header reveal">
          <span class="eyebrow">Recognition & Credentials</span>
          <h2>Achievements, Certifications & Training</h2>
        </div>

        <div class="split-grid reveal">
          <div class="panel-card stagger-child" style="--stagger-delay: 0ms;">
            <div class="panel-title">Achievements</div>
            <div class="stack-items">
              @forelse($achievements as $achievement)
                <div class="item-row"
                     role="button"
                     tabindex="0"
                     aria-haspopup="dialog"
                     aria-label="View achievement details: {{ $achievement->title }}"
                     data-category="Achievement"
                     data-title="{{ $achievement->title }}"
                     data-year-or-tag="{{ $achievement->year_or_tag }}"
                     data-description="{{ $achievement->description }}"
                     data-image-url="{{ $achievement->image_path ? asset('storage/' . $achievement->image_path) : '' }}">
                  @if($achievement->image_path)
                    <img class="portfolio-achievement-image" src="{{ asset('storage/' . $achievement->image_path) }}" alt="Foto {{ $achievement->title }}" loading="lazy" />
                  @endif
                  <div class="item-head">
                    <strong>{{ $achievement->title }}</strong>
                    @if($achievement->year_or_tag)
                      <span class="item-badge">{{ $achievement->year_or_tag }}</span>
                    @endif
                  </div>
                  <p>{{ $achievement->description }}</p>
                </div>
              @empty
                <p class="portfolio-achievement-empty">No achievements have been added yet.</p>
              @endforelse
            </div>
          </div>

          <div class="panel-card stagger-child" style="--stagger-delay: 120ms;">
            <div class="panel-title">Certifications</div>
            <div class="stack-items">
              @forelse($certifications as $certification)
                <div class="item-row"
                     role="button"
                     tabindex="0"
                     aria-haspopup="dialog"
                     aria-label="View certification details: {{ $certification->title }}"
                     data-category="Certification"
                     data-title="{{ $certification->title }}"
                     data-year-or-tag="{{ $certification->year_or_tag }}"
                     data-description="{{ $certification->description }}"
                     data-image-url="{{ $certification->image_path ? asset('storage/' . $certification->image_path) : '' }}">
                  @if($certification->image_path)
                    <img class="portfolio-achievement-image" src="{{ asset('storage/' . $certification->image_path) }}" alt="Foto {{ $certification->title }}" loading="lazy" />
                  @endif
                  <div class="item-head">
                    <strong>{{ $certification->title }}</strong>
                    @if($certification->year_or_tag)
                      <span class="item-badge">{{ $certification->year_or_tag }}</span>
                    @endif
                  </div>
                  <p>{{ $certification->description }}</p>
                </div>
              @empty
                <p class="portfolio-achievement-empty">No certifications have been added yet.</p>
              @endforelse
            </div>
          </div>

          <div class="panel-card stagger-child" style="--stagger-delay: 240ms;">
            <div class="panel-title">Training</div>
            <div class="stack-items">
              @forelse($trainings as $training)
                <div class="item-row"
                     role="button"
                     tabindex="0"
                     aria-haspopup="dialog"
                     aria-label="View training details: {{ $training->title }}"
                     data-category="Training"
                     data-title="{{ $training->title }}"
                     data-year-or-tag="{{ $training->year_or_tag }}"
                     data-description="{{ $training->description }}"
                     data-image-url="{{ $training->image_path ? asset('storage/' . $training->image_path) : '' }}">
                  @if($training->image_path)
                    <img class="portfolio-achievement-image" src="{{ asset('storage/' . $training->image_path) }}" alt="Foto {{ $training->title }}" loading="lazy" />
                  @endif
                  <div class="item-head">
                    <strong>{{ $training->title }}</strong>
                    @if($training->year_or_tag)
                      <span class="item-badge">{{ $training->year_or_tag }}</span>
                    @endif
                  </div>
                  <p>{{ $training->description }}</p>
                </div>
              @empty
                <p class="portfolio-achievement-empty">No training has been added yet.</p>
              @endforelse
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="modal-backdrop" id="achievement-modal" role="dialog" aria-modal="true" aria-labelledby="achievement-modal-title">
      <div class="modal-card">
        <div class="modal-top">
          <div>
            <span class="eyebrow" id="achievement-modal-category">Achievement</span>
            <h3 id="achievement-modal-title"></h3>
            <span class="item-badge" id="achievement-modal-year" hidden></span>
          </div>
          <button type="button" class="modal-close" id="achievement-modal-close" aria-label="Close achievement details">×</button>
        </div>
        <img class="achievement-detail-image" id="achievement-modal-image" alt="" />
        <p class="achievement-detail-description" id="achievement-modal-description"></p>
      </div>
    </div>

    <div class="modal-backdrop" id="activity-modal" role="dialog" aria-modal="true" aria-labelledby="activity-modal-title">
      <div class="modal-card activity-modal-card">
        <div class="modal-top">
          <div>
            <span class="activity-modal-number" id="activity-modal-number"></span>
            <h3 id="activity-modal-title" style="font-size: 22px; font-weight: 800; color: var(--dark);"></h3>
            <div class="activity-meta" style="margin-top: 10px; margin-bottom: 0;">
              <span class="activity-date" id="activity-modal-date" hidden></span>
              <span class="activity-organization" id="activity-modal-organization" hidden></span>
            </div>
          </div>
          <button type="button" class="modal-close" id="activity-modal-close" aria-label="Close activity details">×</button>
        </div>
        <div class="activity-modal-images" id="activity-modal-images"></div>
        <p class="activity-modal-description" id="activity-modal-description"></p>
      </div>
    </div>

    <!-- Contact -->
    <section id="contact">
      <div class="container reveal">
        <div class="contact-box">
          <h2>Let's Work Together</h2>
          <p>
            For work or collaboration inquiries, contact {{ $shortName }} using the details below.
          </p>
          <div class="contact-actions">
            <a href="mailto:{{ $email }}" class="btn btn-primary">Email {{ $shortName }}</a>
            <button type="button" class="btn btn-light-outline" id="copy-email-cta">Copy Email Address</button>
            <a href="tel:{{ $phone }}" class="btn btn-light-outline">{{ $phone }}</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer>
    © 2026 {{ $fullName }} · {{ $profile?->location ?? '' }}
  </footer>

  <!-- Project Detail Modal -->
  <div class="modal-backdrop" id="project-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="modal-card">
      <div class="modal-top">
        <div>
          <span class="eyebrow" id="modal-category" style="margin-bottom: 8px;">Project</span>
          <h3 id="modal-title" style="font-size: 22px; font-weight: 800; color: var(--dark);"></h3>
          <div id="modal-role" style="font-size: 13px; font-weight: 700; color: var(--primary); margin-top: 2px;"></div>
        </div>
        <button type="button" class="modal-close" id="modal-close" aria-label="Close modal">×</button>
      </div>
      <div id="modal-tech" class="tech-tags" style="margin-bottom: 16px;"></div>
      <ul id="modal-points" class="exp-bullets"></ul>
    </div>
  </div>

  <div class="toast" id="toast">Email copied to clipboard</div>

  <script>
    let currentLanguage = localStorage.getItem("portfolio-language") === "id" ? "id" : "en";
    const TRANSLATIONS = {
      "About": "Tentang",
      "Experience": "Pengalaman",
      "Activities": "Kegiatan",
      "Projects": "Proyek",
      "Competencies": "Kompetensi",
      "Awards & Certs": "Penghargaan & Sertifikat",
      "Awards & Certifications": "Penghargaan & Sertifikasi",
      "Contact": "Kontak",
      "Contact Me": "Hubungi Saya",
      "Toggle navigation menu": "Buka atau tutup menu navigasi",
      "Switch language to Indonesian": "Beralih ke Bahasa Indonesia",
      "Switch language to English": "Beralih ke Bahasa Inggris",
      "Open to": "Terbuka untuk",
      "Roles": "Posisi",
      "Explore Projects": "Jelajahi Proyek",
      "Copy Email": "Salin Email",
      "Tegal, Central Java, Indonesia": "Tegal, Jawa Tengah, Indonesia",
      "GPA 3.91": "IPK 3,91",
      "EPT Score 620": "Skor EPT 620",
      "GitHub Repositories": "Repositori GitHub",
      "LinkedIn Profile": "Profil LinkedIn",
      "Universitas Harkat Negeri · 2022–2026": "Universitas Harkat Negeri · 2022–2026",
      "Profile Summary & Education": "Ringkasan Profil & Pendidikan",
      "Building Practical & Reliable Systems": "Membangun Sistem yang Praktis & Andal",
      "Combining fullstack engineering, applied machine learning, and structured execution to deliver dependable software solutions.": "Menggabungkan rekayasa fullstack, machine learning terapan, dan pelaksanaan terstruktur untuk menghadirkan solusi perangkat lunak yang andal.",
      "About Me": "Tentang Saya",
      "I am an Applied Bachelor graduate in Informatics Engineering from Universitas Harkat Negeri with a GPA of 3.91/4.00 and hands-on experience developing web and mobile applications across academic projects, research, and internships. My background spans frontend and backend development, database administration, REST API integration, and thorough testing and debugging.": "Saya lulusan Sarjana Terapan Teknik Informatika dari Universitas Harkat Negeri dengan IPK 3,91/4,00 dan pengalaman langsung mengembangkan aplikasi web dan seluler melalui proyek akademik, penelitian, serta magang. Pengalaman saya mencakup pengembangan frontend dan backend, administrasi basis data, integrasi REST API, serta pengujian dan debugging secara menyeluruh.",
      "Working regularly with HTML, CSS, JavaScript, PHP, Laravel, Python, Flask, SQL, Git, and GitHub, I bring strong analytical problem-solving, clear team collaboration, attention to detail, and high motivation to grow in Fullstack Development and IT Support roles.": "Terbiasa menggunakan HTML, CSS, JavaScript, PHP, Laravel, Python, Flask, SQL, Git, dan GitHub, saya memiliki kemampuan analitis dan pemecahan masalah yang kuat, kolaborasi tim yang baik, perhatian terhadap detail, serta motivasi tinggi untuk berkembang di bidang Fullstack Development dan IT Support.",
      "Sarjana Terapan Teknik Informatika": "Sarjana Terapan Teknik Informatika",
      "Language Proficiency": "Kemampuan Bahasa",
      "Indonesian": "Bahasa Indonesia",
      "Active": "Aktif",
      "English": "Bahasa Inggris",
      "Work & Research Experience": "Pengalaman Kerja & Penelitian",
      "Roles across research-driven WebGIS development, fullstack web & mobile engineering, and project management.": "Pengalaman dalam pengembangan WebGIS berbasis riset, rekayasa web dan aplikasi seluler fullstack, serta manajemen proyek.",
      "Fullstack Developer, Research Project": "Fullstack Developer, Proyek Penelitian",
      "Fullstack Developer": "Fullstack Developer",
      "Project Manager": "Manajer Proyek",
      "Developed a web-based WebGIS application for mapping and evaluating healthcare facilities in Tegal Regency, covering frontend, backend, and database integration.": "Mengembangkan aplikasi WebGIS berbasis web untuk pemetaan dan evaluasi fasilitas kesehatan di Kabupaten Tegal, termasuk integrasi frontend, backend, dan basis data.",
      "Built web interfaces using HTML, CSS, JavaScript, and Bootstrap to display interactive maps, regional filters, and healthcare facility information.": "Membangun antarmuka web menggunakan HTML, CSS, JavaScript, dan Bootstrap untuk menampilkan peta interaktif, filter wilayah, dan informasi fasilitas kesehatan.",
      "Implemented the backend with Python and Flask for data processing, core application functionality, and sentiment analysis integration.": "Mengembangkan backend dengan Python dan Flask untuk pemrosesan data, fungsi utama aplikasi, serta integrasi analisis sentimen.",
      "Managed MongoDB databases including data storage, retrieval, processing, and validation.": "Mengelola basis data MongoDB, termasuk penyimpanan, pengambilan, pemrosesan, dan validasi data.",
      "Integrated a Machine Learning model for sentiment analysis of healthcare facility reviews into the application.": "Mengintegrasikan model Machine Learning untuk analisis sentimen ulasan fasilitas kesehatan ke dalam aplikasi.",
      "Conducted testing, debugging, feature validation, and documentation throughout development.": "Melakukan pengujian, debugging, validasi fitur, dan dokumentasi selama proses pengembangan.",
      "Developed and maintained web and mobile applications using frontend and backend technologies aligned with user and project requirements.": "Mengembangkan dan memelihara aplikasi web dan seluler menggunakan teknologi frontend dan backend sesuai kebutuhan pengguna dan proyek.",
      "Implemented frontend features including user interfaces, UI components, and visual and interactive refinements.": "Mengimplementasikan fitur frontend, termasuk antarmuka pengguna, komponen UI, serta penyempurnaan tampilan dan interaksi.",
      "Built backend functionality to support business processes, data management, and operational application workflows.": "Membangun fungsi backend untuk mendukung proses bisnis, pengelolaan data, dan alur operasional aplikasi.",
      "Integrated application features with databases and performed data management and validation to ensure system accuracy.": "Mengintegrasikan fitur aplikasi dengan basis data serta mengelola dan memvalidasi data untuk memastikan akurasi sistem.",
      "Executed functional testing, debugging, and bug fixes across frontend and backend features.": "Melakukan pengujian fungsional, debugging, dan perbaikan bug pada fitur frontend maupun backend.",
      "Collaborated with the development team on feature integration, maintenance, and timely delivery.": "Berkolaborasi dengan tim pengembangan dalam integrasi fitur, pemeliharaan, dan penyelesaian pekerjaan tepat waktu.",
      "Coordinated development team activities to support project execution according to targets.": "Mengoordinasikan kegiatan tim pengembangan untuk mendukung pelaksanaan proyek sesuai target.",
      "Monitored work progress and task completion against project timelines.": "Memantau kemajuan pekerjaan dan penyelesaian tugas sesuai jadwal proyek.",
      "Helped identify project requirements and communicated updates and information across team members.": "Membantu mengidentifikasi kebutuhan proyek serta menyampaikan pembaruan dan informasi kepada anggota tim.",
      "Prepared project documentation, administrative records, and progress reports.": "Menyiapkan dokumentasi proyek, catatan administrasi, dan laporan kemajuan.",
      "Supported project planning, coordination, and tracking to ensure deliverables finished on schedule.": "Mendukung perencanaan, koordinasi, dan pemantauan proyek agar hasil kerja selesai sesuai jadwal.",
      "Show more responsibilities": "Lihat tanggung jawab lainnya",
      "Show fewer responsibilities": "Sembunyikan tanggung jawab",
      "Selected Portfolio": "Portofolio Pilihan",
      "Project Experience": "Pengalaman Proyek",
      "Applications and AI-enabled systems built across mobile, web, GIS, computer vision, and NLP.": "Aplikasi dan sistem berbasis AI yang dibangun untuk bidang seluler, web, GIS, computer vision, dan NLP.",
      "All (6)": "Semua (6)",
      "Web": "Web",
      "Web & Mobile": "Web & Seluler",
      "GIS": "GIS",
      "Mobile": "Seluler",
      "Web & GIS": "Web & GIS",
      "AI & ML": "AI & ML",
      "Technical & Non-Technical": "Teknis & Nonteknis",
      "Competencies and skills managed through the admin panel.": "Kompetensi dan keterampilan dikelola melalui panel admin.",
      "Mobile Application Development": "Pengembangan Aplikasi Seluler",
      "Cross-Platform": "Lintas Platform",
      "Mobile UI/UX": "UI/UX Seluler",
      "State Management": "Manajemen State",
      "Responsive UI": "UI Responsif",
      "Mobile Integration": "Integrasi Seluler",
      "Backend Integration": "Integrasi Backend",
      "Programming Languages": "Bahasa Pemrograman",
      "Web Development": "Pengembangan Web",
      "Database Management": "Manajemen Basis Data",
      "CRUD Operations": "Operasi CRUD",
      "Data Management": "Pengelolaan Data",
      "Software Development": "Pengembangan Perangkat Lunak",
      "Requirement Analysis": "Analisis Kebutuhan",
      "Feature Implementation": "Implementasi Fitur",
      "Troubleshooting": "Pemecahan Masalah",
      "Maintenance": "Pemeliharaan",
      "Testing & Quality Assurance": "Pengujian & Jaminan Kualitas",
      "Functional Testing": "Pengujian Fungsional",
      "Manual Testing": "Pengujian Manual",
      "Feature Validation": "Validasi Fitur",
      "Bug Identification": "Identifikasi Bug",
      "Data Validation": "Validasi Data",
      "Deep Learning": "Deep Learning",
      "Computer Vision": "Computer Vision",
      "Object Detection": "Deteksi Objek",
      "Tools & Technologies": "Alat & Teknologi",
      "Non-Technical Competencies": "Kompetensi Nonteknis",
      "Analytical Thinking": "Berpikir Analitis",
      "Problem Solving": "Pemecahan Masalah",
      "Critical Thinking": "Berpikir Kritis",
      "Communication Skills": "Kemampuan Komunikasi",
      "Teamwork & Collaboration": "Kerja Tim & Kolaborasi",
      "Time Management": "Manajemen Waktu",
      "Adaptability": "Kemampuan Beradaptasi",
      "Recognition & Credentials": "Penghargaan & Kredensial",
      "Achievements, Certifications & Training": "Prestasi, Sertifikasi & Pelatihan",
      "Achievements": "Prestasi",
      "Achievement": "Prestasi",
      "Certification": "Sertifikasi",
      "Certifications": "Sertifikasi",
      "Training": "Pelatihan",
      "No achievements have been added yet.": "Belum ada prestasi yang ditambahkan.",
      "No certifications have been added yet.": "Belum ada sertifikasi yang ditambahkan.",
      "No training has been added yet.": "Belum ada pelatihan yang ditambahkan.",
      "Let's Work Together": "Mari Bekerja Sama",
      "Looking for a Fullstack Developer or IT & Administrative Support specialist? Reach out directly via email, phone, GitHub, or LinkedIn.": "Sedang mencari Fullstack Developer atau spesialis IT & Dukungan Administratif? Hubungi saya melalui email, telepon, GitHub, atau LinkedIn.",
      "Email Afifah": "Email Afifah",
      "Copy Email Address": "Salin Alamat Email",
      "Email copied to clipboard": "Email berhasil disalin",
      "Close modal": "Tutup jendela dialog",
      "Filter projects by domain": "Filter proyek berdasarkan bidang",
      "Details →": "Detail →",
      "Project": "Proyek",
      "Mobile Application Developer": "Pengembang Aplikasi Seluler",
      "Project Management": "Manajemen Proyek",
      "Navigation": "Navigasi",
      "JWT Auth": "Autentikasi JWT",
      "Google Login": "Login Google",
      "Mobile application supporting pregnancy care guidance, companion schedules, activity evaluation, and role-based access.": "Aplikasi seluler untuk mendukung panduan perawatan kehamilan, jadwal pendamping, evaluasi aktivitas, dan akses berbasis peran.",
      "Analyzed user requirements and designed mobile UI/UX to support pregnancy guidance.": "Menganalisis kebutuhan pengguna dan merancang UI/UX seluler untuk mendukung panduan kehamilan.",
      "Developed mobile interfaces and features using Flutter and Dart with GetX state management.": "Mengembangkan antarmuka dan fitur seluler menggunakan Flutter dan Dart dengan manajemen state GetX.",
      "Implemented user authentication via JWT and Google Login along with role-based session management.": "Menerapkan autentikasi pengguna melalui JWT dan Google Login serta manajemen sesi berbasis peran.",
      "Integrated REST API, MongoDB, and Firebase Cloud Messaging for data exchange and notifications.": "Mengintegrasikan REST API, MongoDB, dan Firebase Cloud Messaging untuk pertukaran data dan notifikasi.",
      "Built companion agenda, activity evaluation, and user access management features.": "Membangun fitur agenda pendamping, evaluasi aktivitas, dan manajemen akses pengguna.",
      "Performed testing, debugging, and integration checks to ensure required functionality.": "Melakukan pengujian, debugging, dan pemeriksaan integrasi untuk memastikan fungsi berjalan sesuai kebutuhan.",
      "Web & Mobile Application Development": "Pengembangan Aplikasi Web & Seluler",
      "Web & Mobile Application Developer": "Pengembang Aplikasi Web & Seluler",
      "Web and mobile school management platform covering payments, online exams, grades, report cards, extracurriculars, and inventory.": "Platform manajemen sekolah berbasis web dan seluler yang mencakup pembayaran, ujian daring, nilai, rapor, ekstrakurikuler, dan inventaris.",
      "Participated in developing a web- and mobile-based school management platform.": "Berpartisipasi dalam pengembangan platform manajemen sekolah berbasis web dan seluler.",
      "Built and customized web and mobile interfaces using Laravel Blade, Bootstrap, Flutter, and supporting components.": "Membangun dan menyesuaikan antarmuka web dan seluler menggunakan Laravel Blade, Bootstrap, Flutter, dan komponen pendukung.",
      "Supported modules for payments, online exams, grades, report cards, extracurricular activities, and school inventory.": "Mendukung modul pembayaran, ujian daring, nilai, rapor, kegiatan ekstrakurikuler, dan inventaris sekolah.",
      "Tailored UI and functionality for teachers, school staff, students, and parents.": "Menyesuaikan UI dan fungsi untuk guru, staf sekolah, siswa, dan orang tua.",
      "Conducted data checks, functional testing, error identification, and UI fixes.": "Melakukan pemeriksaan data, pengujian fungsional, identifikasi kesalahan, dan perbaikan UI.",
      "Coordinated with the development team to meet feature requirements and work targets.": "Berkoordinasi dengan tim pengembangan untuk memenuhi kebutuhan fitur dan target kerja.",
      "AI-Based Spine Therapy Application": "Aplikasi Terapi Tulang Belakang Berbasis AI",
      "AI Developer & Mobile Application Developer": "Pengembang AI & Aplikasi Seluler",
      "AI-powered mobile application for detecting, recognizing, and monitoring spine therapy movement patterns.": "Aplikasi seluler berbasis AI untuk mendeteksi, mengenali, dan memantau pola gerakan terapi tulang belakang.",
      "Developed an AI-based mobile application to support spine therapy movement detection, recognition, and monitoring.": "Mengembangkan aplikasi seluler berbasis AI untuk mendukung deteksi, pengenalan, dan pemantauan gerakan terapi tulang belakang.",
      "Analyzed system needs and designed interfaces and user flows aligned with user requirements.": "Menganalisis kebutuhan sistem serta merancang antarmuka dan alur pengguna sesuai kebutuhan.",
      "Developed mobile UI and features using Flutter and Dart.": "Mengembangkan UI dan fitur seluler menggunakan Flutter dan Dart.",
      "Built AI solutions to identify and recognize body movement patterns during therapy sessions.": "Membangun solusi AI untuk mengidentifikasi dan mengenali pola gerakan tubuh selama sesi terapi.",
      "Integrated AI capabilities with the mobile app and performed testing and debugging.": "Mengintegrasikan kemampuan AI dengan aplikasi seluler serta melakukan pengujian dan debugging.",
      "Dinas Kesehatan Kab. Tegal": "Dinas Kesehatan Kab. Tegal",
      "Full Stack Developer & Machine Learning Developer": "Pengembang Full Stack & Machine Learning",
      "Web-based GIS for mapping and evaluating healthcare facilities in Tegal Regency, paired with review sentiment analysis.": "GIS berbasis web untuk pemetaan dan evaluasi fasilitas kesehatan di Kabupaten Tegal, dilengkapi analisis sentimen ulasan.",
      "Developed a web-based Geographic Information System (GIS) for mapping and evaluating healthcare facilities in Tegal Regency.": "Mengembangkan Sistem Informasi Geografis (GIS) berbasis web untuk memetakan dan mengevaluasi fasilitas kesehatan di Kabupaten Tegal.",
      "Collected, processed, inspected, and validated geospatial data for healthcare facilities to ensure completeness and consistency.": "Mengumpulkan, memproses, memeriksa, dan memvalidasi data geospasial fasilitas kesehatan untuk memastikan kelengkapan dan konsistensinya.",
      "Built location visualization features by geographic data and facility category using a WebGIS approach.": "Membangun fitur visualisasi lokasi berdasarkan data geografis dan kategori fasilitas menggunakan pendekatan WebGIS.",
      "Implemented digital mapping, regional filtering, facility data management, and healthcare review sentiment analysis.": "Menerapkan pemetaan digital, filter wilayah, manajemen data fasilitas, dan analisis sentimen ulasan fasilitas kesehatan.",
      "Developed the system using Python, Flask, JavaScript, HTML, CSS, Bootstrap, and MongoDB.": "Mengembangkan sistem menggunakan Python, Flask, JavaScript, HTML, CSS, Bootstrap, dan MongoDB.",
      "Conducted testing, troubleshooting, feature fixes, and usability evaluation, and documented development and data workflows.": "Melakukan pengujian, pemecahan masalah, perbaikan fitur, evaluasi kegunaan, serta mendokumentasikan alur pengembangan dan data.",
      "AI-Based Protected Wildlife Detection Application": "Aplikasi Deteksi Satwa Dilindungi Berbasis AI",
      "Frontend Developer & AI/ML Developer": "Pengembang Frontend & AI/ML",
      "Protected wildlife detection application powered by YOLOv8 and YOLO11 object detection models.": "Aplikasi deteksi satwa dilindungi yang didukung model deteksi objek YOLOv8 dan YOLO11.",
      "Developed the SIPANDA application interface to support protected wildlife detection workflows.": "Mengembangkan antarmuka aplikasi SIPANDA untuk mendukung alur kerja deteksi satwa dilindungi.",
      "Implemented and adjusted frontend components for smooth usage flow and detection result presentation.": "Menerapkan dan menyesuaikan komponen frontend agar alur penggunaan dan penyajian hasil deteksi berjalan lancar.",
      "Built Computer Vision protected wildlife detection solutions using YOLOv8 and YOLO11.": "Membangun solusi Computer Vision untuk deteksi satwa dilindungi menggunakan YOLOv8 dan YOLO11.",
      "Collected, processed, annotated, and prepared image datasets for model training and testing.": "Mengumpulkan, memproses, memberi anotasi, dan menyiapkan dataset gambar untuk pelatihan dan pengujian model.",
      "Trained, deployed, and evaluated models using Python and Google Colab.": "Melatih, menerapkan, dan mengevaluasi model menggunakan Python dan Google Colab.",
      "Analyzed model performance across Precision, Recall, mAP50, mAP50-95, and FPS, and integrated models into SIPANDA.": "Menganalisis performa model berdasarkan Precision, Recall, mAP50, mAP50-95, dan FPS, lalu mengintegrasikan model ke SIPANDA.",
      "Python-Based Chatbot Development": "Pengembangan Chatbot Berbasis Python",
      "Chatbot Developer": "Pengembang Chatbot",
      "Conversational assistant providing information and interactive responses inside the SIPANDA application.": "Asisten percakapan yang menyediakan informasi dan respons interaktif di dalam aplikasi SIPANDA.",
      "Developed a chatbot to support information delivery and user interaction within the SIPANDA application.": "Mengembangkan chatbot untuk mendukung penyampaian informasi dan interaksi pengguna dalam aplikasi SIPANDA.",
      "Analyzed user information needs and structured conversation flows and chatbot responses.": "Menganalisis kebutuhan informasi pengguna serta menyusun alur percakapan dan respons chatbot.",
      "Processed data for chatbot development and training using Python and Google Colab.": "Memproses data untuk pengembangan dan pelatihan chatbot menggunakan Python dan Google Colab.",
      "Built user input processing logic and response selection based on data and interaction patterns.": "Membangun logika pemrosesan masukan pengguna dan pemilihan respons berdasarkan data dan pola interaksi.",
      "Tested and evaluated responses to improve relevance to user needs, and integrated the chatbot into SIPANDA.": "Menguji dan mengevaluasi respons agar lebih sesuai dengan kebutuhan pengguna, serta mengintegrasikan chatbot ke SIPANDA.",
      "FULLSTACK DEVELOPER | IT & ADMINISTRATIVE SUPPORT": "FULLSTACK DEVELOPER | IT & DUKUNGAN ADMINISTRATIF",
      "WEB & MOBILE ENGINEER | FLUTTER · LARAVEL · FLASK": "ENGINEER WEB & SELULER | FLUTTER · LARAVEL · FLASK",
      "APPLIED AI & DATA ENTHUSIAST | YOLO · NLP · SQL": "PENGGIAT AI TERAPAN & DATA | YOLO · NLP · SQL",
      "Applied Bachelor graduate in Informatics Engineering (GPA 3.91/4.00) experienced in building web and mobile applications across academic projects, research, and internships. Skilled in frontend and backend development, database management, REST API integration, and application testing & debugging using HTML, CSS, JavaScript, PHP, Laravel, Python, Flask, SQL, Git, and GitHub.": "Lulusan Sarjana Terapan Teknik Informatika (IPK 3,91/4,00) dengan pengalaman membangun aplikasi web dan seluler melalui proyek akademik, penelitian, dan magang. Terampil dalam pengembangan frontend dan backend, manajemen basis data, integrasi REST API, serta pengujian dan debugging aplikasi menggunakan HTML, CSS, JavaScript, PHP, Laravel, Python, Flask, SQL, Git, dan GitHub."
    };
    const REVERSE_TRANSLATIONS = Object.fromEntries(
      Object.entries(TRANSLATIONS).map(([english, indonesian]) => [indonesian, english])
    );

    function translateValue(value) {
      const key = value.trim();
      const english = REVERSE_TRANSLATIONS[key] || key;
      const translated = currentLanguage === "id" ? TRANSLATIONS[english] : english;
      if (!translated || !key) return value;
      const start = value.indexOf(key);
      return value.slice(0, start) + translated + value.slice(start + key.length);
    }

    function applyTranslations(root) {
      const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
      let textNode;
      while ((textNode = walker.nextNode())) {
        if (textNode.parentElement.closest("script, style")) continue;
        textNode.nodeValue = translateValue(textNode.nodeValue);
      }

      const elements = [root, ...root.querySelectorAll("*")];
      elements.forEach((element) => {
        ["alt", "aria-label", "placeholder", "title"].forEach((attribute) => {
          if (element.hasAttribute(attribute)) {
            element.setAttribute(attribute, translateValue(element.getAttribute(attribute)));
          }
        });
      });
    }

    const FALLBACK_PROJECTS = [
      {
        num: "01",
        title: "PregMate",
        subtitle: "Mobile Application Development",
        year: "Mobile",
        categories: ["mobile"],
        role: "Mobile Application Developer",
        tech: ["Flutter", "Dart", "GetX", "REST API", "JWT", "Firebase", "MongoDB"],
        summary: "Mobile application supporting pregnancy care guidance, companion schedules, activity evaluation, and role-based access.",
        points: [
          "Analyzed user requirements and designed mobile UI/UX to support pregnancy guidance.",
          "Developed mobile interfaces and features using Flutter and Dart with GetX state management.",
          "Implemented user authentication via JWT and Google Login along with role-based session management.",
          "Integrated REST API, MongoDB, and Firebase Cloud Messaging for data exchange and notifications.",
          "Built companion agenda, activity evaluation, and user access management features.",
          "Performed testing, debugging, and integration checks to ensure required functionality."
        ]
      },
      {
        num: "02",
        title: "SchoolID",
        subtitle: "Web & Mobile Application Development",
        year: "Web & Mobile",
        categories: ["web", "mobile"],
        role: "Web & Mobile Application Developer",
        tech: ["Laravel", "PHP", "Blade", "Bootstrap", "Flutter", "MySQL"],
        summary: "Web and mobile school management platform covering payments, online exams, grades, report cards, extracurriculars, and inventory.",
        points: [
          "Participated in developing a web- and mobile-based school management platform.",
          "Built and customized web and mobile interfaces using Laravel Blade, Bootstrap, Flutter, and supporting components.",
          "Supported modules for payments, online exams, grades, report cards, extracurricular activities, and school inventory.",
          "Tailored UI and functionality for teachers, school staff, students, and parents.",
          "Conducted data checks, functional testing, error identification, and UI fixes.",
          "Coordinated with the development team to meet feature requirements and work targets."
        ]
      },
      {
        num: "03",
        title: "AI PhysioCare",
        subtitle: "AI-Based Spine Therapy Application",
        year: "AI & Mobile",
        categories: ["ai", "mobile"],
        role: "AI Developer & Mobile Application Developer",
        tech: ["Flutter", "Dart", "Python", "Artificial Intelligence", "Machine Learning"],
        summary: "AI-powered mobile application for detecting, recognizing, and monitoring spine therapy movement patterns.",
        points: [
          "Developed an AI-based mobile application to support spine therapy movement detection, recognition, and monitoring.",
          "Analyzed system needs and designed interfaces and user flows aligned with user requirements.",
          "Developed mobile UI and features using Flutter and Dart.",
          "Built AI solutions to identify and recognize body movement patterns during therapy sessions.",
          "Integrated AI capabilities with the mobile app and performed testing and debugging."
        ]
      },
      {
        num: "04",
        title: "WebGIS Kesehatan Kab. Tegal",
        subtitle: "Dinas Kesehatan Kab. Tegal",
        year: "2026",
        categories: ["web", "gis"],
        role: "Full Stack Developer & Machine Learning Developer",
        tech: ["Python", "Flask", "Machine Learning", "Scikit-learn", "MongoDB", "HTML", "CSS", "JavaScript"],
        summary: "Web-based GIS for mapping and evaluating healthcare facilities in Tegal Regency, paired with review sentiment analysis.",
        points: [
          "Developed a web-based Geographic Information System (GIS) for mapping and evaluating healthcare facilities in Tegal Regency.",
          "Collected, processed, inspected, and validated geospatial data for healthcare facilities to ensure completeness and consistency.",
          "Built location visualization features by geographic data and facility category using a WebGIS approach.",
          "Implemented digital mapping, regional filtering, facility data management, and healthcare review sentiment analysis.",
          "Developed the system using Python, Flask, JavaScript, HTML, CSS, Bootstrap, and MongoDB.",
          "Conducted testing, troubleshooting, feature fixes, and usability evaluation, and documented development and data workflows."
        ]
      },
      {
        num: "05",
        title: "SIPANDA",
        subtitle: "AI-Based Protected Wildlife Detection Application",
        year: "Computer Vision",
        categories: ["ai"],
        role: "Frontend Developer & AI/ML Developer",
        tech: ["Python", "YOLOv8", "YOLO11", "Computer Vision", "Machine Learning", "Google Colab"],
        summary: "Protected wildlife detection application powered by YOLOv8 and YOLO11 object detection models.",
        points: [
          "Developed the SIPANDA application interface to support protected wildlife detection workflows.",
          "Implemented and adjusted frontend components for smooth usage flow and detection result presentation.",
          "Built Computer Vision protected wildlife detection solutions using YOLOv8 and YOLO11.",
          "Collected, processed, annotated, and prepared image datasets for model training and testing.",
          "Trained, deployed, and evaluated models using Python and Google Colab.",
          "Analyzed model performance across Precision, Recall, mAP50, mAP50-95, and FPS, and integrated models into SIPANDA."
        ]
      },
      {
        num: "06",
        title: "Chatbot SIPANDA",
        subtitle: "Python-Based Chatbot Development",
        year: "NLP",
        categories: ["ai"],
        role: "Chatbot Developer",
        tech: ["Python", "Natural Language Processing", "Machine Learning", "Google Colab"],
        summary: "Conversational assistant providing information and interactive responses inside the SIPANDA application.",
        points: [
          "Developed a chatbot to support information delivery and user interaction within the SIPANDA application.",
          "Analyzed user information needs and structured conversation flows and chatbot responses.",
          "Processed data for chatbot development and training using Python and Google Colab.",
          "Built user input processing logic and response selection based on data and interaction patterns.",
          "Tested and evaluated responses to improve relevance to user needs, and integrated the chatbot into SIPANDA."
        ]
      }
    ];

    const DATABASE_PROJECTS = @js($projectCards);
    const PROJECTS = DATABASE_PROJECTS.length ? DATABASE_PROJECTS : FALLBACK_PROJECTS;
    const escapeHtml = (value) => String(value ?? "").replace(/[&<>"']/g, (character) => ({
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#039;"
    })[character]);

    // Render Projects
    const projectsGrid = document.getElementById("projects-grid");
    projectsGrid.innerHTML = PROJECTS.map((p, idx) => {
      const categories = p.categories || (p.category ? [p.category] : []);
      return `
      <article class="project-card stagger-child" data-categories="${escapeHtml(categories.join(','))}" style="--stagger-delay: ${idx * 85}ms;">
        <div>
          ${p.image ? `<img class="project-cover" src="${escapeHtml(p.image)}" alt="Project cover: ${escapeHtml(p.title)}" loading="lazy" decoding="async">` : ""}
          <div class="project-top">
            <span class="project-num">${escapeHtml(p.num)}</span>
            <span class="project-year">${escapeHtml(p.year)}</span>
          </div>
          <h3>${escapeHtml(p.title)}</h3>
          <div class="project-role">${escapeHtml(p.role)}</div>
          <p class="project-desc">${escapeHtml(p.summary)}</p>
          <div class="tech-tags">
            ${p.tech.map(t => `<span class="tech-tag">${escapeHtml(t)}</span>`).join("")}
          </div>
        </div>
        <div class="project-footer">
          <span style="font-size: 12px; color: var(--text);">${escapeHtml(p.subtitle)}</span>
          <button type="button" class="detail-link" data-project-index="${idx}">
            Details →
          </button>
        </div>
      </article>
    `;
    }).join("");

    // Scroll Progress & Navbar Scroll State
    const scrollProgress = document.getElementById("scroll-progress");
    const navbar = document.getElementById("navbar");

    window.addEventListener("scroll", () => {
      const scrollTop = window.scrollY;
      const docHeight = document.documentElement.scrollHeight - window.innerHeight;
      const pct = docHeight > 0 ? Math.min(100, (scrollTop / docHeight) * 100) : 0;
      scrollProgress.style.width = `${pct}%`;

      if (scrollTop > 24) {
        navbar.classList.add("scrolled");
      } else {
        navbar.classList.remove("scrolled");
      }
    }, { passive: true });

    // Intersection Observer for Smooth Scroll Reveals
    const revealEls = document.querySelectorAll(".reveal");
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          entry.target.querySelectorAll(".stagger-child").forEach((child) => {
            child.classList.add("is-visible");
          });
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: "0px 0px -30px 0px" });

    revealEls.forEach((el) => observer.observe(el));

    // Active Navigation Link Highlight on Scroll
    const navAnchors = document.querySelectorAll(".nav-links a");
    const sectionIds = ["about", "experience", "projects", "competencies", "achievements", "contact"];
    const navObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const id = entry.target.getAttribute("id");
          navAnchors.forEach((a) => {
            a.classList.toggle("active", a.getAttribute("href") === `#${id}`);
          });
        }
      });
    }, { rootMargin: "-35% 0px -55% 0px" });

    sectionIds.forEach((id) => {
      const sec = document.getElementById(id);
      if (sec) navObserver.observe(sec);
    });

    // Mobile Menu
    const menuToggle = document.getElementById("menu-toggle");
    const mobileDrawer = document.getElementById("mobile-drawer");
    menuToggle.addEventListener("click", () => {
      const open = mobileDrawer.classList.toggle("open");
      menuToggle.setAttribute("aria-expanded", String(open));
    });
    mobileDrawer.querySelectorAll("a").forEach(link => {
      link.addEventListener("click", () => {
        mobileDrawer.classList.remove("open");
        menuToggle.setAttribute("aria-expanded", "false");
      });
    });

    // Experience Expand/Collapse
    document.querySelectorAll(".toggle-details-btn").forEach(btn => {
      btn.addEventListener("click", () => {
        const target = document.getElementById(btn.dataset.target);
        const expanded = target.classList.toggle("expanded");
        btn.classList.toggle("open", expanded);
        btn.setAttribute("aria-expanded", String(expanded));
        btn.querySelector("span").textContent = expanded ? "Show fewer responsibilities" : "Show more responsibilities";
        applyTranslations(btn);
      });
    });

    // Project Filters
    const filterBtns = document.querySelectorAll(".filter-btn");
    const projectCards = document.querySelectorAll(".project-card");
    filterBtns.forEach(btn => {
      btn.addEventListener("click", () => {
        filterBtns.forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        const filter = btn.dataset.filter;
        projectCards.forEach(card => {
          const categories = (card.dataset.categories || "").split(",");
          const match = filter === "all" || categories.includes(filter);
          card.classList.toggle("hidden", !match);
          if (match) {
            card.style.animation = "none";
            card.offsetHeight;
            card.style.animation = "heroEntrance 0.4s var(--ease-spring) both";
          }
        });
      });
    });

    // Project Modal
    const modal = document.getElementById("project-modal");
    const modalClose = document.getElementById("modal-close");

    document.querySelectorAll(".detail-link").forEach(btn => {
      btn.addEventListener("click", () => {
        const p = PROJECTS[Number(btn.dataset.projectIndex)];
        const subtitle = currentLanguage === "id" ? translateValue(p.subtitle) : p.subtitle;
        modal.dataset.projectIndex = btn.dataset.projectIndex;
        document.getElementById("modal-category").textContent = `${p.num} · ${subtitle}`;
        document.getElementById("modal-title").textContent = p.title;
        document.getElementById("modal-role").textContent = p.role;
        document.getElementById("modal-tech").innerHTML = p.tech.map(t => `<span class="tech-tag">${escapeHtml(t)}</span>`).join("");
        document.getElementById("modal-points").innerHTML = p.points.map(pt => `<li>${escapeHtml(pt)}</li>`).join("");
        applyTranslations(modal);
        modal.classList.add("open");
      });
    });

    function closeModal() {
      modal.classList.remove("open");
    }
    modalClose.addEventListener("click", closeModal);
    modal.addEventListener("click", (e) => {
      if (e.target === modal) closeModal();
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") closeModal();
    });

    // Achievement, certification, and training details
    const achievementModal = document.getElementById("achievement-modal");
    const achievementModalClose = document.getElementById("achievement-modal-close");
    const achievementModalCategory = document.getElementById("achievement-modal-category");
    const achievementModalTitle = document.getElementById("achievement-modal-title");
    const achievementModalYear = document.getElementById("achievement-modal-year");
    const achievementModalImage = document.getElementById("achievement-modal-image");
    const achievementModalDescription = document.getElementById("achievement-modal-description");
    let achievementModalTrigger = null;

    function openAchievementModal(item) {
      achievementModalTrigger = item;
      const category = item.dataset.category || "";
      const categoryTranslations = {
        Achievement: "Prestasi",
        Certification: "Sertifikasi",
        Training: "Pelatihan",
      };

      achievementModalCategory.textContent = currentLanguage === "id"
        ? categoryTranslations[category] || category
        : category;
      achievementModalTitle.textContent = item.dataset.title || "";
      achievementModalYear.textContent = item.dataset.yearOrTag || "";
      achievementModalYear.hidden = !achievementModalYear.textContent;
      achievementModalDescription.textContent = item.dataset.description || "";

      const imageUrl = item.dataset.imageUrl || "";
      achievementModalImage.classList.toggle("visible", Boolean(imageUrl));
      if (imageUrl) {
        achievementModalImage.src = imageUrl;
        achievementModalImage.alt = `Foto ${item.dataset.title || ""}`;
      } else {
        achievementModalImage.removeAttribute("src");
        achievementModalImage.alt = "";
      }

      achievementModal.classList.add("open");
    }

    function closeAchievementModal() {
      achievementModal.classList.remove("open");
      if (achievementModalTrigger) {
        achievementModalTrigger.focus({ preventScroll: true });
        achievementModalTrigger = null;
      }
    }

    document.querySelectorAll("#achievements .item-row[role='button']").forEach((item) => {
      item.addEventListener("click", () => openAchievementModal(item));
      item.addEventListener("keydown", (event) => {
        if (event.key !== "Enter" && event.key !== " ") return;
        event.preventDefault();
        openAchievementModal(item);
      });
    });

    achievementModalClose.addEventListener("click", closeAchievementModal);
    achievementModal.addEventListener("click", (event) => {
      if (event.target === achievementModal) closeAchievementModal();
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && achievementModal.classList.contains("open")) {
        closeAchievementModal();
      }
    });

    // Activity details
    const activityModal = document.getElementById("activity-modal");
    const activityModalClose = document.getElementById("activity-modal-close");
    const activityModalNumber = document.getElementById("activity-modal-number");
    const activityModalTitle = document.getElementById("activity-modal-title");
    const activityModalDate = document.getElementById("activity-modal-date");
    const activityModalOrganization = document.getElementById("activity-modal-organization");
    const activityModalImages = document.getElementById("activity-modal-images");
    const activityModalDescription = document.getElementById("activity-modal-description");
    let activityModalTrigger = null;

    function openActivityModal(card) {
      activityModalTrigger = card;
      activityModalNumber.textContent = `Activity ${card.dataset.number || ""}`;
      activityModalTitle.textContent = card.dataset.title || "";
      activityModalDate.textContent = card.dataset.yearOrDate || "";
      activityModalDate.hidden = !activityModalDate.textContent;
      activityModalOrganization.textContent = card.dataset.organization || "";
      activityModalOrganization.hidden = !activityModalOrganization.textContent;
      activityModalDescription.textContent = card.dataset.description || "";
      activityModalImages.replaceChildren();

      const imageUrls = JSON.parse(card.dataset.imageUrls || "[]");
      imageUrls.forEach((imageUrl) => {
        const image = document.createElement("img");
        image.src = imageUrl;
        image.alt = card.dataset.title || "";
        image.loading = "lazy";
        activityModalImages.appendChild(image);
      });

      activityModal.classList.add("open");
      activityModalClose.focus();
    }

    function closeActivityModal() {
      activityModal.classList.remove("open");
      if (activityModalTrigger) {
        activityModalTrigger.focus({ preventScroll: true });
        activityModalTrigger = null;
      }
    }

    document.querySelectorAll("#activities .activity-card[role='button']").forEach((card) => {
      card.addEventListener("click", () => openActivityModal(card));
      card.addEventListener("keydown", (event) => {
        if (event.key !== "Enter" && event.key !== " ") return;
        event.preventDefault();
        openActivityModal(card);
      });
    });

    activityModalClose.addEventListener("click", closeActivityModal);
    activityModal.addEventListener("click", (event) => {
      if (event.target === activityModal) closeActivityModal();
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && activityModal.classList.contains("open")) {
        closeActivityModal();
      }
    });

    // Copy Email Toast
    const toast = document.getElementById("toast");
    const profileEmail = document.getElementById("copy-email-hero").dataset.email;
    function copyEmail() {
      navigator.clipboard?.writeText(profileEmail);
      toast.classList.add("show");
      setTimeout(() => toast.classList.remove("show"), 2400);
    }
    document.getElementById("copy-email-hero").addEventListener("click", copyEmail);
    document.getElementById("copy-email-cta").addEventListener("click", copyEmail);

    const languageToggle = document.getElementById("language-toggle");
    function setLanguage(language) {
      currentLanguage = language;
      document.documentElement.lang = language;
      localStorage.setItem("portfolio-language", language);
      languageToggle.textContent = language === "id" ? "EN" : "ID";
      languageToggle.setAttribute(
        "aria-label",
        language === "id" ? "Switch language to English" : "Switch language to Indonesian"
      );
      applyTranslations(document.body);
      const allProjectsFilter = document.querySelector('.filter-btn[data-filter="all"]');
      if (allProjectsFilter) {
        allProjectsFilter.textContent = language === "id" ? `Semua (${PROJECTS.length})` : `All (${PROJECTS.length})`;
      }

      if (modal.dataset.projectIndex !== undefined) {
        const project = PROJECTS[Number(modal.dataset.projectIndex)];
        const subtitle = language === "id"
          ? TRANSLATIONS[project.subtitle] || project.subtitle
          : project.subtitle;
        document.getElementById("modal-category").textContent = `${project.num} · ${subtitle}`;
      }
    }

    languageToggle.addEventListener("click", () => {
      setLanguage(currentLanguage === "en" ? "id" : "en");
    });
    setLanguage(currentLanguage);
  </script>
</body>
</html>