<?php

use App\Models\Post;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

function authorizationPostData(array $overrides = []): array
{
    return array_merge([
        'title' => 'Article protege',
        'slug' => 'article-protege',
        'body' => 'Contenu assez long pour passer la validation.',
        'is_published' => '1',
    ], $overrides);
}

it('redirects a guest to the login page', function () {
    $post = Post::factory()->create();
    $this->get(route('posts.edit', $post))->assertRedirect(route('login'));
});

it('redirects a guest away from their articles', function () {
    $this->get(route('posts.mine'))->assertRedirect(route('login'));
});

it('shows only the signed-in user articles on their articles page', function () {
    $author = User::factory()->create();
    $ownPost = Post::factory()->create([
        'user_id' => $author->id,
        'title' => 'Mon article privé',
        'is_published' => false,
        'published_at' => null,
    ]);
    Post::factory()->create([
        'user_id' => User::factory()->create()->id,
        'title' => 'Article d’un autre auteur',
    ]);

    $this->actingAs($author)
        ->get(route('posts.mine'))
        ->assertOk()
        ->assertSee('Mes articles')
        ->assertSee($ownPost->title)
        ->assertDontSee('Article d’un autre auteur');
});

it('records the logged-in user as the author', function () {
    $author = User::factory()->create();
    $this->actingAs($author)
        ->post(route('posts.store'), authorizationPostData())
        ->assertRedirect();
    $this->assertDatabaseHas('posts', [
        'slug' => 'article-protege',
        'user_id' => $author->id,
    ]);
});

it('lets an author edit their own post', function () {
    $author = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $author->id]);
    $this->actingAs($author)->get(route('posts.edit', $post))->assertOk();
});

it('forbids an author to edit the post of another user', function () {
    $post = Post::factory()->create(['user_id' => User::factory()->create()->id]);
    $this->actingAs(User::factory()->create())
        ->get(route('posts.edit', $post))
        ->assertForbidden();
});

it('forbids an author to update the post of another user', function () {
    $post = Post::factory()->create(['user_id' => User::factory()->create()->id]);
    $this->actingAs(User::factory()->create())
        ->put(route('posts.update', $post), authorizationPostData())
        ->assertForbidden();
});

it('forbids an author to delete the post of another user', function () {
    $post = Post::factory()->create(['user_id' => User::factory()->create()->id]);
    $this->actingAs(User::factory()->create())
        ->delete(route('posts.destroy', $post))
        ->assertForbidden();
});

it('lets an admin update any post', function () {
    $post = Post::factory()->create(['user_id' => User::factory()->create()->id]);
    $this->actingAs(User::factory()->admin()->create())
        ->put(route('posts.update', $post), authorizationPostData())
        ->assertRedirect(route('posts.show', $post));
    $this->assertDatabaseHas('posts', ['id' => $post->id, 'slug' => 'article-protege']);
});

it('keeps the category back office for admins', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.categories.index'))
        ->assertForbidden();
});
