@extends('mdadmin.layout')

@section('content')
<div class="top">
    <h1>{{ $mode === 'create' ? 'ახალი პროდუქტი' : 'პროდუქტის რედაქტირება' }}</h1>
    <a class="btn ghost" href="{{ route('mdadmin.products.index') }}">← უკან</a>
</div>

@if($errors->any())
    <div class="alert">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="POST"
      enctype="multipart/form-data"
      action="{{ $mode === 'create' ? route('mdadmin.products.store') : route('mdadmin.products.update', $product) }}">

    @csrf

    @if($mode === 'edit')
        @method('PUT')
    @endif

    <div class="grid">
        <div>
            <label>პროდუქტის სახელი</label>
            <input name="name" value="{{ old('name', $product->name) }}" required>
        </div>

        <div>
            <label>Slug</label>
            <input name="slug" value="{{ old('slug', $product->slug) }}" placeholder="თუ ცარიელია, ავტომატურად შეიქმნება">
        </div>

        <div>
            <label>კატეგორია</label>
            <select name="category_key">
                <option value="">აირჩიე კატეგორია</option>
                <option value="treadmills" {{ old('category_key', $product->category_key) === 'treadmills' ? 'selected' : '' }}>სარბენი ბილიკები</option>
                <option value="exercise_bikes" {{ old('category_key', $product->category_key) === 'exercise_bikes' ? 'selected' : '' }}>ველოტრენაჟორები</option>
                <option value="massage" {{ old('category_key', $product->category_key) === 'massage' ? 'selected' : '' }}>მასაჟორები</option>
                <option value="game_room" {{ old('category_key', $product->category_key) === 'game_room' ? 'selected' : '' }}>Game Room</option>
                <option value="accessories" {{ old('category_key', $product->category_key) === 'accessories' ? 'selected' : '' }}>აქსესუარები</option>
            </select>
        </div>

        <div>
            <label>ფასი</label>
            <input name="price" value="{{ old('price', $product->price) }}" placeholder="2500₾">
        </div>

        <div>
            <label>თვეში</label>
            <input name="monthly_price" value="{{ old('monthly_price', $product->monthly_price) }}" placeholder="80₾">
        </div>

        <div>
            <label>TBC თვეში</label>
            <input name="tbc_monthly" value="{{ old('tbc_monthly', $product->tbc_monthly) }}">
        </div>

        <div>
            <label>BOG თვეში</label>
            <input name="bog_monthly" value="{{ old('bog_monthly', $product->bog_monthly) }}">
        </div>

        <div>
            <label>Credo თვეში</label>
            <input name="credo_monthly" value="{{ old('credo_monthly', $product->credo_monthly) }}">
        </div>

        <div>
            <label>Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}">
        </div>
    </div>

    <div style="margin-top:18px">
        <label>მთავარი ფოტო</label>
        <input type="file" name="image_file" accept="image/*">

        @if($product->image)
            <div style="margin-top:12px">
                <img src="{{ asset('storage/'.$product->image) }}" style="width:180px;height:120px;object-fit:cover;border-radius:16px;">
            </div>
        @endif
    </div>

    <div style="margin-top:18px">
        <label>Gallery ფოტოები / ლინკები</label>
        <textarea name="gallery" rows="5" placeholder="ერთი ფოტო ერთ ხაზზე">{{ old('gallery', is_array($product->gallery) ? implode("\n", $product->gallery) : '') }}</textarea>
    </div>

    <div style="margin-top:18px">
        <label>Gallery ფოტოების ატვირთვა</label>
        <input type="file" name="gallery_files[]" accept="image/*" multiple>

        @if(is_array($product->gallery) && count($product->gallery))
            <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:12px">
                @foreach($product->gallery as $g)
                    <img src="{{ str_starts_with($g, 'http') ? $g : asset('storage/'.$g) }}" style="width:110px;height:80px;object-fit:cover;border-radius:14px;">
                @endforeach
            </div>
        @endif
    </div>

    <div style="margin-top:18px">
        <label>მოკლე აღწერა</label>
        <textarea name="short_description" rows="4">{{ old('short_description', $product->short_description) }}</textarea>
    </div>

    <div style="margin-top:18px">
        <label>სრული აღწერა</label>
        <textarea name="description" rows="8">{{ old('description', $product->description) }}</textarea>
    </div>

    <div style="margin-top:18px">
        <label>მახასიათებლები</label>
        <textarea name="specs" rows="7" placeholder="სიჩქარე: 20 კმ/სთ&#10;დახრა: 15%&#10;წონა: 150 კგ">{{ old('specs', is_array($product->specs) ? collect($product->specs)->map(fn($v, $k) => is_string($k) ? $k.': '.$v : $v)->implode("\n") : '') }}</textarea>
    </div>


    <div style="margin-top:28px;padding:22px;border-radius:26px;background:rgba(255,23,68,.07);border:1px solid rgba(255,23,68,.18);">
        <h2 style="margin:0 0 16px;font-size:24px;">🚀 Landing Builder</h2>

        <label style="display:flex;gap:8px;align-items:center;margin-bottom:18px;">
            <input type="checkbox" name="landing_enabled" value="1" {{ old('landing_enabled', $product->landing_enabled) ? 'checked' : '' }}>
            Enable Landing Page
        </label>

        <div class="grid">
            <div>
                <label>Landing Template</label>
                <select name="landing_template">
                    <option value="premium" {{ old('landing_template', $product->landing_template) === 'premium' ? 'selected' : '' }}>Premium</option>
                    <option value="sport" {{ old('landing_template', $product->landing_template) === 'sport' ? 'selected' : '' }}>Sport</option>
                    <option value="spa" {{ old('landing_template', $product->landing_template) === 'spa' ? 'selected' : '' }}>Spa</option>
                    <option value="metal" {{ old('landing_template', $product->landing_template) === 'metal' ? 'selected' : '' }}>Metal Detector</option>
                    <option value="game" {{ old('landing_template', $product->landing_template) === 'game' ? 'selected' : '' }}>Game Room</option>
                </select>
            </div>

            <div>
                <label>Landing CTA Text</label>
                <input name="landing_cta_text" value="{{ old('landing_cta_text', $product->landing_cta_text) }}" placeholder="შეუკვეთე ახლა">
            </div>
        </div>

        <div style="margin-top:18px">
            <label>Landing Title</label>
            <input name="landing_title" value="{{ old('landing_title', $product->landing_title) }}" placeholder="მაგ: იპოვე მეტი სიღრმეში">
        </div>

        <div style="margin-top:18px">
            <label>Landing Subtitle</label>
            <textarea name="landing_subtitle" rows="4" placeholder="მოკლე გაყიდვადი აღწერა">{{ old('landing_subtitle', $product->landing_subtitle) }}</textarea>
        </div>

        <div style="margin-top:18px">
            <label>Landing Hero Image URL</label>
            <input name="landing_hero_image" value="{{ old('landing_hero_image', $product->landing_hero_image) }}" placeholder="https://...">
        </div>

        <div class="grid" style="margin-top:18px">
            <div>
                <label>Badge 1</label>
                <input name="landing_badge_1" value="{{ old('landing_badge_1', $product->landing_badge_1) }}" placeholder="Deep Search">
            </div>
            <div>
                <label>Badge 2</label>
                <input name="landing_badge_2" value="{{ old('landing_badge_2', $product->landing_badge_2) }}" placeholder="Fast Signal">
            </div>
            <div>
                <label>Badge 3</label>
                <input name="landing_badge_3" value="{{ old('landing_badge_3', $product->landing_badge_3) }}" placeholder="24 თვემდე">
            </div>
        </div>
    </div>

    <div style="display:flex;gap:22px;margin-top:18px;align-items:center;">
        <label style="display:flex;gap:8px;align-items:center;">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
            Featured
        </label>

        <label style="display:flex;gap:8px;align-items:center;">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->exists ? $product->is_active : true) ? 'checked' : '' }}>
            Active
        </label>
    </div>

    <div style="margin-top:24px">
        <button class="btn" type="submit">
            {{ $mode === 'create' ? 'პროდუქტის დამატება' : 'შენახვა' }}
        </button>
    </div>
</form>
@endsection
