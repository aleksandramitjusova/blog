<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a user can like and unlike a post', function () {
    $author = User::factory()->create();
    $reader = User::factory()->create();
    $post = Post::factory()->for($author)->create();
    $this->actingAs($reader)->post(route('like', $post))->assertRedirect();
    $this->assertDatabaseHas('likes', ['post_id' => $post->id, 'user_id' => $reader->id]);
    $this->post(route('like', $post))->assertRedirect();
    $this->assertDatabaseMissing('likes', ['post_id' => $post->id, 'user_id' => $reader->id]);
});

test('a user can follow another author', function () {
    $author = User::factory()->create();
    $reader = User::factory()->create();
    $this->actingAs($reader)->post(route('follow', $author))->assertRedirect();
    $this->assertDatabaseHas('follows', ['follower_id' => $reader->id, 'followee_id' => $author->id]);
});

test('public posts api returns json', function () {
    $this->getJson('/api/posts')->assertOk()->assertJsonStructure(['data']);
});
