<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <title>MDADMIN Premium</title>
    <style>
        *{box-sizing:border-box}
        body{
            margin:0;
            min-height:100vh;
            background:
                radial-gradient(circle at top left, rgba(255,90,30,.18), transparent 35%),
                radial-gradient(circle at top right, rgba(255,190,80,.10), transparent 35%),
                #070707;
            color:#f5f5f5;
            font-family:Arial,sans-serif;
        }
        .wrap{display:grid;grid-template-columns:285px 1fr;min-height:100vh}
        .side{
            background:rgba(10,10,10,.88);
            border-right:1px solid rgba(255,255,255,.08);
            padding:28px;
            backdrop-filter:blur(18px);
        }
        .logo{
            font-size:26px;
            font-weight:900;
            margin-bottom:34px;
            letter-spacing:.5px;
        }
        .logo span{color:#ff7a18}
        .nav a{
            display:flex;
            align-items:center;
            justify-content:space-between;
            color:#bdbdbd;
            text-decoration:none;
            font-size:22px;
            font-weight:900;
            margin:0 0 15px;
            padding:16px 17px;
            border-radius:18px;
            background:rgba(255,255,255,.035);
            border:1px solid rgba(255,255,255,.07);
            transition:.2s;
        }
        .nav a:hover{
            color:#fff;
            transform:translateX(4px);
            background:linear-gradient(135deg,#ff7a18,#ffcf66);
            color:#111;
        }
        .main{padding:34px;max-width:1400px}
        .top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:24px;
            padding:24px;
            border-radius:26px;
            background:linear-gradient(135deg,rgba(255,255,255,.08),rgba(255,255,255,.025));
            border:1px solid rgba(255,255,255,.08);
        }
        h1{font-size:34px;margin:0;font-weight:900}
        .btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            background:linear-gradient(135deg,#ff7a18,#ffd36a);
            color:#111;
            border:0;
            border-radius:14px;
            padding:12px 18px;
            text-decoration:none;
            font-weight:900;
            cursor:pointer;
            box-shadow:0 12px 35px rgba(255,122,24,.20);
        }
        .btn.ghost{background:#191919;color:#fff;border:1px solid rgba(255,255,255,.10);box-shadow:none}
        .btn.danger{background:#ff3b3b;color:#fff;box-shadow:none}
        .alert{
            background:rgba(34,197,94,.12);
            border:1px solid rgba(34,197,94,.35);
            color:#b7ffc5;
            padding:15px;
            border-radius:18px;
            margin-bottom:18px;
            font-weight:800;
        }
        table{
            width:100%;
            border-collapse:separate;
            border-spacing:0;
            background:rgba(255,255,255,.045);
            border:1px solid rgba(255,255,255,.08);
            border-radius:24px;
            overflow:hidden;
        }
        th,td{padding:16px;border-bottom:1px solid rgba(255,255,255,.07);text-align:left}
        th{color:#ffcf66;background:rgba(0,0,0,.25);font-size:13px;text-transform:uppercase;letter-spacing:.6px}
        tr:hover td{background:rgba(255,255,255,.035)}
        input,textarea,select{
            width:100%;
            box-sizing:border-box;
            background:rgba(255,255,255,.055);
            border:1px solid rgba(255,255,255,.12);
            color:#fff;
            border-radius:16px;
            padding:14px;
            margin-top:8px;
            outline:none;
        }
        input:focus,textarea:focus,select:focus{border-color:#ff9d2e;box-shadow:0 0 0 4px rgba(255,122,24,.12)}
        label{font-weight:900;color:#ddd}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
        form{
            background:rgba(255,255,255,.04);
            border:1px solid rgba(255,255,255,.08);
            border-radius:26px;
            padding:24px;
        }
        @media(max-width:900px){
            .wrap{grid-template-columns:1fr}
            .side{position:relative}
            .nav a{font-size:18px}
            .grid{grid-template-columns:1fr}
        }
    </style>
</head>
<body>
<div class="wrap">
    <aside class="side">
        <div class="logo">MD<span>ADMIN</span></div>

        <nav class="nav">
            <a href="{{ route('mdadmin.dashboard') }}">Dashboard <span>→</span></a>
            <a href="{{ route('mdadmin.products.index') }}">Products <span>→</span></a>
            <a href="{{ route('mdadmin.homepage-slides.index') }}">Homepage Slides <span>→</span></a>
            <a href="{{ route('mdadmin.popular-categories.index') }}">Popular Categories <span>→</span></a>
            <a href="{{ route('mdadmin.featured-products.index') }}">Featured Products <span>→</span></a>
            <a href="{{ route('mdadmin.other-categories.index') }}">Other Categories <span>→</span></a>
            <a href="{{ route('mdadmin.orders.index') }}">Orders <span>→</span></a>
            <a href="{{ route('mdadmin.news.index') }}">News <span>→</span></a>
<a href="{{ route('mdadmin.landings.index') }}">Landings <span>→</span></a>
            <a href="{{ route('mdadmin.landing-leads.index') }}">Landing Leads <span>→</span></a>
            <a href="{{ route('mdadmin.stories.index') }}">Stories <span>→</span></a>
            <a href="{{ route('mdadmin.reviews.index') }}">Reviews <span>→</span></a>
            <a href="{{ route('mdadmin.installment-settings.edit') }}">Installment Calculator <span>→</span></a>
            <a href="{{ route('mdadmin.logout') }}">Logout <span>×</span></a>
        </nav>
    </aside>

    <main class="main">
        @yield('content')
    </main>
</div>
</body>
</html>
