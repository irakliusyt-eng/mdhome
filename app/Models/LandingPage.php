<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class LandingPage extends Model
{
    protected $fillable = [
        'product_id',
        'title',
        'slug',
        'template',
        'kicker',
        'subtitle',
        'hero_image',
        'badge_1',
        'badge_2',
        'badge_3',
        'cta_text',
        'is_active',
        'sort_order',
        'lead_form_enabled',
        'lead_form_title',
        'lead_form_description',
        'lead_form_button_text',
        'lead_form_success_text',
        'reviews_enabled',
        'reviews_title',
        'reviews_count',
        'reviews_source',
        'reviews_manual_ids',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'lead_form_enabled' => 'boolean',
        'reviews_enabled' => 'boolean',
        'reviews_manual_ids' => 'array',
    ];

    public const DEFAULT_LEAD_FORM_TITLE = 'დატოვე ნომერი და დაგიკავშირდებით';
    public const DEFAULT_LEAD_FORM_DESCRIPTION = "✅ შეავსეთ ფორმა და ჩვენი კონსულტანტი უმოკლეს დროში დაგიკავშირდებათ.\n🚚 უფასო მიწოდება მთელი საქართველოს მასშტაბით.\n🛡️ ოფიციალური 2-წლიანი გარანტია.\n💳 განვადება ყველა წამყვანი ბანკის მეშვეობით.";
    public const DEFAULT_LEAD_FORM_BUTTON_TEXT = 'მინდა შეთავაზება';
    public const DEFAULT_LEAD_FORM_SUCCESS_TEXT = 'თქვენი მოთხოვნა მიღებულია. ჩვენი ოპერატორი მალე დაგიკავშირდებათ.';
    public const DEFAULT_REVIEWS_TITLE = 'რას ამბობენ მომხმარებლები ✦';

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function leads()
    {
        return $this->hasMany(LandingLead::class);
    }

    public function leadFormTitleText(): string
    {
        return $this->lead_form_title ?: self::DEFAULT_LEAD_FORM_TITLE;
    }

    public function leadFormButtonDisplayText(): string
    {
        return $this->lead_form_button_text ?: self::DEFAULT_LEAD_FORM_BUTTON_TEXT;
    }

    /**
     * @return array<int, string>
     */
    public function leadFormDescriptionLines(): array
    {
        $text = $this->lead_form_description ?: self::DEFAULT_LEAD_FORM_DESCRIPTION;

        return collect(preg_split('/\r\n|\r|\n/', $text))
            ->map(function ($line) {
                $line = trim($line);
                // Strip a leading emoji glyph (incl. variation selectors / ZWJ) so the
                // public page can render its own icon instead — wording stays untouched.
                $line = preg_replace('/^[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}\x{2B00}-\x{2BFF}\x{FE0F}\x{200D}]+\s*/u', '', $line);

                return trim($line);
            })
            ->filter()
            ->values()
            ->all();
    }

    public function leadFormSuccessDisplayText(): string
    {
        return $this->lead_form_success_text ?: self::DEFAULT_LEAD_FORM_SUCCESS_TEXT;
    }

    public function reviewsTitleText(): string
    {
        return $this->reviews_title ?: self::DEFAULT_REVIEWS_TITLE;
    }

    /**
     * @return Collection<int, Review>
     */
    public function resolvedReviews(): Collection
    {
        if (!$this->reviews_enabled) {
            return new Collection();
        }

        $count = $this->reviews_count ?: 6;

        if ($this->reviews_source === 'manual') {
            $ids = $this->reviews_manual_ids ?: [];

            if (empty($ids)) {
                return new Collection();
            }

            $reviews = Review::whereIn('id', $ids)->where('is_active', 1)->get();

            $ordered = collect($ids)
                ->map(fn ($id) => $reviews->firstWhere('id', $id))
                ->filter()
                ->take($count)
                ->values();

            return new Collection($ordered->all());
        }

        if (!$this->product_id) {
            return new Collection();
        }

        return Review::where('product_id', $this->product_id)
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->limit($count)
            ->get();
    }
}
