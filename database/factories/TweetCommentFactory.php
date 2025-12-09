<?php

namespace Database\Factories;

use App\Models\TweetComment;
use App\Models\Tweet;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TweetCommentFactory extends Factory
{
    protected $model = TweetComment::class;

    public function definition()
    {
        return [
            'comment' => $this->faker->sentence(rand(5, 15)),
            'tweet_id' => Tweet::factory(),
            'user_id' => User::factory(),
        ];
    }
}
