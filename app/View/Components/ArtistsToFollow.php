<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;

class ArtistsToFollow extends Component
{
    
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {

       if(Auth::check()){

        $profile = Auth::user()->profile;

        $query = Profile::whereDoesntHave('followers', fn($q) => $q->where('follower_profile_id', $profile->id))
            ->where('user_id', '!=', $profile->id);
           


    } else {
        $query = Profile::query();
    }

    $profiles = $query->inRandomOrder()
                        ->take(4)
                        ->get();

      
        return view('components.artists-to-follow', compact('profiles'));
    }
}
