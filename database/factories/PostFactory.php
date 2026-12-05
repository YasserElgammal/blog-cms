<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    // protected $model = Post::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $title = fake()->sentence();
        $slug = str($title)->slug()->toString();

        return [
            'user_id' => rand(1, 10),
            'category_id' => rand(1, 5),
            'title' => $title,
            'content' => fake()->paragraph(6),
            'status' => fake()->boolean(),
            'slug' => $slug,
            'image' => null,
        ];
    }
}
