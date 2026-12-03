<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;

it('returns only published posts in a safe paginated resource', function () {
    Post::factory()->published()->count(6)->create();
    Post::factory()->create(['title' => 'Brouillon privé', 'is_published' => false]);

    $response = $this->getJson(route('api.posts.index'));

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [[
                'id',
                'title',
                'slug',
                'excerpt',
                'published_at',
                'author',
                'category',
                'tags',
                'url',
            ]],
            'links' => ['first', 'last', 'prev', 'next'],
            'meta' => ['current_page', 'per_page', 'last_page', 'total'],
        ])
        ->assertJsonCount(5, 'data')
        ->assertJsonMissingPath('data.0.body')
        ->assertJsonMissingPath('data.0.user_id')
        ->assertJsonMissingPath('data.0.email');

    expect(collect($response->json('data'))->pluck('title'))->not->toContain('Brouillon privé');
    expect($response->json('data.0.published_at'))->toEndWith('+00:00');
});

it('keeps per_page in pagination links and rejects values outside the allowed range', function () {
    Post::factory()->published()->count(5)->create();

    $response = $this->getJson(route('api.posts.index', ['per_page' => 2]));
    $response->assertOk()
        ->assertJsonPath('meta.per_page', 2)
        ->assertJsonPath('meta.current_page', 1);
    expect($response->json('links.next'))->toContain('per_page=2');

    $this->getJson(route('api.posts.index', ['per_page' => 500]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('per_page')
        ->assertJsonPath('errors.per_page.0', 'Le champ nombre par page ne doit pas dépasser 50.');
});

it('rejects a non-integer per_page value with a translated error', function () {
    $this->getJson(route('api.posts.index', ['per_page' => 'abc']))
        ->assertUnprocessable()
        ->assertJsonPath('errors.per_page.0', 'Le champ nombre par page doit être un nombre entier.');
});

it('returns a published post with its author, category, tags and body', function () {
    $category = Category::factory()->create();
    $tag = Tag::factory()->create(['name' => 'API']);
    $post = Post::factory()->published()->create([
        'category_id' => $category->id,
        'body' => 'Le contenu complet de cet article publié.',
    ]);
    $post->tags()->attach($tag);

    $this->getJson(route('api.posts.show', $post))
        ->assertOk()
        ->assertJsonPath('data.id', $post->id)
        ->assertJsonPath('data.body', 'Le contenu complet de cet article publié.')
        ->assertJsonPath('data.category.id', $category->id)
        ->assertJsonPath('data.tags', ['API'])
        ->assertJsonMissingPath('data.user_id')
        ->assertJsonMissingPath('data.email');
});

it('returns JSON errors for a missing post and a draft', function () {
    $this->getJson('/api/posts/999999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);

    $draft = Post::factory()->create(['is_published' => false]);

    $this->getJson(route('api.posts.show', $draft))
        ->assertForbidden()
        ->assertJsonPath('message', 'This action is unauthorized.');
});

it('keeps the Sanctum user endpoint unauthenticated until a token is supplied', function () {
    $this->getJson('/api/user')
        ->assertUnauthorized()
        ->assertJsonPath('message', 'Unauthenticated.');
});
