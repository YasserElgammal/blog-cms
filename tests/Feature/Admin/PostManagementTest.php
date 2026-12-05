<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_writer_can_create_post_with_validated_tags_and_public_image(): void
    {
        Storage::fake('public');
        [$writer, $category] = $this->writerAndCategory();
        $tags = Tag::factory()->count(2)->create();

        $response = $this->actingAs($writer)->post(route('admin.post.store'), [
            'title' => 'A secure post',
            'slug' => 'a-secure-post',
            'content' => str_repeat('Safe content ', 4),
            'category_id' => $category->id,
            'status' => '1',
            'tags' => $tags->modelKeys(),
            'image' => $this->fakeImage('cover.png'),
        ]);

        $response->assertRedirect(route('admin.post.index'));
        $post = Post::where('slug', 'a-secure-post')->firstOrFail();

        $this->assertSame($writer->id, $post->user_id);
        $this->assertEqualsCanonicalizing($tags->modelKeys(), $post->tags()->pluck('tags.id')->all());
        Storage::disk('public')->assertExists($post->getRawOriginal('image'));
    }

    public function test_updating_without_tags_clears_tags_and_replacing_image_removes_old_file(): void
    {
        Storage::fake('public');
        [$writer, $category] = $this->writerAndCategory();
        $oldImage = $this->fakeImage('old.png')->store('images/posts', 'public');
        $post = Post::factory()->create([
            'user_id' => $writer->id,
            'category_id' => $category->id,
            'image' => $oldImage,
        ]);
        $post->tags()->attach(Tag::factory()->count(2)->create());

        $response = $this->actingAs($writer)->put(route('admin.post.update', $post), [
            'title' => 'Updated secure post',
            'slug' => $post->slug,
            'content' => str_repeat('Updated content ', 3),
            'category_id' => $category->id,
            'status' => '1',
            'image' => $this->fakeImage('new.png'),
        ]);

        $response->assertRedirect(route('admin.post.index'));
        $post->refresh();

        $this->assertCount(0, $post->tags);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($post->getRawOriginal('image'));
    }

    public function test_deleting_post_removes_its_public_image(): void
    {
        Storage::fake('public');
        [$writer, $category] = $this->writerAndCategory();
        $image = $this->fakeImage('cover.png')->store('images/posts', 'public');
        $post = Post::factory()->create([
            'user_id' => $writer->id,
            'category_id' => $category->id,
            'image' => $image,
        ]);

        $this->actingAs($writer)
            ->delete(route('admin.post.destroy', $post))
            ->assertRedirect();

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_rejects_duplicate_or_unknown_tag_ids(): void
    {
        Storage::fake('public');
        [$writer, $category] = $this->writerAndCategory();
        $tag = Tag::factory()->create();

        $this->actingAs($writer)->post(route('admin.post.store'), [
            'title' => 'Invalid tags post',
            'slug' => 'invalid-tags-post',
            'content' => str_repeat('Safe content ', 4),
            'category_id' => $category->id,
            'status' => '1',
            'tags' => [$tag->id, $tag->id, 999999],
            'image' => $this->fakeImage('cover.png'),
        ])->assertSessionHasErrors(['tags.1', 'tags.2']);

        $this->assertDatabaseMissing('posts', ['slug' => 'invalid-tags-post']);
    }

    private function writerAndCategory(): array
    {
        $writer = User::factory()->create(['role_id' => 2]);
        $category = Category::factory()->create(['user_id' => $writer->id]);

        return [$writer, $category];
    }

    private function fakeImage(string $name): UploadedFile
    {
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=',
            true,
        );

        return UploadedFile::fake()->createWithContent($name, $png);
    }
}
