<?php

use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests cannot manage tags', function () {
    $this->get(route('tags.index'))->assertRedirect(route('login'));
    $this->post(route('tags.store'), ['name' => 'PHP'])->assertRedirect(route('login'));
});

test('authenticated user can create update and delete tags', function () {
    $this->actingAs(User::factory()->create());
    $this->post(route('tags.store'), ['name' => 'PHP'])->assertRedirect(route('tags.index'));
    $tag = Tag::where('name', 'PHP')->firstOrFail();
    $this->put(route('tags.update', $tag), ['name' => 'PHP'])->assertRedirect(route('tags.index'));
    $this->put(route('tags.update', $tag), ['name' => 'Laravel'])->assertRedirect(route('tags.index'));
    $this->assertDatabaseHas('tags', ['id' => $tag->id, 'name' => 'Laravel']);
    $this->delete(route('tags.destroy', $tag))->assertRedirect(route('tags.index'));
    $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
});

test('tag names are required and unique', function () {
    $this->actingAs(User::factory()->create());
    $first = Tag::factory()->create(['name' => 'PHP']);
    $second = Tag::factory()->create(['name' => 'Laravel']);
    $this->post(route('tags.store'), ['name' => ''])->assertSessionHasErrors('name');
    $this->post(route('tags.store'), ['name' => 'PHP'])->assertSessionHasErrors('name');
    $this->put(route('tags.update', $second), ['name' => $first->name])->assertSessionHasErrors('name');
});
