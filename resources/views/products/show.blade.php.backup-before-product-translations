<!DOCTYPE html>
<html lang="ka">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $product['name'] }} | MDSHOP</title>

<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#050505;
    color:#fff;
}
a{text-decoration:none;color:inherit}
.container{
    width:min(1180px,92%);
    margin:auto;
}
.nav{
    height:78px;
    display:flex;
    align-items:center;
    justify-content:space-between;
}
.logo{
    font-weight:1000;
    font-size:22px;
}
.back{
    padding:12px 18px;
    border-radius:999px;
    background:#151515;
    border:1px solid #282828;
}
.hero{
    min-height:calc(100vh - 78px);
    display:grid;
    grid-template-columns:1.05fr .95fr;
    gap:46px;
    align-items:center;
    padding:34px 0 70px;
}
.photo{
    position:relative;
    min-height:560px;
    border-radius:38px;
    overflow:hidden;
    background:#111;
    box-shadow:0 35px 100px rgba(0,0,0,.45);
}
.photo img{
    width:100%;
    height:560px;
    object-fit:cover;
    display:block;
    filter:brightness(.78) contrast(1.05);
}
.badge{
    position:absolute;
    left:24px;
    top:24px;
    padding:12px 18px;
    border-radius:999px;
    background:linear-gradient(135deg,#ff1744,#ff5b7d);
    font-weight:1000;
}
.info h1{
    margin:0;
    font-size:56px;
    line-height:1;
    letter-spacing:-2px;
}
.desc{
    margin:18px 0 26px;
    color:#aaa;
    font-size:17px;
    line-height:1.7;
}
.price{
    display:flex;
    align-items:end;
    gap:16px;
    margin-bottom:24px;
}
.price strong{
    font-size:42px;
}
.price span{
    color:#00d4ff;
    font-weight:1000;
    margin-bottom:8px;
}
.actions{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
    margin:22px 0;
}
.btn{
    border:0;
    cursor:pointer;
    text-align:center;
    padding:16px 18px;
    border-radius:18px;
    font-weight:1000;
    font-size:15px;
}
.buy{
    background:#fff;
    color:#111;
}
.install{
    background:linear-gradient(135deg,#0b7cff,#00d4ff);
    color:#fff;
}
.banks{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:12px;
    margin-top:18px;
}
.bank{
    padding:16px;
    border-radius:22px;
    color:#fff;
    min-height:116px;
}
.bank small{
    display:block;
    opacity:.85;
    font-weight:800;
}
.bank b{
    display:block;
    margin-top:8px;
    font-size:22px;
}
.tbc{background:linear-gradient(135deg,#002b6b,#0072ce)}
.bog{background:linear-gradient(135deg,#c43b00,#ff6a00)}
.credo{background:linear-gradient(135deg,#4b0b75,#8e24aa)}
.specs{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:12px;
    margin-top:28px;
}
.spec{
    padding:18px;
    border-radius:20px;
    background:#101010;
    border:1px solid #242424;
}
.spec span{
    display:block;
    color:#888;
    font-size:13px;
    margin-bottom:6px;
}
.spec b{
    font-size:17px;
}
@media(max-width:900px){
    .hero{
        grid-template-columns:1fr;
    }
    .photo,.photo img{
        min-height:auto;
        height:390px;
    }
    .info h1{
        font-size:38px;
    }
    .banks,.actions,.specs{
        grid-template-columns:1fr;
    }
}
</style>
</head>

<body>
<div class="container">
    <div class="nav">
        <a class="logo" href="/">MDSHOP</a>
        <a class="back" href="/">← დაბრუნება</a>
    </div>

    <section class="hero">
        <div class="photo">
            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
            <div class="badge">განვადება ხელმისაწვდომია</div>
        </div>

        <div class="info">
            <h1>{{ $product['name'] }}</h1>
            <p class="desc">{{ $product['description'] }}</p>

            <div class="price">
                <strong>{{ $product['price'] }}</strong>
                <span>{{ $product['month'] }} / თვეში</span>
            </div>

            <div class="actions">
                <a class="btn buy" href="tel:+995555000000">ყიდვა</a>
                <a class="btn install" href="#banks">განვადებით ყიდვა</a>
            </div>

            <div class="banks" id="banks">
                <a class="bank tbc" href="#">
                    <small>TBC BANK</small>
                    <b>{{ $product['month'] }} / თვეში</b>
                    <small>განვადება თიბისიში</small>
                </a>

                <a class="bank bog" href="#">
                    <small>საქართველოს ბანკი</small>
                    <b>{{ $product['month_bog'] }} / თვეში</b>
                    <small>განვადება BOG-ში</small>
                </a>

                <a class="bank credo" href="#">
                    <small>CREDO BANK</small>
                    <b>{{ $product['month_credo'] }} / თვეში</b>
                    <small>განვადება Credo-ში</small>
                </a>
            </div>

            <div class="specs">
                @foreach($product['specs'] as $key => $value)
                    <div class="spec">
                        <span>{{ $key }}</span>
                        <b>{{ $value }}</b>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
</body>
</html>
