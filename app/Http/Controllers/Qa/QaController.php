<?php

namespace App\Http\Controllers\Qa;

use App\Http\Controllers\Controller;
use App\Models\QaCategory;
use App\Models\Question;
use App\Services\PostContent;
use App\Support\Seo\SeoData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QaController extends Controller
{
    public function index(Request $request): View
    {
        return $this->listing($request);
    }

    public function category(Request $request, QaCategory $category): View
    {
        abort_unless($category->is_active, 404);

        return $this->listing($request, $category);
    }

    public function show(Question $question): View
    {
        abort_unless($question->isLive(), 404);

        $question->load('category');

        $related = $question->relatedQuestions(4);

        if ($related->count() < 4) {
            $extra = Question::query()
                ->visible()
                ->with('category')
                ->whereKeyNot($question->getKey())
                ->whereNotIn('id', $related->pluck('id'))
                ->orderBy('sort_order')
                ->orderByDesc('published_at')
                ->limit(4 - $related->count())
                ->get();

            $related = $related->concat($extra)->values();
        }

        return view('qa.show', [
            'seo' => SeoData::forQuestion($question),
            'question' => $question,
            'answerHtml' => PostContent::toHtml($question->answer ?? ''),
            'related' => $related,
            'categories' => $this->categories(),
        ]);
    }

    protected function listing(Request $request, ?QaCategory $activeCategory = null): View
    {
        $search = trim((string) $request->query('q'));

        $query = Question::query()->visible()->with('category');
        $query->search($search);

        if ($activeCategory) {
            $query->where('qa_category_id', $activeCategory->id);
        }

        $questions = $query
            ->orderBy('sort_order')
            ->orderBy('question')
            ->paginate(max(1, (int) setting('qa.per_page', 20)))
            ->withQueryString();

        $grouped = $questions->getCollection()
            ->groupBy(fn (Question $question) => $question->category?->name ?? 'General questions')
            ->sortBy(function ($items, $name) {
                $category = $items->first()->category;

                return sprintf('%05d-%s', $category?->sort_order ?? 99999, $name);
            });

        $seo = SeoData::forQaIndex($search, $activeCategory, $questions->getCollection());

        if ($search !== '') {
            $seo->robots = 'noindex,follow';
        }

        return view('qa.index', [
            'seo' => $seo,
            'questions' => $questions,
            'grouped' => $grouped,
            'categories' => $this->categories(),
            'activeCategory' => $activeCategory,
            'search' => $search,
        ]);
    }

    protected function categories()
    {
        return QaCategory::query()
            ->active()
            ->whereHas('questions', fn ($query) => $query->visible())
            ->withCount(['questions' => fn ($query) => $query->visible()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
