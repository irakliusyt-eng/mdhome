@extends('mdadmin.layout')

@section('content')
<div class="top">
    <h1>{{ $mode === 'create' ? 'Landing შექმნა' : 'Landing რედაქტირება' }}</h1>
    <a class="btn ghost" href="{{ route('mdadmin.landings.index') }}">← უკან</a>
</div>

@if($errors->any())
    <div class="alert">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="POST" enctype="multipart/form-data" action="{{ $mode === 'create' ? route('mdadmin.landings.store') : route('mdadmin.landings.update', $item) }}">
    @csrf
    @if($mode === 'edit') @method('PUT') @endif

    <div class="grid">
        <div>
            <label>მიბმული პროდუქტი</label>
            <select name="product_id">
                <option value="">პროდუქტის გარეშე</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id', $item->product_id) == $product->id ? 'selected' : '' }}>
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Template</label>
            <select name="template">
                <option value="premium" {{ old('template', $item->template) === 'premium' ? 'selected' : '' }}>Premium</option>
                <option value="sport" {{ old('template', $item->template) === 'sport' ? 'selected' : '' }}>Sport</option>
                <option value="spa" {{ old('template', $item->template) === 'spa' ? 'selected' : '' }}>Spa</option>
                <option value="metal" {{ old('template', $item->template) === 'metal' ? 'selected' : '' }}>Metal Detector</option>
                <option value="game" {{ old('template', $item->template) === 'game' ? 'selected' : '' }}>Game Room</option>
            </select>
        </div>

        <div>
            <label>სათაური</label>
            <input name="title" value="{{ old('title', $item->title) }}" required>
        </div>

        <div>
            <label>Slug</label>
            <input name="slug" value="{{ old('slug', $item->slug) }}" placeholder="auto თუ ცარიელია">
        </div>
    </div>

    <div style="margin-top:18px">
        <label>Kicker</label>
        <input name="kicker" value="{{ old('kicker', $item->kicker) }}" placeholder="PREMIUM LANDING">
    </div>

    <div style="margin-top:18px">
        <label>Subtitle</label>
        <textarea name="subtitle" rows="4">{{ old('subtitle', $item->subtitle) }}</textarea>
    </div>

    <div style="margin-top:18px">
        <label>Hero Image URL</label>
        <input name="hero_image" value="{{ old('hero_image', $item->hero_image) }}" placeholder="https://...">
    </div>

    <div style="margin-top:18px">
        <label>Hero Image Upload</label>
        <input type="file" name="hero_image_file" accept="image/*">

        @if($item->hero_image)
            <div style="margin-top:12px">
                <img src="{{ str_starts_with($item->hero_image, 'http') ? $item->hero_image : asset('storage/'.$item->hero_image) }}" style="width:190px;height:120px;object-fit:cover;border-radius:16px;">
            </div>
        @endif
    </div>

    <div class="grid" style="margin-top:18px">
        <div>
            <label>Badge 1</label>
            <input name="badge_1" value="{{ old('badge_1', $item->badge_1) }}" placeholder="Deep Search">
        </div>
        <div>
            <label>Badge 2</label>
            <input name="badge_2" value="{{ old('badge_2', $item->badge_2) }}" placeholder="Fast Signal">
        </div>
        <div>
            <label>Badge 3</label>
            <input name="badge_3" value="{{ old('badge_3', $item->badge_3) }}" placeholder="24 თვემდე">
        </div>
    </div>

    <div class="grid" style="margin-top:18px">
        <div>
            <label>CTA Text</label>
            <input name="cta_text" value="{{ old('cta_text', $item->cta_text) }}" placeholder="შეკვეთა">
        </div>

        <div>
            <label>Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
        </div>
    </div>

    <label style="display:flex;gap:8px;margin-top:18px;align-items:center;">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $item->exists ? $item->is_active : true) ? 'checked' : '' }}>
        Active
    </label>

    <div style="margin-top:28px;padding-top:22px;border-top:1px solid rgba(255,255,255,.1);">
        <h2 style="font-size:20px;margin:0 0 16px;">ლიდების ფორმა</h2>

        <label style="display:flex;gap:8px;align-items:center;">
            <input type="checkbox" name="lead_form_enabled" value="1" {{ old('lead_form_enabled', $item->exists ? $item->lead_form_enabled : true) ? 'checked' : '' }}>
            ლიდების ფორმის ჩართვა
        </label>

        <div class="grid" style="margin-top:18px">
            <div>
                <label>ფორმის სათაური</label>
                <input name="lead_form_title" value="{{ old('lead_form_title', $item->lead_form_title) }}" placeholder="{{ \App\Models\LandingPage::DEFAULT_LEAD_FORM_TITLE }}">
            </div>
            <div>
                <label>ღილაკის ტექსტი</label>
                <input name="lead_form_button_text" value="{{ old('lead_form_button_text', $item->lead_form_button_text) }}" placeholder="{{ \App\Models\LandingPage::DEFAULT_LEAD_FORM_BUTTON_TEXT }}">
            </div>
        </div>

        <div style="margin-top:18px">
            <label>მოკლე აღწერა (ჩანს ფორმის ზემოთ)</label>
            <textarea name="lead_form_description" rows="4" placeholder="{{ \App\Models\LandingPage::DEFAULT_LEAD_FORM_DESCRIPTION }}">{{ old('lead_form_description', $item->lead_form_description) }}</textarea>
            <p style="color:rgba(255,255,255,.5);font-size:12.5px;margin-top:6px;">თითო ხაზი ცალკე პუნქტად გამოჩნდება. ცარიელი რომ დატოვო, ნაგულისხმევი ტექსტი გამოჩნდება.</p>
        </div>

        <div style="margin-top:18px">
            <label>წარმატებული გაგზავნის ტექსტი</label>
            <textarea name="lead_form_success_text" rows="2" placeholder="{{ \App\Models\LandingPage::DEFAULT_LEAD_FORM_SUCCESS_TEXT }}">{{ old('lead_form_success_text', $item->lead_form_success_text) }}</textarea>
        </div>
    </div>

    <div style="margin-top:28px;padding-top:22px;border-top:1px solid rgba(255,255,255,.1);">
        <h2 style="font-size:20px;margin:0 0 16px;">შეფასებები</h2>

        <label style="display:flex;gap:8px;align-items:center;">
            <input type="checkbox" name="reviews_enabled" value="1" {{ old('reviews_enabled', $item->exists ? $item->reviews_enabled : false) ? 'checked' : '' }}>
            შეფასებების ბლოკის ჩართვა
        </label>

        <div class="grid" style="margin-top:18px">
            <div>
                <label>ბლოკის სათაური</label>
                <input name="reviews_title" value="{{ old('reviews_title', $item->reviews_title) }}" placeholder="{{ \App\Models\LandingPage::DEFAULT_REVIEWS_TITLE }}">
            </div>
            <div>
                <label>რამდენი შეფასება გამოჩნდეს</label>
                <input type="number" name="reviews_count" min="1" max="12" value="{{ old('reviews_count', $item->reviews_count ?? 6) }}">
            </div>
        </div>

        <div style="margin-top:18px">
            <label>წყარო</label>
            <select name="reviews_source" id="reviewsSource">
                <option value="auto" {{ old('reviews_source', $item->reviews_source ?? 'auto') === 'auto' ? 'selected' : '' }}>ავტომატურად — მიბმული პროდუქტის შეფასებები</option>
                <option value="manual" {{ old('reviews_source', $item->reviews_source ?? 'auto') === 'manual' ? 'selected' : '' }}>ხელით არჩეული შეფასებები</option>
            </select>
        </div>

        <div style="margin-top:18px">
            <label>ხელით არჩევა (გამოიყენება მხოლოდ, თუ ზემოთ არჩეულია „ხელით არჩეული შეფასებები“)</label>

            @php
                $selectedReviewIds = old('reviews_manual_ids', $item->reviews_manual_ids ?? []);
            @endphp

            @if($reviews->isEmpty())
                <p style="color:rgba(255,255,255,.5);margin-top:8px;">შეფასებები ჯერ არ არსებობს. დაამატე <a href="{{ route('mdadmin.reviews.create') }}" style="color:#ff6b83;">Reviews</a> სექციიდან.</p>
            @else
                <div style="margin-top:10px;max-height:340px;overflow-y:auto;border:1px solid rgba(255,255,255,.1);border-radius:14px;padding:6px;">
                    @foreach($reviews as $review)
                        <label style="display:flex;gap:10px;align-items:flex-start;padding:10px;border-radius:10px;cursor:pointer;">
                            <input type="checkbox" name="reviews_manual_ids[]" value="{{ $review->id }}" style="margin-top:3px;" {{ in_array($review->id, $selectedReviewIds) ? 'checked' : '' }}>
                            <span>
                                <span style="display:block;font-weight:900;">
                                    {{ $review->name }}
                                    <span style="color:#ff6b83;">{{ str_repeat('★', max(1, min(5, (int) $review->rating))) }}</span>
                                    @if($review->product)
                                        <span style="font-weight:700;color:rgba(255,255,255,.5);font-size:12px;"> — {{ $review->product->name }}</span>
                                    @else
                                        <span style="font-weight:700;color:rgba(255,255,255,.5);font-size:12px;"> — ზოგადი</span>
                                    @endif
                                </span>
                                <span style="display:block;color:rgba(255,255,255,.6);font-size:13px;margin-top:2px;">{{ \Illuminate\Support\Str::limit($review->comment, 110) }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <button class="btn" style="margin-top:24px;">შენახვა</button>
</form>
@endsection
