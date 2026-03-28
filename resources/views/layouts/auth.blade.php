<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FlowFunds') — Sign In</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #0d1117;
            color: #e6edf3;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 20% 20%, rgba(79,110,247,0.15) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 80% 80%, rgba(16,185,129,0.10) 0%, transparent 60%),
                radial-gradient(ellipse 40% 30% at 60% 10%, rgba(245,158,11,0.06) 0%, transparent 50%);
            pointer-events: none;
        }

        .grid-bg {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: rgba(22, 27, 34, 0.92);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 24px 80px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.08);
            backdrop-filter: blur(12px);
            animation: fadeUp 0.4s ease both;
            position: relative;
            z-index: 1;
        }

        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .auth-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 32px;
        }

        .logo-icon {
            width: 46px; height: 46px;
            background: linear-gradient(135deg, #4f6ef7, #818cf8);
            border-radius: 14px;
            display: grid; place-items: center;
            font-size: 22px;
            box-shadow: 0 8px 24px rgba(79,110,247,0.4);
        }

        .logo-text {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 24px;
            background: linear-gradient(135deg, #4f6ef7, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        h1 { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 26px; margin-bottom: 6px; }
        .auth-sub { color: #8b949e; font-size: 14px; margin-bottom: 28px; }

        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-weight: 600; font-size: 13px; margin-bottom: 7px; color: #c9d1d9; }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 12px;
            color: #e6edf3;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s, background 0.18s;
        }
        .form-control:focus {
            border-color: #4f6ef7;
            background: rgba(79,110,247,0.08);
            box-shadow: 0 0 0 3px rgba(79,110,247,0.2);
        }
        .form-control::placeholder { color: #484f58; }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #4f6ef7, #6b8af9);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            margin-top: 8px;
            transition: all 0.18s;
            box-shadow: 0 6px 20px rgba(79,110,247,0.35);
        }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 8px 28px rgba(79,110,247,0.45); }
        .btn-submit:active { transform: translateY(0); }

        .auth-link { text-align: center; margin-top: 20px; font-size: 14px; color: #8b949e; }
        .auth-link a { color: #4f6ef7; font-weight: 600; text-decoration: none; }
        .auth-link a:hover { text-decoration: underline; }

        .error-msg { color: #ef4444; font-size: 12px; margin-top: 5px; display: block; }

        .alert-error {
            background: rgba(239,68,68,0.12);
            border: 1px solid rgba(239,68,68,0.3);
            border-radius: 12px;
            padding: 12px 16px;
            color: #fca5a5;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .divider { display: flex; align-items: center; gap: 12px; margin: 20px 0; color: #484f58; font-size: 13px; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: rgba(255,255,255,0.08); }

        .remember { display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer; }
        .remember input { width: 16px; height: 16px; cursor: pointer; accent-color: #4f6ef7; }
    </style>
</head>
<body>
<div class="grid-bg"></div>
<div class="auth-card">
    <div class="auth-logo">
        <div class="logo-icon">💸</div>
        <span class="logo-text">FlowFunds</span>
    </div>
    @yield('content')
</div>
</body>
</html>
