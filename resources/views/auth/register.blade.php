<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PharmaInsight</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:"Segoe UI",sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            background:#f1f5f9;
        }

        .left-panel{
            width:50%;
            background:linear-gradient(135deg,#0f4cdb,#001f54);
            color:white;
            display:flex;
            flex-direction:column;
            justify-content:center;
            padding:80px;
        }

        .logo-icon{
            font-size:60px;
            margin-bottom:20px;
        }

        .logo{
            font-size:56px;
            font-weight:700;
            margin-bottom:15px;
        }

        .logo span{
            color:#4fc3ff;
        }

        .subtitle{
            font-size:22px;
            line-height:1.8;
            margin-bottom:40px;
        }

        .feature-box{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:18px;
        }

        .feature{
            background:rgba(255,255,255,.10);
            padding:18px;
            border-radius:15px;
            text-align:center;
        }

        .right-panel{
            width:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:30px;
        }

        .register-card{
            width:550px;
            background:white;
            padding:40px;
            border-radius:25px;
            box-shadow:0 20px 50px rgba(0,0,0,.12);
        }

        .register-card h1{
            text-align:center;
            color:#0f172a;
            margin-bottom:10px;
        }

        .register-card p{
            text-align:center;
            color:#64748b;
            margin-bottom:25px;
        }

        .form-group{
            margin-bottom:18px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:600;
            color:#334155;
        }

        input{
            width:100%;
            padding:14px;
            border:1px solid #dbeafe;
            border-radius:12px;
            background:#f8fafc;
        }

        input:focus{
            outline:none;
            border-color:#2563eb;
            box-shadow:0 0 0 4px rgba(37,99,235,.15);
        }

        .error{
            color:#dc2626;
            font-size:13px;
            margin-top:5px;
        }

        .btn-register{
            width:100%;
            border:none;
            padding:15px;
            border-radius:12px;
            background:linear-gradient(90deg,#2563eb,#0ea5e9);
            color:white;
            font-size:16px;
            font-weight:700;
            cursor:pointer;
            margin-top:10px;
        }

        .btn-register:hover{
            opacity:.95;
        }

        .login-link{
            text-align:center;
            margin-top:20px;
        }

        .login-link a{
            text-decoration:none;
            color:#2563eb;
            font-weight:600;
        }

        @media(max-width:1000px){

            body{
                flex-direction:column;
            }

            .left-panel,
            .right-panel{
                width:100%;
            }

            .register-card{
                width:100%;
            }

            .feature-box{
                grid-template-columns:1fr;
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

        <div class="feature">📊 Sales Analytics</div>

        <div class="feature">📦 Inventory Tracking</div>

        <div class="feature">👨‍⚕️ MR Performance</div>

        <div class="feature">🤖 AI Intelligence</div>

    </div>

</div>

<div class="right-panel">

    <div class="register-card">

        <h1>Create Account</h1>

        <p>
            Register to access PharmaInsight Platform
        </p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required>

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required>

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn-register">
                Create Account →
            </button>

        </form>

        <div class="login-link">
            Already have an account?
            <a href="{{ route('login') }}">
                Sign In
            </a>
        </div>

    </div>

</div>

</body>
</html>