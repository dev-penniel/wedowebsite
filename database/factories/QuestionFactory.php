<?php

namespace Database\Factories;

use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    protected $model = Question::class;

    public function definition(): array
    {
        $question = Str::ucfirst(fake()->unique()->sentence(8));
        $question = rtrim($question, '.').'?';

        return [
            'qa_category_id' => null,
            'question' => $question,
            'slug' => Str::slug($question).'-'.Str::lower(Str::random(5)),
            'answer' => '<p>'.fake()->paragraph(4).'</p><p>'.fake()->paragraph(3).'</p>',
            'meta_title' => null,
            'meta_description' => null,
            'is_published' => true,
            'published_at' => now()->subDay(),
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn () => [
            'is_published' => true,
            'published_at' => now()->addDay(),
        ]);
    }
}
