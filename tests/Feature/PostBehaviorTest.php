<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('allows a profile to publish a post', function () {
    $profile =\App\Models\Profile::factory()->create();

    // $post = \App\Models\Post::factory()->for($profile)->create([
    //     'content' => 'This is my first post!'
    // ]);

    $post = \App\Models\Post::publish($profile, 'This is my first post!');

    expect($post->exists())->toBeTrue()
        ->and($post->profile->is($profile))->toBeTrue()        
        ->and($post->parent_id)->toBeNull()
        ->and($post->repost_of_id)->toBeNull();
        // ->and($post->content)->toBe('This is my first post!');
});
    
    test('can reply to post', function(){

        $original = \App\Models\Post::factory()->create();

        $replier = \App\Models\Profile::factory()->create();

        $reply = \App\Models\Post::reply($replier, $original, 'This is a reply.');

        expect($reply->parent->is($original))->toBeTrue()
            ->and($original->replies)->toHaveCount(1);

    });


     test('can have many replies', function(){

        $original = \App\Models\Post::factory()->create();
        $replies = \App\Models\Post::factory()->count(4)->reply($original)->create();

       

        expect($replies->first()->parent->is($original))->toBeTrue()
            ->and($original->replies)->toHaveCount(4)
            ->and($original->replies->contains($replies->first()))->toBeTrue();

    });


      test('create plain repost', function(){

        $original = \App\Models\Post::factory()->create();

        $repostProfile = \App\Models\Profile::factory()->create();
        $repost = \App\Models\Post::repost($repostProfile, $original);

        expect($repost->repostOf->is($original))->toBeTrue()
            ->and($original->reposts)->toHaveCount(1)
            ->and($repost->content)->toBeNull();

    });
   
   
   test('can have many reposts', function(){

        $original = \App\Models\Post::factory()->create();
        $reposts = \App\Models\Post::factory()->count(4)->repost($original)->create();

       

        expect($reposts->first()->repostOf->is($original))->toBeTrue()
            ->and($original->reposts)->toHaveCount(4)
            ->and($original->reposts->contains($reposts->first()))->toBeTrue();

    });


          test('create quote repost', function(){

        $content = 'This is a quote repost.';

        $original = \App\Models\Post::factory()->create();

        $repostProfile = \App\Models\Profile::factory()->create();
        $repost = \App\Models\Post::repost($repostProfile, $original, $content);

        expect($repost->repostOf->is($original))->toBeTrue()
            ->and($original->reposts)->toHaveCount(1)
            ->and($repost->content)->toBe($content);
    });


    test('prevent duplicate reposts', function(){

       $original = \App\Models\Post::factory()->create();
       $profile = \App\Models\Profile::factory()->create();
       

       $r1 = \App\Models\Post::repost($profile, $original);
       $r2 = \App\Models\Post::repost($profile, $original);

       expect($r1->id)->toBe($r2->id);


    });


 test('remove a repost', function(){

       $original = \App\Models\Post::factory()->create();
       $profile = \App\Models\Post::factory()->repost($original)->create()->profile;
       

      $success = \App\Models\Post::removeRepost($profile, $original);

      expect($original->reposts)->toHaveCount(0)
          ->and($success)->toBeTrue();

    });