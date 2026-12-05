<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_artisan_commands_are_not_exposed_over_http(): void
    {
        $this->getJson('/api/run-command?command=migrate:fresh')->assertNotFound();
    }

    public function test_user_cannot_delete_another_users_comment(): void
    {
        [$owner, $otherUser, $post] = $this->commentFixture();
        $comment = $post->comments()->create([
            'user_id' => $owner->id,
            'body' => 'Owner comment',
        ]);

        $this->actingAs($otherUser)
            ->delete(route('comment.destroy', $comment))
            ->assertForbidden();

        $this->assertDatabaseHas('comments', ['id' => $comment->id]);
    }

    public function test_user_can_delete_their_own_comment(): void
    {
        [$owner, , $post] = $this->commentFixture();
        $comment = $post->comments()->create([
            'user_id' => $owner->id,
            'body' => 'Owner comment',
        ]);

        $this->actingAs($owner)
            ->delete(route('comment.destroy', $comment))
            ->assertRedirect();

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_authenticated_user_cannot_comment_on_a_draft(): void
    {
        [$owner, $otherUser, $post] = $this->commentFixture(false);

        $this->actingAs($otherUser)
            ->post(route('post.comment', $post), ['body' => 'Hidden post comment'])
            ->assertNotFound();

        $this->assertDatabaseCount('comments', 0);
    }

    private function commentFixture(bool $published = true): array
    {
        $owner = User::factory()->create(['role_id' => 3]);
        $otherUser = User::factory()->create(['role_id' => 3]);
        $category = Category::factory()->create(['user_id' => $owner->id]);
        $post = Post::factory()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'status' => $published,
        ]);

        return [$owner, $otherUser, $post];
    }
}
