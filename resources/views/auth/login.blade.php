<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaInsight Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            background: #f1f5f9;
        }

        /* LEFT PANEL */

        .left-panel {
            width: 50%;
            background: linear-gradient(135deg, #0f4cdb, #001f54);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 80px;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255,255,255,.05);
            border-radius: 50%;
            top: -200px;
            right: -200px;
        }

        .left-panel::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,.04);
            border-radius: 50%;
            bottom: -120px;
            left: -120px;
        }

        .logo-icon {
            font-size: 60px;
            margin-bottom: 20px;
        }

        .logo {
            font-size: 56px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .logo span {
            color: #4fc3ff;
        }

        .subtitle {
            font-size: 22px;
            line-height: 1.8;
            margin-bottom: 50px;
            max-width: 600px;
        }

        .feature-box {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            max-width: 700px;
        }

        .feature {
            background: rgba(255,255,255,.10);
            backdrop-filter: blur(10px);
            padding: 18px;
            border-radius: 15px;
            text-align: center;
            font-size: 17px;
        }

        /* RIGHT PANEL */

        .right-panel {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .login-card {
            width: 500px;
            background: white;
            padding: 45px;
            border-radius: 25px;
            box-shadow: 0 20px 50px rgba(0,0,0,.12);
        }

        .login-card h1 {
            text-align: center;
            color: #0f172a;
            margin-bottom: 10px;
            font-size: 48px;
        }

        .login-card p {
            text-align: center;
            color: #64748b;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-weight: 600;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 15px;
            border: 1px solid #dbeafe;
            border-radius: 12px;
            background: #f8fafc;
            font-size: 15px;
            transition: .3s;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37,99,235,.15);
        }

        .remember {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .remember-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .remember-left input {
            width: 18px;
            height: 18px;
        }

        .remember a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        .remember a:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            border: none;
            padding: 16px;
            border-radius: 12px;
            background: linear-gradient(90deg,#2563eb,#0ea5e9);
            color: white;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: .5px;
            cursor: pointer;
            transition: .3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
        }

        .security-box {
            margin-top: 25px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            color: #475569;
            line-height: 1.8;
        }

        .footer-text {
            margin-top: 20px;
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
        }

        @media(max-width:1000px) {

            body {
                flex-direction: column;
            }

            .left-panel,
            .right-panel {
                width: 100%;
            }

            .login-card {
                width: 100%;
            }

            .feature-box {
                grid-template-columns: 1fr;
            }
        }
    </style>

</head>

<body>

<div class="left-panel">

    <div class="logo-icon">💊</div>

    <div class="logo">
        Pharma<span>Insight</span>
    </div>

    <div class="subtitle">
        AI-Powered Pharmaceutical Sales Analytics & MIS Platform
    </div>

    <div class="feature-box">

        <div class="feature">
            📊 Sales Analytics
        </div>

        <div class="feature">
            📦 Inventory Tracking
        </div>

        <div class="feature">
            👨‍⚕️ MR Performance
        </div>

        <div class="feature">
            🤖 AI Intelligence
        </div>

    </div>

</div>

<div class="right-panel">

    <div class="login-card">

        <h1>Welcome Back</h1>

        <p>
            Sign in to continue to PharmaInsight
        </p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    required
                >
            </div>

            <div class="remember">

                <div class="remember-left">
                    <input type="checkbox" name="remember">
                    <span>Remember Me</span>
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        Forgot Password?
                    </a>
                @endif

            </div>

            <button type="submit" class="btn-login">
                Sign In →
            </button>

        </form>

        <div class="security-box">

            🔒 Enterprise Grade Security

            <br><br>

            Role-Based Access |
            Audit Logging |
            Secure Authentication

        </div>

        <div class="footer-text">
            © 2026 PharmaInsight. All rights reserved.
        </div>

    </div>
  @if(Route::has('password.request'))
    <div style="text-align:right; margin-bottom:16px;">
        <a
            href="{{ route('password.request') }}"
            style="
                color:#2563eb;
                font-size:13px;
                font-weight:600;
                text-decoration:none;
            "
        >
            Forgot your password?
        </a>
    </div>
    @endif
</div>

</body>
</html>