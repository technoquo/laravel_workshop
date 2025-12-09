<?php

namespace App\View\Components;

use Closure;

use App\Models\Post as PostModel;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Reply extends Component
{
    public PostModel $postModel;      // avoid naming collision with $post in Blade
    public bool $showEngagement = true;
    public bool $showReplies = false;
    /**
     * Create a new component instance.
     */
public function __construct(PostModel $postModel, $showEngagement = true, $showReplies = false)
{
    $this->postModel = $postModel->load('profile'); // <- Cargando relación
    $this->showEngagement = $showEngagement;
    $this->showReplies = $showReplies;
}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.reply');
    }
}
