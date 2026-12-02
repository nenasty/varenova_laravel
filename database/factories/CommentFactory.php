<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'article_id' => Article::inRandomOrder()->first()->id,
            'content' => fake()->paragraph(3),
        ];
    }
}
