<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $news->localized_title }} — MDHOME</title>
    <meta name="description" content="{{ $news->localized_excerpt }}">
    <style>
        :root{--bg:#050505;--card:#101010;--line:#222;--text:#fff;--muted:#9b9b9b;--red:#ff1744;--red2:#ff5a1f}
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:-apple-system,BlinkMacSystemFont,"Inter",Arial,sans-serif;background:radial-gradient(circle at top right,rgba(255,23,68,.22),transparent 34%),#050505;color:var(--text)}
        a{text-decoration:none;color:inherit}
        .wrap{max-width:1120px;margin:0 auto;padding:28px 20px 70px}
        .top{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px}
        .brand{font-size:25px;font-weight:1000;letter-spacing:-1px}
        .back{padding:12px 16px;border-radius:999px;background:#141414;border:1px solid var(--line);color:#ddd;font-weight:900}
        .hero{border-radius:42px;overflow:hidden;border:1px solid rgba(255,255,255,.1);background:#101010;box-shadow:0 30px 100px rgba(0,0,0,.42)}
        .image{height:520px;background-size:cover;background-position:center;position:relative}
        .image:after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.95),rgba(0,0,0,.25),transparent)}
        .hero-content{position:relative;margin-top:-190px;padding:0 38px 38px;z-index:2}
        .badge{display:inline-flex;padding:9px 13px;border-radius:999px;background:linear-gradient(135deg,var(--red),var(--red2));font-size:12px;font-weight:1000;margin-bottom:16px}
        h1{font-size:54px;line-height:.98;letter-spacing:-2.5px;max-width:850px}
        .date{margin-top:16px;color:#78eaff;font-weight:900}
        .excerpt{margin-top:18px;max-width:760px;color:#ddd;font-size:18px;line-height:1.6}
        .content{margin-top:28px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.09);border-radius:32px;padding:34px;color:#e8e8e8;font-size:18px;line-height:1.8;white-space:pre-line}
        .latest{margin-top:34px}
        .latest h2{font-size:32px;margin-bottom:18px}
        .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
        .card{background:#101010;border:1px solid var(--line);border-radius:26px;overflow:hidden}
        .card-img{height:160px;background-size:cover;background-position:center}
        .card-body{padding:18px}
        .card h3{font-size:18px;line-height:1.2}
        .card p{margin-top:8px;color:var(--muted);font-size:13px;line-height:1.45}
        @media(max-width:768px){
            .wrap{padding:18px 14px 90px}
            .hero{border-radius:32px}
            .image{height:430px}
            .hero-content{margin-top:-170px;padding:0 22px 26px}
            h1{font-size:34px;letter-spacing:-1.2px}
            .excerpt,.content{font-size:15px}
            .content{padding:22px;border-radius:24px}
            .grid{grid-template-columns:1fr}
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="top">
            <a class="brand" href="/">MDHOME</a>
            <a class="back" href="/">{{ __("messages.news_back_home") }}</a>
        </div>

        @php
            $img = $news->image
                ? (str_starts_with($news->image, 'http') ? $news->image : asset('storage/'.$news->image))
                : 'https://images.unsplash.com/photo-1571019613914-85f342c6a11e?auto=format&fit=crop&w=1400&q=90';
        @endphp

        <article class="hero">
            <div class="image" style="background-image:url('{{ $img }}')"></div>
            <div class="hero-content">
                <span class="badge">{{ $news->is_featured ? __("messages.news_badge_featured") : __("messages.news_badge_journal") }}</span>
                <h1>{{ $news->localized_title }}</h1>
                <div class="date">{{ optional($news->published_at)->format('d.m.Y') }}</div>
                @if($news->localized_excerpt)
                    <div class="excerpt">{{ $news->localized_excerpt }}</div>
                @endif
                <div class="content">{{ $news->localized_content }}</div>
            </div>
        </article>

        @if($latestNews->count())
            <section class="latest">
                <h2>{{ __("messages.news_latest_title") }}</h2>
                <div class="grid">
                    @foreach($latestNews as $item)
                        @php
                            $itemImg = $item->image
                                ? (str_starts_with($item->image, 'http') ? $item->image : asset('storage/'.$item->image))
                                : 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=900&q=90';
                        @endphp
                        <a class="card" href="{{ route('news.show', $item->slug) }}">
                            <div class="card-img" style="background-image:url('{{ $itemImg }}')"></div>
                            <div class="card-body">
                                <h3>{{ $item->localized_title }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit($item->localized_excerpt ?: $item->localized_content, 90) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</body>
</html>
