<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ROASTRA - Premium Coffee Experience. Nikmati biji kopi pilihan dan seduhan terbaik dari barista profesional kami.">
    <meta property="og:title" content="ROASTRA - Premium Coffee Experience">
    <meta property="og:description" content="Nikmati biji kopi pilihan dan seduhan terbaik dari barista profesional kami.">
    <meta property="og:type" content="website">
    <title>ROASTRA - Premium Coffee Experience</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}?v=2">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --gold: #b47a3c;
            --gold-light: #e8c496;
            --gold-dark: #8b5e2f;
            --gold-accent: #c4893e;
            --bg-dark: #0a0a0a;
            --bg-card: rgba(20, 16, 12, 0.85);
            --bg-card-hover: rgba(30, 24, 16, 0.9);
            --text-primary: #ffffff;
            --text-secondary: rgba(255,255,255,0.6);
            --text-muted: rgba(255,255,255,0.35);
            --border-subtle: rgba(180, 120, 60, 0.12);
            --border-hover: rgba(180, 120, 60, 0.3);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            color: var(--text-primary);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; display: block; }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 40px;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 72px;
            background: rgba(10, 10, 10, 0.7);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            transition: all 0.4s ease;
        }

        .navbar.scrolled {
            background: rgba(10, 10, 10, 0.95);
            height: 64px;
            box-shadow: 0 4px 30px rgba(0,0,0,0.4);
        }

        .navbar-inner {
            max-width: 1200px;
            width: 100%;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-brand-icon {
            width: 44px;
            height: 44px;
            background: rgba(180, 120, 60, 0.06);
            border: 1px solid rgba(180, 120, 60, 0.25);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15), inset 0 0 8px rgba(180, 120, 60, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-brand:hover .navbar-brand-icon {
            background: rgba(180, 120, 60, 0.12);
            border-color: rgba(180, 120, 60, 0.4);
            transform: scale(1.05) rotate(4deg);
        }

        .navbar-brand-icon svg {
            width: 36px;
            height: 36px;
        }

        .navbar-brand h2 {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 3px;
            background: linear-gradient(135deg, var(--gold-light), var(--gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-links {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
        }

        .navbar-links a {
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-secondary);
            border-radius: 8px;
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
        }

        .navbar-links a:hover {
            color: var(--gold-light);
            background: rgba(180, 120, 60, 0.1);
        }

        .navbar-auth {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-login {
            padding: 9px 22px;
            font-size: 13px;
            font-weight: 600;
            color: var(--gold-light);
            border: 1px solid rgba(180, 120, 60, 0.25);
            border-radius: 10px;
            background: transparent;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .btn-login:hover {
            background: rgba(180, 120, 60, 0.1);
            border-color: rgba(180, 120, 60, 0.5);
        }

        .btn-register {
            padding: 9px 22px;
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
            box-shadow: 0 4px 14px rgba(180, 120, 60, 0.25);
        }

        .btn-register:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(180, 120, 60, 0.4);
        }

        /* Mobile hamburger */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 8px;
            background: none;
            border: none;
        }

        .hamburger span {
            width: 24px;
            height: 2px;
            background: var(--gold-light);
            border-radius: 2px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hamburger.open span:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }

        .hamburger.open span:nth-child(2) {
            opacity: 0;
            transform: translateX(-10px);
        }

        .hamburger.open span:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }

        /* ===== HERO ===== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .hero-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.35;
            filter: brightness(0.7);
        }

        .hero-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, rgba(10,10,10,0.4) 0%, rgba(10,10,10,0.1) 40%, rgba(10,10,10,0.8) 100%),
                linear-gradient(90deg, rgba(10,10,10,0.6) 0%, transparent 60%);
        }

        /* Animated gradient orbs */
        .hero-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            animation: orbFloat 8s ease-in-out infinite;
        }

        .hero-orb-1 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(180, 120, 60, 0.3), transparent);
            top: 10%;
            left: -5%;
            animation-delay: 0s;
        }

        .hero-orb-2 {
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(120, 60, 20, 0.25), transparent);
            bottom: 20%;
            right: 5%;
            animation-delay: -4s;
        }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(20px, -20px) scale(1.1); }
        }

        /* Particles */
        .particles {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: rgba(228, 196, 150, 0.5);
            border-radius: 50%;
            animation: particleFloat linear infinite;
        }

        .particle:nth-child(1) { left: 8%; animation-duration: 14s; animation-delay: 0s; }
        .particle:nth-child(2) { left: 22%; animation-duration: 11s; animation-delay: 2s; }
        .particle:nth-child(3) { left: 38%; animation-duration: 16s; animation-delay: 4s; }
        .particle:nth-child(4) { left: 52%; animation-duration: 12s; animation-delay: 1s; }
        .particle:nth-child(5) { left: 68%; animation-duration: 15s; animation-delay: 3s; }
        .particle:nth-child(6) { left: 82%; animation-duration: 13s; animation-delay: 5s; }
        .particle:nth-child(7) { left: 45%; animation-duration: 10s; animation-delay: 6s; }
        .particle:nth-child(8) { left: 75%; animation-duration: 17s; animation-delay: 2.5s; }
        .particle:nth-child(9) { left: 15%; animation-duration: 9s; animation-delay: 7s; }
        .particle:nth-child(10) { left: 90%; animation-duration: 18s; animation-delay: 1.5s; }

        @keyframes particleFloat {
            0% { transform: translateY(100vh) scale(0); opacity: 0; }
            10% { opacity: 0.8; }
            90% { opacity: 0.8; }
            100% { transform: translateY(-10vh) scale(1.2); opacity: 0; }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            background: rgba(180, 120, 60, 0.12);
            border: 1px solid rgba(180, 120, 60, 0.2);
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            color: var(--gold-light);
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 24px;
            animation: fadeSlideUp 0.8s ease forwards;
            opacity: 0;
        }

        .hero-badge-dot {
            width: 6px;
            height: 6px;
            background: var(--gold-accent);
            border-radius: 50%;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }

        .hero h1 {
            font-size: clamp(42px, 6vw, 72px);
            font-weight: 900;
            line-height: 1.08;
            margin-bottom: 24px;
            letter-spacing: -1px;
            animation: fadeSlideUp 0.8s 0.2s ease forwards;
            opacity: 0;
        }

        .hero h1 .highlight {
            background: linear-gradient(135deg, var(--gold-light), var(--gold-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-desc {
            font-size: 17px;
            line-height: 1.7;
            color: var(--text-secondary);
            margin-bottom: 40px;
            max-width: 520px;
            animation: fadeSlideUp 0.8s 0.4s ease forwards;
            opacity: 0;
        }

        .hero-actions {
            display: flex;
            gap: 14px;
            animation: fadeSlideUp 0.8s 0.6s ease forwards;
            opacity: 0;
        }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-hero-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 32px;
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            color: #fff;
            border: none;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 30px rgba(180, 120, 60, 0.35);
            position: relative;
            overflow: hidden;
        }

        .btn-hero-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.6s ease;
        }

        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(180, 120, 60, 0.5);
        }

        .btn-hero-primary:hover::before {
            left: 100%;
        }

        .btn-hero-primary svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .btn-hero-secondary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 32px;
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(10px);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 14px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-hero-secondary:hover {
            background: rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        /* Hero scroll indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            animation: fadeSlideUp 0.8s 1s ease forwards;
            opacity: 0;
        }

        .scroll-indicator span {
            font-size: 11px;
            color: var(--text-muted);
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .scroll-line {
            width: 1px;
            height: 40px;
            background: linear-gradient(to bottom, var(--gold), transparent);
            animation: scrollPulse 2s ease-in-out infinite;
        }

        @keyframes scrollPulse {
            0%, 100% { opacity: 1; transform: scaleY(1); }
            50% { opacity: 0.3; transform: scaleY(0.5); }
        }

        /* ===== SECTION COMMON ===== */
        .section {
            padding: 120px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 64px;
        }

        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            background: rgba(180, 120, 60, 0.1);
            border: 1px solid rgba(180, 120, 60, 0.15);
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            color: var(--gold-light);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: clamp(32px, 4vw, 48px);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 18px;
            letter-spacing: -0.5px;
        }

        .section-desc {
            font-size: 16px;
            line-height: 1.7;
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Scroll animation */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ===== ABOUT SECTION ===== */
        .about {
            background:
                radial-gradient(ellipse at 30% 50%, rgba(180, 120, 60, 0.06) 0%, transparent 60%),
                var(--bg-dark);
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .about-image {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            aspect-ratio: 4/3;
        }

        .about-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .about-image::after {
            content: '';
            position: absolute;
            inset: 0;
            border: 1px solid var(--border-subtle);
            border-radius: 24px;
            pointer-events: none;
        }

        .about-content h2 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .about-content h2 .highlight {
            background: linear-gradient(135deg, var(--gold-light), var(--gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .about-content p {
            color: var(--text-secondary);
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 16px;
        }

        .about-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 36px;
        }

        .stat-item {
            text-align: center;
            padding: 20px 12px;
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--gold-light), var(--gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* ===== MENU SECTION ===== */
        .menu-section {
            background:
                radial-gradient(ellipse at 70% 30%, rgba(120, 60, 20, 0.08) 0%, transparent 60%),
                linear-gradient(180deg, var(--bg-dark), #0d0b08, var(--bg-dark));
        }

        .menu-categories {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        .menu-cat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .menu-cat-card:hover {
            border-color: var(--border-hover);
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.4), 0 0 30px rgba(180, 120, 60, 0.08);
        }

        .menu-cat-image {
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .menu-cat-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .menu-cat-card:hover .menu-cat-image img {
            transform: scale(1.08);
        }

        .menu-cat-image::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60%;
            background: linear-gradient(to top, rgba(20,16,12,1), transparent);
        }

        .menu-cat-body {
            padding: 20px 24px 24px;
        }

        .menu-cat-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--gold-light);
        }

        .menu-cat-desc {
            font-size: 13px;
            line-height: 1.6;
            color: var(--text-muted);
        }

        /* Featured products */
        .featured-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 60px;
        }

        .featured-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .featured-card:hover {
            border-color: var(--border-hover);
            transform: translateY(-4px);
        }

        .featured-img {
            height: 160px;
            background: rgba(180, 120, 60, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .featured-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .featured-img svg {
            width: 40px;
            height: 40px;
            stroke: #57534e;
            fill: none;
            stroke-width: 1.2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .featured-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 3px 10px;
            border-radius: 16px;
            font-size: 10px;
            font-weight: 600;
            background: rgba(10,10,10,0.8);
            border: 1px solid var(--border-subtle);
            color: var(--gold-light);
        }

        .featured-body {
            padding: 16px 18px;
        }

        .featured-name {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .featured-price {
            font-size: 16px;
            font-weight: 800;
            color: var(--gold-light);
        }

        /* ===== FEATURES SECTION ===== */
        .features {
            background:
                radial-gradient(ellipse at 50% 50%, rgba(180, 120, 60, 0.04) 0%, transparent 60%),
                var(--bg-dark);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        .feature-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 36px 28px;
            text-align: center;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .feature-card:hover {
            border-color: var(--border-hover);
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.3);
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(145deg, rgba(180,120,60,0.15), rgba(180,120,60,0.05));
            border: 1px solid rgba(180,120,60,0.15);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .feature-icon svg {
            width: 26px;
            height: 26px;
            stroke: var(--gold-light);
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .feature-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .feature-desc {
            font-size: 13px;
            line-height: 1.7;
            color: var(--text-muted);
        }

        /* ===== CTA SECTION ===== */
        .cta-section {
            padding: 120px 0;
            position: relative;
            overflow: hidden;
        }

        .cta-bg {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at center, rgba(180,120,60,0.1) 0%, transparent 70%);
        }

        .cta-card {
            position: relative;
            z-index: 1;
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 28px;
            padding: 80px 60px;
            text-align: center;
            overflow: hidden;
        }

        .cta-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }

        .cta-card h2 {
            font-size: clamp(28px, 3.5vw, 42px);
            font-weight: 800;
            margin-bottom: 18px;
            line-height: 1.2;
        }

        .cta-card h2 .highlight {
            background: linear-gradient(135deg, var(--gold-light), var(--gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .cta-card p {
            font-size: 16px;
            color: var(--text-secondary);
            margin-bottom: 36px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.7;
        }

        .cta-actions {
            display: flex;
            gap: 14px;
            justify-content: center;
        }

        /* ===== FOOTER ===== */
        .footer {
            background:
                linear-gradient(180deg, var(--bg-dark), #080604);
            border-top: 1px solid var(--border-subtle);
            padding: 60px 0 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 48px;
        }

        .footer-brand h3 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 2px;
            background: linear-gradient(135deg, var(--gold-light), var(--gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 14px;
        }

        .footer-brand p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.7;
            max-width: 300px;
        }

        .footer-col h4 {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--gold-light);
            margin-bottom: 18px;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col li {
            margin-bottom: 10px;
        }

        .footer-col a {
            font-size: 14px;
            color: var(--text-muted);
            transition: color 0.3s ease;
        }

        .footer-col a:hover {
            color: var(--gold-light);
        }

        .footer-bottom {
            padding-top: 28px;
            border-top: 1px solid rgba(255,255,255,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .footer-bottom p {
            font-size: 13px;
            color: var(--text-muted);
        }

        .social-links {
            display: flex;
            gap: 12px;
        }

        .social-link {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: rgba(180, 120, 60, 0.15);
            border-color: var(--border-hover);
        }

        .social-link svg {
            width: 16px;
            height: 16px;
            fill: var(--text-muted);
            transition: fill 0.3s ease;
        }

        .social-link:hover svg {
            fill: var(--gold-light);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .menu-categories,
            .features-grid,
            .featured-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .container { padding: 0 20px; }

            .navbar-links { display: none; }
            .hamburger { display: flex; }

            /* Mobile menu */
            .mobile-menu {
                display: none;
                position: fixed;
                top: 72px;
                left: 0;
                width: 100%;
                background: rgba(10,10,10,0.98);
                backdrop-filter: blur(20px);
                padding: 20px;
                border-bottom: 1px solid var(--border-subtle);
                z-index: 999;
            }

            .mobile-menu.open { display: block; }

            .mobile-menu a {
                display: block;
                padding: 14px 0;
                font-size: 15px;
                font-weight: 500;
                color: var(--text-secondary);
                border-bottom: 1px solid rgba(255,255,255,0.05);
                transition: color 0.3s;
            }

            .mobile-menu a:hover {
                color: var(--gold-light);
            }

            .about-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .about-image { order: -1; }

            .menu-categories,
            .features-grid {
                grid-template-columns: 1fr;
            }

            .featured-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero-actions {
                flex-direction: column;
            }

            .btn-hero-primary, .btn-hero-secondary {
                justify-content: center;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 16px;
                text-align: center;
            }

            .cta-card {
                padding: 50px 28px;
            }

            .cta-actions {
                flex-direction: column;
            }

            .about-stats {
                grid-template-columns: repeat(3, 1fr);
                gap: 12px;
            }

            .stat-number { font-size: 22px; }
        }

        @media (max-width: 480px) {
            .featured-grid {
                grid-template-columns: 1fr;
            }

            .about-stats {
                grid-template-columns: 1fr;
            }

            .navbar-auth {
                gap: 6px;
            }

            .btn-login, .btn-register {
                padding: 8px 14px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar" id="navbar">
        <div class="navbar-inner">
            <a href="#" class="navbar-brand">
                <div class="navbar-brand-icon">
                <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M38 28C40 18 47 16 50 10C53 16 60 18 62 28" stroke="url(#goldGradL)" stroke-width="3" stroke-linecap="round"/>
                    <path d="M46 28C47.5 21 50 19 50 14C50 19 52.5 21 54 28" stroke="url(#goldGradL)" stroke-width="2" stroke-linecap="round" opacity="0.8"/>
                    <circle cx="50" cy="55" r="36" stroke="url(#goldGradL)" stroke-width="2" stroke-dasharray="6 4" opacity="0.5" />
                    <circle cx="50" cy="55" r="32" stroke="url(#goldGradL)" stroke-width="1.5" opacity="0.8" />
                    <path d="M32 46C32 38 38 36 50 36C62 36 68 38 68 46C68 58 60 70 50 70C40 70 32 58 32 46Z" stroke="url(#goldGradL)" stroke-width="3" stroke-linejoin="round"/>
                    <path d="M50 36C43 47 57 58 50 70" stroke="url(#goldGradL)" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M68 50C74 50 77 53 77 57C77 61 74 64 68 64" stroke="url(#goldGradL)" stroke-width="3" stroke-linecap="round"/>
                    <defs>
                        <linearGradient id="goldGradL" x1="20" y1="10" x2="80" y2="70" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#e8c496"/>
                            <stop offset="0.5" stop-color="#b47a3c"/>
                            <stop offset="1" stop-color="#8b5e2f"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
                <h2>ROASTRA</h2>
            </a>

            <ul class="navbar-links">
                <li><a href="#hero">Home</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#menu">Menu</a></li>
                <li><a href="#features">Keunggulan</a></li>
            </ul>

            <div class="navbar-auth">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('dashboard') }}" class="btn-register">Dashboard</a>
                    @else
                        <a href="{{ route('menu.index') }}" class="btn-register">Menu</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-login">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-login">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-register">Daftar</a>
                @endauth
            </div>

            <button class="hamburger" id="hamburger" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <a href="#hero" onclick="closeMobile()">Home</a>
        <a href="#about" onclick="closeMobile()">Tentang</a>
        <a href="#menu" onclick="closeMobile()">Menu</a>
        <a href="#features" onclick="closeMobile()">Keunggulan</a>
        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('menu.index') }}">Menu</a>
            @endif
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">Keluar</a>
            <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}">Daftar</a>
        @endauth
    </div>

    <!-- ===== HERO ===== -->
    <section class="hero" id="hero">
        <div class="hero-bg">
            <img src="{{ asset('images/hero-coffee.png') }}" alt="ROASTRA Premium Coffee">
            <div class="hero-orb hero-orb-1"></div>
            <div class="hero-orb hero-orb-2"></div>
        </div>

        <div class="particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>

        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    Premium Coffee Experience
                </div>
                <h1>Nikmati Kopi<br><span class="highlight">Terbaik Nusantara</span></h1>
                <p class="hero-desc">Dari biji kopi single origin pilihan hingga racikan espresso premium dari barista profesional. Temukan pengalaman kopi yang tak terlupakan bersama ROASTRA.</p>
                <div class="hero-actions">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('dashboard') }}" class="btn-hero-primary">
                                Ke Dashboard
                                <svg viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        @else
                            <a href="{{ route('menu.index') }}" class="btn-hero-primary">
                                Mulai Pesan
                                <svg viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="btn-hero-primary">
                            Mulai Pesan
                            <svg viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    @endauth
                    <a href="#menu" class="btn-hero-secondary">Lihat Menu</a>
                </div>
            </div>
        </div>

        <div class="scroll-indicator">
            <span>Scroll</span>
            <div class="scroll-line"></div>
        </div>
    </section>

    <!-- ===== ABOUT ===== -->
    <section class="section about" id="about">
        <div class="container">
            <div class="about-grid">
                <div class="about-image reveal">
                    <img src="{{ asset('images/hero-coffee.png') }}" alt="Tentang ROASTRA">
                </div>
                <div class="about-content reveal">
                    <div class="section-badge">Tentang Kami</div>
                    <h2>Pengalaman Kopi <span class="highlight">Premium</span> Sejak Dulu</h2>
                    <p>ROASTRA hadir sebagai platform kopi premium yang menghubungkan pecinta kopi dengan biji kopi pilihan terbaik dari seluruh penjuru nusantara. Kami percaya bahwa setiap cangkir kopi adalah sebuah cerita.</p>
                    <p>Dari proses roasting yang presisi hingga penyajian oleh barista terlatih, kami memastikan setiap tegukan memberikan pengalaman rasa yang autentik dan berkesan.</p>
                    <div class="about-stats">
                        <div class="stat-item">
                            <div class="stat-number">50+</div>
                            <div class="stat-label">Menu Pilihan</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">10K+</div>
                            <div class="stat-label">Pelanggan</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">4.9</div>
                            <div class="stat-label">Rating</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== MENU ===== -->
    <section class="section menu-section" id="menu">
        <div class="container">
            <div class="section-header reveal">
                <div class="section-badge">Buku Menu</div>
                <h2 class="section-title">Eksplorasi Rasa Kami</h2>
                <p class="section-desc">Berbagai macam minuman dan makanan sebagai pendamping secangkir kopi kamu. Pilih kategori favoritmu.</p>
            </div>

            <div class="menu-categories">
                @php
                    $catImages = [
                        'espresso' => 'espresso.png',
                        'manual_brew' => 'manual-brew.png',
                        'milk_based' => 'milk-based.png',
                        'non_coffee' => 'non-coffee.png',
                    ];
                @endphp
                @foreach($categories as $key => $cat)
                    <div class="menu-cat-card reveal" style="transition-delay: {{ $loop->index * 0.1 }}s">
                        <div class="menu-cat-image">
                            <img src="{{ asset('images/' . ($catImages[$key] ?? 'espresso.png')) }}" alt="{{ $cat['label'] }}">
                        </div>
                        <div class="menu-cat-body">
                            <h3 class="menu-cat-title">{{ $cat['label'] }}</h3>
                            <p class="menu-cat-desc">{{ $cat['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($featuredProducts->count() > 0)
                <div class="section-header reveal" style="margin-top: 80px;">
                    <div class="section-badge">Pilihan Terpopuler</div>
                    <h2 class="section-title" style="font-size: 32px;">Menu Andalan</h2>
                </div>
                <div class="featured-grid">
                    @foreach($featuredProducts as $product)
                        <div class="featured-card reveal" style="position: relative; transition-delay: {{ $loop->index * 0.08 }}s">
                            <div class="featured-img">
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <svg viewBox="0 0 24 24"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
                                @endif
                            </div>
                            <div class="featured-badge">{{ $product->category_label }}</div>
                            <div class="featured-body">
                                <div class="featured-name">{{ $product->name }}</div>
                                <div class="featured-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- ===== FEATURES ===== -->
    <section class="section features" id="features">
        <div class="container">
            <div class="section-header reveal">
                <div class="section-badge">Keunggulan</div>
                <h2 class="section-title">Kenapa Memilih ROASTRA?</h2>
                <p class="section-desc">Kami berkomitmen menghadirkan pengalaman kopi terbaik untuk Anda.</p>
            </div>

            <div class="features-grid">
                <div class="feature-card reveal" style="transition-delay: 0s">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 0 1 5 5c0 4-5 11-5 11S7 11 7 7a5 5 0 0 1 5-5z"/><circle cx="12" cy="7" r="1.5"/></svg>
                    </div>
                    <h3 class="feature-title">Biji Kopi Pilihan</h3>
                    <p class="feature-desc">Single origin dari perkebunan terbaik nusantara: Java, Bali, Flores, Toraja, dan Aceh Gayo.</p>
                </div>

                <div class="feature-card reveal" style="transition-delay: 0.1s">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h3 class="feature-title">Barista Profesional</h3>
                    <p class="feature-desc">Tim barista terlatih yang passionate dalam menghadirkan kopi sempurna untuk setiap pelanggan.</p>
                </div>

                <div class="feature-card reveal" style="transition-delay: 0.2s">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3 class="feature-title">Kualitas Terjamin</h3>
                    <p class="feature-desc">Proses roasting presisi dan quality control ketat untuk memastikan konsistensi rasa terbaik.</p>
                </div>

                <div class="feature-card reveal" style="transition-delay: 0.3s">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24"><rect x="1" y="3" width="22" height="18" rx="3" ry="3"/><line x1="1" y1="9" x2="23" y2="9"/></svg>
                    </div>
                    <h3 class="feature-title">Pesan Mudah</h3>
                    <p class="feature-desc">Sistem pemesanan online yang simpel. Pilih menu favorit, bayar, dan nikmati kopi Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="cta-section" id="cta">
        <div class="cta-bg"></div>
        <div class="container">
            <div class="cta-card reveal">
                <h2>Siap Menikmati<br><span class="highlight">Kopi Premium?</span></h2>
                <p>Daftar sekarang dan temukan berbagai pilihan kopi terbaik dari seluruh nusantara. Gratis pendaftaran, tanpa biaya tersembunyi.</p>
                <div class="cta-actions">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('dashboard') }}" class="btn-hero-primary">
                                Ke Dashboard
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        @else
                            <a href="{{ route('menu.index') }}" class="btn-hero-primary">
                                Lihat Menu Kami
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="btn-hero-primary">
                            Daftar Sekarang
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                        <a href="{{ route('login') }}" class="btn-hero-secondary">Sudah Punya Akun</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h3>ROASTRA</h3>
                    <p>Platform kopi premium yang menghubungkan pecinta kopi dengan biji kopi pilihan terbaik dari seluruh penjuru nusantara.</p>
                </div>
                <div class="footer-col">
                    <h4>Menu</h4>
                    <ul>
                        <li><a href="#menu">Espresso</a></li>
                        <li><a href="#menu">Manual Brew</a></li>
                        <li><a href="#menu">Milk Based</a></li>
                        <li><a href="#menu">Non Coffee</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Perusahaan</h4>
                    <ul>
                        <li><a href="#about">Tentang Kami</a></li>
                        <li><a href="#features">Keunggulan</a></li>
                        <li><a href="#">Karir</a></li>
                        <li><a href="#">Blog</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Bantuan</h4>
                    <ul>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Kontak</a></li>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} ROASTRA. All rights reserved.</p>
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="Instagram">
                        <svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.5"/></svg>
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter">
                        <svg viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="#" class="social-link" aria-label="Facebook">
                        <svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ===== SCRIPTS ===== -->
    <script>
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        // Mobile menu toggle
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');

        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('open');
            mobileMenu.classList.toggle('open');
        });

        function closeMobile() {
            hamburger.classList.remove('open');
            mobileMenu.classList.remove('open');
        }

        // Scroll reveal animation using IntersectionObserver
        const revealElements = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.15,
            rootMargin: '0px 0px -40px 0px'
        });

        revealElements.forEach(el => observer.observe(el));

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>
