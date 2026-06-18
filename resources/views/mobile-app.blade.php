<div class="xapp">
    <div class="xapp-shell">

        <div class="xapp-stories">
            <button class="xstory" data-title="X6 Pro" data-price="79₾ / თვეში" data-img="https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1200&q=90" data-link="/product/x6-pro">
                <img src="https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=300&q=85">
                <span>X6 Pro</span>
            </button>
            <button class="xstory" data-title="X3 Home" data-price="69₾ / თვეში" data-img="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=90" data-link="/product/x3-home">
                <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=300&q=85">
                <span>X3 Home</span>
            </button>
            <button class="xstory" data-title="M1 Compact" data-price="59₾ / თვეში" data-img="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=1200&q=90" data-link="/product/m1">
                <img src="https://images.unsplash.com/photo-1517838277536-f5f99be501cd?auto=format&fit=crop&w=300&q=85">
                <span>M1</span>
            </button>
            <button class="xstory" data-title="Massage Chair" data-price="განვადებით" data-img="https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?auto=format&fit=crop&w=1200&q=90" data-link="#other">
                <img src="https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?auto=format&fit=crop&w=300&q=85">
                <span>Massage</span>
            </button>
        </div>

        <section class="xhero">
            <div class="xisland">განვადება 79₾-დან თვეში</div>
            <div class="xhero-content">
                <small>HOME FITNESS COLLECTION</small>
                <h1>შენი პრემიუმ დარბაზი სახლში</h1>
                <p>სარბენი ბილიკები, მასაჟორები და game room პროდუქტები პრემიუმ განვადებით.</p>
                <a href="/product/x6-pro">X6 Pro-ის ნახვა</a>
            </div>
        </section>

        <div class="xtitle">
            <h2>პოპულარული მოდელები</h2>
            <a href="#treadmills">ყველა</a>
        </div>

        <div class="xproducts">
            <a href="/product/x6-pro" class="xproduct" style="--img:url('https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1200&q=90')">
                <small>BESTSELLER</small>
                <div>
                    <h3>X6 Pro</h3>
                    <b>79₾ / თვეში</b>
                    <div class="xproduct-actions"><span>ყიდვა</span><em>განვადება</em></div>
                </div>
            </a>
            <a href="/product/x3-home" class="xproduct" style="--img:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=90')">
                <small>HOME SERIES</small>
                <div>
                    <h3>X3 Home</h3>
                    <b>69₾ / თვეში</b>
                    <div class="xproduct-actions"><span>ყიდვა</span><em>განვადება</em></div>
                </div>
            </a>
        </div>

        <section class="xfinance" id="xfinance">
            <small>PREMIUM INSTALLMENT</small>
            <h2>იყიდე მარტივად</h2>
            <p>აირჩიე ბანკი, ჩაწერე ფასი და ნახე თვიური გადასახადი.</p>

            <div class="xbank-tabs">
                <button type="button" class="xbank active" data-bank="tbc" data-rate="1.18"><strong>TBC</strong><span>ლურჯი განვადება</span></button>
                <button type="button" class="xbank" data-bank="bog" data-rate="1.22"><strong>BOG</strong><span>ნარინჯისფერი</span></button>
                <button type="button" class="xbank" data-bank="credo" data-rate="1.26"><strong>Credo</strong><span>იისფერი</span></button>
            </div>

            <div class="xloan-box tbc" id="xLoanBox">
                <div class="xloan-fields">
                    <label><span>ფასი</span><input type="number" id="xLoanPrice" value="1899"></label>
                    <label><span>თვე</span>
                        <select id="xLoanMonths">
                            <option value="12">12</option>
                            <option value="18">18</option>
                            <option value="24" selected>24</option>
                            <option value="36">36</option>
                        </select>
                    </label>
                </div>

                <div class="xloan-result">
                    <span>თვეში</span>
                    <b id="xLoanMonthly">0₾</b>
                    <small id="xLoanBank">TBC განვადება</small>
                </div>
            </div>
        </section>

    </div>

    <nav class="xapp-nav">
        <a href="#" class="active">⌂<span>მთავარი</span></a>
        <a href="#treadmills">□<span>პროდუქტები</span></a>
        <a href="#installment">▣<span>განვადება</span></a>
        <a href="#contact">○<span>კონტაქტი</span></a>
    </nav>
</div>

<style>
.xapp{display:none}

@media(max-width:768px){
    body{background:#02070b!important;overflow-x:hidden!important}
    body > header, body > section, body > footer{display:none!important}

    .xapp{display:block!important;min-height:100vh;color:#fff;font-family:-apple-system,BlinkMacSystemFont,"Inter",Arial,sans-serif;background:radial-gradient(circle at 20% -10%,rgba(0,212,255,.28),transparent 32%),linear-gradient(180deg,#061018,#010305)}
    .xapp-shell{padding:14px 16px 108px}

    .xapp-stories{display:flex;gap:14px;overflow-x:auto;padding:6px 0 20px;scrollbar-width:none}
    .xapp-stories::-webkit-scrollbar,.xproducts::-webkit-scrollbar{display:none}
    .xstory{flex:0 0 auto;width:76px;border:0;background:none;color:#fff;text-align:center;padding:0}
    .xstory img{width:72px;height:72px;border-radius:50%;object-fit:cover;padding:3px;background:linear-gradient(#02070b,#02070b) padding-box,linear-gradient(135deg,#fff,#00d4ff,#0066ff) border-box;border:2px solid transparent}
    .xstory span{display:block;margin-top:7px;font-size:11px;font-weight:900;color:rgba(255,255,255,.7)}

    .xhero{min-height:500px;border-radius:42px;padding:20px;display:flex;flex-direction:column;justify-content:space-between;background:linear-gradient(180deg,rgba(0,0,0,.05),rgba(0,0,0,.96)),url('https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1200&q=90') center/cover;border:1px solid rgba(0,212,255,.18);box-shadow:0 40px 110px rgba(0,0,0,.6)}
    .xisland{width:max-content;margin:0 auto;padding:10px 16px;border-radius:999px;background:rgba(0,212,255,.13);border:1px solid rgba(0,212,255,.22);font-size:12px;font-weight:900}
    .xhero-content small{display:inline-flex;padding:9px 13px;border-radius:999px;background:rgba(0,212,255,.13);font-size:11px;font-weight:900;margin-bottom:14px}
    .xhero h1{font-size:44px;line-height:.9;letter-spacing:-2.4px;margin:0;color:#fff}
    .xhero p{color:rgba(255,255,255,.72);line-height:1.55;font-size:15px;margin:16px 0 20px}
    .xhero a{height:56px;border-radius:999px;background:linear-gradient(135deg,#e9fbff,#7de8ff);color:#031018;display:flex;align-items:center;justify-content:center;font-weight:900;text-decoration:none}

    .xtitle{display:flex;align-items:end;justify-content:space-between;margin:26px 0 14px}
    .xtitle h2{margin:0;font-size:27px;letter-spacing:-1px}
    .xtitle a{color:#7de8ff;font-size:12px;font-weight:900}

    .xproducts{display:flex;gap:14px;overflow-x:auto;margin:0 -16px 28px;padding:0 16px 8px;scroll-snap-type:x mandatory}
    .xproduct{min-width:84%;height:285px;border-radius:36px;padding:18px;display:flex;flex-direction:column;justify-content:space-between;background:linear-gradient(180deg,rgba(0,0,0,.08),rgba(0,0,0,.94)),var(--img) center/cover;color:#fff;text-decoration:none;border:1px solid rgba(0,212,255,.16);scroll-snap-align:center}
    .xproduct small{width:max-content;padding:8px 12px;border-radius:999px;background:rgba(0,212,255,.13);font-size:11px;font-weight:900}
    .xproduct h3{font-size:34px;margin:0 0 8px;letter-spacing:-1.5px}
    .xproduct b{font-size:22px}
    .xproduct-actions{display:grid;grid-template-columns:1fr 1fr;gap:9px;margin-top:13px}
    .xproduct-actions span,.xproduct-actions em{height:42px;border-radius:999px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:900;font-style:normal}
    .xproduct-actions span{background:#fff;color:#061018}
    .xproduct-actions em{background:rgba(0,212,255,.16);color:#dffbff;border:1px solid rgba(0,212,255,.24)}

    .xfinance{border-radius:38px;padding:22px;background:linear-gradient(145deg,rgba(0,212,255,.09),rgba(255,255,255,.035));border:1px solid rgba(0,212,255,.16);overflow:hidden}
    .xfinance>small{color:#7de8ff;font-size:11px;font-weight:900;letter-spacing:.9px}
    .xfinance h2{font-size:31px;line-height:1;letter-spacing:-1.6px;margin:9px 0 10px}
    .xfinance p{color:rgba(255,255,255,.62);font-size:13px;line-height:1.5;margin:0 0 18px}

    .xbank-tabs{display:grid;gap:10px;margin-bottom:16px}
    .xbank{height:64px;border-radius:24px;border:1px solid rgba(255,255,255,.1);background:rgba(255,255,255,.07);color:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 16px}
    .xbank strong{font-size:24px}
    .xbank span{font-size:12px;font-weight:900;opacity:.72}
    .xbank.active[data-bank=tbc]{background:linear-gradient(135deg,#003b82,#00a3e0)}
    .xbank.active[data-bank=bog]{background:linear-gradient(135deg,#b63a00,#ff671f)}
    .xbank.active[data-bank=credo]{background:linear-gradient(135deg,#4b0b75,#8e24aa)}

    .xloan-box{border-radius:30px;padding:14px;border:1px solid rgba(255,255,255,.1)}
    .xloan-box.tbc{background:radial-gradient(circle at 85% 8%,rgba(0,163,224,.30),transparent 35%),linear-gradient(135deg,#061827,#061019)}
    .xloan-box.bog{background:radial-gradient(circle at 85% 8%,rgba(255,103,31,.32),transparent 35%),linear-gradient(135deg,#241006,#090807)}
    .xloan-box.credo{background:radial-gradient(circle at 85% 8%,rgba(142,36,170,.34),transparent 35%),linear-gradient(135deg,#1c0828,#09070d)}
    .xloan-fields{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px}
    .xloan-fields label{padding:13px;border-radius:23px;background:rgba(255,255,255,.075);border:1px solid rgba(255,255,255,.09)}
    .xloan-fields span{display:block;margin-bottom:8px;color:rgba(255,255,255,.6);font-size:11px;font-weight:900}
    .xloan-fields input,.xloan-fields select{width:100%;height:44px;border-radius:16px;border:1px solid rgba(255,255,255,.13);background:rgba(0,0,0,.3);color:#fff;font-size:15px;font-weight:900;text-align:center}

    .xloan-result{min-height:178px;border-radius:28px;background:rgba(0,0,0,.24);border:1px solid rgba(255,255,255,.1);display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center}
    .xloan-result span{color:rgba(255,255,255,.58);font-size:12px;font-weight:900;margin-bottom:8px}
    .xloan-result b{font-size:72px;line-height:1;letter-spacing:-3px;color:#fff}
    .xloan-result small{margin-top:10px;color:rgba(255,255,255,.66);font-size:14px;font-weight:900}

    .xapp-nav{position:fixed;left:12px;right:12px;bottom:8px;height:76px;z-index:99999;border-radius:30px;background:rgba(4,12,18,.88);border:1px solid rgba(0,212,255,.16);backdrop-filter:blur(28px);display:flex;align-items:center;justify-content:space-around}
    .xapp-nav a{color:#85858f;font-size:19px;font-weight:900;text-decoration:none;display:flex;flex-direction:column;align-items:center;gap:5px;min-width:68px}
    .xapp-nav a span{font-size:10px}
    .xapp-nav a.active{color:#fff}
}

@media(max-width:768px){

    .xloan-fields select{
        height:52px !important;
        line-height:52px !important;
        padding:0 18px !important;
        font-size:22px !important;
        font-weight:900 !important;
        display:block !important;
        appearance:auto !important;
        text-align:center !important;
    }

    .xloan-fields input{
        height:52px !important;
        line-height:52px !important;
        font-size:22px !important;
        font-weight:900 !important;
    }

    .xloan-fields label{
        display:flex !important;
        flex-direction:column !important;
        justify-content:flex-start !important;
    }

    .xloan-fields label span{
        margin-bottom:10px !important;
    }
}

</style>

<script>
document.addEventListener('DOMContentLoaded',function(){
    const banks=[...document.querySelectorAll('.xbank')],price=document.getElementById('xLoanPrice'),months=document.getElementById('xLoanMonths'),monthly=document.getElementById('xLoanMonthly'),bankName=document.getElementById('xLoanBank'),box=document.getElementById('xLoanBox');
    let rate=1.18,name='TBC',key='tbc';
    function calc(){if(!price||!months||!monthly)return;monthly.textContent=Math.ceil((Number(price.value||0)*rate)/Number(months.value||1))+'₾';bankName.textContent=name+' განვადება';box.className='xloan-box '+key}
    banks.forEach(b=>b.onclick=()=>{banks.forEach(x=>x.classList.remove('active'));b.classList.add('active');rate=Number(b.dataset.rate);key=b.dataset.bank;name=b.querySelector('strong').textContent;calc()});
    price&&price.addEventListener('input',calc);months&&months.addEventListener('change',calc);calc();
});
</script>
