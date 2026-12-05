<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Http\Requests\Admin\SearchRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Traits\SlugCreater;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PostController extends Controller
{
    use SlugCreater;

    public function __construct()
    {
        $this->authorizeResource(Post::class, 'post');
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $posts = Post::with([
            'category:id,name',
            'user:id,name',
            'tags' => function ($query) {
                $query->take(2);
            },
        ])->withCount(['comments', 'tags'])->latest()->paginate(15);

        return view('admin.post.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $categories = Category::pluck('name', 'id')->toArray();
        $tags = Tag::pluck('name', 'id')->toArray();

        return view('admin.post.create', compact('categories', 'tags'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     * @return Response
     */
    public function store(PostRequest $request)
    {
        $postData = $request->safe()->except(['image', 'tags']);
        $postData['user_id'] = $request->user()->id;
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images/posts', 'public');
            $postData['image'] = $imagePath;
        }

        try {
            DB::transaction(function () use ($postData, $request) {
                $post = Post::create($postData);
                $post->tags()->sync($request->input('tags', []));
            });
        } catch (Throwable $exception) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $exception;
        }

        return to_route('admin.post.index')->with('message', trans('admin.post_created'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit(Post $post)
    {
        $categories = Category::pluck('name', 'id')->toArray();
        $tags = Tag::pluck('name', 'id')->toArray();

        return view('admin.post.edit', compact('post', 'categories', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return Response
     */
    public function update(PostRequest $request, Post $post)
    {
        $postData = $request->safe()->except(['image', 'tags']);
        $oldImagePath = $post->getRawOriginal('image');
        $newImagePath = null;

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('images/posts', 'public');
            $postData['image'] = $newImagePath;
        }

        try {
            DB::transaction(function () use ($post, $postData, $request) {
                $post->update($postData);
                $post->tags()->sync($request->input('tags', []));
            });
        } catch (Throwable $exception) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $exception;
        }

        if ($newImagePath && $oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return to_route('admin.post.index')->with('message', trans('admin.post_updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy(Post $post)
    {
        $imagePath = $post->getRawOriginal('image');

        DB::transaction(fn () => $post->delete());

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return back()->with('message', trans('admin.post_deleted'));
    }

    public function getSlug(Request $request)
    {
        $slug = $this->createSlug($request, Post::class);

        return response()->json(['slug' => $slug]);
    }

    public function search(SearchRequest $request)
    {
        $searchedText = $request->validated()['search'];

        $posts = Post::query()
            ->with(['category', 'user', 'tags'])
            ->where(function ($query) use ($searchedText) {
                $query->where('title', 'LIKE', "%{$searchedText}%")
                    ->orWhere('content', 'LIKE', "%{$searchedText}%");
            })->paginate(10);

        // Return the search view with the results
        return view('admin.post.search', compact('posts'));
    }
}
