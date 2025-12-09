<?php

namespace Database\Factories;

use App\Models\Shortcut;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShortcutFactory extends Factory
{
    protected $model = Shortcut::class;

    public function definition()
    {
        $colors = ['red', 'blue', 'green', 'yellow', 'purple', 'pink', 'indigo', 'gray'];
        $icons = ['🚀', '💡', '📱', '💻', '🎨', '📚', '🎯', '⚡', '🔥', '✨', '🎵', '🎮', '📷', '🌟', '💼'];
        
        return [
            'title' => $this->faker->sentence(3),
            'url' => $this->faker->url(),
            'body' => $this->faker->paragraph(2),
            'icon' => $this->faker->randomElement($icons),
            'color' => $this->faker->randomElement($colors),
            'user_id' => User::factory(),
        ];
    }
}
