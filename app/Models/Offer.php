<?php

namespace App\Models;

use App\Services\PostContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Offer extends Model
{
    use HasFactory;

    public const STATE_DRAFT = 'draft';

    public const STATE_SCHEDULED = 'scheduled';

    public const STATE_ACTIVE = 'active';

    public const STATE_EXPIRED = 'expired';

    public const STATE_UNPUBLISHED = 'unpublished';

    public const STATES = [
        self::STATE_ACTIVE => 'Active',
        self::STATE_SCHEDULED => 'Scheduled',
        self::STATE_EXPIRED => 'Expired',
        self::STATE_DRAFT => 'Draft',
        self::STATE_UNPUBLISHED => 'Unpublished',
    ];

    protected $fillable = [
        'offer_category_id',
        'title',
        'slug',
        'short_description',
        'body',
        'terms_conditions',
        'featured_image',
        'featured_image_alt',
        'banner_image',
        'banner_image_alt',
        'supporting_image',
        'supporting_image_alt',
        'is_published',
        'published_at',
        'starts_at',
        'expires_at',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(OfferCategory::class, 'offer_category_id');
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(OfferEnquiry::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Offers publicly visible right now: published, started and not expired.
     */
    public function scopeVisible(Builder $query): Builder
    {
        $now = now();

        return $query
            ->where('is_published', true)
            ->where(function (Builder $q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function (Builder $q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', $now);
            });
    }

    public function scopeInState(Builder $query, string $state): Builder
    {
        $now = now();

        return match ($state) {
            self::STATE_DRAFT => $query->where('is_published', false)->whereNull('published_at'),
            self::STATE_UNPUBLISHED => $query->where('is_published', false)->whereNotNull('published_at'),
            self::STATE_EXPIRED => $query->where('is_published', true)->whereNotNull('expires_at')->where('expires_at', '<=', $now),
            self::STATE_SCHEDULED => $query
                ->where('is_published', true)
                ->where(function (Builder $q) use ($now) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', $now);
                })
                ->whereNotNull('starts_at')
                ->where('starts_at', '>', $now),
            self::STATE_ACTIVE => $query
                ->where('is_published', true)
                ->where(function (Builder $q) use ($now) {
                    $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                })
                ->where(function (Builder $q) use ($now) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', $now);
                }),
            default => $query,
        };
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $term).'%';
            $q->where('title', 'like', $like)
                ->orWhere('short_description', 'like', $like)
                ->orWhere('body', 'like', $like);
        });
    }

    /**
     * Automatically derived state from publish flag plus configured dates.
     */
    public function state(): string
    {
        if (! $this->is_published) {
            return $this->published_at !== null ? self::STATE_UNPUBLISHED : self::STATE_DRAFT;
        }

        if ($this->expires_at !== null && $this->expires_at->lessThanOrEqualTo(now())) {
            return self::STATE_EXPIRED;
        }

        if ($this->starts_at !== null && $this->starts_at->isFuture()) {
            return self::STATE_SCHEDULED;
        }

        return self::STATE_ACTIVE;
    }

    public function stateLabel(): string
    {
        return self::STATES[$this->state()] ?? Str::title($this->state());
    }

    public function stateClasses(): string
    {
        return match ($this->state()) {
            self::STATE_ACTIVE => 'bg-emerald-100 text-emerald-800',
            self::STATE_SCHEDULED => 'bg-amber-100 text-amber-800',
            self::STATE_EXPIRED => 'bg-red-100 text-red-700',
            self::STATE_UNPUBLISHED => 'bg-stone-300 text-stone-800',
            default => 'bg-stone-200 text-stone-700',
        };
    }

    public function isLive(): bool
    {
        return $this->state() === self::STATE_ACTIVE;
    }

    public function url(): string
    {
        return route('offers.show', $this->slug);
    }

    public function featuredImageUrl(): ?string
    {
        return filled($this->featured_image) ? media_url($this->featured_image) : null;
    }

    public function bannerImageUrl(): ?string
    {
        return filled($this->banner_image) ? media_url($this->banner_image) : null;
    }

    public function supportingImageUrl(): ?string
    {
        return filled($this->supporting_image) ? media_url($this->supporting_image) : null;
    }

    public function cardImageUrl(): ?string
    {
        return $this->featuredImageUrl() ?? $this->bannerImageUrl() ?? $this->supportingImageUrl();
    }

    public function ogImageUrl(): string
    {
        return $this->bannerImageUrl()
            ?? $this->featuredImageUrl()
            ?? media_url(setting('seo.default_og_image', asset('images/wedo-ad.jpeg')))
            ?? asset('images/wedo-ad.jpeg');
    }

    public function excerptText(): string
    {
        if (filled($this->short_description)) {
            return $this->short_description;
        }

        $html = PostContent::toHtml($this->body ?? '');
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags($html)) ?? '');

        return Str::limit($text, 160);
    }

    public function bodyHtml(): string
    {
        return PostContent::toHtml($this->body ?? '');
    }

    public function termsHtml(): string
    {
        return PostContent::toHtml($this->terms_conditions ?? '');
    }

    public function validityText(): string
    {
        if ($this->starts_at && $this->expires_at) {
            return $this->starts_at->format('j M Y').' to '.$this->expires_at->format('j M Y');
        }

        if ($this->expires_at) {
            return 'Valid until '.$this->expires_at->format('j M Y');
        }

        if ($this->starts_at) {
            return 'From '.$this->starts_at->format('j M Y');
        }

        return 'Limited-time offer';
    }

    public static function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'offer';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    protected static function booted(): void
    {
        static::saving(function (Offer $offer) {
            if (blank($offer->slug)) {
                $offer->slug = static::uniqueSlug($offer->title, $offer->id);
            }

            if ($offer->is_published && $offer->published_at === null) {
                $offer->published_at = now();
            }
        });
    }
}
