<?php

namespace App\Queries;
use App\Models\Profile;
use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Builder;



class PostThreadQuery 
{
   public function __construct(
      private Post $post,
      private ?Profile $viewer)
   {
   }

   public static  function for(Post $post, ?Profile $viewer): self
   {
      return new self($post, $viewer);
   }

   public function load() : Post
   {
      $viewerId = $this->viewer?->id ?? 0;
         $this->post->load([
            'replies' => fn($q) => $q
                ->withCount(['likes','replies','reposts'])
                ->withExists([
                  'likes as has_liked' => fn($q) => $q->where('profile_id', $viewerId),
                  'reposts as has_reposted' => fn($q) => $q->where('profile_id', $viewerId),
                ])
                ->with([
                    'profile', 
                    'parent.profile',
                    'replies' => fn($q) => $q
                        ->withCount(['likes','replies','reposts'])
                        ->withExists([
                              'likes as has_liked' => fn($q) => $q->where('profile_id', $viewerId),
                              'reposts as has_reposted' => fn($q) => $q->where('profile_id', $viewerId),
                           ])
                        ->with(['profile', 'parent.profile'])
                        ->oldest()])
                ->oldest()
        ])->loadCount(['likes','replies','reposts'])
            ->loadExists([
               'likes as has_liked' => fn($q) => $q->where('profile_id', $viewerId),
               'reposts as has_reposted' => fn($q) => $q->where('profile_id', $viewerId),
            ]);

         return $this->post;

      
   }

  
}
