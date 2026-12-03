<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;

it('lists only published posts with the resource shape', function () {
    Post::factory()->published()->count(2)->create();
    Post::factory()->create(['title' => 'Brouillon caché']);

    $this->getJson('/api/posts')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonStructure([
            'data' => ['*' => ['id', 'title', 'slug', 'excerpt', 'published_at', 'author', 'category', 'url']],
            'links' => ['first', 'last', 'prev', 'next'],
            'meta' => ['current_page', 'last_page', 'per_page', 'total'],
        ]);
});

it('filters posts by category slug', function () {
    $category = Category::factory()->create();
    Post::factory()->published()->create(['category_id' => $category->id, 'title' => 'Dans la catégorie']);
    Post::factory()->published()->create(['category_id' => $category->id, 'title' => 'Autre article de la catégorie']);
    Post::factory()->published()->create(['title' => 'Hors catégorie']);

    $response = $this->getJson('/api/posts?category='.$category->slug.'&per_page=1')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.category.slug', $category->slug);

    parse_str(parse_url($response->json('links.next'), PHP_URL_QUERY), $nextQuery);

    expect($nextQuery)->toMatchArray([
        'category' => $category->slug,
        'per_page' => '1',
    ]);
});

it('filters posts by tag slug', function () {
    $tag = Tag::factory()->create();
    $matchingPost = Post::factory()->published()->create();
    $matchingPost->tags()->attach($tag);
    Post::factory()->published()->create();

    $this->getJson('/api/posts?tag='.$tag->slug)
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.tags', [$tag->name]);
});

it('rejects unknown category and tag slugs in French', function () {
    $this->getJson('/api/posts?category=inexistante')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['category'])
        ->assertJsonPath('errors.category.0', 'La valeur sélectionnée pour le champ catégorie est invalide.');

    $this->getJson('/api/posts?tag=inexistant')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['tag']);
});

it('lists categories with their published post count and returns JSON for missing categories', function () {
    $category = Category::factory()->create();
    Post::factory()->published()->count(2)->create(['category_id' => $category->id]);
    Post::factory()->create(['category_id' => $category->id]);

    $this->getJson('/api/categories')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.slug', $category->slug)
        ->assertJsonPath('data.0.posts_count', 2);

    $this->getJson('/api/categories/'.$category->id)
        ->assertOk()
        ->assertJsonPath('data.posts_count', 2);

    $this->getJson('/api/categories/999999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});
