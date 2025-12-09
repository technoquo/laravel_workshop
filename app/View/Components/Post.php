<?php

namespace App\View\Components;

use Closure;
use App\Models\Post as PostModel;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Post extends Component
{
    private PostModel $original;
    public PostModel $postModel;
    public bool $showEngagement = true;
    public bool $showReplies = false;

    /**
     * Create a new component instance.
     */
    public function __construct(PostModel $postModel, $showEngagement = true, $showReplies = false)
    {
        // Guardamos el post original antes de modificarlo
        $this->original = $postModel;

        // Si es repost y no tiene contenido, usar el original; si no, usar el mismo post
        $this->postModel = $postModel->isRepost() && $postModel->content === null
            ? $postModel->repostOf
            : $postModel;

        // Cargar relación de profile
        $this->postModel->load('profile');

        // Flags
        $this->showEngagement = $showEngagement;
        $this->showReplies = $showReplies;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.post');
    }
}
