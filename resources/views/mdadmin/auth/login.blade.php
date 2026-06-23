<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <title>MDSHOP Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        *{box-sizing:border-box}
        body{
            margin:0;
            min-height:100vh;
            font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
            background:
                radial-gradient(circle at 80% 10%,rgba(255,23,68,.22),transparent 34%),
                radial-gradient(circle at 10% 80%,rgba(255,77,109,.12),transparent 30%),
                #060606;
            color:#fff;
            display:grid;
            place-items:center;
            padding:20px;
        }
        .login{
            width:min(100%,430px);
            padding:34px;
            border-radius:34px;
            background:linear-gradient(145deg,rgba(255,255,255,.10),rgba(255,255,255,.035));
            border:1px solid rgba(255,255,255,.12);
            box-shadow:0 40px 120px rgba(0,0,0,.55);
            backdrop-filter:blur(22px);
        }
        .logo{
            font-size:34px;
            font-weight:950;
            letter-spacing:-.07em;
            margin-bottom:8px;
        }
        .logo span{color:#ff1744}
        .sub{
            color:#aaa;
            line-height:1.6;
            margin-bottom:26px;
        }
        .field{
            background:#101010;
            border:1px solid #2a2a2a;
            border-radius:18px;
            padding:14px;
            margin-bottom:14px;
        }
        label{
            display:block;
            color:#aaa;
            font-size:12px;
            font-weight:850;
            margin-bottom:8px;
        }
        input{
            width:100%;
            background:transparent;
            border:0;
            outline:0;
            color:#fff;
            font-size:17px;
            font-weight:800;
        }
        .btn{
            width:100%;
            height:58px;
            border:0;
            border-radius:18px;
            background:linear-gradient(135deg,#ff1744,#ff4d6d);
            color:#fff;
            font-size:16px;
            font-weight:950;
            cursor:pointer;
            box-shadow:0 18px 45px rgba(255,23,68,.28);
        }
        .alert{
            padding:13px 15px;
            border-radius:16px;
            background:rgba(255,23,68,.13);
            border:1px solid rgba(255,23,68,.28);
            margin-bottom:14px;
            color:#fff;
            font-size:14px;
        }
        .hint{
            margin-top:18px;
            color:#777;
            font-size:13px;
            text-align:center;
        }
        a{color:#ff4d6d;text-decoration:none}
    </style>
</head>
<body>

<form class="login" method="POST" action="{{ route('mdadmin.login.attempt') }}">
    @csrf

    <div class="logo">MD<span>ADMIN</span></div>
    <div class="sub">Premium control panel for products, stories, reviews and news.</div>

    @if($errors->any())
        <div class="alert">{{ $errors->first() }}</div>
    @endif

    <div class="field">
        <label>Username</label>
        <input name="username" value="{{ old('username') }}" placeholder="admin" required autofocus>
    </div>

    <div class="field">
        <label>Password</label>
        <input name="password" type="password" placeholder="••••••••" required>
    </div>

    <button class="btn" type="submit">შესვლა</button>

    <div class="hint">
        Demo login: <b>admin</b> / <b>admin123</b>
    </div>
</form>

</body>
</html>
