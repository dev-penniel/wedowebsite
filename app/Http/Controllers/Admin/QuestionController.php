<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QaCategory;
use App\Models\Question;
use App\Services\PostContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(Request $request): View
    {
        $questions = Question::query()
            ->with('category')
            ->when($request->query('q'), fn ($query, $term) => $query->search($term))
            ->when($request->query('status'), function ($query, $status) {
                if ($status === 'published') {
                    return $query->where('is_published', true);
                }

                if ($status === 'draft') {
                    return $query->where('is_published', false);
                }

                return $query;
            })
            ->when($request->query('category'), fn ($query, $category) => $query->where('qa_category_id', $category))
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.questions.index', [
            'questions' => $questions,
            'categories' => QaCategory::orderBy('sort_order')->orderBy('name')->get(),
            'statuses' => [
                'published' => 'Published',
                'draft' => 'Draft',
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.questions.form', [
            'question' => new Question([
                'is_published' => false,
                'sort_order' => 0,
            ]),
            'categories' => QaCategory::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);

        $question = Question::create($data);

        Cache::forget('wedo.sitemap');

        return redirect()
            ->route('admin.questions.edit', $question)
            ->with('status', 'Question saved.');
    }

    public function edit(Question $question): View
    {
        return view('admin.questions.form', [
            'question' => $question,
            'categories' => QaCategory::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Question $question): RedirectResponse
    {
        $data = $this->validated($request, $question);

        $question->update($data);

        Cache::forget('wedo.sitemap');

        return redirect()
            ->route('admin.questions.edit', $question)
            ->with('status', 'Question updated.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $question->delete();

        Cache::forget('wedo.sitemap');

        return redirect()->route('admin.questions.index')->with('status', 'Question deleted.');
    }

    public function toggle(Question $question): RedirectResponse
    {
        if ($question->is_published) {
            $question->update(['is_published' => false]);
            Cache::forget('wedo.sitemap');

            return back()->with('status', 'Question moved to draft.');
        }

        $question->update([
            'is_published' => true,
            'published_at' => $question->published_at ?? now(),
        ]);
        Cache::forget('wedo.sitemap');

        return back()->with('status', 'Question published.');
    }

    protected function validated(Request $request, ?Question $question): array
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:190'],
            'qa_category_id' => ['nullable', 'exists:qa_categories,id'],
            'answer' => ['required', 'string'],
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'is_published' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $data['answer'] = PostContent::forStorage($data['answer']);

        if (! PostContent::hasContent($data['answer'])) {
            throw ValidationException::withMessages([
                'answer' => 'Write an answer for this question.',
            ]);
        }

        $data['slug'] = Question::uniqueSlug(
            ($data['slug'] ?? null) ?: ($question?->slug ?: $data['question']),
            $question?->id
        );
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_published'] = $request->boolean('is_published');

        if ($data['is_published']) {
            $data['published_at'] = $question?->published_at ?? now();
        } else {
            unset($data['published_at']);
        }

        return $data;
    }
}
