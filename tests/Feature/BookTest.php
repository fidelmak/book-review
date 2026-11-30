<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_shows_books_and_average_ratings_for_latest_filter(): void
    {
        $book = Book::factory()->create([
            'title' => 'Laravel Book',
            'author' => 'Taylor Otwell',
        ]);

        Review::factory()->create([
            'book_id' => $book->id,
            'review' => 'Awesome!',
            'ratings' => 5,
        ]);

        $response = $this->get('/books');

        $response->assertStatus(200);
        $response->assertSee('Laravel Book');
        $response->assertSee('Taylor Otwell');
        $response->assertSee('5.0');
        $response->assertSee('out of 1 review');
    }

    public function test_index_shows_all_filter_options(): void
    {
        $book = Book::factory()->create([
            'title' => 'Popular & Rated Book',
        ]);

        Review::factory()->count(5)->create([
            'book_id' => $book->id,
            'ratings' => 5,
            'created_at' => now(),
        ]);

        foreach (['popular_last_month', 'popular_last_6months', 'highest_rated_last_month', 'highest_rated_last_6months'] as $filter) {
            $response = $this->get("/books?filter={$filter}");
            $response->assertStatus(200);
            $response->assertSee('Popular &amp; Rated Book', false);
        }
    }

    public function test_can_view_book_show_page(): void
    {
        $book = Book::factory()->create([
            'title' => 'Test Book Title',
            'author' => 'Test Author',
        ]);

        Review::factory()->create([
            'book_id' => $book->id,
            'review' => 'Great book!',
            'ratings' => 5,
        ]);

        $response = $this->get("/books/{$book->id}");

        $response->assertStatus(200);
        $response->assertSee('Test Book Title');
        $response->assertSee('Test Author');
        $response->assertSee('Great book!');
        $response->assertSee('5.0');
    }
}
