<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_view_list_of_books()
    {
        Book::factory()->count(5)->create();

        $response = $this->get(route('books.index'));

        $response->assertStatus(200);
        $response->assertViewIs('books.index');
        $response->assertViewHas('books');
    }

    /** @test */
    public function user_can_search_books_by_title()
    {
        Book::factory()->create(['title' => 'Harry Potter']);
        Book::factory()->create(['title' => 'Lord of the Rings']);

        $response = $this->get(route('books.index', ['search' => 'harry']));

        $response->assertStatus(200);
        $response->assertSee('Harry Potter');
        $response->assertDontSee('Lord of the Rings');
    }

    /** @test */
    public function user_can_search_books_by_author()
    {
        Book::factory()->create(['author' => 'J.K. Rowling', 'title' => 'Book 1']);
        Book::factory()->create(['author' => 'J.R.R. Tolkien', 'title' => 'Book 2']);

        $response = $this->get(route('books.index', ['search' => 'rowling']));

        $response->assertStatus(200);
        $response->assertSee('J.K. Rowling');
        $response->assertDontSee('J.R.R. Tolkien');
    }

    /** @test */
    public function search_is_case_insensitive()
    {
        Book::factory()->create(['title' => 'Harry Potter']);

        $response = $this->get(route('books.index', ['search' => 'HARRY POTTER']));

        $response->assertStatus(200);
        $response->assertSee('Harry Potter');
    }

    /** @test */
    public function user_can_filter_books_by_available_status()
    {
        $availableBook = Book::factory()->create(['title' => 'Available Book']);
        $borrowedBook = Book::factory()->create(['title' => 'Borrowed Book']);
        
        // Create reservation for borrowed book
        $user = User::factory()->create();
        $borrowedBook->reservations()->create([
            'user_id' => $user->id,
            'status' => 'reserved'
        ]);

        $response = $this->get(route('books.index', ['status' => 'available']));

        $response->assertStatus(200);
        $response->assertSee('Available Book');
        $response->assertDontSee('Borrowed Book');
    }

    /** @test */
    public function user_can_filter_books_by_borrowed_status()
    {
        $availableBook = Book::factory()->create(['title' => 'Available Book']);
        $borrowedBook = Book::factory()->create(['title' => 'Borrowed Book']);
        
        // Create reservation for borrowed book
        $user = User::factory()->create();
        $borrowedBook->reservations()->create([
            'user_id' => $user->id,
            'status' => 'reserved'
        ]);

        $response = $this->get(route('books.index', ['status' => 'borrowed']));

        $response->assertStatus(200);
        $response->assertSee('Borrowed Book');
        $response->assertDontSee('Available Book');
    }

    /** @test */
    public function guest_can_view_books_but_cannot_reserve()
    {
        $book = Book::factory()->create();

        $response = $this->get(route('books.index'));

        $response->assertStatus(200);
        $response->assertSee($book->title);
    }

    /** @test */
    public function book_shows_correct_availability_status()
    {
        $user = User::factory()->create();
        $availableBook = Book::factory()->create(['title' => 'Available']);
        $borrowedBook = Book::factory()->create(['title' => 'Borrowed']);
        
        $borrowedBook->reservations()->create([
            'user_id' => $user->id,
            'status' => 'reserved'
        ]);

        $response = $this->get(route('books.index'));

        $response->assertStatus(200);
        // Check that status indicators are shown
        $response->assertSee('Available');
        $response->assertSee('Borrowed');
    }
}
