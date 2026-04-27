<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_post()
    {
        $post = Post::create([
            'title'   => 'Test Project Post',
            'content' => 'This is the content of the test post.',
            'author'  => 'John Doe',
        ]);

        $this->assertDatabaseHas('posts', ['title' => 'Test Project Post']);
        $this->assertEquals('John Doe', $post->author);
    }

    /** @test */
    public function it_can_attach_tags_to_a_post()
    {
        $post = Post::create([
            'title'   => 'Tagged Post',
            'content' => 'Content here',
            'author'  => 'Jane',
        ]);

        $tag = Tag::create(['name' => 'Machine Learning', 'slug' => 'machine-learning']);
        $post->tags()->attach($tag->id);

        $this->assertTrue($post->tags->contains($tag));
        $this->assertEquals(1, $post->tags->count());
    }

    /** @test */
    public function it_can_update_a_post()
    {
        $post = Post::create([
            'title'   => 'Old Title',
            'content' => 'Old content',
            'author'  => 'Author',
        ]);

        $post->update(['title' => 'New Title']);

        $this->assertEquals('New Title', $post->fresh()->title);
    }

    /** @test */
    public function it_can_delete_a_post()
    {
        $post = Post::create([
            'title'   => 'Delete Me',
            'content' => 'Content',
            'author'  => 'Author',
        ]);

        $id = $post->id;
        $post->delete();

        $this->assertDatabaseMissing('posts', ['id' => $id]);
    }

    /** @test */
    public function it_generates_excerpt_from_content_when_empty()
    {
        $post = Post::create([
            'title'   => 'No Excerpt',
            'content' => 'This is a long content that should be trimmed to generate an excerpt automatically.',
            'author'  => 'Author',
            'excerpt' => null,
        ]);

        $this->assertNotNull($post->excerpt);
    }
}