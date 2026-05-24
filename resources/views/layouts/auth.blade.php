<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ROASTRA - Platform Kopi Premium">
    <title>@yield('title', 'ROASTRA')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}?v=2">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #0a0a0a;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            overflow-y: auto;
            position: relative;
            padding: 40px 20px;
        }

        /* Animated background */
        .bg-gradient {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            background:
                radial-gradient(ellipse at 20% 50%, rgba(120, 60, 20, 0.22) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(180, 100, 40, 0.18) 0%, transparent 60%),
                radial-gradient(ellipse at 50% 80%, rgba(196, 137, 62, 0.15) 0%, transparent 60%),
                linear-gradient(135deg, #060606 0%, #150d07 50%, #060606 100%);
        }

        /* Floating glowing orbs */
        .auth-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            z-index: 1;
            pointer-events: none;
            opacity: 0.55;
        }

        .auth-orb-1 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(180, 120, 60, 0.4) 0%, transparent 70%);
            top: -10%;
            left: -10%;
            animation: orbFloat1 18s ease-in-out infinite;
        }

        .auth-orb-2 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(139, 94, 47, 0.35) 0%, transparent 70%);
            bottom: -5%;
            right: -5%;
            animation: orbFloat2 15s ease-in-out infinite;
        }

        .auth-orb-3 {
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(196, 137, 62, 0.25) 0%, transparent 70%);
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: orbFloat3 22s ease-in-out infinite;
        }

        @keyframes orbFloat1 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(60px, 40px) scale(1.15); }
        }

        @keyframes orbFloat2 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-50px, -60px) scale(1.2); }
        }

        @keyframes orbFloat3 {
            0%, 100% { transform: translate(-50%, -50%) scale(1); }
            33% { transform: translate(-30%, -60%) scale(1.1); }
            66% { transform: translate(-70%, -40%) scale(0.9); }
        }

        /* Floating particles */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 2;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: var(--size, 3px);
            height: var(--size, 3px);
            background: rgba(232, 196, 150, 0.7);
            border-radius: 50%;
            box-shadow: 0 0 8px rgba(232, 196, 150, 0.8);
            animation: float linear infinite;
        }

        @keyframes float {
            0% { transform: translateY(105vh) scale(0); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-10vh) scale(1.2); opacity: 0; }
        }

        /* Card container */
        .auth-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }

        .auth-card {
            background: rgba(20, 16, 12, 0.85);
            backdrop-filter: blur(40px);
            -webkit-backdrop-filter: blur(40px);
            border: 1px solid rgba(180, 120, 60, 0.18);
            border-radius: 24px;
            padding: 32px 36px;
            box-shadow:
                0 0 0 1px rgba(180, 120, 60, 0.06),
                0 25px 50px rgba(0, 0, 0, 0.55),
                0 0 100px rgba(120, 60, 20, 0.06);
            animation: cardAppear 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
            transform: translateY(20px);
            transition: border-color 0.4s ease, box-shadow 0.4s ease;
        }

        .auth-card:hover {
            border-color: rgba(180, 120, 60, 0.38);
            box-shadow:
                0 0 0 1px rgba(180, 120, 60, 0.12),
                0 30px 60px rgba(0, 0, 0, 0.65),
                0 0 120px rgba(180, 120, 60, 0.12);
        }

        @keyframes cardAppear {
            to { opacity: 1; transform: translateY(0); }
        }

        /* Logo / Brand */
        .brand {
            text-align: center;
            margin-bottom: 20px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: rgba(180, 120, 60, 0.06);
            border: 1px solid rgba(180, 120, 60, 0.25);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2), inset 0 0 12px rgba(180, 120, 60, 0.15);
            transition: all 0.3s ease;
        }

        .brand:hover .brand-icon {
            background: rgba(180, 120, 60, 0.12);
            border-color: rgba(180, 120, 60, 0.4);
            transform: scale(1.05) rotate(4deg);
        }

        .brand-icon svg {
            width: 36px;
            height: 36px;
        }

        .brand h1 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 3px;
            background: linear-gradient(135deg, #e8c496, #b47a3c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .brand p {
            color: rgba(255, 255, 255, 0.4);
            font-size: 13px;
            margin-top: 4px;
            font-weight: 300;
        }

        /* Form elements */
        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .form-group input {
            width: 100%;
            padding: 10px 14px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(180, 120, 60, 0.15);
            border-radius: 10px;
            color: #fff;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 14px;
        }

        .form-grid .form-group {
            margin-bottom: 0;
        }

        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.2);
        }

        .form-group input:focus {
            border-color: rgba(180, 120, 60, 0.5);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 4px rgba(180, 120, 60, 0.1);
        }

        /* Checkbox */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            font-size: 13px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.5);
            cursor: pointer;
        }

        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #b47a3c;
            cursor: pointer;
        }

        /* Button */
        .btn-primary {
            width: 100%;
            padding: 11px;
            background: linear-gradient(135deg, #b47a3c, #8b5e2f);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
            transition: left 0.5s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(180, 120, 60, 0.4);
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        /* Links */
        .auth-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.4);
        }

        .auth-footer a {
            color: #d4a064;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .auth-footer a:hover {
            color: #e8c496;
        }

        /* Error messages */
        .alert-error {
            background: rgba(220, 38, 38, 0.1);
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 24px;
            font-size: 13px;
            color: #fca5a5;
            animation: shake 0.4s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .alert-error ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .alert-error li {
            padding: 2px 0;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            margin: 16px 0;
            color: rgba(255, 255, 255, 0.2);
            font-size: 12px;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(180, 120, 60, 0.15);
        }

        .divider span {
            padding: 0 16px;
        }

        /* Google Button */
        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 11px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(180, 120, 60, 0.25);
            border-radius: 10px;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-google:hover {
            background: rgba(180, 120, 60, 0.08);
            border-color: rgba(180, 120, 60, 0.45);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(180, 120, 60, 0.2);
        }

        .btn-google:active {
            transform: translateY(0);
        }

        .btn-google svg {
            flex-shrink: 0;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .auth-card {
                padding: 36px 24px;
                border-radius: 20px;
            }

            .brand h1 {
                font-size: 24px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 10px;
                margin-bottom: 0;
            }

            .form-grid .form-group {
                margin-bottom: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="bg-gradient"></div>
    <div class="auth-orb auth-orb-1"></div>
    <div class="auth-orb auth-orb-2"></div>
    <div class="auth-orb auth-orb-3"></div>

    <div class="particles">
        <div class="particle" style="left: 8%; --size: 3px; animation-duration: 14s; animation-delay: 0s;"></div>
        <div class="particle" style="left: 22%; --size: 4px; animation-duration: 11s; animation-delay: 2s;"></div>
        <div class="particle" style="left: 38%; --size: 2px; animation-duration: 16s; animation-delay: 4s;"></div>
        <div class="particle" style="left: 52%; --size: 5px; animation-duration: 12s; animation-delay: 1s;"></div>
        <div class="particle" style="left: 68%; --size: 3px; animation-duration: 15s; animation-delay: 3s;"></div>
        <div class="particle" style="left: 82%; --size: 4px; animation-duration: 13s; animation-delay: 5s;"></div>
        <div class="particle" style="left: 45%; --size: 2px; animation-duration: 10s; animation-delay: 6s;"></div>
        <div class="particle" style="left: 75%; --size: 5px; animation-duration: 17s; animation-delay: 2.5s;"></div>
        <div class="particle" style="left: 15%; --size: 3px; animation-duration: 9s; animation-delay: 7s;"></div>
        <div class="particle" style="left: 90%; --size: 4px; animation-duration: 18s; animation-delay: 1.5s;"></div>
    </div>

    <div class="auth-container">
        <div class="auth-card">
            <div class="brand">
                <div class="brand-icon">
                    <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M38 28C40 18 47 16 50 10C53 16 60 18 62 28" stroke="url(#goldGradAu)" stroke-width="3" stroke-linecap="round"/>
                        <path d="M46 28C47.5 21 50 19 50 14C50 19 52.5 21 54 28" stroke="url(#goldGradAu)" stroke-width="2" stroke-linecap="round" opacity="0.8"/>
                        <circle cx="50" cy="55" r="36" stroke="url(#goldGradAu)" stroke-width="2" stroke-dasharray="6 4" opacity="0.5" />
                        <circle cx="50" cy="55" r="32" stroke="url(#goldGradAu)" stroke-width="1.5" opacity="0.8" />
                        <path d="M32 46C32 38 38 36 50 36C62 36 68 38 68 46C68 58 60 70 50 70C40 70 32 58 32 46Z" stroke="url(#goldGradAu)" stroke-width="3" stroke-linejoin="round"/>
                        <path d="M50 36C43 47 57 58 50 70" stroke="url(#goldGradAu)" stroke-width="2.5" stroke-linecap="round"/>
                        <path d="M68 50C74 50 77 53 77 57C77 61 74 64 68 64" stroke="url(#goldGradAu)" stroke-width="3" stroke-linecap="round"/>
                        <defs>
                            <linearGradient id="goldGradAu" x1="20" y1="10" x2="80" y2="70" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#e8c496"/>
                                <stop offset="0.5" stop-color="#b47a3c"/>
                                <stop offset="1" stop-color="#8b5e2f"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <h1>ROASTRA</h1>
                <p>@yield('subtitle', 'Premium Coffee Experience')</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>
