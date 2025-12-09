<?php

namespace App\Queries;
use App\Models\Profile;
use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Builder;



class TimeLineQuery 
{
   public function __construct(private Profile $viewer)
   {
   }

   public static  function forViewer(Profile $viewer): self
   {
      return new self($viewer);
   }

   public function paginate(int $perPage = 20)
   {
      return $this->baseQuery()->paginate($perPage)->through(fn($p) => $this->normalize($p));
   }

   public function get(): Collection 
   {
    return $this->baseQuery()->get()->map(fn($p) => $this->normalize($p));
    
   }
   private function baseQuery() : Builder
   {
      $followingIds = $this->viewer->followings()
            ->pluck('following_profile_id')
            ->prepend($this->viewer->id);

     $posts = Post::whereIn('profile_id', $followingIds)
         ->whereNull('parent_id')
         ->with([
            'profile', 
            'repostOf' => fn($q) => $q
               ->withCount(['likes','replies','reposts'])
               ->with('profile')
               
         ])
         ->withCount(['likes','replies','reposts'])
         ->withExists([
             'likes as has_liked' => fn($q) => $q->where('profile_id', $this->viewer->id),
             'reposts as has_reposted' => fn($q) => $q->where('profile_id', $this->viewer->id),
             'repostOf as like_original' => fn($q) =>
                     $q->whereHas('likes', fn($q) => $q->where('profile_id', $this->viewer->id)),
             'repostOf as repost_original' => fn($q) =>
                     $q->whereHas('reposts', fn($q) => $q->where('profile_id', $this->viewer->id))

         ])->latest();

         return $posts;
   }

   private function normalize(Post $post): Post {

      if ($post->isRepost() && is_null($post->content)) {
            $post->repostOf->has_liked = (bool) $post->like_original;
            $post->repostOf->has_reposted = (bool) $post->repost_original;
            
      }

      return $post;
   }
}
