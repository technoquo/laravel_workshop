<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);


test('profile can like post', function () {

    $profile = \App\Models\Profile::factory()->create();
    $post = \App\Models\Post::factory()->create();

    $like = \App\Models\Like::createLike($profile, $post);

    expect($profile->likes)->toHaveCount(1)
        ->and($profile->likes->contains($like))->toBeTrue()
        ->and($post->likes)->toHaveCount(1)
        ->and($post->likes->contains($like))->toBeTrue()
        ->and($like->post->is($post))->toBeTrue()
        ->and($like->profile->is($profile))->toBeTrue();
});


test('cannot create duplicate likes', function () {

    $profile = \App\Models\Profile::factory()->create();
    $post = \App\Models\Post::factory()->create();

    $like1 = \App\Models\Like::createLike($profile, $post);
    $like2 = \App\Models\Like::createLike($profile, $post);

    expect($like1->id)->toBe($like2->id)
        ->and($profile->likes)->toHaveCount(1)
        ->and($post->likes)->toHaveCount(1);
});

test('can remove a like', function () {

    $profile = \App\Models\Profile::factory()->create();
    $post = \App\Models\Post::factory()->create();

    $like = \App\Models\Like::createLike($profile, $post);


    $success = \App\Models\Like::removeLike($profile, $post);

   expect($profile->likes)->toHaveCount(0)
        ->and($profile->likes->contains($like))->toBeFalse()
        ->and($post->likes)->toHaveCount(0)
        ->and($post->likes->contains($like))->toBeFalse()
        ->and($success)->toBeTrue();
       

  
});