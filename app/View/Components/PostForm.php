<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Profile;

use Illuminate\Support\Facades\Auth;

class PostForm extends Component
{
    public Profile $profile;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->profile = Auth::user()->profile;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.post-form');
    }
}
