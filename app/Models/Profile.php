<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;   // ← ESTA ES LA CORRECTA
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Profile extends Model
{
    /** @use HasFactory<\Database\Factories\ProfileFactory> */
    use HasFactory;

     protected $fillable = [
       // 'name',
        'display_name',
        'handle',
        'bio',
        'avatar_url',
    ];

      public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function topLevelPosts(): HasMany
    {
        return $this->hasMabny(Post::class)->whereNull('parent_id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(Profile::class, 
                                   'follows', 
                                   'following_profile_id', 
                                   'follower_profile_id')
                                   ->withTimestamps();
    }

    
    public function followings(): BelongsToMany
    {
        return $this->belongsToMany(Profile::class, 
                                   'follows', 
                                   'follower_profile_id', 
                                   'following_profile_id')
                                   ->withTimestamps();
    }
    
}


