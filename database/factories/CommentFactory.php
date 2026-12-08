<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition(): array //какие данные нужно генерировать для одного комментария
    {
        return [
            'article_id' => Article::inRandomOrder()->first()->id,//ыбираем случайную существующую новость и записываем её ID в поле article_i
            'content' => fake()->paragraph(3),//Генерируем случайный текст комментария — абзац примерно из трёх предложений
        ];
    }
}
