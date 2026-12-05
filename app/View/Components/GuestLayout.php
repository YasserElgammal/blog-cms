<?php

namespace App\View\Components;

use App\Models\Page;
use App\Models\Setting;
use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    public $title;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($title = null)
    {
        $this->title = $title;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View
     */
    public function render()
    {
        $setting = Setting::first();
        $pages = Page::select('id', 'name', 'slug', 'navbar', 'footer')->latest('id')->get();
        $pages_nav = $pages->where('navbar', true);
        $pages_footer = $pages->where('footer', true);

        return view('layouts.guest', compact('setting', 'pages_nav', 'pages_footer'));
    }
}
