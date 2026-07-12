<!DOCTYPE html>
<html lang="ka">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MDHOME | Premium Fitness Store</title>

<style>

100%{transform:translateX(240%)}}


100%{transform:translateX(240%)}}


100%{transform:translateX(240%)}}

100%{transform:translateX(240%)}}

100%{transform:translateX(240%)}
}
/* Image/layout flash lock */
html{
    background:#060606!important;
}
body{
    background:#060606!important;
}
img{
    max-width:100%;
    height:auto;
}
.hero,
.category-slider,
.slide,
.orbit-board,
.pcard,
.product-card,
.pimg,
.cat-img,
.other,
.md-journal-img,
.story-card,
.insta-story-inner{
    overflow:hidden;
    background-color:#111!important;
}
.hero,
.category-slider{
    min-height:620px;
}
.pimg,
.cat-img,
.md-journal-img{
    background-size:cover!important;
    background-position:center!important;
    background-repeat:no-repeat!important;
}
.orbit-center img,
.slide-product img,
.story-card img,
.insta-story-inner img{
    display:block!important;
    width:100%!important;
    height:100%!important;
    object-fit:cover!important;
}

/* Refresh flash fix: hide mobile app immediately on desktop */
@media (min-width: 769px){
    body > .xapp,
    body > .mobile-app,
    body > .app-mobile,
    body > .mobile-only-app{
        display:none!important;
        visibility:hidden!important;
        height:0!important;
        min-height:0!important;
        overflow:hidden!important;
    }
}
@media (max-width: 768px){
    body > header,
    body > main,
    body > footer,
    body > .desktop-site{
        display:none!important;
    }
}

*{box-sizing:border-box;margin:0;padding:0}
:root{
--red:#ff1744;
--red2:#ff4d6d;
--dark:#060606;
--dark2:#101010;
--card:#171717;
--text:#ffffff;
--muted:#a9a9a9;
--line:#2a2a2a;
--bg:#060606;
--white:#ffffff;
}
body.light{
--red:#0f172a;
--red2:#334155;
--dark:#f6f6f6;
--dark2:#ffffff;
--card:#ffffff;
--text:#111111;
--muted:#666666;
--line:#e5e5e5;
--bg:#f6f6f6;
}
body{
font-family:Arial,sans-serif;
background:var(--bg);
color:var(--text);
overflow-x:hidden;
transition:.25s;
}
a{text-decoration:none;color:inherit}
.container{width:min(1280px,92%);margin:auto}
.btn{
display:inline-flex;
align-items:center;
justify-content:center;
padding:15px 24px;
border-radius:999px;
font-weight:900;
border:0;
cursor:pointer;
transition:.25s;
}
.btn-red{
background:linear-gradient(135deg,var(--red),var(--red2));
color:white;
box-shadow:0 18px 45px rgba(255,23,68,.28);
}
.btn-dark{
background:var(--card);
color:var(--text);
border:1px solid var(--line);
}
header{
position:relative;
top:20px;
left:0;
right:0;
z-index:100;
}
.nav{
height:76px;
padding:0 18px 0 26px;
border-radius:999px;
background:rgba(12,12,12,.72);
border:1px solid rgba(255,255,255,.13);
backdrop-filter:blur(22px);
box-shadow:0 25px 80px rgba(0,0,0,.38);
display:flex;
align-items:center;
justify-content:space-between;
}
body.light .nav{
background:rgba(255,255,255,.86);
border-color:#e5e5e5;
}
.logo{
font-size:29px;
font-weight:900;
letter-spacing:-1px;
display:flex;
align-items:center;
gap:10px;
}
.logo:before{
content:"";
width:34px;
height:34px;
border-radius:12px;
background:linear-gradient(135deg,var(--red),var(--red2));
box-shadow:0 0 28px rgba(255,23,68,.38);
}
.logo span{color:var(--red)}
.menu{
display:flex;
gap:8px;
background:rgba(255,255,255,.06);
padding:7px;
border-radius:999px;
border:1px solid rgba(255,255,255,.08);
}
body.light .menu{background:#f1f1f1;border-color:#e5e5e5}
.menu a{
padding:13px 17px;
border-radius:999px;
font-size:13px;
font-weight:900;
color:var(--text);
transition:.25s;
}
.menu a:hover{background:var(--red);color:#fff}


.menu{
    overflow:visible!important;
    align-items:center;
}
.menu-drop{
    position:relative;
    display:flex;
    align-items:center;
}
.menu-drop-btn{
    border:0!important;
    cursor:pointer;
    font:inherit;
    height:auto!important;
    padding:10px 14px!important;
    border-radius:999px!important;
    background:var(--red)!important;
    color:#fff!important;
    font-size:14px!important;
    font-weight:900!important;
    line-height:1!important;
    display:flex!important;
    align-items:center!important;
    justify-content:center!important;
    gap:6px;
    white-space:nowrap;
    box-shadow:none!important;
}
.menu-drop-btn:hover{
    background:var(--red)!important;
    color:#fff!important;
    transform:none!important;
    box-shadow:none!important;
}
.menu-drop-panel{
    position:absolute;
    top:calc(100% - 2px);
    left:50%;
    transform:translateX(-50%) translateY(12px);
    width:340px;
    margin-top:6px;
    padding:10px;
    border-radius:26px;
    background:
        radial-gradient(circle at top left,rgba(255,23,68,.28),transparent 42%),
        rgba(10,10,10,.96);
    border:1px solid rgba(255,23,68,.28);
    box-shadow:
        0 34px 100px rgba(0,0,0,.55),
        0 0 45px rgba(255,23,68,.18);
    backdrop-filter:blur(24px);
    opacity:0;
    visibility:hidden;
    pointer-events:none;
    transition:.18s ease;
    z-index:99999;
}
.menu-drop:hover .menu-drop-panel,
.menu-drop-panel:hover,
.menu-drop.open .menu-drop-panel{
    opacity:1;
    visibility:visible;
    pointer-events:auto;
    transform:translateX(-50%) translateY(0);
}
.menu-drop-panel:before{
    content:"";
    position:absolute;
    top:-7px;
    left:50%;
    width:14px;
    height:14px;
    transform:translateX(-50%) rotate(45deg);
    background:rgba(30,7,10,.96);
    border-left:1px solid rgba(255,23,68,.28);
    border-top:1px solid rgba(255,23,68,.28);
}
.menu-drop-panel a{
    display:grid!important;
    grid-template-columns:38px 1fr 20px;
    align-items:center;
    gap:12px;
    padding:13px 14px!important;
    border-radius:18px!important;
    color:rgba(255,255,255,.88)!important;
    font-size:14px!important;
    font-weight:950!important;
    white-space:nowrap;
    background:transparent!important;
}
.menu-drop-panel a:hover,
.menu-drop-panel a:first-child{
    background:linear-gradient(135deg,rgba(255,23,68,.95),rgba(255,45,65,.72))!important;
    color:#fff!important;
}
.menu-drop-panel a .dd-icon{
    width:38px;
    height:38px;
    border-radius:14px;
    display:grid;
    place-items:center;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.10);
    font-size:18px;
    box-shadow:0 0 22px rgba(255,23,68,.18);
}
.menu-drop-panel a .dd-icon svg{
    width:20px;
    height:20px;
    fill:currentColor;
}
.menu-drop-panel a .dd-text{
    display:flex;
    flex-direction:column;
    line-height:1.1;
}
.menu-drop-panel a small{
    margin-top:5px;
    color:rgba(255,255,255,.52);
    font-size:12px;
    font-weight:850;
}
.menu-drop-panel a .dd-arrow{
    color:#fff;
    font-size:24px;
    font-weight:300;
    opacity:.9;
}
body.light .menu-drop-btn{
    color:#fff!important;
}
body.light .menu-drop-panel{
    background:
        radial-gradient(circle at top left,rgba(255,23,68,.18),transparent 42%),
        rgba(255,255,255,.98);
    border-color:rgba(255,23,68,.22);
    box-shadow:0 28px 80px rgba(20,30,50,.15);
}
body.light .menu-drop-panel:before{
    background:rgba(255,255,255,.98);
    border-color:rgba(255,23,68,.22);
}
body.light .menu-drop-panel a{
    color:#161616!important;
}
body.light .menu-drop-panel a:hover,
body.light .menu-drop-panel a:first-child{
    color:#fff!important;
}
body.light .menu-drop-panel a small{
    color:#777;
}
body.light .menu-drop-panel a:hover small,
body.light .menu-drop-panel a:first-child small{
    color:rgba(255,255,255,.68);
}
@media(max-width:1180px){
    .menu{
        gap:6px!important;
    }
    .menu a{
        padding:10px 10px!important;
        font-size:13px!important;
    }
    .menu-drop-btn{
        height:34px!important;
        padding:0 12px!important;
        border-radius:11px!important;
        font-size:12px!important;
    }
    .menu-drop-panel{
        left:auto;
        right:0;
        width:310px;
        transform:translateY(12px);
    }
    .menu-drop:hover .menu-drop-panel,
    .menu-drop.open .menu-drop-panel{
        transform:translateY(0);
    }
    .menu-drop-panel:before{
        left:auto;
        right:30px;
        transform:rotate(45deg);
    }
}

@media(max-width:1180px){
    .menu{
        gap:6px!important;
    }
    .menu a{
        padding:10px 10px!important;
        font-size:13px!important;
    }
    .menu-drop-btn{
        height:34px!important;
        padding:0 12px!important;
        border-radius:11px!important;
        font-size:12px!important;
    }
    .menu-drop-panel{
        left:auto;
        right:0;
        width:310px;
        transform:translateY(12px);
    }
    .menu-drop:hover .menu-drop-panel,
    .menu-drop.open .menu-drop-panel{
        transform:translateY(0);
    }
    .menu-drop-panel:before{
        left:auto;
        right:30px;
        transform:rotate(45deg);
    }
}

.actions{display:flex;gap:10px;align-items:center}
.icon{
width:46px;
height:46px;
border-radius:50%;
background:rgba(255,255,255,.08);
border:1px solid rgba(255,255,255,.12);
display:grid;
place-items:center;
font-weight:900;
cursor:pointer;
}
body.light .icon{background:#fff;border-color:#ddd}

.hero{
min-height:760px;
position:relative;
overflow:hidden;
background:var(--dark);
}
.hero:before{
content:"";
position:absolute;
inset:0;
background:
linear-gradient(90deg,rgba(0,0,0,.88) 0%,rgba(0,0,0,.63) 42%,rgba(0,0,0,.18) 100%),
url('https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1800&q=90') right center/cover;
}
body.light .hero:before{
background:
linear-gradient(90deg,rgba(255,255,255,.96) 0%,rgba(255,255,255,.82) 42%,rgba(255,255,255,.18) 100%),
url('https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1800&q=90') right center/cover;
}
.hero-grid{
position:relative;
z-index:2;
min-height:760px;
display:grid;
grid-template-columns:1fr .88fr;
gap:32px;
align-items:center;
padding-top:90px;
}
.badge{
display:inline-flex;
padding:11px 16px;
border-radius:999px;
background:rgba(255,23,68,.12);
border:1px solid rgba(255,23,68,.25);
color:var(--red2);
font-weight:900;
margin-bottom:22px;
}
h1{
font-size:74px;
line-height:.9;
letter-spacing:-4px;
margin-bottom:24px;
max-width:760px;
}
h1 span{color:var(--red)}
.lead{
font-size:20px;
line-height:1.75;
color:#c9c9c9;
max-width:650px;
margin-bottom:30px;
}
body.light .lead{color:#444}
.hero-buttons{display:flex;gap:13px;flex-wrap:wrap}
.hero-features{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:14px;
margin-top:34px;
max-width:680px;
}
.hf{
background:rgba(255,255,255,.06);
border:1px solid rgba(255,255,255,.12);
border-radius:24px;
padding:18px;
backdrop-filter:blur(16px);
}
body.light .hf{background:rgba(255,255,255,.78);border-color:#e5e5e5}
.hf b{
display:block;
font-size:25px;
color:var(--red);
margin-bottom:6px;
}
.hero-card{
height:520px;
border-radius:42px;
background:
linear-gradient(180deg,transparent,rgba(0,0,0,.65)),
url('https://images.unsplash.com/photo-1593079831268-3381b0db4a77?auto=format&fit=crop&w=1000&q=90') center/cover;
border:1px solid rgba(255,255,255,.12);
box-shadow:0 45px 120px rgba(0,0,0,.55);
position:relative;
overflow:hidden;
}
.price-chip{
position:absolute;
left:24px;
bottom:24px;
background:#fff;
color:#111;
border-radius:24px;
padding:18px 22px;
font-weight:900;
}

.section{padding:78px 0}
.head{
display:flex;
align-items:end;
justify-content:space-between;
gap:20px;
margin-bottom:30px;
}
.head h2{font-size:46px;letter-spacing:-2px}
.head p{color:var(--muted);line-height:1.6;margin-top:8px}

.category-grid{
display:grid;
grid-template-columns:1.12fr repeat(4,1fr);
gap:18px;
}
.cat-main,.cat{
border-radius:34px;
overflow:hidden;
position:relative;
min-height:285px;
border:1px solid var(--line);
background:var(--card);
}
.cat-main{
background:
linear-gradient(180deg,transparent,rgba(0,0,0,.9)),
url('https://images.unsplash.com/photo-1593079831268-3381b0db4a77?auto=format&fit=crop&w=900&q=90') center/cover;
padding:30px;
display:flex;
flex-direction:column;
justify-content:end;
color:#fff;
}
.cat-main:after{
content:"MAIN FOCUS";
position:absolute;
top:22px;
left:22px;
background:var(--red);
padding:10px 14px;
border-radius:999px;
font-size:12px;
font-weight:900;
}
.cat-main h2{font-size:40px;margin-bottom:12px}
.cat-main p{color:#ddd;line-height:1.5}
.cat{transition:.25s}
.cat:hover{
transform:translateY(-6px);
border-color:var(--red);
box-shadow:0 25px 70px rgba(255,23,68,.12);
}
.cat-img{height:185px;background-size:cover;background-position:center}
.cat-body{padding:20px}
.cat h3{font-size:22px;margin-bottom:8px}
.cat p{color:var(--muted);line-height:1.5}

.tread-section{
background:#090909;
border-top:1px solid #1e1e1e;
border-bottom:1px solid #1e1e1e;
}
body.light .tread-section{background:#fff;border-color:#e5e5e5}
.tread-grid{
display:grid;
grid-template-columns:.8fr repeat(3,1fr);
gap:18px;
}
.intro{
background:linear-gradient(145deg,#171717,#080808);
border:1px solid var(--line);
border-radius:34px;
padding:32px;
}
body.light .intro{background:#f7f7f7}
.intro h2{font-size:44px;line-height:1.05;margin-bottom:16px}
.intro p{color:var(--muted);line-height:1.7;margin-bottom:22px}
.specs{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:24px}
.spec{
background:var(--dark2);
border:1px solid var(--line);
border-radius:20px;
padding:16px;
color:var(--muted);
}
.spec b{display:block;color:var(--red);font-size:24px;margin-bottom:5px}
.product{
background:var(--card);
border:1px solid var(--line);
border-radius:30px;
padding:18px;
transition:.25s;
}
.product:hover{transform:translateY(-6px);border-color:var(--red)}
.pimg{
height:225px;
border-radius:25px;
background-size:cover;
background-position:center;
margin-bottom:18px;
}
.product h3{font-size:24px;margin-bottom:8px}
.product p{color:var(--muted);line-height:1.5}
.price{font-size:31px;font-weight:900;color:var(--red);margin:16px 0}
.product-actions{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:14px}
.btn-buy{background:linear-gradient(135deg,var(--red),var(--red2));color:#fff}
.btn-install{background:var(--dark2);color:var(--text);border:1px solid var(--line)}

.calc-grid{
display:grid;
grid-template-columns:.9fr 1fr .7fr;
gap:22px;
align-items:stretch;
}
.photo-card{
border-radius:34px;
min-height:400px;
background:
linear-gradient(180deg,transparent,rgba(0,0,0,.78)),
url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=900&q=90') center/cover;
border:1px solid var(--line);
}
.calc{
background:var(--card);
border:1px solid var(--line);
border-radius:34px;
padding:32px;
}
.calc h2{font-size:36px;margin-bottom:10px}
.calc p{color:var(--muted);line-height:1.6;margin-bottom:18px}
.field{
display:grid;
grid-template-columns:1fr 120px;
gap:14px;
align-items:center;
margin-bottom:14px;
}
.field label{font-weight:900;color:var(--text)}
input,select{
padding:15px;
border-radius:18px;
border:1px solid var(--line);
background:var(--dark2);
color:var(--text);
font-weight:900;
width:100%;
}
.result{
background:linear-gradient(135deg,var(--red),var(--red2));
color:#fff;
border-radius:34px;
padding:32px;
display:flex;
flex-direction:column;
justify-content:center;
}
.result small{font-weight:900;opacity:.85}
.result b{font-size:64px;display:block;margin:10px 0}
.result p{line-height:1.55}

.bank-calc{
background:linear-gradient(145deg,#151515,#070707);
border:1px solid #262626;
border-radius:38px;
padding:36px;
display:grid;
grid-template-columns:.9fr 1.1fr;
gap:28px;
align-items:center;
}
body.light .bank-calc{background:#fff;border-color:#e5e5e5}
.bank-tabs{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:20px 0}
.bank-tab{
border:1px solid var(--line);
background:var(--dark2);
color:var(--text);
border-radius:22px;
padding:18px;
font-weight:900;
cursor:pointer;
}
.bank-tab.active.tbc{background:#00a3e0;color:#fff}
.bank-tab.active.bog{background:#ff671f;color:#fff}
.bank-tab.active.credo{background:#6f2dbd;color:#fff}
.loan-fields{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.loan-fields label{color:var(--text);font-weight:900}
.loan-fields input,.loan-fields select{margin-top:8px}
.loan-fields select{color-scheme:dark}
.loan-fields select option{background:var(--dark2);color:var(--text)}
.loan-fields select option:hover,
.loan-fields select option:focus,
.loan-fields select option:checked{background:var(--red);color:#fff}
body.light .loan-fields select{color-scheme:light}
.loan-result-box{
background:linear-gradient(135deg,var(--red),var(--red2));
color:#fff;
border-radius:34px;
padding:34px;
}
.loan-result-box small{font-weight:900;opacity:.85}
.loan-result-box b{display:block;font-size:72px;margin:10px 0}

.other-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.other{
height:360px;
border-radius:34px;
padding:25px;
color:#fff;
display:flex;
flex-direction:column;
justify-content:end;
background-size:cover;
background-position:center;
position:relative;
overflow:hidden;
border:1px solid var(--line);
}
.other:before{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent,rgba(0,0,0,.9))}
.other>*{position:relative;z-index:2}
.other h3{font-size:30px;margin-bottom:8px}
.other p{color:#e0e0e0;line-height:1.5;margin-bottom:16px}

footer{
background:#000;
border-top:1px solid #1e1e1e;
padding:48px 0 25px;
color:#fff;
}
body.light footer{background:#fff;color:#111;border-color:#e5e5e5}
.footer-grid{display:grid;grid-template-columns:1.4fr repeat(3,1fr);gap:30px}
footer p,footer a{color:#aaa;line-height:1.9;font-size:14px}
body.light footer p,body.light footer a{color:#555}
.copy{border-top:1px solid #1f1f1f;margin-top:30px;padding-top:20px;color:#777;font-size:13px}

@media(max-width:1050px){
.hero-grid,.category-grid,.tread-grid,.calc-grid,.bank-calc,.footer-grid{grid-template-columns:1fr}
.other-grid{grid-template-columns:repeat(2,1fr)}
.menu{display:none}
h1{font-size:56px}
.hero-features{grid-template-columns:1fr}
}
@media(max-width:650px){
.other-grid,.specs,.top .container,.loan-fields,.bank-tabs{grid-template-columns:1fr;display:grid}
h1{font-size:42px}
.hero{min-height:auto}
.hero-grid{padding:110px 0 50px}
.hero-card{height:360px}
.actions .btn-red{display:none}
.field{grid-template-columns:1fr}
.head{display:block}
}

/* ===== PREMIUM INSTALLMENT UI ===== */
.installment-top-pill{
    position:fixed;
    top:18px;
    left:50%;
    transform:translateX(-50%);
    z-index:9999;
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px 18px;
    border-radius:999px;
    background:linear-gradient(135deg,#0b7cff,#00d4ff);
    color:#fff;
    font-weight:900;
    font-size:14px;
    box-shadow:0 18px 45px rgba(0,120,255,.35);
    animation:installmentFloat 3.5s ease-in-out infinite;
}
.installment-top-pill span{
    opacity:.88;
    font-weight:700;
}
.installment-hero-float{
    position:fixed;
    right:22px;
    top:110px;
    z-index:9998;
    width:250px;
    padding:18px;
    border-radius:24px;
    background:rgba(255,255,255,.12);
    border:1px solid rgba(255,255,255,.22);
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
    box-shadow:0 25px 70px rgba(0,0,0,.28);
    color:#fff;
    animation:installmentFloat 4s ease-in-out infinite;
}
body.light .installment-hero-float{
    background:rgba(255,255,255,.86);
    color:#111;
    border-color:rgba(0,0,0,.08);
    box-shadow:0 25px 70px rgba(0,0,0,.12);
}
.installment-hero-float .mini{
    font-size:12px;
    opacity:.75;
    font-weight:800;
    letter-spacing:.5px;
}
.installment-hero-float .big{
    margin-top:6px;
    font-size:24px;
    font-weight:1000;
    line-height:1.1;
}
.installment-hero-float .banks{
    margin-top:10px;
    font-size:13px;
    opacity:.82;
    font-weight:800;
}
.installment-hero-float .price{
    margin-top:12px;
    display:inline-flex;
    padding:9px 13px;
    border-radius:999px;
    background:linear-gradient(135deg,#00c853,#9cff57);
    color:#071407;
    font-weight:1000;
    box-shadow:0 12px 30px rgba(0,200,83,.25);
}
.installment-up-popup{
    position:fixed;
    right:22px;
    bottom:22px;
    z-index:9999;
    width:280px;
    padding:16px;
    border-radius:22px;
    background:linear-gradient(135deg,#111827,#0b7cff);
    color:#fff;
    box-shadow:0 25px 70px rgba(0,0,0,.35);
    transform:translateY(130%);
    opacity:0;
    transition:.45s ease;
}
.installment-up-popup.show{
    transform:translateY(0);
    opacity:1;
}
.installment-up-popup b{
    display:block;
    font-size:19px;
    margin-bottom:5px;
}
.installment-up-popup p{
    margin:0 0 12px;
    opacity:.85;
    font-size:13px;
}
.installment-up-popup a{
    display:inline-flex;
    text-decoration:none;
    color:#111;
    background:#fff;
    border-radius:999px;
    padding:9px 14px;
    font-weight:1000;
}
.installment-btn-premium{
    position:relative !important;
    overflow:hidden !important;
    background:linear-gradient(135deg,#0b7cff,#00d4ff) !important;
    color:#fff !important;
    border:none !important;
    box-shadow:0 14px 35px rgba(0,120,255,.28) !important;
    animation:installmentPulse 3.8s ease-in-out infinite;
}
.installment-btn-premium::after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(120deg,transparent,rgba(255,255,255,.35),transparent);
    transform:translateX(-120%);
    animation:installmentShine 3.5s infinite;
}
.installment-btn-premium small{
    display:block;
    font-size:11px;
    opacity:.85;
    margin-top:2px;
}
@keyframes installmentFloat{
    0%,100%{transform:translateY(0) translateX(var(--x,0));}
    50%{transform:translateY(-8px) translateX(var(--x,0));}
}
.installment-top-pill{--x:-50%;}
@keyframes installmentPulse{
    0%,100%{box-shadow:0 14px 35px rgba(0,120,255,.25);}
    50%{box-shadow:0 18px 48px rgba(0,212,255,.45);}
}
@keyframes installmentShine{
    0%{transform:translateX(-120%);}
    45%,100%{transform:translateX(140%);}
}
@media(max-width:768px){
    .installment-top-pill{
        top:auto;
        bottom:14px;
        width:calc(100% - 28px);
        justify-content:center;
        font-size:13px;
        padding:12px 14px;
    }
    .installment-hero-float{
        display:none;
    }
    .installment-up-popup{
        right:14px;
        bottom:76px;
        width:calc(100% - 28px);
    }
}

</style>







































<style>
/* ===== CIRCLE ORBIT PRODUCT SHOWCASE ===== */
.orbit-section{
    padding:46px 0 24px;
}
.orbit-board{
    position:relative;
    min-height:560px;
    border-radius:44px;
    overflow:hidden;
    padding:52px;
    background:
        radial-gradient(circle at 74% 35%,rgba(255,49,95,.22),transparent 36%),
        radial-gradient(circle at 36% 74%,rgba(0,212,255,.15),transparent 34%),
        linear-gradient(135deg,rgba(255,255,255,.08),rgba(255,255,255,.03));
    border:1px solid rgba(255,255,255,.12);
    box-shadow:0 40px 110px rgba(0,0,0,.42);
}
.orbit-copy{
    max-width:500px;
    position:relative;
    z-index:5;
}
.orbit-copy h2{
    margin:0;
    font-size:54px;
    line-height:1;
    letter-spacing:-2px;
    font-weight:1000;
}
.orbit-copy h2 span{
    color:#ff315f;
}
.orbit-copy p{
    margin:16px 0 0;
    color:#aaa;
    line-height:1.7;
    font-size:16px;
}
.orbit-actions{
    display:flex;
    gap:12px;
    margin-top:24px;
}
.orbit-actions a{
    padding:15px 20px;
    border-radius:999px;
    font-weight:1000;
    text-decoration:none;
}
.orbit-buy{
    background:#fff;
    color:#111;
}
.orbit-finance{
    background:linear-gradient(135deg,#ff1744,#ff5b7d);
    color:#fff;
}
.orbit-area{
    position:absolute;
    right:42px;
    top:38px;
    width:590px;
    height:480px;
}
.orbit-center{
    position:absolute;
    left:50%;
    top:50%;
    transform:translate(-50%,-50%);
    width:210px;
    height:210px;
    border-radius:50%;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:#fff;
    background:
        radial-gradient(circle at 35% 25%,rgba(255,255,255,.25),transparent 32%),
        linear-gradient(135deg,#ff1744,#ff5b7d);
    box-shadow:0 30px 85px rgba(255,49,95,.38);
    z-index:4;
}
.orbit-center small{
    font-size:13px;
    font-weight:900;
    opacity:.9;
}
.orbit-center b{
    margin-top:6px;
    font-size:34px;
    line-height:1;
    font-weight:1000;
}
.orbit-center span{
    margin-top:9px;
    font-size:12px;
    opacity:.9;
    font-weight:800;
}
.orbit-card{
    position:absolute;
    width:170px;
    height:170px;
    border-radius:50%;
    text-decoration:none;
    color:#fff;
    overflow:hidden;
    border:5px solid rgba(255,255,255,.94);
    box-shadow:0 24px 70px rgba(0,0,0,.36);
    transition:.28s ease;
}
.orbit-card:hover{
    transform:scale(1.08);
    z-index:10;
    box-shadow:0 28px 80px rgba(255,49,95,.34);
}
.orbit-card img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    filter:brightness(.72) contrast(1.08);
}
.orbit-card::after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(180deg,rgba(0,0,0,.05),rgba(0,0,0,.75));
}
.orbit-card-content{
    position:absolute;
    left:14px;
    right:14px;
    bottom:14px;
    z-index:3;
    text-align:center;
}
.orbit-card-content b{
    display:block;
    font-size:17px;
    font-weight:1000;
}
.orbit-card-content span{
    display:inline-flex;
    margin-top:6px;
    padding:5px 8px;
    border-radius:999px;
    background:#fff;
    color:#111;
    font-size:11px;
    font-weight:1000;
}
.orbit-card.one{left:32px;top:38px}
.orbit-card.two{right:28px;top:72px}
.orbit-card.three{left:70px;bottom:28px}
.orbit-card.four{right:70px;bottom:18px}
.orbit-line{
    position:absolute;
    inset:72px;
    border:1px dashed rgba(255,255,255,.16);
    border-radius:50%;
}
body.light .orbit-board{
    background:
        radial-gradient(circle at 74% 35%,rgba(0,114,206,.15),transparent 36%),
        radial-gradient(circle at 36% 74%,rgba(255,106,0,.10),transparent 34%),
        linear-gradient(135deg,rgba(255,255,255,.96),rgba(255,255,255,.72));
    border-color:rgba(0,0,0,.08);
    box-shadow:0 30px 80px rgba(0,0,0,.12);
}
body.light .orbit-copy p{
    color:#555;
}
body.light .orbit-center{
    background:
        radial-gradient(circle at 35% 25%,rgba(255,255,255,.3),transparent 32%),
        linear-gradient(135deg,#0b7cff,#00d4ff);
    box-shadow:0 30px 85px rgba(0,114,206,.26);
}
@media(max-width:980px){
    .orbit-board{
        padding:30px;
        min-height:780px;
    }
    .orbit-copy h2{
        font-size:38px;
    }
    .orbit-area{
        left:0;
        right:0;
        top:315px;
        width:100%;
        height:430px;
    }
    .orbit-center{
        width:165px;
        height:165px;
    }
    .orbit-center b{
        font-size:26px;
    }
    .orbit-card{
        width:135px;
        height:135px;
    }
    .orbit-card.one{left:28px;top:35px}
    .orbit-card.two{right:28px;top:50px}
    .orbit-card.three{left:42px;bottom:36px}
    .orbit-card.four{right:42px;bottom:28px}
}
@media(max-width:560px){
    .orbit-board{
        border-radius:30px;
        padding:24px;
        min-height:700px;
    }
    .orbit-actions{
        flex-direction:column;
    }
    .orbit-area{
        top:345px;
        height:330px;
    }
    .orbit-center{
        width:138px;
        height:138px;
    }
    .orbit-center b{
        font-size:22px;
    }
    .orbit-card{
        width:108px;
        height:108px;
        border-width:4px;
    }
    .orbit-card-content{
        left:8px;
        right:8px;
        bottom:8px;
    }
    .orbit-card-content b{
        font-size:13px;
    }
    .orbit-card-content span{
        font-size:10px;
    }
    .orbit-line{
        inset:58px;
    }
}
</style>


<style>
/* ===== PREMIUM ORBIT BANK CENTER ===== */
.orbit-center{
    width:235px !important;
    height:155px !important;
    border-radius:28px !important;
    align-items:flex-start !important;
    text-align:left !important;
    padding:22px !important;
    overflow:hidden !important;
    transition:.45s ease !important;
}

.orbit-center::before{
    content:"";
    position:absolute;
    inset:0;
    background:radial-gradient(circle at top right,rgba(255,255,255,.28),transparent 45%);
}

.orbit-center small,
.orbit-center b,
.orbit-center span{
    position:relative;
    z-index:2;
}

.orbit-center small{
    font-size:12px !important;
    letter-spacing:.5px;
}

.orbit-center b{
    font-size:30px !important;
}

.orbit-center span{
    padding:7px 12px;
    border-radius:999px;
    background:rgba(255,255,255,.18);
    font-weight:900 !important;
}

.orbit-center.bank-tbc{
    background:linear-gradient(135deg,#002b6b,#0072ce) !important;
    box-shadow:0 30px 90px rgba(0,114,206,.38) !important;
}

.orbit-center.bank-bog{
    background:linear-gradient(135deg,#c43b00,#ff6a00) !important;
    box-shadow:0 30px 90px rgba(255,106,0,.38) !important;
}

.orbit-center.bank-credo{
    background:linear-gradient(135deg,#4b0b75,#8e24aa) !important;
    box-shadow:0 30px 90px rgba(142,36,170,.38) !important;
}

@media(max-width:560px){
    .orbit-center{
        width:185px !important;
        height:130px !important;
        padding:18px !important;
    }
    .orbit-center b{
        font-size:24px !important;
    }
}
</style>


<style>
/* ===== ROUND ORBIT BANK CENTER FINAL ===== */
.orbit-center{
    width:230px !important;
    height:230px !important;
    border-radius:50% !important;
    padding:26px !important;
    text-align:center !important;
    align-items:center !important;
    justify-content:center !important;
    overflow:hidden !important;
    transition:.45s ease !important;
}

.orbit-center::before{
    content:"";
    position:absolute;
    inset:0;
    background:radial-gradient(circle at 35% 22%,rgba(255,255,255,.34),transparent 36%);
}

.orbit-center small,
.orbit-center b,
.orbit-center strong,
.orbit-center span{
    position:relative;
    z-index:2;
}

.orbit-center small{
    font-size:12px !important;
    font-weight:900 !important;
    opacity:.9 !important;
}

.orbit-center b{
    margin-top:6px !important;
    font-size:23px !important;
    line-height:1.05 !important;
    font-weight:1000 !important;
}

.orbit-center strong{
    display:block !important;
    margin-top:8px !important;
    font-size:29px !important;
    line-height:1 !important;
    font-weight:1000 !important;
}

.orbit-center span{
    display:inline-flex !important;
    margin-top:11px !important;
    padding:7px 12px !important;
    border-radius:999px !important;
    background:rgba(255,255,255,.18) !important;
    font-size:12px !important;
    font-weight:900 !important;
}

.orbit-center.bank-tbc{
    background:linear-gradient(135deg,#002b6b,#0072ce) !important;
    box-shadow:0 30px 90px rgba(0,114,206,.38) !important;
}

.orbit-center.bank-bog{
    background:linear-gradient(135deg,#c43b00,#ff6a00) !important;
    box-shadow:0 30px 90px rgba(255,106,0,.38) !important;
}

.orbit-center.bank-credo{
    background:linear-gradient(135deg,#4b0b75,#8e24aa) !important;
    box-shadow:0 30px 90px rgba(142,36,170,.38) !important;
}

@media(max-width:980px){
    .orbit-center{
        width:180px !important;
        height:180px !important;
        padding:20px !important;
    }
    .orbit-center b{
        font-size:19px !important;
    }
    .orbit-center strong{
        font-size:23px !important;
    }
}

@media(max-width:560px){
    .orbit-center{
        width:145px !important;
        height:145px !important;
        padding:15px !important;
    }
    .orbit-center small{
        font-size:10px !important;
    }
    .orbit-center b{
        font-size:15px !important;
    }
    .orbit-center strong{
        font-size:18px !important;
    }
    .orbit-center span{
        font-size:10px !important;
        padding:5px 8px !important;
    }
}
</style>


<style>
/* ===== ORBIT BANK FONT PREMIUM FIX ===== */
.orbit-center{
    font-family:Arial, sans-serif !important;
}

.orbit-center small{
    font-size:12px !important;
    letter-spacing:1px !important;
    text-transform:uppercase !important;
}

.orbit-center b{
    margin-top:8px !important;
    font-size:32px !important;
    line-height:1 !important;
    font-weight:1000 !important;
    letter-spacing:1.3px !important;
}

.orbit-center strong{
    display:block !important;
    margin-top:10px !important;
    font-size:38px !important;
    line-height:1 !important;
    font-weight:1000 !important;
}

.orbit-center span{
    margin-top:12px !important;
    font-size:12px !important;
    font-weight:1000 !important;
}

@media(max-width:560px){
    .orbit-center b{
        font-size:23px !important;
    }
    .orbit-center strong{
        font-size:27px !important;
    }
}
</style>


<style>
/* ===== INSTAGRAM STORY MODAL ===== */
.insta-stories-section{
    padding:28px 0 10px;
}

.insta-stories-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:16px;
}

.insta-stories-head h2{
    margin:0;
    font-size:26px;
    font-weight:1000;
}

.insta-stories-head span{
    color:#aaa;
    font-size:13px;
    font-weight:800;
}

.insta-stories-row{
    display:flex;
    gap:18px;
    overflow-x:auto;
    padding:8px 2px 20px;
    scrollbar-width:none;
}

.insta-stories-row::-webkit-scrollbar{
    display:none;
}

.insta-story-btn{
    min-width:100px;
    border:0;
    background:transparent;
    color:inherit;
    cursor:pointer;
    text-align:center;
    padding:0;
}

.insta-story-ring{
    width:96px;
    height:96px;
    padding:4px;
    border-radius:50%;
    background:linear-gradient(135deg,#ff315f,#ff8a00,#0b7cff);
    box-shadow:0 16px 38px rgba(255,49,95,.26);
    transition:.25s ease;
}

.insta-story-btn:hover .insta-story-ring{
    transform:translateY(-5px) scale(1.04);
}

.insta-story-inner{
    width:100%;
    height:100%;
    border-radius:50%;
    background:#050505;
    padding:4px;
}

body.light .insta-story-inner{
    background:#fff;
}

.insta-story-inner img{
    width:100%;
    height:100%;
    border-radius:50%;
    object-fit:cover;
    display:block;
}

.insta-story-name{
    margin-top:9px;
    font-size:13px;
    font-weight:1000;
}

.insta-story-month{
    margin-top:4px;
    color:#00d4ff;
    font-size:11px;
    font-weight:1000;
}

.story-modal{
    position:fixed;
    inset:0;
    z-index:99999;
    display:none;
    align-items:center;
    justify-content:center;
    background:rgba(0,0,0,.88);
    backdrop-filter:blur(12px);
}

.story-modal.show{
    display:flex;
}

.story-phone{
    position:relative;
    width:390px;
    height:720px;
    max-width:92vw;
    max-height:92vh;
    border-radius:38px;
    overflow:hidden;
    background:#111;
    box-shadow:0 40px 120px rgba(0,0,0,.65);
}

.story-phone img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    filter:brightness(.72) contrast(1.08);
}

.story-phone::after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(180deg,rgba(0,0,0,.28),rgba(0,0,0,.1),rgba(0,0,0,.9));
}

.story-progress{
    position:absolute;
    top:16px;
    left:16px;
    right:16px;
    height:4px;
    border-radius:999px;
    background:rgba(255,255,255,.25);
    z-index:5;
    overflow:hidden;
}

.story-progress span{
    display:block;
    height:100%;
    width:0;
    background:#fff;
    border-radius:999px;
}

.story-modal.show .story-progress span{
    animation:storyProgress 7s linear forwards;
}

.story-close{
    position:absolute;
    top:28px;
    right:18px;
    z-index:6;
    width:42px;
    height:42px;
    border-radius:50%;
    border:1px solid rgba(255,255,255,.25);
    background:rgba(0,0,0,.25);
    color:#fff;
    font-size:24px;
    cursor:pointer;
}

.story-info{
    position:absolute;
    left:22px;
    right:22px;
    bottom:24px;
    z-index:6;
    color:#fff;
}

.story-info h3{
    margin:0;
    font-size:34px;
    font-weight:1000;
}

.story-info p{
    margin:10px 0 16px;
    color:rgba(255,255,255,.82);
    line-height:1.5;
}

.story-price-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-bottom:14px;
}

.story-price-row b{
    font-size:30px;
}

.story-price-row span{
    padding:9px 13px;
    border-radius:999px;
    background:linear-gradient(135deg,#0b7cff,#00d4ff);
    font-size:13px;
    font-weight:1000;
}

.story-actions{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px;
}

.story-actions a{
    text-align:center;
    padding:14px 12px;
    border-radius:999px;
    text-decoration:none;
    font-weight:1000;
}

.story-buy{
    background:#fff;
    color:#111;
}

.story-install{
    background:linear-gradient(135deg,#ff1744,#ff5b7d);
    color:#fff;
}

.story-arrow{
    position:absolute;
    top:50%;
    transform:translateY(-50%);
    z-index:6;
    width:44px;
    height:44px;
    border-radius:50%;
    border:1px solid rgba(255,255,255,.22);
    background:rgba(0,0,0,.25);
    color:#fff;
    font-size:28px;
    cursor:pointer;
}

.story-prev{
    left:18px;
}

.story-next{
    right:18px;
}

@keyframes storyProgress{
    from{width:0}
    to{width:100%}
}

@media(max-width:560px){
    .insta-stories-head h2{
        font-size:21px;
    }

    .insta-story-ring{
        width:82px;
        height:82px;
    }

    .insta-story-btn{
        min-width:86px;
    }

    .story-phone{
        width:100vw;
        height:100vh;
        max-width:100vw;
        max-height:100vh;
        border-radius:0;
    }

    .story-arrow{
        display:none;
    }

    .story-info h3{
        font-size:28px;
    }
}
</style>


<style>
/* ===== CATEGORY EXPERIENCE SLIDER ===== */
.category-slider-section{
    padding:46px 0 24px;
}
.category-slider{
    position:relative;
    min-height:590px;
    border-radius:44px;
    overflow:hidden;
    background:#050505;
    border:1px solid rgba(255,255,255,.12);
    box-shadow:0 40px 110px rgba(0,0,0,.42);
}
.cat-slide{
    position:absolute;
    inset:0;
    opacity:0;
    pointer-events:none;
    transition:.7s ease;
    padding:52px;
}
.cat-slide.active{
    opacity:1;
    pointer-events:auto;
}
.cat-copy{
    max-width:500px;
    position:relative;
    z-index:10;
}
.cat-kicker{
    display:inline-flex;
    padding:9px 14px;
    border-radius:999px;
    background:rgba(255,255,255,.1);
    color:#fff;
    font-size:12px;
    font-weight:1000;
    letter-spacing:1px;
    margin-bottom:16px;
}
.cat-copy h2{
    margin:0;
    font-size:54px;
    line-height:1;
    letter-spacing:-2px;
    font-weight:1000;
    color:#fff;
}
.cat-copy h2 span{
    color:#ff315f;
}
.cat-copy p{
    margin:16px 0 0;
    color:#aaa;
    line-height:1.7;
    font-size:16px;
}
.cat-actions{
    display:flex;
    gap:12px;
    margin-top:24px;
}
.cat-actions a{
    padding:15px 20px;
    border-radius:999px;
    font-weight:1000;
    text-decoration:none;
}
.cat-primary{
    background:#fff;
    color:#111;
}
.cat-secondary{
    background:linear-gradient(135deg,#ff1744,#ff5b7d);
    color:#fff;
}

/* Slide 1 Orbit */
.slide-treadmill{
    background:
        radial-gradient(circle at 74% 35%,rgba(255,49,95,.22),transparent 36%),
        radial-gradient(circle at 36% 74%,rgba(0,212,255,.15),transparent 34%),
        linear-gradient(135deg,rgba(255,255,255,.08),rgba(255,255,255,.03));
}
.cs-orbit-area{
    position:absolute;
    right:42px;
    top:38px;
    width:590px;
    height:480px;
}
.cs-orbit-line{
    position:absolute;
    inset:72px;
    border:1px dashed rgba(255,255,255,.16);
    border-radius:50%;
}
.cs-orbit-center{
    position:absolute;
    left:50%;
    top:50%;
    transform:translate(-50%,-50%);
    width:230px;
    height:230px;
    border-radius:50%;
    padding:26px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:#fff;
    z-index:4;
    overflow:hidden;
    transition:.45s ease;
}
.cs-orbit-center::before{
    content:"";
    position:absolute;
    inset:0;
    background:radial-gradient(circle at 35% 22%,rgba(255,255,255,.34),transparent 36%);
}
.cs-orbit-center small,.cs-orbit-center b,.cs-orbit-center strong,.cs-orbit-center span{
    position:relative;
    z-index:2;
}
.cs-orbit-center small{
    font-size:12px;
    font-weight:900;
    opacity:.9;
}
.cs-orbit-center b{
    margin-top:6px;
    font-size:30px;
    line-height:1;
    font-weight:1000;
    letter-spacing:1px;
}
.cs-orbit-center strong{
    display:block;
    margin-top:8px;
    font-size:38px;
    line-height:1;
    font-weight:1000;
}
.cs-orbit-center span{
    display:inline-flex;
    margin-top:11px;
    padding:7px 12px;
    border-radius:999px;
    background:rgba(255,255,255,.18);
    font-size:12px;
    font-weight:900;
}
.cs-bank-tbc{background:linear-gradient(135deg,#002b6b,#0072ce);box-shadow:0 30px 90px rgba(0,114,206,.38)}
.cs-bank-bog{background:linear-gradient(135deg,#c43b00,#ff6a00);box-shadow:0 30px 90px rgba(255,106,0,.38)}
.cs-bank-credo{background:linear-gradient(135deg,#4b0b75,#8e24aa);box-shadow:0 30px 90px rgba(142,36,170,.38)}
.cs-orbit-card{
    position:absolute;
    width:170px;
    height:170px;
    border-radius:50%;
    text-decoration:none;
    color:#fff;
    overflow:hidden;
    border:5px solid rgba(255,255,255,.94);
    box-shadow:0 24px 70px rgba(0,0,0,.36);
    transition:.28s ease;
}
.cs-orbit-card:hover{
    transform:scale(1.08);
    z-index:10;
    box-shadow:0 28px 80px rgba(255,49,95,.34);
}
.cs-orbit-card img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    filter:brightness(.72) contrast(1.08);
}
.cs-orbit-card::after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(180deg,rgba(0,0,0,.05),rgba(0,0,0,.75));
}
.cs-orbit-card div{
    position:absolute;
    left:14px;
    right:14px;
    bottom:14px;
    z-index:3;
    text-align:center;
}
.cs-orbit-card b{
    display:block;
    font-size:17px;
    font-weight:1000;
}
.cs-orbit-card span{
    display:inline-flex;
    margin-top:6px;
    padding:5px 8px;
    border-radius:999px;
    background:#fff;
    color:#111;
    font-size:11px;
    font-weight:1000;
}
.cs-orbit-card.one{left:32px;top:38px}
.cs-orbit-card.two{right:28px;top:72px}
.cs-orbit-card.three{left:70px;bottom:28px}
.cs-orbit-card.four{right:70px;bottom:18px}

/* Slide 2 Massage */
.slide-massage{
    background:
        radial-gradient(circle at 72% 42%,rgba(212,175,55,.26),transparent 36%),
        radial-gradient(circle at 32% 72%,rgba(255,255,255,.08),transparent 32%),
        linear-gradient(135deg,#080808,#14100a);
}
.slide-massage .cat-copy h2 span{
    color:#d4af37;
}
.slide-massage .cat-secondary{
    background:linear-gradient(135deg,#d4af37,#fff0a8);
    color:#111;
}
.massage-stage{
    position:absolute;
    right:48px;
    top:54px;
    width:560px;
    height:455px;
}
.massage-chair{
    position:absolute;
    right:40px;
    top:70px;
    width:360px;
    height:360px;
    border-radius:44px;
    overflow:hidden;
    background:#111;
    box-shadow:0 35px 100px rgba(212,175,55,.22);
}
.massage-chair img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    filter:brightness(.82) contrast(1.05);
}
.massage-chair::after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(180deg,rgba(0,0,0,.05),rgba(0,0,0,.52));
}
.massage-price-card{
    position:absolute;
    left:0;
    top:62px;
    width:245px;
    padding:22px;
    border-radius:30px;
    color:#111;
    background:linear-gradient(135deg,#d4af37,#fff0a8);
    box-shadow:0 28px 80px rgba(212,175,55,.28);
    z-index:4;
}
.massage-price-card small{
    display:block;
    font-size:12px;
    font-weight:1000;
    opacity:.78;
}
.massage-price-card b{
    display:block;
    margin-top:8px;
    font-size:36px;
    font-weight:1000;
}
.massage-price-card span{
    display:inline-flex;
    margin-top:12px;
    padding:8px 12px;
    border-radius:999px;
    background:rgba(0,0,0,.1);
    font-size:12px;
    font-weight:1000;
}
.massage-floating{
    position:absolute;
    z-index:5;
    padding:14px 16px;
    border-radius:22px;
    background:rgba(255,255,255,.1);
    border:1px solid rgba(255,255,255,.16);
    backdrop-filter:blur(16px);
    color:#fff;
    box-shadow:0 22px 60px rgba(0,0,0,.32);
}
.massage-floating b{
    display:block;
    font-size:20px;
    font-weight:1000;
}
.massage-floating span{
    display:block;
    margin-top:4px;
    color:#ddd;
    font-size:12px;
    font-weight:800;
}
.massage-floating.f1{right:0;top:10px}
.massage-floating.f2{right:330px;bottom:52px}
.massage-floating.f3{right:20px;bottom:0}

/* Controls */
.cat-controls{
    position:absolute;
    left:52px;
    right:52px;
    bottom:26px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    z-index:30;
}
.cat-dots{
    display:flex;
    gap:8px;
}
.cat-dot{
    width:38px;
    height:6px;
    border-radius:999px;
    background:rgba(255,255,255,.18);
    border:0;
    cursor:pointer;
}
.cat-dot.active{
    background:#fff;
}
.cat-arrows{
    display:flex;
    gap:8px;
}
.cat-arrow{
    width:44px;
    height:44px;
    border-radius:50%;
    border:1px solid rgba(255,255,255,.18);
    background:rgba(255,255,255,.08);
    color:#fff;
    font-size:24px;
    cursor:pointer;
}

/* Light mode */
body.light .category-slider{
    background:#fff;
    border-color:rgba(0,0,0,.08);
    box-shadow:0 30px 80px rgba(0,0,0,.12);
}
body.light .slide-treadmill{
    background:
        radial-gradient(circle at 74% 35%,rgba(0,114,206,.15),transparent 36%),
        radial-gradient(circle at 36% 74%,rgba(255,106,0,.10),transparent 34%),
        linear-gradient(135deg,rgba(255,255,255,.96),rgba(255,255,255,.72));
}
body.light .slide-massage{
    background:
        radial-gradient(circle at 72% 42%,rgba(212,175,55,.22),transparent 36%),
        linear-gradient(135deg,#fff,#f7f3e8);
}
body.light .cat-kicker{background:#f1f1f1;color:#111}
body.light .cat-copy h2{color:#111}
body.light .cat-copy p{color:#555}
body.light .cat-dot{background:rgba(0,0,0,.16)}
body.light .cat-dot.active{background:#111}
body.light .cat-arrow{color:#111;border-color:rgba(0,0,0,.12);background:rgba(0,0,0,.04)}

@media(max-width:980px){
    .category-slider{
        min-height:820px;
    }
    .cat-slide{
        padding:30px;
    }
    .cat-copy h2{
        font-size:38px;
    }
    .cs-orbit-area,.massage-stage{
        left:0;
        right:0;
        top:320px;
        width:100%;
        height:430px;
    }
    .cs-orbit-center{
        width:170px;
        height:170px;
    }
    .cs-orbit-center b{font-size:23px}
    .cs-orbit-center strong{font-size:28px}
    .cs-orbit-card{
        width:130px;
        height:130px;
    }
    .massage-chair{
        right:28px;
        top:70px;
        width:300px;
        height:300px;
    }
    .massage-price-card{
        left:28px;
        top:80px;
    }
    .massage-floating.f1{right:28px;top:10px}
    .massage-floating.f2{left:28px;right:auto;bottom:40px}
    .massage-floating.f3{right:28px;bottom:20px}
}
@media(max-width:560px){
    .category-slider{
        min-height:730px;
        border-radius:30px;
    }
    .cat-slide{
        padding:24px;
    }
    .cat-actions{
        flex-direction:column;
    }
    .cs-orbit-area,.massage-stage{
        top:350px;
        height:310px;
    }
    .cs-orbit-center{
        width:135px;
        height:135px;
        padding:14px;
    }
    .cs-orbit-center small{font-size:10px}
    .cs-orbit-center b{font-size:18px}
    .cs-orbit-center strong{font-size:22px}
    .cs-orbit-center span{font-size:10px;padding:5px 8px}
    .cs-orbit-card{
        width:102px;
        height:102px;
        border-width:4px;
    }
    .cs-orbit-card.one{left:22px;top:18px}
    .cs-orbit-card.two{right:22px;top:34px}
    .cs-orbit-card.three{left:30px;bottom:22px}
    .cs-orbit-card.four{right:30px;bottom:14px}
    .cs-orbit-line{inset:54px}
    .massage-chair{
        right:20px;
        top:62px;
        width:230px;
        height:230px;
        border-radius:32px;
    }
    .massage-price-card{
        left:20px;
        top:82px;
        width:190px;
        padding:17px;
    }
    .massage-price-card b{font-size:27px}
    .massage-floating{
        padding:11px 13px;
        border-radius:18px;
    }
    .massage-floating b{font-size:16px}
    .massage-floating.f1{right:18px;top:8px}
    .massage-floating.f2{left:20px;bottom:35px}
    .massage-floating.f3{right:20px;bottom:12px}
    .cat-controls{
        left:24px;
        right:24px;
        bottom:18px;
    }
}
</style>


<style>
/* ===== GAME ROOM SLIDE ===== */
.slide-gameroom{
    background:
        radial-gradient(circle at 72% 42%,rgba(0,180,120,.25),transparent 36%),
        radial-gradient(circle at 36% 74%,rgba(0,120,255,.16),transparent 34%),
        linear-gradient(135deg,#04110c,#06151f);
}

.slide-gameroom .cat-copy h2 span{
    color:#00d084;
}

.slide-gameroom .cat-secondary{
    background:linear-gradient(135deg,#00d084,#00d4ff);
    color:#06110c;
}

.game-stage{
    position:absolute;
    right:48px;
    top:50px;
    width:575px;
    height:460px;
}

.game-main{
    position:absolute;
    right:32px;
    top:40px;
    width:360px;
    height:245px;
    border-radius:38px;
    overflow:hidden;
    background:#111;
    box-shadow:0 35px 100px rgba(0,208,132,.22);
    transform:rotate(2deg);
}

.game-main img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    filter:brightness(.78) contrast(1.08);
}

.game-main::after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(180deg,rgba(0,0,0,.02),rgba(0,0,0,.58));
}

.game-side{
    position:absolute;
    left:20px;
    bottom:58px;
    width:295px;
    height:210px;
    border-radius:34px;
    overflow:hidden;
    background:#111;
    box-shadow:0 30px 90px rgba(0,120,255,.22);
    transform:rotate(-4deg);
}

.game-side img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    filter:brightness(.78) contrast(1.08);
}

.game-side::after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(180deg,rgba(0,0,0,.04),rgba(0,0,0,.62));
}

.game-card{
    position:absolute;
    z-index:5;
    padding:18px 20px;
    border-radius:26px;
    color:#fff;
    background:rgba(255,255,255,.1);
    border:1px solid rgba(255,255,255,.16);
    backdrop-filter:blur(16px);
    box-shadow:0 24px 70px rgba(0,0,0,.32);
}

.game-card small{
    display:block;
    font-size:12px;
    opacity:.84;
    font-weight:900;
}

.game-card b{
    display:block;
    margin-top:6px;
    font-size:30px;
    font-weight:1000;
}

.game-card span{
    display:inline-flex;
    margin-top:10px;
    padding:7px 12px;
    border-radius:999px;
    background:rgba(255,255,255,.16);
    font-size:12px;
    font-weight:900;
}

.game-card.tennis{
    left:0;
    top:40px;
    background:linear-gradient(135deg,#00d084,#00a86b);
    color:#03120c;
}

.game-card.billiard{
    right:0;
    bottom:30px;
    background:linear-gradient(135deg,#005f3f,#00b894);
}

.game-floating{
    position:absolute;
    right:120px;
    bottom:4px;
    z-index:6;
    padding:13px 16px;
    border-radius:999px;
    background:#fff;
    color:#111;
    font-size:13px;
    font-weight:1000;
    box-shadow:0 18px 50px rgba(255,255,255,.12);
}

body.light .slide-gameroom{
    background:
        radial-gradient(circle at 72% 42%,rgba(0,208,132,.18),transparent 36%),
        radial-gradient(circle at 36% 74%,rgba(0,120,255,.12),transparent 34%),
        linear-gradient(135deg,#ffffff,#edf8f3);
}

@media(max-width:980px){
    .game-stage{
        left:0;
        right:0;
        top:320px;
        width:100%;
        height:430px;
    }

    .game-main{
        right:28px;
        top:52px;
        width:300px;
        height:205px;
    }

    .game-side{
        left:28px;
        bottom:72px;
        width:260px;
        height:185px;
    }

    .game-card.tennis{
        left:28px;
        top:12px;
    }

    .game-card.billiard{
        right:28px;
        bottom:30px;
    }
}

@media(max-width:560px){
    .game-stage{
        top:350px;
        height:310px;
    }

    .game-main{
        right:18px;
        top:58px;
        width:225px;
        height:160px;
        border-radius:28px;
    }

    .game-side{
        left:18px;
        bottom:52px;
        width:205px;
        height:145px;
        border-radius:26px;
    }

    .game-card{
        padding:13px 15px;
        border-radius:20px;
    }

    .game-card b{
        font-size:22px;
    }

    .game-card.tennis{
        left:18px;
        top:10px;
    }

    .game-card.billiard{
        right:18px;
        bottom:18px;
    }

    .game-floating{
        right:18px;
        bottom:0;
        font-size:11px;
        padding:10px 12px;
    }
}
</style>


<style>
/* ===== HEADER / HERO SPACING FIX ===== */
.category-slider-section{
    padding-top:32px !important;
}

.category-slider{
    margin-top:0 !important;
}

@media(max-width:980px){
    .category-slider-section{
        padding-top:58px !important;
    }
}

@media(max-width:560px){
    .category-slider-section{
        padding-top:42px !important;
    }
}
</style>


<style>
/* ===== DISABLE STICKY HEADER ===== */
.nav,
.header,
.navbar{
    position:relative !important;
    top:auto !important;
    left:auto !important;
    right:auto !important;
    z-index:50 !important;
}
</style>


<style>
/* ===== INSTALLMENT SECTION SPACING FIX ===== */
#installment{
    padding-top:34px !important;
}

#calc{
    padding-bottom:34px !important;
}

@media(max-width:768px){
    #installment{
        padding-top:24px !important;
    }

    #calc{
        padding-bottom:24px !important;
    }
}
</style>


<style>
/* ===== MOBILE APP VERSION ONLY ===== */
.mobile-app-header,
.mobile-bottom-nav,
.mobile-fixed-cta{
    display:none;
}

@media(max-width:768px){
    body{
        padding-bottom:96px !important;
        overflow-x:hidden !important;
    }

    header{
        display:none !important;
    }

    .mobile-app-header{
        display:flex !important;
        position:sticky;
        top:0;
        z-index:99999;
        align-items:center;
        justify-content:space-between;
        padding:14px 16px;
        background:rgba(6,6,6,.82);
        backdrop-filter:blur(22px);
        border-bottom:1px solid rgba(255,255,255,.1);
    }

    body.light .mobile-app-header{
        background:rgba(255,255,255,.86);
        border-bottom:1px solid #e5e5e5;
    }

    .mobile-logo{
        font-size:22px;
        font-weight:1000;
        letter-spacing:-1px;
    }

    .mobile-logo span{
        color:var(--red);
    }

    .mobile-icons{
        display:flex;
        gap:9px;
    }

    .mobile-icons button{
        width:42px;
        height:42px;
        border-radius:16px;
        border:1px solid var(--line);
        background:var(--card);
        color:var(--text);
        font-size:18px;
    }

    .container{
        width:100% !important;
        padding-left:14px !important;
        padding-right:14px !important;
    }

    .category-slider{
        border-radius:28px !important;
        min-height:720px !important;
        box-shadow:0 25px 70px rgba(0,0,0,.35) !important;
    }

    .cat-slide{
        padding:22px !important;
    }

    .cat-copy h2{
        font-size:34px !important;
        line-height:1.03 !important;
        letter-spacing:-1.5px !important;
    }

    .cat-copy p{
        font-size:14px !important;
        line-height:1.55 !important;
    }

    .cat-actions{
        display:grid !important;
        grid-template-columns:1fr !important;
        gap:10px !important;
    }

    .cat-actions a{
        text-align:center !important;
        padding:14px 16px !important;
    }

    .insta-stories-section{
        padding-top:18px !important;
    }

    .insta-stories-row{
        gap:12px !important;
        padding-bottom:14px !important;
    }

    .section{
        padding:34px 0 !important;
    }

    .head{
        display:block !important;
        margin-bottom:18px !important;
    }

    .head h2{
        font-size:30px !important;
        line-height:1.08 !important;
    }

    .tread-grid,
    .other-grid,
    .category-grid{
        display:flex !important;
        overflow-x:auto !important;
        gap:14px !important;
        scroll-snap-type:x mandatory !important;
        padding:2px 14px 18px !important;
        margin-left:-14px !important;
        margin-right:-14px !important;
    }

    .product,
    .other,
    .cat,
    .cat-main,
    .intro{
        min-width:84% !important;
        scroll-snap-align:center !important;
        border-radius:26px !important;
    }

    .calc-grid,
    .bank-calc,
    .footer-grid{
        grid-template-columns:1fr !important;
    }

    .bank-calc,
    .calc,
    .result,
    .loan-result-box{
        border-radius:28px !important;
        padding:22px !important;
    }

    .loan-result-box b,
    .result b{
        font-size:48px !important;
    }

    .mobile-bottom-nav{
        display:flex !important;
        position:fixed;
        left:12px;
        right:12px;
        bottom:12px;
        height:68px;
        z-index:99999;
        border-radius:26px;
        background:rgba(12,12,12,.9);
        border:1px solid rgba(255,255,255,.12);
        backdrop-filter:blur(24px);
        box-shadow:0 18px 55px rgba(0,0,0,.42);
        align-items:center;
        justify-content:space-around;
    }

    body.light .mobile-bottom-nav{
        background:rgba(255,255,255,.9);
        border-color:#e5e5e5;
    }

    .mobile-bottom-nav a{
        color:var(--text);
        font-size:11px;
        font-weight:1000;
        display:flex;
        flex-direction:column;
        align-items:center;
        gap:4px;
        opacity:.68;
    }

    .mobile-bottom-nav a span{
        font-size:20px;
    }

    .mobile-bottom-nav a.active{
        opacity:1;
        color:var(--red);
    }

    .mobile-fixed-cta{
        display:flex !important;
        position:fixed;
        left:18px;
        right:18px;
        bottom:90px;
        z-index:99998;
        height:52px;
        border-radius:999px;
        align-items:center;
        justify-content:center;
        background:linear-gradient(135deg,var(--red),var(--red2));
        color:#fff;
        font-weight:1000;
        box-shadow:0 18px 45px rgba(255,23,68,.35);
    }
}
</style>




<!-- DESKTOP SPACING TIGHT FIX -->

<style>
@media(min-width:769px){
    .desktop-fitness-console{
        padding-top:45px !important;
        padding-bottom:45px !important;
        margin:0 !important;
    }

    .section{
        padding-top:48px !important;
        padding-bottom:48px !important;
    }

    .category-slider-section,
    .insta-stories-section{
        padding-top:45px !important;
        padding-bottom:45px !important;
    }

    #other{
        margin-top:0 !important;
        padding-top:35px !important;
    }

    #installment,
    #calc,
    #treadmills{
        margin-top:0 !important;
    }
}
</style>


<style>
.md-lang-switcher{
    display:flex;
    align-items:center;
    gap:6px;
    padding:6px;
    border-radius:999px;
    background:rgba(255,255,255,.07);
    border:1px solid rgba(255,255,255,.1);
}
.md-lang-switcher a{
    width:38px;
    height:32px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:999px;
    color:rgba(255,255,255,.62);
    text-decoration:none;
    font-size:12px;
    font-weight:1000;
}
.md-lang-switcher a.active{
    color:#fff;
    background:linear-gradient(135deg,#00d4ff,#0066ff);
    box-shadow:0 10px 25px rgba(0,102,255,.28);
}
body.light .md-lang-switcher{
    background:rgba(0,0,0,.04);
    border-color:rgba(0,0,0,.08);
}
body.light .md-lang-switcher a{
    color:#555;
}
body.light .md-lang-switcher a.active{
    color:#fff;
}
@media(max-width:900px){
    .md-lang-switcher{display:none!important}
}
</style>


<style>
html.md-lang-changing,
html.md-lang-changing body{
    background:#02070b !important;
}
html.md-lang-changing body{
    opacity:0 !important;
    visibility:hidden !important;
}
</style>


<style>
.md-contact-modal{
    position:fixed;
    inset:0;
    z-index:999999;
    display:none;
    align-items:center;
    justify-content:center;
    padding:22px;
    background:rgba(0,0,0,.68);
    backdrop-filter:blur(18px);
}
.md-contact-modal.active{display:flex}
.md-contact-card{
    width:min(560px,100%);
    border-radius:34px;
    padding:26px;
    background:
        radial-gradient(circle at top left,rgba(255,23,68,.24),transparent 42%),
        linear-gradient(145deg,rgba(18,18,18,.98),rgba(6,6,6,.98));
    border:1px solid rgba(255,255,255,.12);
    box-shadow:0 40px 140px rgba(0,0,0,.62),0 0 60px rgba(255,23,68,.16);
    color:#fff;
    position:relative;
}
.md-contact-close{
    position:absolute;
    right:18px;
    top:18px;
    width:42px;
    height:42px;
    border-radius:50%;
    border:1px solid rgba(255,255,255,.12);
    background:rgba(255,255,255,.07);
    color:#fff;
    font-size:24px;
    cursor:pointer;
}
.md-contact-kicker{
    display:inline-flex;
    padding:8px 12px;
    border-radius:999px;
    background:rgba(255,23,68,.14);
    border:1px solid rgba(255,23,68,.28);
    color:#ff6b83;
    font-size:12px;
    font-weight:1000;
}
.md-contact-card h2{
    margin:18px 0 8px;
    font-size:38px;
    line-height:1;
    letter-spacing:-1.5px;
}
.md-contact-card p{
    color:rgba(255,255,255,.62);
    line-height:1.6;
    margin:0 0 22px;
}
.md-contact-list{
    display:grid;
    gap:12px;
}
.md-contact-item{
    display:grid;
    grid-template-columns:48px 1fr;
    gap:14px;
    padding:15px;
    border-radius:24px;
    background:rgba(255,255,255,.06);
    border:1px solid rgba(255,255,255,.09);
}
.md-contact-ico{
    width:48px;
    height:48px;
    border-radius:18px;
    display:grid;
    place-items:center;
    background:linear-gradient(135deg,#ff1744,#ff4d4d);
    box-shadow:0 14px 35px rgba(255,23,68,.28);
}
.md-contact-item small{
    display:block;
    color:rgba(255,255,255,.48);
    font-size:12px;
    font-weight:1000;
    margin-bottom:5px;
}
.md-contact-item a,
.md-contact-item b{
    display:block;
    color:#fff;
    font-size:17px;
    font-weight:950;
    line-height:1.45;
}
.md-contact-actions{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
    margin-top:18px;
}
.md-contact-btn{
    height:54px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:1000;
    text-decoration:none;
}
.md-contact-btn.red{
    background:linear-gradient(135deg,#ff1744,#ff4d4d);
    color:#fff;
}
.md-contact-btn.dark{
    background:rgba(255,255,255,.07);
    border:1px solid rgba(255,255,255,.1);
    color:#fff;
}
@media(max-width:768px){
    .md-contact-card{padding:22px;border-radius:28px}
    .md-contact-card h2{font-size:31px}
    .md-contact-actions{grid-template-columns:1fr}
}

@media (max-width: 768px){

    .bank-calc{
        margin: 22px 14px !important;
        padding: 18px !important;
        border-radius: 28px !important;
        background: linear-gradient(180deg, rgba(255,255,255,.10), rgba(255,255,255,.04)) !important;
        border: 1px solid rgba(255,255,255,.14) !important;
        box-shadow: 0 24px 70px rgba(0,0,0,.35) !important;
        overflow: hidden !important;
    }

    body.light .bank-calc{
        background: linear-gradient(180deg, #ffffff, #f4f7fb) !important;
        border-color: #e5e9f0 !important;
        box-shadow: 0 20px 55px rgba(20,30,50,.12) !important;
    }

    .bank-calc h2,
    .bank-calc .section-title{
        font-size: 22px !important;
        line-height: 1.2 !important;
        margin-bottom: 10px !important;
        text-align: left !important;
    }

    .bank-calc p{
        font-size: 14px !important;
        line-height: 1.55 !important;
        opacity: .82 !important;
    }

    .bank-calc input,
    .bank-calc select{
        width: 100% !important;
        height: 56px !important;
        border-radius: 18px !important;
        font-size: 16px !important;
        padding: 0 16px !important;
        margin-top: 10px !important;
        background: rgba(255,255,255,.09) !important;
        border: 1px solid rgba(255,255,255,.14) !important;
        color: inherit !important;
        outline: none !important;
    }

    body.light .bank-calc input,
    body.light .bank-calc select{
        background: #fff !important;
        border-color: #dde4ee !important;
    }

    .bank-calc button{
        width: 100% !important;
        height: 58px !important;
        border-radius: 20px !important;
        margin-top: 14px !important;
        font-size: 16px !important;
        font-weight: 900 !important;
        border: none !important;
        background: linear-gradient(135deg, #ff2f2f, #ff7a18) !important;
        color: #fff !important;
        box-shadow: 0 14px 35px rgba(255,55,55,.30) !important;
    }

    .bank-result,
    .installment-result,
    #bankResult,
    #installmentResult{
        margin-top: 16px !important;
        padding: 16px !important;
        border-radius: 22px !important;
        background: rgba(255,255,255,.08) !important;
        border: 1px solid rgba(255,255,255,.12) !important;
        font-size: 15px !important;
        line-height: 1.6 !important;
    }

    body.light .bank-result,
    body.light .installment-result,
    body.light #bankResult,
    body.light #installmentResult{
        background: #fff !important;
        border-color: #e3e8f0 !important;
    }

    .bank-calc .calc-grid,
    .bank-calc .form-grid,
    .bank-calc .bank-grid{
        display: grid !important;
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }

}

/* Hide product names only on first orbit slider cards */
.slide-treadmill .cs-orbit-card div b{
    display:none!important;
}
.slide-treadmill .cs-orbit-card div{
    justify-content:center!important;
}

/* First slider - hide monthly labels under orbit images */
.slide-treadmill .cs-orbit-card span{
    display:none!important;
}

/* First-paint loader — must be parsed as part of <head> CSSOM so it is
   already styled the instant <body> starts rendering. Nothing before it
   in <body> can flash unstyled because this rule exists before body parsing begins. */
#mdIntroScreen{
position:fixed!important;inset:0!important;z-index:999999999!important;
background:radial-gradient(circle at 50% 35%,rgba(255,23,68,.25),transparent 34%),linear-gradient(180deg,#080808,#000)!important;
display:flex!important;align-items:center!important;justify-content:center!important;
opacity:1!important;visibility:visible!important;pointer-events:auto!important;
transition:opacity .35s ease,visibility .35s ease!important;
}
#mdIntroScreen.md-hide{opacity:0!important;visibility:hidden!important;pointer-events:none!important}
#mdIntroScreen .box{display:flex;flex-direction:column;align-items:center;gap:18px}
#mdIntroScreen .ring{width:64px;height:64px;border-radius:50%;border:4px solid rgba(255,255,255,.14);border-top-color:#ff1744;border-right-color:#ff4d6d;animation:spin .75s linear infinite;box-shadow:0 0 40px rgba(255,23,68,.35)}
#mdIntroScreen .logo{font-size:36px;font-weight:950;letter-spacing:-1.5px;color:#fff;animation:pulse 1.2s ease-in-out infinite}
#mdIntroScreen .logo span{color:#ff1744}
#mdIntroScreen .line{width:170px;height:4px;border-radius:999px;background:rgba(255,255,255,.12);overflow:hidden}
#mdIntroScreen .line:before{content:"";display:block;width:45%;height:100%;background:linear-gradient(90deg,#ff1744,#ff8aa0);animation:line 1s ease-in-out infinite}
@keyframes spin{to{transform:rotate(360deg)}}
@keyframes pulse{50%{transform:scale(1.05)}}
@keyframes line{0%{transform:translateX(-120%)}100%{transform:translateX(250%)}}
</style>

</head>

<body>
<div id="mdIntroScreen">
  <div class="box">
    <div class="ring"></div>
    <div class="logo">MD<span>HOME</span></div>
    <div class="line"></div>
  </div>
</div>
<script>
(function(){
  var MIN_MS = 450;      // premium feel: never flash-hide instantly even on warm cache
  var MAX_MS = 5000;     // safety net: never trap the user behind the loader
  var shownAt = Date.now();
  var done = false;
  function hide(){
    if(done) return;
    done = true;
    var l = document.getElementById('mdIntroScreen');
    if(!l) return;
    var wait = Math.max(0, MIN_MS - (Date.now() - shownAt));
    setTimeout(function(){
      l.classList.add('md-hide');
      setTimeout(function(){ l.remove(); }, 450);
    }, wait);
  }
  window.addEventListener('load', hide);
  setTimeout(hide, MAX_MS);
})();
</script>

@include('mobile-app', ['latestNews' => $latestNews ?? collect(), 'featuredNews' => $featuredNews ?? null])


<header>
<div class="container nav">
<div class="logo">MD<span>HOME</span></div>
<nav class="menu">
<a href="/product/x6-pro">{{ __("messages.menu_treadmills") }}</a>
<a href="#calc">{{ __("messages.menu_calculator") }}</a>
<a href="#installment">განვადება</a>

<div class="menu-drop">
    <button class="menu-drop-btn" type="button">{{ __("messages.menu_categories") }} ▾</button>
    <div class="menu-drop-panel">
        <a href="{{ route('products.index') }}">
            <span class="dd-icon"><svg viewBox="0 0 24 24"><path d="M4 4h7v7H4V4Zm9 0h7v7h-7V4ZM4 13h7v7H4v-7Zm9 0h7v7h-7v-7Z"/></svg></span>
            <span class="dd-text">ყველა პროდუქტი <small>All Products</small></span>
            <span class="dd-arrow">›</span>
        </a>
        <a href="{{ route('products.index', ['category' => 'treadmills']) }}">
            <span class="dd-icon"><svg viewBox="0 0 24 24"><path d="M6 18h12v2H6v-2Zm2-5h8a3 3 0 0 1 3 3v1H5v-1a3 3 0 0 1 3-3Zm1-5h6v4H9V8Zm1-4h4v3h-4V4Z"/></svg></span>
            <span class="dd-text">სარბენი ბილიკები <small>Treadmills</small></span>
            <span class="dd-arrow">›</span>
        </a>
        <a href="{{ route('products.index', ['category' => 'massage']) }}">
            <span class="dd-icon"><svg viewBox="0 0 24 24"><path d="M8 3h8a2 2 0 0 1 2 2v7h-2V6H8v6H6V5a2 2 0 0 1 2-2Zm-3 10h14a2 2 0 0 1 2 2v4h-3v2h-2v-2H8v2H6v-2H3v-4a2 2 0 0 1 2-2Z"/></svg></span>
            <span class="dd-text">მასაჟორები <small>Massage Equipment</small></span>
            <span class="dd-arrow">›</span>
        </a>
        <a href="{{ route('products.index', ['category' => 'tennis']) }}">
            <span class="dd-icon"><svg viewBox="0 0 24 24"><path d="M4 7h16v9H4V7Zm7 0h2v9h-2V7Zm-6 11h14v2H5v-2Zm15-1a2 2 0 1 1 0-4 2 2 0 0 1 0 4Z"/></svg></span>
            <span class="dd-text">ტენისის მაგიდა <small>Table Tennis</small></span>
            <span class="dd-arrow">›</span>
        </a>
        <a href="{{ route('products.index', ['category' => 'billiard']) }}">
            <span class="dd-icon"><svg viewBox="0 0 24 24"><path d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18Zm0 5a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm0 7c2.2 0 4 1 4 2.2V18H8v-.8C8 16 9.8 15 12 15Z"/></svg></span>
            <span class="dd-text">ბილიარდის მაგიდა <small>Billiard Tables</small></span>
            <span class="dd-arrow">›</span>
        </a>
        <a href="{{ route('products.index', ['category' => 'metal-detectors']) }}">
            <span class="dd-icon"><svg viewBox="0 0 24 24"><path d="M10 4a6 6 0 0 1 4.7 9.7l4.3 4.3-1.4 1.4-4.3-4.3A6 6 0 1 1 10 4Zm0 2a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm-1 3h2v4H9V9Z"/></svg></span>
            <span class="dd-text">მეტალოდეტექტორები <small>Metal Detectors</small></span>
            <span class="dd-arrow">›</span>
        </a>
    </div>
</div>

<a href="#" id="openContactModal" class="js-open-contact">{{ __("messages.menu_contact") }}</a>
</nav>

<div class="md-lang-switcher">
    <a class="{{ app()->getLocale() === 'ka' ? 'active' : '' }}" href="{{ route('lang.switch','ka') }}">KA</a>
    <a class="{{ app()->getLocale() === 'en' ? 'active' : '' }}" href="{{ route('lang.switch','en') }}">EN</a>
    <a class="{{ app()->getLocale() === 'ru' ? 'active' : '' }}" href="{{ route('lang.switch','ru') }}">RU</a>
</div>

<div class="actions">
<div class="icon" onclick="toggleTheme()" id="themeIcon">☀</div>
<div class="icon">♡</div>
<div class="icon">🛒</div>
<a class="btn btn-red" href="/product/x3-home">{{ __("messages.menu_catalog") }}</a>
</div>
</div>
</header>

<section class="category-slider-section">
    <div class="container">
        <div class="category-slider" id="categorySlider">

            <div class="cat-slide slide-treadmill active">
                <div class="cat-copy">
                    <div class="cat-kicker">{{ __("messages.slide1_kicker") }}</div>
                    <h2>{{ __("messages.slide1_title") }} <span>{{ __("messages.slide1_title_highlight") }}</span></h2>
                    <p>{{ __("messages.slide1_text") }}</p>
                    <div class="cat-actions">
                        <a class="cat-primary" href="#treadmills">{{ __("messages.slide1_btn_primary") }}</a>
                        <a class="cat-secondary" href="#installment">{{ __("messages.slide1_btn_secondary") }}</a>
                    </div>
                </div>

                <div class="cs-orbit-area">
                    <div class="cs-orbit-line"></div>

                    <div class="cs-orbit-center cs-bank-tbc" id="catBankCenter">
                        <small>{{ __("messages.slide1_installment") }}</small>
                        <b>TBC</b>
                        <strong>79₾</strong>
                        <span>{{ __("messages.slide1_installment_period") }}</span>
                    </div>

                    @php
                        $treadmillSlide = \App\Models\HomepageSlide::with(['product1','product2','product3','product4'])
                            ->where('key', 'slide_treadmill')
                            ->where('is_active', 1)
                            ->first();

                        $orbitProducts = [
                            ['class' => 'one', 'product' => $treadmillSlide?->product1, 'fallback_slug' => 'x6-pro', 'fallback_name' => 'X6 Pro', 'fallback_price' => '79₾', 'fallback_img' => 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=600&q=85'],
                            ['class' => 'two', 'product' => $treadmillSlide?->product2, 'fallback_slug' => 'x3-home', 'fallback_name' => 'X3 Home', 'fallback_price' => '69₾', 'fallback_img' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=600&q=85'],
                            ['class' => 'three', 'product' => $treadmillSlide?->product3, 'fallback_slug' => 'm1', 'fallback_name' => 'M1', 'fallback_price' => '59₾', 'fallback_img' => 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=600&q=85'],
                            ['class' => 'four', 'product' => $treadmillSlide?->product4, 'fallback_slug' => 'x8-elite', 'fallback_name' => 'X8 Elite', 'fallback_price' => '89₾', 'fallback_img' => 'https://images.unsplash.com/photo-1599058917212-d750089bc07e?auto=format&fit=crop&w=600&q=85'],
                        ];
                    @endphp

                    @foreach($orbitProducts as $orbitItem)
                        @php
                            $orbitProduct = $orbitItem['product'];
                            $orbitName = $orbitProduct?->name ?: $orbitItem['fallback_name'];
                            $orbitSlug = $orbitProduct?->slug ?: $orbitItem['fallback_slug'];
                            $orbitPrice = $orbitProduct?->monthly_price ?: $orbitItem['fallback_price'];
                            $orbitImage = $orbitProduct?->image
                                ? (str_starts_with($orbitProduct->image, 'http') ? $orbitProduct->image : asset('storage/' . $orbitProduct->image))
                                : $orbitItem['fallback_img'];
                        @endphp

                        <a class="cs-orbit-card {{ $orbitItem['class'] }}" href="/product/{{ $orbitSlug }}">
                            <img src="{{ $orbitImage }}" alt="{{ $orbitName }}">
                            <div><b>{{ $orbitName }}</b><span>{{ $orbitPrice }}/{{ __("messages.month_short") }}</span></div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="cat-slide slide-massage">
                <div class="cat-copy">
                    <div class="cat-kicker">{{ __("messages.slide2_kicker") }}</div>
                    <h2>{{ __("messages.slide2_title") }} <span>{{ __("messages.slide2_title_highlight") }}</span></h2>
                    <p>{{ __("messages.slide2_text") }}</p>
                    <div class="cat-actions">
                        <a class="cat-primary" href="#other">{{ __("messages.slide2_btn_primary") }}</a>
                        <a class="cat-secondary" href="#installment">{{ __("messages.slide2_btn_secondary") }}</a>
                    </div>
                </div>

                <div class="massage-stage">
                    <div class="massage-price-card">
                        <small>{{ __("messages.slide2_card_kicker") }}</small>
                        <b>{{ __("messages.slide2_price") }}</b>
                        <span>{{ __("messages.slide2_installment") }}</span>
                    </div>

                    @php
                        $massageSlide = \App\Models\HomepageSlide::with('product1')
                            ->where('key', 'slide_massage')
                            ->where('is_active', 1)
                            ->first();

                        $massageProduct = $massageSlide?->product1;
                        $massageImage = $massageProduct?->image
                            ? (str_starts_with($massageProduct->image, 'http') ? $massageProduct->image : asset('storage/' . $massageProduct->image))
                            : 'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?auto=format&fit=crop&w=900&q=85';
                    @endphp

                    <div class="massage-chair">
                        <img src="{{ $massageImage }}" alt="{{ $massageProduct?->name ?: 'Massage Chair' }}">
                    </div>

                    <div class="massage-floating f1"><b>Zero Gravity</b><span>{{ __("messages.slide2_float1") }}</span></div>
                    <div class="massage-floating f2"><b>Home Spa</b><span>{{ __("messages.slide2_float2") }}</span></div>
                    <div class="massage-floating f3"><b>BOG • TBC • Credo</b><span>{{ __("messages.slide2_float3") }}</span></div>
                </div>
            </div>


            <div class="cat-slide slide-gameroom">
                <div class="cat-copy">
                    <div class="cat-kicker">{{ __("messages.slide3_kicker") }}</div>
                    <h2>{{ __("messages.slide3_title") }} <span>{{ __("messages.slide3_title_highlight") }}</span></h2>
                    <p>{{ __("messages.slide3_text") }}</p>
                    <div class="cat-actions">
                        <a class="cat-primary" href="#other">{{ __("messages.slide3_btn_primary") }}</a>
                        <a class="cat-secondary" href="#installment">{{ __("messages.slide3_btn_secondary") }}</a>
                    </div>
                </div>

                <div class="game-stage">
                    <div class="game-card tennis">
                        <small>{{ __("messages.slide3_card1_kicker") }}</small>
                        <b>{{ __("messages.slide3_card1_price") }}</b>
                        <span>{{ __("messages.slide3_card1_text") }}</span>
                    </div>

                    @php
                        $gameSlide = \App\Models\HomepageSlide::with(['product1','product2'])
                            ->where('key', 'slide_gameroom')
                            ->where('is_active', 1)
                            ->first();

                        $gameProduct1 = $gameSlide?->product1;
                        $gameProduct2 = $gameSlide?->product2;

                        $gameImage1 = $gameProduct1?->image
                            ? (str_starts_with($gameProduct1->image, 'http') ? $gameProduct1->image : asset('storage/' . $gameProduct1->image))
                            : 'https://images.unsplash.com/photo-1611251135345-18c56206b863?auto=format&fit=crop&w=900&q=85';

                        $gameImage2 = $gameProduct2?->image
                            ? (str_starts_with($gameProduct2->image, 'http') ? $gameProduct2->image : asset('storage/' . $gameProduct2->image))
                            : 'https://images.unsplash.com/photo-1609710228159-0fa9bd7c0827?auto=format&fit=crop&w=900&q=85';
                    @endphp

                    <div class="game-main">
                        <img src="{{ $gameImage1 }}" alt="{{ $gameProduct1?->name ?: 'მაგიდის ტენისი' }}">
                    </div>

                    <div class="game-side">
                        <img src="{{ $gameImage2 }}" alt="{{ $gameProduct2?->name ?: 'ბილიარდის მაგიდა' }}">
                    </div>

                    <div class="game-card billiard">
                        <small>{{ __("messages.slide3_card2_kicker") }}</small>
                        <b>{{ __("messages.slide3_card2_price") }}</b>
                        <span>{{ __("messages.slide3_card2_text") }}</span>
                    </div>

                    <div class="game-floating">BOG • TBC • Credo განვადება</div>
                </div>
            </div>

            <div class="cat-controls">
                <div class="cat-dots">
                    <button class="cat-dot active" data-slide="0"></button>
                    <button class="cat-dot" data-slide="1"></button>
                    <button class="cat-dot" data-slide="2"></button>
                </div>
                <div class="cat-arrows">
                    <button class="cat-arrow" id="catPrev">‹</button>
                    <button class="cat-arrow" id="catNext">›</button>
                </div>
            </div>

        </div>
    </div>
</section>























<section class="insta-stories-section">
    <div class="container">
        <div class="insta-stories-head">
            <h2>{{ __("messages.stories_title") }}</h2>
            <span>{{ __("messages.stories_subtitle") }}</span>
        </div>

        <div class="insta-stories-row">
            <button class="insta-story-btn" data-story="0">
                <div class="insta-story-ring"><div class="insta-story-inner">
                    <img src="https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=500&q=85" alt="X6 Pro">
                </div></div>
                <div class="insta-story-name">X6 Pro</div>
                <div class="insta-story-month">79₾/{{ __("messages.month_short") }}</div>
            </button>

            <button class="insta-story-btn" data-story="1">
                <div class="insta-story-ring"><div class="insta-story-inner">
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=500&q=85" alt="X3 Home">
                </div></div>
                <div class="insta-story-name">X3 Home</div>
                <div class="insta-story-month">69₾/{{ __("messages.month_short") }}</div>
            </button>

            <button class="insta-story-btn" data-story="2">
                <div class="insta-story-ring"><div class="insta-story-inner">
                    <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=500&q=85" alt="M1">
                </div></div>
                <div class="insta-story-name">M1</div>
                <div class="insta-story-month">59₾/{{ __("messages.month_short") }}</div>
            </button>

            <button class="insta-story-btn" data-story="3">
                <div class="insta-story-ring"><div class="insta-story-inner">
                    <img src="https://images.unsplash.com/photo-1599058917212-d750089bc07e?auto=format&fit=crop&w=500&q=85" alt="X8 Elite">
                </div></div>
                <div class="insta-story-name">X8 Elite</div>
                <div class="insta-story-month">89₾/{{ __("messages.month_short") }}</div>
            </button>

            @php
                $extraStories = \Illuminate\Support\Facades\DB::table('stories')
                    ->where('is_active', 1)
                    ->orderBy('sort_order')
                    ->orderByDesc('id')
                    ->get();
            @endphp

            @foreach($extraStories as $extraIndex => $extraStory)
                <button class="insta-story-btn" data-story="{{ 4 + $extraIndex }}">
                    <div class="insta-story-ring"><div class="insta-story-inner">
                        <img src="{{ $extraStory->image ?: 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=500&q=85' }}" alt="{{ $extraStory->title }}">
                    </div></div>
                    <div class="insta-story-name">{{ $extraStory->title }}</div>
                    <div class="insta-story-month">{{ $extraStory->subtitle ?: 'Story' }}</div>
                </button>
            @endforeach
        </div>
    </div>
</section>

<div class="story-modal" id="storyModal">
    <button class="story-close" id="storyClose">×</button>
    <button class="story-arrow story-prev" id="storyPrev">‹</button>

    <div class="story-phone">
        <div class="story-progress"><span id="storyProgress"></span></div>
        <img id="storyImage" src="" alt="">
        <div class="story-info">
            <h3 id="storyTitle"></h3>
            <p id="storyDesc"></p>
            <div class="story-price-row">
                <b id="storyPrice"></b>
                <span id="storyMonth"></span>
            </div>
            <div class="story-actions">
                <a class="story-buy" id="storyBuy" href="#">{{ __("messages.story_buy") }}</a>
                <a class="story-install" id="storyInstall" href="#installment">{{ __("messages.story_installment") }}</a>
            </div>
        </div>
    </div>

    <button class="story-arrow story-next" id="storyNext">›</button>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){
    const stories = [
        {
            title:"MDHOME X6 Pro",
            price:"2,999₾",
            month:"79₾ / {{ __("messages.month_short") }}",
            desc:"{{ __("messages.story_desc_1") }}",
            img:"https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1100&q=90",
            link:"/product/x6-pro"
        },
        {
            title:"MDHOME X3 Home",
            price:"2,249₾",
            month:"69₾ / {{ __("messages.month_short") }}",
            desc:"{{ __("messages.story_desc_2") }}",
            img:"https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1100&q=90",
            link:"/product/x3-home"
        },
        {
            title:"MDHOME M1",
            price:"1,699₾",
            month:"59₾ / {{ __("messages.month_short") }}",
            desc:"{{ __("messages.story_desc_3") }}",
            img:"https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=1100&q=90",
            link:"/product/m1"
        },
        {
            title:"MDHOME X8 Elite",
            price:"3,499₾",
            month:"89₾ / {{ __("messages.month_short") }}",
            desc:"{{ __("messages.story_desc_4") }}",
            img:"https://images.unsplash.com/photo-1599058917212-d750089bc07e?auto=format&fit=crop&w=1100&q=90",
            link:"/product/x8-elite"
        }
        @foreach($extraStories as $extraStory)
        ,
        {
            title:@json($extraStory->title),
            price:@json($extraStory->button_text ?: 'MDHOME'),
            month:@json($extraStory->subtitle ?: 'Story'),
            desc:@json($extraStory->subtitle ?: ''),
            img:@json($extraStory->image ?: 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1100&q=90'),
            link:@json($extraStory->button_url ?: '#')
        }
        @endforeach
    ];

    const modal = document.getElementById("storyModal");
    const img = document.getElementById("storyImage");
    const title = document.getElementById("storyTitle");
    const desc = document.getElementById("storyDesc");
    const price = document.getElementById("storyPrice");
    const month = document.getElementById("storyMonth");
    const buy = document.getElementById("storyBuy");
    const progress = document.getElementById("storyProgress");

    let current = 0;
    let timer = null;

    function openStory(index){
        current = index;
        renderStory();
        modal.classList.add("show");
        document.body.style.overflow = "hidden";
    }

    function closeStory(){
        modal.classList.remove("show");
        document.body.style.overflow = "";
        clearTimeout(timer);
    }

    function renderStory(){
        const s = stories[current];

        img.src = s.img;
        title.textContent = s.title;
        desc.textContent = s.desc;
        price.textContent = s.price;
        month.textContent = s.month;
        buy.href = s.link;

        progress.style.animation = "none";
        progress.offsetHeight;
        progress.style.animation = "";

        clearTimeout(timer);
        timer = setTimeout(nextStory, 7000);
    }

    function nextStory(){
        current = (current + 1) % stories.length;
        renderStory();
    }

    function prevStory(){
        current = (current - 1 + stories.length) % stories.length;
        renderStory();
    }

    document.querySelectorAll(".insta-story-btn").forEach(btn => {
        btn.addEventListener("click", function(){
            openStory(parseInt(this.dataset.story));
        });
    });

    document.getElementById("storyClose").addEventListener("click", closeStory);
    document.getElementById("storyNext").addEventListener("click", nextStory);
    document.getElementById("storyPrev").addEventListener("click", prevStory);

    modal.addEventListener("click", function(e){
        if(e.target === modal) closeStory();
    });

    document.addEventListener("keydown", function(e){
        if(!modal.classList.contains("show")) return;
        if(e.key === "Escape") closeStory();
        if(e.key === "ArrowRight") nextStory();
        if(e.key === "ArrowLeft") prevStory();
    });
});
</script>

<section class="section">
<div class="container">
<div class="head">
<div>
<h2>{{ __("messages.premium_categories_title") }}</h2>
<p>{{ __("messages.premium_categories_text") }}</p>
</div>
</div>

@php
    $popularCategories = \App\Models\PopularCategory::with('product')
        ->where('is_active', 1)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get()
        ->keyBy('key');

    $popularCategoryImage = function ($key, $fallback) use ($popularCategories) {
        $product = $popularCategories->get($key)?->product;

        if ($product && $product->image) {
            return str_starts_with($product->image, 'http')
                ? $product->image
                : asset('storage/' . $product->image);
        }

        return $fallback;
    };
@endphp

<div class="category-grid">
<div class="cat-main">
<h2>{{ __("messages.premium_cat_main_title") }}</h2>
<p>{{ __("messages.premium_cat_main_text") }}</p>
</div>

<a class="cat" href="{{ optional($popularCategories->get('massage')?->product)->slug ? '/product/' . $popularCategories->get('massage')->product->slug : route('category.massage') }}">
<div class="cat-img" style="background-image:url('{{ $popularCategoryImage('massage', 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=600&q=90') }}')"></div>
<div class="cat-body"><h3>{{ __("messages.premium_cat_massage_title") }}</h3><p>{{ __("messages.premium_cat_massage_text") }}</p></div>
</a>

<a class="cat" href="{{ optional($popularCategories->get('tennis')?->product)->slug ? '/product/' . $popularCategories->get('tennis')->product->slug : route('products.index', ['category' => 'tennis']) }}">
<div class="cat-img" style="background-image:url('{{ $popularCategoryImage('tennis', 'https://images.unsplash.com/photo-1534158914592-062992fbe900?auto=format&fit=crop&w=600&q=90') }}')"></div>
<div class="cat-body"><h3>{{ __("messages.premium_cat_tennis_title") }}</h3><p>{{ __("messages.premium_cat_tennis_text") }}</p></div>
</a>

<a class="cat" href="{{ optional($popularCategories->get('billiard')?->product)->slug ? '/product/' . $popularCategories->get('billiard')->product->slug : route('products.index', ['category' => 'billiard']) }}">
<div class="cat-img" style="background-image:url('{{ $popularCategoryImage('billiard', 'https://images.unsplash.com/photo-1533236897111-3e94666b2edf?auto=format&fit=crop&w=600&q=90') }}')"></div>
<div class="cat-body"><h3>{{ __("messages.premium_cat_billiard_title") }}</h3><p>{{ __("messages.premium_cat_billiard_text") }}</p></div>
</a>

<a class="cat" href="{{ optional($popularCategories->get('basketball')?->product)->slug ? '/product/' . $popularCategories->get('basketball')->product->slug : route('products.index', ['category' => 'basketball']) }}">
<div class="cat-img" style="background-image:url('{{ $popularCategoryImage('basketball', 'https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&w=600&q=90') }}')"></div>
<div class="cat-body"><h3>{{ __("messages.premium_cat_basketball_title") }}</h3><p>{{ __("messages.premium_cat_basketball_text") }}</p></div>
</a>
</div>
</div>
</section>

@php
    $treadmillProducts = \App\Models\FeaturedProduct::with('product')
        ->where('is_active', 1)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get()
        ->pluck('product')
        ->filter();
@endphp

<section class="section tread-section" id="treadmills">
<div class="container tread-grid">
<div class="intro">
<h2>{{ __("messages.treadmills_title") }}</h2>
<p>{{ __("messages.treadmills_text") }}</p>
<a class="btn btn-red" href="#">{{ __("messages.treadmills_all_models") }}</a>

<div class="specs">
<div class="spec"><b>20</b>{{ __("messages.treadmills_spec_speed") }}</div>
<div class="spec"><b>15%</b>{{ __("messages.treadmills_spec_incline") }}</div>
<div class="spec"><b>150</b>{{ __("messages.treadmills_spec_weight") }}</div>
</div>
</div>

@if($treadmillProducts->count())
    @foreach($treadmillProducts as $item)
        @php
            $itemImage = $item->image;
            if ($itemImage && !str_starts_with($itemImage, 'http')) {
                $itemImage = asset('storage/'.$itemImage);
            }
            if (!$itemImage) {
                $itemImage = 'https://images.unsplash.com/photo-1593079831268-3381b0db4a77?auto=format&fit=crop&w=700&q=90';
            }
        @endphp

        <div class="product">
            <a href="/product/{{ $item->slug }}">
                <div class="pimg" style="background-image:url('{{ $itemImage }}')"></div>
            </a>
            <h3>{{ $item->name }}</h3>
            <p>{{ $item->short_description ?: $item->description }}</p>
            <div class="price">{{ $item->price }}</div>
            <div class="product-actions">
                <a class="btn btn-buy" href="/product/{{ $item->slug }}">{{ __("messages.story_buy") }}</a>
                <a class="btn btn-install" href="#installment">💳 {{ __("messages.treadmills_installment_from") }}</a>
            </div>
        </div>
    @endforeach
@else
    <div class="product">
        <div class="pimg" style="background-image:url('https://images.unsplash.com/photo-1593079831268-3381b0db4a77?auto=format&fit=crop&w=700&q=90')"></div>
        <h3>MDHOME X6 Pro</h3>
        <p>{{ __("messages.treadmills_product1_text") }}</p>
        <div class="price">2,999₾</div>
        <div class="product-actions"><a class="btn btn-buy" href="/product/x6-pro">{{ __("messages.story_buy") }}</a><a class="btn btn-install" href="#installment">💳 {{ __("messages.treadmills_installment_from") }}</a></div>
    </div>
@endif
</div>
</section>

<section class="section" id="calc">
<div class="container calc-grid">
<div class="photo-card"></div>

<div class="calc">
<h2>{{ __("messages.calorie_title") }}</h2>
<p>{{ __("messages.calorie_text") }}</p>

<div class="field"><label>{{ __("messages.calorie_weight_label") }}</label><input id="weight" type="number" value="90"></div>
<div class="field"><label>{{ __("messages.calorie_speed_label") }}</label><input id="speed" type="number" value="6"></div>
<div class="field"><label>{{ __("messages.calorie_time_label") }}</label><input id="minutes" type="number" value="60"></div>

<button class="btn btn-red" onclick="calcCalories()">{{ __("messages.calorie_button") }}</button>
</div>

<div class="result">
<small>{{ __("messages.calorie_result_small") }}</small>
<b id="calories">378</b>
<p>{{ __("messages.calorie_result_text") }}</p>
</div>
</div>
</section>

<section class="section" id="installment">
<div class="container">
<div class="bank-calc">
<div>
<div class="badge">{{ __("messages.installment_badge") }}</div>
<h2 style="font-size:44px;margin:15px 0 10px">{{ __("messages.installment_title") }}</h2>
<p style="color:var(--muted);line-height:1.7">{{ __("messages.installment_text") }}</p>

<div class="bank-tabs">
<button class="bank-tab tbc active" onclick="setBank('tbc')">TBC</button>
<button class="bank-tab bog" onclick="setBank('bog')">BOG</button>
<button class="bank-tab credo" onclick="setBank('credo')">CREDO</button>
</div>

<div class="loan-fields">
<label>{{ __("messages.installment_product_price") }}
<input id="loanPrice" type="number" value="2999">
</label>

<label>{{ __("messages.installment_term") }}
<select id="loanMonths">
<option value="6">6 {{ __("messages.installment_months") }}</option>
<option value="12" selected>12 {{ __("messages.installment_months") }}</option>
<option value="18">18 {{ __("messages.installment_months") }}</option>
<option value="24">24 {{ __("messages.installment_months") }}</option>
</select>
</label>
</div>

<br>
<button class="btn btn-red" onclick="loanCalcPro()">{{ __("messages.installment_calculate") }}</button>
</div>

<div class="loan-result-box">
<small id="bankName">TBC {{ __("messages.installment_word") }}</small>
<b id="loanMonthly">250₾</b>
<p>{{ __("messages.installment_result_text") }}</p>
</div>
</div>
</div>
</section>

<section class="desktop-fitness-console" id="fitness-console">
    <div class="dfc-wrap">
        <div class="dfc-left">
            <span class="dfc-badge">{{ __("messages.dfc_badge") }}</span>
            <h2>{{ __("messages.dfc_title") }}</h2>
            <p>{{ __("messages.dfc_text") }}</p>

            <div class="dfc-inputs">
                <label>{{ __("messages.dfc_weight") }} <input type="number" id="dfcWeight" value="90"></label>
                <label>{{ __("messages.dfc_speed") }} <input type="number" id="dfcSpeed" value="4.5" step="0.5"></label>
                <label>{{ __("messages.dfc_goal") }} <input type="number" id="dfcGoal" value="300" step="50"></label>
            </div>

            <div class="dfc-controls">
                <button id="dfcStart" type="button">{{ __("messages.dfc_start") }}</button>
                <button id="dfcPause" type="button">{{ __("messages.dfc_pause") }}</button>
                <button id="dfcReset" type="button">{{ __("messages.dfc_reset") }}</button>
            </div>
        </div>

        <div class="dfc-right">
            <div class="dfc-time" id="dfcTime">00:00</div>

            <div class="dfc-stats">
                <div><b id="dfcCalories">0</b><span>{{ __("messages.dfc_calories") }}</span></div>
                <div><b id="dfcDistance">0.00</b><span>{{ __("messages.dfc_km") }}</span></div>
                <div><b id="dfcSpeedView">4.5</b><span>{{ __("messages.dfc_kmh") }}</span></div>
            </div>

            <div class="dfc-goal">
                <div><span>{{ __("messages.dfc_goal_label") }}</span><b><em id="dfcGoalNow">0</em>/<em id="dfcGoalTarget">300</em></b></div>
                <i><strong id="dfcGoalBar"></strong></i>
                <small id="dfcGoalText">{{ __("messages.dfc_goal_start_text") }}</small>
            </div>

            <div class="dfc-match">
                <small>{{ __("messages.dfc_product_match") }}</small>
                <h3 id="dfcProduct">X3 Home</h3>
                <p id="dfcProductText">{{ __("messages.dfc_product_text_1") }}</p>
            </div>
        </div>
    </div>
</section>

<style>
.desktop-fitness-console{
    display:block;
    padding:90px 24px;
    background:
        radial-gradient(circle at 20% 0%, rgba(0,212,255,.20), transparent 34%),
        radial-gradient(circle at 80% 20%, rgba(34,197,94,.16), transparent 30%),
        linear-gradient(180deg,#02070b,#050b12);
    color:#fff;
}
.dfc-wrap{
    max-width:1180px;
    margin:0 auto;
    display:grid;
    grid-template-columns:1.05fr .95fr;
    gap:28px;
    align-items:stretch;
}
.dfc-left,.dfc-right{
    border-radius:42px;
    padding:34px;
    border:1px solid rgba(255,255,255,.10);
    background:linear-gradient(145deg,rgba(255,255,255,.08),rgba(255,255,255,.025));
    box-shadow:0 35px 90px rgba(0,0,0,.35);
}
.dfc-badge{
    display:inline-flex;
    padding:10px 14px;
    border-radius:999px;
    background:rgba(0,212,255,.12);
    color:#7de8ff;
    font-size:12px;
    font-weight:900;
    letter-spacing:.8px;
}
.dfc-left h2{
    font-size:58px;
    line-height:.95;
    letter-spacing:-3px;
    margin:20px 0 16px;
}
.dfc-left p{
    max-width:610px;
    color:rgba(255,255,255,.68);
    font-size:17px;
    line-height:1.7;
}
.dfc-inputs{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:12px;
    margin-top:28px;
}
.dfc-inputs label{
    padding:15px;
    border-radius:24px;
    background:rgba(255,255,255,.07);
    color:rgba(255,255,255,.62);
    font-size:12px;
    font-weight:900;
}
.dfc-inputs input{
    width:100%;
    height:48px;
    margin-top:8px;
    border-radius:16px;
    border:1px solid rgba(255,255,255,.12);
    background:rgba(0,0,0,.25);
    color:#fff;
    font-size:20px;
    font-weight:950;
    text-align:center;
}
.dfc-controls{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:12px;
    margin-top:18px;
}
.dfc-controls button{
    height:54px;
    border:0;
    border-radius:18px;
    color:#fff;
    font-weight:950;
    cursor:pointer;
}
#dfcStart{background:linear-gradient(135deg,#16a34a,#22c55e)}
#dfcPause{background:linear-gradient(135deg,#f59e0b,#f97316)}
#dfcReset{background:linear-gradient(135deg,#ef4444,#b91c1c)}
.dfc-right{
    background:radial-gradient(circle at top,rgba(34,197,94,.22),transparent 36%),linear-gradient(135deg,#06140d,#05070b);
}
.dfc-time{
    text-align:center;
    font-size:88px;
    line-height:1;
    font-weight:950;
    letter-spacing:-4px;
    text-shadow:0 0 35px rgba(34,197,94,.35);
}
.dfc-stats{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:12px;
    margin-top:24px;
}
.dfc-stats div{
    min-height:105px;
    border-radius:26px;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.09);
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
}
.dfc-stats b{
    font-size:34px;
    line-height:1;
}
.dfc-stats span{
    margin-top:8px;
    font-size:12px;
    color:rgba(255,255,255,.58);
    font-weight:900;
}
.dfc-goal{
    margin-top:18px;
    padding:18px;
    border-radius:28px;
    background:rgba(255,255,255,.07);
    border:1px solid rgba(255,255,255,.09);
}
.dfc-goal div{
    display:flex;
    justify-content:space-between;
    font-weight:900;
}
.dfc-goal span,.dfc-goal small{
    color:rgba(255,255,255,.62);
}
.dfc-goal em{
    font-style:normal;
    color:#86efac;
}
.dfc-goal i{
    display:block;
    height:12px;
    margin:13px 0 10px;
    border-radius:999px;
    background:rgba(255,255,255,.10);
    overflow:hidden;
}
.dfc-goal strong{
    display:block;
    width:0%;
    height:100%;
    border-radius:999px;
    background:linear-gradient(135deg,#22c55e,#7de8ff);
    transition:.35s ease;
}
.dfc-match{
    margin-top:18px;
    padding:20px;
    border-radius:28px;
    background:rgba(0,212,255,.10);
    border:1px solid rgba(0,212,255,.14);
}
.dfc-match small{
    color:#7de8ff;
    font-weight:950;
}
.dfc-match h3{
    font-size:34px;
    margin:8px 0 6px;
}
.dfc-match p{
    margin:0;
    color:rgba(255,255,255,.68);
}
@media(max-width:768px){
    .desktop-fitness-console{display:none!important}
}
</style>

<script>
document.addEventListener('DOMContentLoaded',function(){
    const timeEl=document.getElementById('dfcTime');
    if(!timeEl)return;

    const weight=document.getElementById('dfcWeight');
    const speed=document.getElementById('dfcSpeed');
    const goal=document.getElementById('dfcGoal');

    const calEl=document.getElementById('dfcCalories');
    const distEl=document.getElementById('dfcDistance');
    const speedView=document.getElementById('dfcSpeedView');
    const goalNow=document.getElementById('dfcGoalNow');
    const goalTarget=document.getElementById('dfcGoalTarget');
    const goalBar=document.getElementById('dfcGoalBar');
    const goalText=document.getElementById('dfcGoalText');
    const product=document.getElementById('dfcProduct');
    const productText=document.getElementById('dfcProductText');

    let sec=0,timer=null,running=false;

    function pad(n){return String(n).padStart(2,'0')}
    function render(){
        const w=Number(weight.value)||90;
        const s=Number(speed.value)||4.5;
        const g=Number(goal.value)||300;
        const h=sec/3600;
        const km=s*h;
        const met=s<=4?3.5:(s<=6?5.5:7.5);
        const kcal=Math.round(met*w*h);
        const percent=Math.min(100,Math.round((kcal/g)*100));

        timeEl.textContent=pad(Math.floor(sec/60))+':'+pad(sec%60);
        calEl.textContent=kcal;
        distEl.textContent=km.toFixed(2);
        speedView.textContent=s.toFixed(1);
        goalNow.textContent=kcal;
        goalTarget.textContent=g;
        goalBar.style.width=percent+'%';
        goalText.textContent=percent>=100?'{{ __('messages.dfc_goal_done') }}':'{{ __('messages.dfc_goal_progress_prefix') }} '+percent+'% {{ __('messages.dfc_goal_progress_suffix') }}';

        if(s>=6 || kcal>=180){
            product.textContent='X6 Pro';
            productText.textContent='აქტიური ვარჯიშისთვის და სწრაფი სირბილისთვის საუკეთესო არჩევანი.';
        }else if(s>=4.5 || kcal>=80){
            product.textContent='X3 Home';
            productText.textContent='{{ __('messages.dfc_product_text_1') }}';
        }else{
            product.textContent='M1 Compact';
            productText.textContent='მსუბუქი სიარულისთვის და პატარა სივრცისთვის კარგი არჩევანი.';
        }
    }

    document.getElementById('dfcStart').onclick=function(){
        if(running)return;
        running=true;
        timer=setInterval(function(){sec++;render()},1000);
    };
    document.getElementById('dfcPause').onclick=function(){
        running=false;
        clearInterval(timer);
    };
    document.getElementById('dfcReset').onclick=function(){
        running=false;
        clearInterval(timer);
        sec=0;
        render();
    };

    weight.addEventListener('input',render);
    speed.addEventListener('input',render);
    goal.addEventListener('input',render);
    render();
});
</script>

<section class="section" id="other">
<div class="container">
<div class="head">
<div>
<h2>{{ __("messages.other_title") }}</h2>
<p>{{ __("messages.other_text") }}</p>
</div>
</div>

@php
    $otherCategories = \App\Models\OtherCategory::with('product')
        ->where('is_active', 1)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get()
        ->keyBy('key');

    $otherData = [
        'massage' => [
            'title' => __("messages.other_massage_title"),
            'text' => __("messages.other_massage_text"),
            'fallback' => 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=800&q=90',
            'url' => route('category.massage'),
        ],
        'tennis' => [
            'title' => __("messages.other_tennis_title"),
            'text' => __("messages.other_tennis_text"),
            'fallback' => 'https://images.unsplash.com/photo-1534158914592-062992fbe900?auto=format&fit=crop&w=800&q=90',
            'url' => route('products.index', ['category' => 'tennis']),
        ],
        'billiard' => [
            'title' => __("messages.other_billiard_title"),
            'text' => __("messages.other_billiard_text"),
            'fallback' => 'https://images.unsplash.com/photo-1533236897111-3e94666b2edf?auto=format&fit=crop&w=800&q=90',
            'url' => route('products.index', ['category' => 'billiard']),
        ],
        'basketball' => [
            'title' => __("messages.other_basketball_title"),
            'text' => __("messages.other_basketball_text"),
            'fallback' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&w=800&q=90',
            'url' => route('products.index', ['category' => 'basketball']),
        ],
    ];
@endphp

<div class="other-grid">
@foreach($otherData as $key => $data)
    @php
        $selectedProduct = $otherCategories->get($key)?->product;

        $otherImage = $selectedProduct?->image
            ? (str_starts_with($selectedProduct->image, 'http') ? $selectedProduct->image : asset('storage/' . $selectedProduct->image))
            : $data['fallback'];

        $otherUrl = $selectedProduct?->slug ? '/product/' . $selectedProduct->slug : $data['url'];
    @endphp

    <div class="other" style="background-image:url('{{ $otherImage }}')">
        <h3>{{ $data['title'] }}</h3>
        <p>{{ $data['text'] }}</p>
        <a href="{{ $otherUrl }}" class="btn btn-red">{{ __("messages.other_view") }}</a>
    </div>
@endforeach
</div>
</div>
</section>



<!-- MDHOME Fitness Journal Section -->
@if(isset($latestNews) && $latestNews->count())
<section class="md-fitness-journal-section">
    <div class="md-journal-head">
        <span class="md-journal-kicker">{{ __("messages.journal_kicker") }}</span>
        <h2>{{ __("messages.journal_title") }}</h2>
        <p>{{ __("messages.journal_text") }}</p>
    </div>

    <div class="md-journal-grid">
        @foreach($latestNews->take(3) as $index => $item)
            @php
                $jImg = $item->image
                    ? (str_starts_with($item->image, 'http') ? $item->image : asset('storage/'.$item->image))
                    : 'https://images.unsplash.com/photo-1571019613914-85f342c6a11e?auto=format&fit=crop&w=1200&q=90';
            @endphp

            <article class="md-journal-card {{ $index === 0 ? 'md-journal-featured' : '' }}">
                <div class="md-journal-img" style="background-image:url('{{ $jImg }}')"></div>
                <div class="md-journal-content">
                    <span>{{ $item->is_featured ? 'FEATURED' : 'MDHOME JOURNAL' }}</span>
                    <h3>{{ $item->localized_title }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($item->localized_excerpt ?: $item->localized_content, 115) }}</p>
                    <a href="{{ route('news.show', $item->slug) }}">{{ __("messages.journal_card_link") }}</a>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif

<style>
.md-fitness-journal-section{
    max-width:1180px;
    margin:90px auto 60px;
    padding:44px;
    border-radius:36px;
    background:
        radial-gradient(circle at top left,rgba(0,212,255,.24),transparent 34%),
        linear-gradient(135deg,#050b12,#07111c 48%,#020409);
    border:1px solid rgba(255,255,255,.1);
    box-shadow:0 30px 100px rgba(0,0,0,.45);
    color:#fff;
}
.md-journal-head{
    max-width:720px;
    margin-bottom:30px;
}
.md-journal-kicker{
    display:inline-flex;
    padding:9px 14px;
    border-radius:999px;
    background:rgba(0,212,255,.12);
    border:1px solid rgba(0,212,255,.28);
    color:#69e7ff;
    font-size:12px;
    font-weight:1000;
    letter-spacing:.08em;
}
.md-journal-head h2{
    margin:18px 0 10px;
    font-size:42px;
    line-height:1.05;
    font-weight:1000;
}
.md-journal-head p{
    margin:0;
    color:rgba(255,255,255,.68);
    font-size:16px;
}
.md-journal-grid{
    display:grid;
    grid-template-columns:1.25fr 1fr 1fr;
    gap:18px;
}
.md-journal-card{
    position:relative;
    min-height:360px;
    overflow:hidden;
    border-radius:28px;
    background:#08111a;
    border:1px solid rgba(255,255,255,.1);
    box-shadow:0 20px 50px rgba(0,0,0,.28);
}
.md-journal-featured{
    min-height:410px;
}
.md-journal-img{
    position:absolute;
    inset:0;
    background-size:cover;
    background-position:center;
    transform:scale(1.02);
    transition:.45s ease;
}
.md-journal-card:hover .md-journal-img{
    transform:scale(1.09);
}
.md-journal-card:after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(to top,rgba(0,0,0,.92),rgba(0,0,0,.35),transparent);
}
.md-journal-content{
    position:absolute;
    z-index:2;
    left:22px;
    right:22px;
    bottom:22px;
}
.md-journal-content span{
    display:inline-flex;
    margin-bottom:10px;
    padding:7px 11px;
    border-radius:999px;
    background:rgba(255,255,255,.14);
    color:#8eefff;
    font-size:12px;
    font-weight:900;
}
.md-journal-content h3{
    margin:0 0 10px;
    font-size:24px;
    line-height:1.12;
    font-weight:1000;
}
.md-journal-content p{
    margin:0 0 18px;
    color:rgba(255,255,255,.7);
    font-size:14px;
    line-height:1.45;
}
.md-journal-content a{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    height:42px;
    padding:0 16px;
    border-radius:15px;
    background:linear-gradient(135deg,#00d4ff,#0066ff);
    color:#fff;
    text-decoration:none;
    font-weight:1000;
    box-shadow:0 12px 30px rgba(0,102,255,.35);
}
@media(max-width:900px){
    .md-fitness-journal-section{
        display:none;
    }
}
</style>
<!-- /MDHOME Fitness Journal Section -->


<footer id="contact">
<div class="container footer-grid">
<div><h3>MDHOME</h3><p>{{ __("messages.footer_about") }}</p></div>
<div><h3>{{ __("messages.footer_categories") }}</h3><a href="{{ route('products.index', ['category' => 'treadmills']) }}">{{ __("messages.footer_treadmills") }}</a><br><a href="{{ route('products.index', ['category' => 'massage']) }}">{{ __("messages.footer_massagers") }}</a><br><a href="{{ route('products.index', ['category' => 'billiard']) }}">{{ __("messages.footer_billiards") }}</a></div>
<div><h3>{{ __("messages.footer_info") }}</h3><a href="#" class="js-open-contact">{{ __("messages.footer_delivery") }}</a><br><a href="#" class="js-open-contact">{{ __("messages.footer_warranty") }}</a><br><a href="#installment">{{ __("messages.footer_installment") }}</a></div>
<div><h3>{{ __("messages.footer_contact") }}</h3><p>+995 551 39 99 78</p><p>+995 555 33 14 93</p><p>info@mdshop.ge</p></div>
</div>
<div class="container copy">© 2026 MDHOME</div>




</footer>

<script>
function toggleTheme(){
document.body.classList.toggle('light');
document.getElementById('themeIcon').innerText = document.body.classList.contains('light') ? '🌙' : '☀';
}

function calcCalories(){
let weight=Number(document.getElementById('weight').value);
let speed=Number(document.getElementById('speed').value);
let minutes=Number(document.getElementById('minutes').value);
let met=3.8;
if(speed>=6)met=5;
if(speed>=8)met=8.3;
if(speed>=10)met=10;
let cal=Math.round((met*3.5*weight/200)*minutes);
document.getElementById('calories').innerText=cal;
}
calcCalories();

let selectedBank='tbc';
function setBank(bank){
selectedBank=bank;
document.querySelectorAll('.bank-tab').forEach(btn=>btn.classList.remove('active'));
document.querySelector('.bank-tab.'+bank).classList.add('active');
let name='TBC {{ __('messages.installment_word') }}';
if(bank==='bog') name='BOG';
if(bank==='credo') name='CREDO {{ __('messages.installment_word') }}';
document.getElementById('bankName').innerText=name;
loanCalcPro();
}
function loanCalcPro(){
let price=Number(document.getElementById('loanPrice').value);
let months=Number(document.getElementById('loanMonths').value);
let monthly=Math.ceil(price/months);
document.getElementById('loanMonthly').innerText=monthly+'₾';
}
loanCalcPro();
</script>








<script>
document.addEventListener("DOMContentLoaded", function(){
    const center = document.querySelector(".orbit-center");
    if(!center) return;

    const banks = [
        {cls:"bank-tbc", name:"TBC", price:"79₾ / თვეში", term:"24 თვემდე"},
        {cls:"bank-bog", name:"BOG", price:"82₾ / თვეში", term:"24 თვემდე"},
        {cls:"bank-credo", name:"CREDO", price:"76₾ / თვეში", term:"24 თვემდე"}
    ];

    let index = 0;

    function renderBank(){
        const b = banks[index];

        center.classList.remove("bank-tbc","bank-bog","bank-credo");
        center.classList.add(b.cls);

        center.innerHTML = `
            <small>განვადება ხელმისაწვდომია</small>
            <b>${b.name}</b>
            <strong style="position:relative;z-index:2;display:block;margin-top:7px;font-size:25px;font-weight:1000;">${b.price}</strong>
            <span>${b.term}</span>
        `;
    }

    renderBank();

    setInterval(function(){
        index = (index + 1) % banks.length;
        renderBank();
    }, 5000);
});
</script>


<script>
document.addEventListener("DOMContentLoaded", function(){
    const center = document.querySelector(".orbit-center");
    if(!center) return;

    const banks = [
        {cls:"bank-tbc", name:"TBC", price:"79₾", term:"24 თვემდე"},
        {cls:"bank-bog", name:"BOG", price:"82₾", term:"24 თვემდე"},
        {cls:"bank-credo", name:"CREDO", price:"76₾", term:"24 თვემდე"}
    ];

    let index = 0;

    function renderBank(){
        const b = banks[index];

        center.classList.remove("bank-tbc","bank-bog","bank-credo");
        center.classList.add(b.cls);

        center.innerHTML = `
            <small>განვადება</small>
            <b>${b.name}</b>
            <strong>${b.price}</strong>
            <span>თვეში • ${b.term}</span>
        `;
    }

    renderBank();

    setInterval(function(){
        index = (index + 1) % banks.length;
        renderBank();
    }, 5000);
});
</script>


<script>
/* CATEGORY EXPERIENCE SLIDER JS */
document.addEventListener("DOMContentLoaded", function(){
    const slider = document.getElementById("categorySlider");
    if(!slider) return;

    const slides = Array.from(slider.children).filter(el => el.classList.contains("cat-slide"));
    const dots = Array.from(slider.querySelectorAll(".cat-dot"));
    const next = document.getElementById("catNext");
    const prev = document.getElementById("catPrev");
    let current = 0;

    function showSlide(i){
        current = (i + slides.length) % slides.length;
        slides.forEach((s, index) => s.classList.toggle("active", index === current));
        dots.forEach((d, index) => d.classList.toggle("active", index === current));
    }

    dots.forEach(dot => {
        dot.addEventListener("click", () => showSlide(parseInt(dot.dataset.slide)));
    });

    next.addEventListener("click", () => showSlide(current + 1));
    prev.addEventListener("click", () => showSlide(current - 1));

    setInterval(() => showSlide(current + 1), 9000);

    const bank = document.getElementById("catBankCenter");
    const banks = [
        {cls:"cs-bank-tbc", name:"TBC", price:"79₾"},
        {cls:"cs-bank-bog", name:"BOG", price:"82₾"},
        {cls:"cs-bank-credo", name:"CREDO", price:"76₾"}
    ];
    let bankIndex = 0;

    function renderBank(){
        if(!bank) return;
        const b = banks[bankIndex];
        bank.classList.remove("cs-bank-tbc","cs-bank-bog","cs-bank-credo");
        bank.classList.add(b.cls);
        bank.innerHTML = `
            <small>{{ __("messages.slide1_installment") }}</small>
            <b>${b.name}</b>
            <strong>${b.price}</strong>
            <span>{{ __("messages.slide1_installment_period") }}</span>
        `;
    }

    renderBank();
    setInterval(function(){
        bankIndex = (bankIndex + 1) % banks.length;
        renderBank();
    }, 5000);
});
</script>






<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('a[href*="/lang/"]').forEach(function(link){
        link.addEventListener('click', function(){
            document.documentElement.classList.add('md-lang-changing');
        });
    });
});
</script>






<script>
document.addEventListener("DOMContentLoaded", function(){
    const drop = document.querySelector(".menu-drop");
    const btn = document.querySelector(".menu-drop-btn");
    if(!drop || !btn) return;

    btn.addEventListener("click", function(e){
        e.preventDefault();
        e.stopPropagation();
        drop.classList.toggle("open");
    });

    document.addEventListener("click", function(e){
        if(!drop.contains(e.target)){
            drop.classList.remove("open");
        }
    });
});
</script>


<div class="md-contact-modal" id="mdContactModal">
    <div class="md-contact-card">
        <button class="md-contact-close" id="closeContactModal" type="button">×</button>

        <span class="md-contact-kicker">MDHOME CONTACT</span>
        <h2>კონტაქტი</h2>
        <p>დაგვიკავშირდით კონსულტაციისთვის, შეკვეთისთვის ან განვადების პირობების გასაგებად.</p>

        <div class="md-contact-list">
            <div class="md-contact-item">
                <div class="md-contact-ico">✉</div>
                <div>
                    <small>ელ-ფოსტა</small>
                    <a href="mailto:info@mdhome.ge">info@mdhome.ge</a>
                </div>
            </div>

            <div class="md-contact-item">
                <div class="md-contact-ico">☎</div>
                <div>
                    <small>ტელეფონი</small>
                    <a href="tel:+995551399978">+995 551 39 99 78</a>
                    <a href="tel:+995555331493">+995 555 33 14 93</a>
                </div>
            </div>

            <div class="md-contact-item">
                <div class="md-contact-ico">⌖</div>
                <div>
                    <small>ლოკაცია</small>
                    <b>ქინძმარაულის #15</b>
                </div>
            </div>
        </div>

        <div class="md-contact-actions">
            <a class="md-contact-btn red" href="tel:+995551399978">დარეკვა</a>
            <a class="md-contact-btn dark" href="mailto:info@mdhome.ge">ელ-ფოსტა</a>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function(){
    const openBtns = document.querySelectorAll(".js-open-contact");
    const modal = document.getElementById("mdContactModal");
    const closeBtn = document.getElementById("closeContactModal");

    if(!openBtns.length || !modal || !closeBtn) return;

    openBtns.forEach(function(openBtn){
        openBtn.addEventListener("click", function(e){
            e.preventDefault();
            modal.classList.add("active");
            document.body.style.overflow = "hidden";
        });
    });

    closeBtn.addEventListener("click", function(){
        modal.classList.remove("active");
        document.body.style.overflow = "";
    });

    modal.addEventListener("click", function(e){
        if(e.target === modal){
            modal.classList.remove("active");
            document.body.style.overflow = "";
        }
    });

    document.addEventListener("keydown", function(e){
        if(e.key === "Escape"){
            modal.classList.remove("active");
            document.body.style.overflow = "";
        }
    });
});
</script>


@include('partials.auto-translate')


</body>
</html>

