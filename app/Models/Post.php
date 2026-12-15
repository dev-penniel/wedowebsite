<?php

namespace App\Models;

use App\Services\PostContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'author_id',
        'category_id',
        'title',
        'slug',
        'excerpt',
        'body',
        'featured_image',
        'image_alt',
        'status',
        'published_at',
        'meta_title',
        'meta_description',
        'og_title',
        'og_description',
        'og_image',
        'canonical_url',
        'robots',
        'schema_type',
        'reading_time',
        'views',
        'is_featured',
        'show_in_sitemap',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'show_in_sitemap' => 'boolean',
            'views' => 'integer',
            'reading_time' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Posts visible to the public: published, or scheduled posts whose time has arrived.
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query
            ->whereIn('status', [self::STATUS_PUBLISHED, self::STATUS_SCHEDULED])
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function scopeScheduled(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_SCHEDULED)->where('published_at', '>', now());
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $term).'%';
            $q->where('title', 'like', $like)
                ->orWhere('excerpt', 'like', $like)
                ->orWhere('body', 'like', $like);
        });
    }

    public function isLive(): bool
    {
        return in_array($this->status, [self::STATUS_PUBLISHED, self::STATUS_SCHEDULED], true)
            && $this->published_at !== null
            && $this->published_at->isPast();
    }

    public function isScheduled(): bool
    {
        return $this->status === self::STATUS_SCHEDULED && $this->published_at?->isFuture();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PUBLISHED => $this->published_at?->isFuture() ? 'Scheduled' : 'Published',
            self::STATUS_SCHEDULED => 'Scheduled',
            default => 'Draft',
        };
    }

    public function statusClasses(): string
    {
        return match ($this->status) {
            self::STATUS_PUBLISHED => $this->published_at?->isFuture()
                ? 'bg-amber-100 text-amber-800'
                : 'bg-emerald-100 text-emerald-800',
            self::STATUS_SCHEDULED => 'bg-amber-100 text-amber-800',
            default => 'bg-stone-200 text-stone-700',
        };
    }

    public function url(): string
    {
        return route('blog.show', $this->slug);
    }

    public function featuredImageUrl(): ?string
    {
        return $this->featured_image ? media_url($this->featured_image) : null;
    }

    public function ogImageUrl(): string
    {
        return $this->og_image
            ? media_url($this->og_image)
            : ($this->featuredImageUrl() ?? setting('seo.default_og_image', asset('images/wedo-ad.jpeg')));
    }

    public function excerptText(): string
    {
        if (filled($this->excerpt)) {
            return $this->excerpt;
        }

        $text = trim(preg_replace('/\s+/u', ' ', strip_tags(PostContent::toHtml($this->body ?? ''))) ?? '');

        return Str::limit($text, 160);
    }

    public function readingMinutes(): int
    {
        $words = str_word_count(strip_tags(PostContent::toHtml($this->body ?: '')));
        $minutes = (int) ceil($words / 200);

        return max(1, $this->reading_time ?: $minutes);
    }

    public function relatedPosts(int $limit = 3)
    {
        return static::query()
            ->visible()
            ->whereKeyNot($this->getKey())
            ->when($this->category_id, fn (Builder $q) => $q->where('category_id', $this->category_id))
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'article';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            if (blank($post->slug)) {
                $post->slug = static::uniqueSlug($post->title, $post->id);
            }

            $words = str_word_count(strip_tags(PostContent::toHtml((string) $post->body)));
            $post->reading_time = max(1, (int) ceil($words / 200));

            if ($post->status === self::STATUS_PUBLISHED && ! $post->published_at) {
                $post->published_at = now();
            }
        });
    }
}
