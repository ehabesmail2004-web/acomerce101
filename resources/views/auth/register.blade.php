<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an account – M&W</title>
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
            max-width: 460px;
            padding: 16px;
        }
 
        .logo-bar {
            text-align: center;
            margin-bottom: 28px;
            animation: fadeDown 0.5s ease both;
        }
        .logo-box {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px 20px;
        }
        .logo-icon {
            width: 32px; height: 32px;
            background: var(--accent);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }
        .logo-text { font-size: 18px; font-weight: 900; color: var(--text); }
        .logo-text span { color: var(--accent); }
 
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
            animation: fadeUp 0.5s ease both 0.1s;
        }
 
        .card-header { margin-bottom: 24px; }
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
            display: flex; align-items: center; gap: 8px;
        }
 
        .form-group { margin-bottom: 14px; }
 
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
        .toggle-eye { pointer-events: all !important; cursor: pointer; }
 
        input[type="text"],
        input[type="email"],
        input[type="password"] {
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
            margin-top: 8px;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            box-shadow: 0 4px 16px var(--accent-glow);
        }
        .btn:hover { background: #1d4ed8; transform: translateY(-1px); }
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
 
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: var(--muted);
        }
        .login-link a { color: var(--accent); text-decoration: none; }
        .login-link a:hover { text-decoration: underline; }
 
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
            <div class="logo-text">M&W<span>3D-Clothes</span></div>
        </div>
    </div>
 
    <div class="card">
        <div class="card-header">
            <h1>Create a new account</h1>
            <p>Register your information to join us</p>
        </div>
 
        @if ($errors->any())
            <div class="alert">⚠️ {{ $errors->first() }}</div>
        @endif
 
        <form method="POST" action="/register" id="registerForm">
            @csrf
 
            {{-- الاسم --}}
            <div class="form-group">
                <label for="name">Full name</label>
                <div class="input-wrap">
                    <input type="text" id="name" name="name"
                        value="{{ old('name') }}"
                        placeholder=" Ehab esmail"
                        required autofocus>
                    <span class="ico">👤</span>
                </div>
            </div>
 
            {{-- البريد --}}
            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-wrap">
                    <input type="email" id="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="you@example.com"
                        required>
                    <span class="ico">✉</span>
                </div>
            </div>
 
            {{-- كلمة المرور --}}
            <div class="form-group">
                <label for="password"> Password</label>
                <div class="input-wrap">
                    <input type="password" id="password" name="password"
                        placeholder="••••••••" required>
                    <span class="ico toggle-eye" id="eye1" onclick="togglePass('password','eye1')">👁</span>
                </div>
            </div>
 
            {{-- تأكيد كلمة المرور --}}
            <div class="form-group">
                <label for="password_confirmation">Confirm password</label>
                <div class="input-wrap">
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        placeholder="••••••••" required>
                    <span class="ico toggle-eye" id="eye2" onclick="togglePass('password_confirmation','eye2')">👁</span>
                </div>
            </div>
 
            <button type="submit" class="btn" id="regBtn">
                <span>Create Account</span>
            </button>
        </form>
 
        <div class="login-link">
         Do you already have an account?<a href="/login">Log in</a>
        </div>
    </div>
 
</div>
 
<script>
    function togglePass(fieldId, iconId) {
        const inp = document.getElementById(fieldId);
        const ico = document.getElementById(iconId);
        inp.type = inp.type === 'password' ? 'text' : 'password';
        ico.textContent = inp.type === 'password' ? '👁' : '🙈';
    }
 
    document.getElementById('registerForm').addEventListener('submit', function () {
        document.getElementById('regBtn').classList.add('loading');
    });
</script>
 
</body>
</html>