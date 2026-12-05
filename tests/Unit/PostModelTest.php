<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PostModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_created_at_remains_a_date_and_human_value_is_separate(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $post = Post::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);

        $this->assertInstanceOf(Carbon::class, $post->created_at);
        $this->assertIsString($post->created_at_human);
    }

    public function test_category_published_posts_relation_only_returns_published_posts(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['user_id' => $user->id]);
        Post::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'status' => true]);
        Post::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'status' => false]);

        $this->assertSame(1, $category->publishedPosts()->count());
    }
}
