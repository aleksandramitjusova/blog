<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests cannot add comments', function () {
    $author = User::factory()->create();
    $post = Post::factory()->for($author)->create();

    $this->post(route('comments.store', $post), ['body' => 'Guest comment'])
        ->assertRedirect(route('login'));

    $this->assertDatabaseCount('comments', 0);
});

test('authenticated users can add comments with server assigned ownership', function () {
    $author = User::factory()->create();
    $user = User::factory()->create();
    $post = Post::factory()->for($author)->create();

    $this->actingAs($user)->post(route('comments.store', $post), [
        'body' => 'A valid comment',
        'user_id' => $author->id,
        'post_id' => 999999,
    ])->assertRedirect(route('post', $post));

    $this->assertDatabaseHas('comments', [
        'body' => 'A valid comment',
        'user_id' => $user->id,
        'post_id' => $post->id,
    ]);
});

test('comment body is required and limited in length', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();

    foreach (['', str_repeat('a', 2001)] as $body) {
        $this->actingAs($user)->from(route('post', $post))
            ->post(route('comments.store', $post), ['body' => $body])
            ->assertRedirect(route('post', $post))
            ->assertSessionHasErrors('body');
    }

    $this->assertDatabaseCount('comments', 0);
});
