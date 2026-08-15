<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - PharmaInsight</title>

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
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#0f4cdb,#001f54);
        }

        .card{
            width:500px;
            background:white;
            padding:40px;
            border-radius:25px;
            box-shadow:0 20px 50px rgba(0,0,0,.15);
        }

        .logo{
            text-align:center;
            font-size:40px;
            margin-bottom:10px;
        }

        h1{
            text-align:center;
            color:#0f172a;
            margin-bottom:10px;
        }

        .description{
            text-align:center;
            color:#64748b;
            margin-bottom:30px;
            line-height:1.7;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:600;
            color:#334155;
        }

        input{
            width:100%;
            padding:15px;
            border:1px solid #dbeafe;
            border-radius:12px;
            background:#f8fafc;
            margin-bottom:20px;
        }

        input:focus{
            outline:none;
            border-color:#2563eb;
            box-shadow:0 0 0 4px rgba(37,99,235,.15);
        }

        button{
            width:100%;
            border:none;
            padding:15px;
            border-radius:12px;
            background:linear-gradient(90deg,#2563eb,#0ea5e9);
            color:white;
            font-size:16px;
            font-weight:700;
            cursor:pointer;
        }

        button:hover{
            opacity:.95;
        }

        .back{
            text-align:center;
            margin-top:20px;
        }

        .back a{
            text-decoration:none;
            color:#2563eb;
            font-weight:600;
        }

        .status{
            background:#dcfce7;
            color:#166534;
            padding:12px;
            border-radius:10px;
            margin-bottom:20px;
            text-align:center;
        }

    </style>

</head>

<body>

<div class="card">

    <div class="logo">💊</div>

   <h1>Forgot Password?</h1>

    <p class="description">
        Enter your email address and we'll send you a password reset link.
    </p>

    @if (session('status'))
        <div class="status">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
        >

        <button type="submit">
            Send Reset Link
        </button>

    </form>

    <div class="back">
        <a href="{{ route('login') }}">
            ← Back to Login
        </a>
    </div>

</div>

</body>
</html>