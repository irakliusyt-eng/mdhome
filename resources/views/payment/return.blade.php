<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>გადახდის სტატუსი | MDHOME</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:#030506;color:#fff;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
.box{max-width:460px;width:100%;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:28px;padding:40px 32px;text-align:center}
.icon{font-size:52px;margin-bottom:16px}
h1{font-size:24px;margin:0 0 12px}
p{color:rgba(255,255,255,.7);line-height:1.6;margin:0 0 24px}
a.btn{display:inline-block;padding:14px 28px;border-radius:999px;background:#fff;color:#111;font-weight:700;text-decoration:none}
</style>
</head>
<body>
@php
    $status = $status ?? null;
@endphp
<div class="box">
    @if(in_array($status, ['approved', 'completed'], true))
        <div class="icon">✅</div>
        <h1>გადახდა წარმატებით შესრულდა</h1>
        <p>
            @if($orderId)
                თქვენი შეკვეთა #{{ $orderId }} დადასტურებულია. მალე დაგიკავშირდებით.
            @else
                თქვენი გადახდა დადასტურებულია. მალე დაგიკავშირდებით.
            @endif
        </p>
    @elseif(in_array($status, ['declined', 'expired', 'reversed', 'rejected'], true))
        <div class="icon">❌</div>
        <h1>გადახდა ვერ შესრულდა</h1>
        <p>სცადეთ ხელახლა ან დაგვიკავშირდით: <a href="tel:500059926" style="color:#fff">500 05 99 26</a></p>
    @else
        <div class="icon">⏳</div>
        <h1>გადახდა მუშავდება</h1>
        <p>რამდენიმე წუთში მიიღებთ დადასტურებას. თუ სტატუსი არ განახლდა, დაგვიკავშირდით.</p>
    @endif
    <a class="btn" href="/">მთავარ გვერდზე დაბრუნება</a>
</div>
</body>
</html>
