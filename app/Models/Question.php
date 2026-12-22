<?php

namespace App\Models;

use App\Services\PostContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'qa_category_id',
        'question',
        'slug',
        'answer',
        'meta_title',
        'meta_description',
        'is_published',
        'published_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(QaCategory::class, 'qa_category_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where(function (Builder $q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $term).'%';
            $q->where('question', 'like', $like)
                ->orWhere('answer', 'like', $like);
        });
    }

    public function isLive(): bool
    {
        return $this->is_published
            && ($this->published_at === null || $this->published_at->isPast());
    }

    public function statusLabel(): string
    {
        return $this->is_published ? 'Published' : 'Draft';
    }

    public function statusClasses(): string
    {
        return $this->is_published
            ? 'bg-emerald-100 text-emerald-800'
            : 'bg-stone-200 text-stone-700';
    }

    public function url(): string
    {
        return route('qa.show', $this->slug);
    }

    public function answerHtml(): string
    {
        return PostContent::toHtml($this->answer ?? '');
    }

    public function answerText(): string
    {
        $text = strip_tags($this->answerHtml());
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    }

    public function excerptText(int $limit = 160): string
    {
        return Str::limit($this->answerText(), $limit);
    }

    public function relatedQuestions(int $limit = 4)
    {
        return static::query()
            ->visible()
            ->with('category')
            ->whereKeyNot($this->getKey())
            ->when($this->qa_category_id, fn (Builder $q) => $q->where('qa_category_id', $this->qa_category_id))
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }

    public static function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'question';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    protected static function booted(): void
    {
        static::saving(function (Question $question) {
            if (blank($question->slug)) {
                $question->slug = static::uniqueSlug($question->question, $question->id);
            }

            if ($question->is_published && $question->published_at === null) {
                $question->published_at = now();
            }
        });
    }
}
