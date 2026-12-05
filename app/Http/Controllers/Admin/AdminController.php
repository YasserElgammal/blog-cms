<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;

class AdminController extends Controller
{
    public function __invoke()
    {
        $categories = Category::count();
        $posts = Post::count();
        $tags = Tag::count();
        $users = User::count();
        $news_letter_users = User::where('news_letter', true)->count();

        $statistics = [
            [
                'label' => 'Posts',
                'value' => $posts,
                'icon' => 'fas fa-newspaper',
                'color' => 'blue',
                'route' => route('admin.post.index'),
            ],
            [
                'label' => 'Categories',
                'value' => $categories,
                'icon' => 'fas fa-folder',
                'color' => 'indigo',
                'route' => route('admin.category.index'),
            ],
            [
                'label' => 'Tags',
                'value' => $tags,
                'icon' => 'fas fa-tag',
                'color' => 'emerald',
                'route' => route('admin.tag.index'),
            ],
            [
                'label' => 'Users',
                'value' => $users,
                'icon' => 'fas fa-users',
                'color' => 'amber',
                'route' => route('admin.user.index'),
            ],
            [
                'label' => 'Newsletter Subscribers',
                'value' => $news_letter_users,
                'icon' => 'fas fa-envelope-open-text',
                'color' => 'rose',
                'route' => null,
            ],
        ];

        $recent_posts = Post::with(['category', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.index', compact('statistics', 'recent_posts'));
    }
}
