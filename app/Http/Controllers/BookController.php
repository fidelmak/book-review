<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\Book;
use App\Models\Review;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $title = $request->input('title');
        $filter = $request->input('filter', '');

        $books = Book::when($title, function ($query, $title) {
            return $query->title($title);
        });


        $books = match ($filter) {
            'popular_last_month' => $books->popularLastMonth(),
            'popular_last_6months' => $books->PopularLas6Months(),
            'highest_rated_last_month' => $books->HighestRatedLastMonth(),
            'highest_rated_last_6months' => $books->HighestRatedLast6Months(),

            default => $books->latest()->withAverageRatings()->withReviewsCount()



        };
        // $books = $books->get();

        //$books = Cache::remember('books', 3600, fn() => $books->get());
        // $cacheKey = 'books:' . $filter . ':' . $title;
        // $books = cache()->remember($cacheKey, 3600, fn() => $books->get());
        // return view('books.index', ['books' => $books]);

        $cacheKey = 'books:v3:' . $filter . ':' . ($title ?? '');

        $bookData = cache()->remember(
            $cacheKey,
            3600,
            fn() => $books->get()->toArray()
        );

        $books = Book::hydrate($bookData);

        return view('books.index', ['books' => $books]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    // public function show(Book $book)
    // {

    //     $cacheKey = "book:{$book->id}:show";
    //     $book = cache()->remember($cacheKey, 3600, fn() => $book->load([
    //         'reviews' => fn($query) => $query->latest()
    //     ]));

    //     // $book = cache()->remember(
    //     //     $cacheKey,
    //     //     3000,
    //     //     fn() => $book->load([
    //     //         'reviews' => fn($query) => $query->latest()
    //     //     ])
    //     // );

    //     return View('books.show', ['book' => $book]);
    // }

    public function show(int $id)
    {
        $cacheKey = "book:{$id}:reviews:v4";

        $bookData = cache()->remember(
            $cacheKey,
            3600,
            fn() => Book::with([
                'reviews' => fn($query) => $query->latest()
            ])->withAverageRatings()->withReviewsCount()->findOrFail($id)->toArray()
        );

        $reviews = $bookData['reviews'] ?? [];
        unset($bookData['reviews']);

        $book = (new Book)->newFromBuilder($bookData);
        $book->setRelation('reviews', Review::hydrate($reviews));

        return view('books.show', ['book' => $book]);
    }

    // public function show(Book $book)
    // {
    //     $cacheKey = "book:{$book->id}:reviews:v2";

    //     $reviewData = cache()->remember(
    //         $cacheKey,
    //         3600,
    //         fn() => $book->reviews()->latest()->get()->toArray()
    //     );

    //     $book->setRelation('reviews', Review::hydrate($reviewData));

    //     return view('books.show', ['book' => $book]);
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
