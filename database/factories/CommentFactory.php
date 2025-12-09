<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Shortcut;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition()
    {
        return [
            'comment' => $this->faker->sentence(rand(5, 15)),
            'shortcut_id' => Shortcut::factory(),
            'user_id' => User::factory(),
        ];
    }
}
