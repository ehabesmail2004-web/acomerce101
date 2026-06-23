<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> log-in – M&W</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0d1117;
            --card: #161b22;
            --border: #21262d;
            --accent: #2563eb;
            --accent-light: rgba(37,99,235,0.15);
            --accent-glow: rgba(37,99,235,0.4);
            --text: #e6edf3;
            --muted: #7d8590;
            --danger: #f85149;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(37,99,235,0.08) 0%, transparent 70%);
            top: -200px; right: -100px;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(37,99,235,0.06) 0%, transparent 70%);
            bottom: -100px; left: -100px;
            pointer-events: none;
        }

        .grid-bg {
            position: fixed; inset: 0; pointer-events: none;
            background-image:
                linear-gradient(var(--border) 1px, transparent 1px),
                linear-gradient(90deg, var(--border) 1px, transparent 1px);
            background-size: 60px 60px;
            opacity: 0.3;
        }

        .wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            padding: 16px;
        }

        .logo-bar {
            text-align: center;
            margin-bottom: 28px;
            animation: fadeDown 0.5s ease both;
        }
        .logo-bar .logo-box {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px 20px;
        }
        .logo-bar .logo-icon {
            width: 32px; height: 32px;
            background: var(--accent);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }
        .logo-bar .logo-text {
            font-size: 18px;
            font-weight: 900;
            color: var(--text);
            letter-spacing: -0.5px;
        }
        .logo-bar .logo-text span { color: var(--accent); }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4), 0 0 0 1px rgba(255,255,255,0.02);
            animation: fadeUp 0.5s ease both 0.1s;
        }

        .card-header { margin-bottom: 28px; }
        .card-header h1 { font-size: 20px; font-weight: 700; color: var(--text); }
        .card-header p  { font-size: 13px; color: var(--muted); margin-top: 4px; }

        .alert {
            background: rgba(248,81,73,0.1);
            border: 1px solid rgba(248,81,73,0.3);
            color: #ffa198;
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group { margin-bottom: 16px; }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 7px;
        }

        .input-wrap { position: relative; }
        .input-wrap .ico {
            position: absolute;
            top: 50%; right: 13px;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 15px;
            pointer-events: none;
            transition: color 0.2s;
        }
        .input-wrap .toggle-eye {
            pointer-events: all;
            cursor: pointer;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 11px 40px 11px 14px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'Cairo', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-light);
        }
        input::placeholder { color: var(--muted); }
        input:focus + .ico { color: var(--accent); }

        .row-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 6px 0 24px;
            font-size: 13px;
        }
        .remember {
            display: flex; align-items: center; gap: 6px;
            color: var(--muted); cursor: pointer; user-select: none;
        }
        .remember input[type="checkbox"] {
            width: 15px; height: 15px;
            accent-color: var(--accent);
            cursor: pointer; padding: 0;
        }
        .forgot { color: var(--accent); text-decoration: none; font-size: 13px; }
        .forgot:hover { text-decoration: underline; }

        .btn {
            width: 100%;
            padding: 13px;
            background: var(--accent);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-family: 'Cairo', sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            box-shadow: 0 4px 16px var(--accent-glow);
        }
        .btn:hover { background: #1d4ed8; transform: translateY(-1px); box-shadow: 0 6px 24px var(--accent-glow); }
        .btn:active { transform: translateY(0); }
        .btn.loading { pointer-events: none; }
        .btn.loading span { opacity: 0; }
        .btn.loading::after {
            content: '';
            position: absolute;
            width: 18px; height: 18px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: #fff;
            border-radius: 50%;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin    { to { transform: translate(-50%,-50%) rotate(360deg); } }
        @keyframes fadeUp  { from { opacity:0; transform: translateY(20px); } to { opacity:1; transform: none; } }
        @keyframes fadeDown{ from { opacity:0; transform: translateY(-10px); } to { opacity:1; transform: none; } }

        @media (max-width: 480px) {
            .card { padding: 28px 20px; }
        }
    </style>
</head>
<body>

<div class="grid-bg"></div>

<div class="wrapper">

    <div class="logo-bar">
        <div class="logo-box">
            <div class="logo-icon">🛒</div>
            <div class="logo-text">M&W-<span> 3D-Clothes</span></div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h1> Log-In</h1>
            <p>Enter your information to access your account</p>
        </div>

        @if ($errors->any())
            <div class="alert">⚠️ {{ $errors->first() }}</div>
        @endif

        @if (session('error'))
            <div class="alert">⚠️ {{ session('error') }}</div>
        @endif

        {{-- action="/login" مش route('login') عشان يبعت POST صح --}}
        <form method="POST" action="/login" id="loginForm">
            @csrf

            <div class="form-group">
                <label for="email"> email</label>
                <div class="input-wrap">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        required
                        autofocus
                    >
                    <span class="ico">✉</span>
                </div>
            </div>

            <div class="form-group">
                <label for="password"> Password</label>
                <div class="input-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="••••••••"
                        required
                    >
                    <span class="ico toggle-eye" id="eyeIcon" onclick="togglePass()">👁</span>
                </div>
            </div>

            <div class="row-options">
                <label class="remember">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                   Remind me
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot">Forget password?</a>
                @endif
            </div>

            <button type="submit" class="btn" id="loginBtn">
                <span>Entry</span>
            </button>
        </form>
    </div>

</div>

<script>
    function togglePass() {
        const inp = document.getElementById('password');
        const ico = document.getElementById('eyeIcon');
        inp.type = inp.type === 'password' ? 'text' : 'password';
        ico.textContent = inp.type === 'password' ? '👁' : '🙈';
    }

    document.getElementById('loginForm').addEventListener('submit', function () {
        document.getElementById('loginBtn').classList.add('loading');
    });
</script>

</body>
</html>