<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <title>MDSHOP Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        *{box-sizing:border-box}
        body{margin:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:#060606;color:#fff}
        a{text-decoration:none;color:inherit}
        .admin{display:grid;grid-template-columns:270px 1fr;min-height:100vh}
        .side{background:#0b0b0b;border-right:1px solid #232323;padding:24px}
        .logo{font-size:28px;font-weight:950;letter-spacing:-.06em;margin-bottom:34px}
        .logo span{color:#ff1744}
        .nav a{display:flex;padding:15px 16px;border-radius:16px;color:#aaa;font-weight:850;margin-bottom:8px}
        .nav a:hover,.nav a.active{background:linear-gradient(135deg,#ff1744,#ff4d6d);color:#fff}
        .main{padding:30px}
        .top{display:flex;justify-content:space-between;align-items:center;margin-bottom:26px}
        h1{margin:0;font-size:32px;letter-spacing:-.04em}
        .btn{display:inline-flex;align-items:center;justify-content:center;padding:13px 18px;border-radius:15px;background:linear-gradient(135deg,#ff1744,#ff4d6d);color:#fff;font-weight:950;border:0;cursor:pointer}
        .ghost{background:#171717;border:1px solid #2a2a2a}
        .grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
        .card{background:linear-gradient(145deg,#171717,#090909);border:1px solid #262626;border-radius:24px;padding:22px}
        .num{font-size:38px;font-weight:950;color:#ff1744;margin-top:8px}
        table{width:100%;border-collapse:collapse;background:#111;border:1px solid #262626;border-radius:22px;overflow:hidden}
        th,td{padding:16px;border-bottom:1px solid #262626;text-align:left}
        th{color:#aaa;font-size:13px}
        td{color:#eee}
        .form{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        .field{background:#111;border:1px solid #262626;border-radius:18px;padding:14px}
        .field.full{grid-column:1/-1}
        label{display:block;color:#aaa;font-size:13px;margin-bottom:8px;font-weight:850}
        input,textarea{width:100%;background:transparent;border:0;outline:0;color:#fff;font-size:15px}
        textarea{min-height:120px;resize:vertical}
        .check{display:flex;align-items:center;gap:10px}
        .check input{width:auto}
        .alert{padding:14px 16px;border-radius:16px;background:rgba(255,23,68,.14);border:1px solid rgba(255,23,68,.25);margin-bottom:18px}
        @media(max-width:900px){.admin{grid-template-columns:1fr}.side{position:relative}.grid,.form{grid-template-columns:1fr}.main{padding:18px}}
    </style>
</head>
<body>
<div class="admin">
    <aside class="side">
        <a href="{{ route('mdadmin.dashboard') }}" class="logo">MD<span>ADMIN</span></a>

        <nav class="nav">
            <a href="{{ route('mdadmin.dashboard') }}">Dashboard</a>
            <a href="{{ route('mdadmin.products.index') }}">Products</a>
            <a href="#">News</a>
            <a href="#">Stories</a>
            <a href="#">Reviews</a>
            <a href="/">← Website</a>
            <a href="{{ route('mdadmin.logout') }}">Logout</a>
        </nav>
    </aside>

    <main class="main">
        @yield('content')
    </main>
</div>
</body>
</html>
