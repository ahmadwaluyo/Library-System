<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        $query = Book::query()->withCount([
            'reservations as reserved_count' => function ($query) {
                $query->where('status', 'reserved');
            },
            'reservations as queue_count' => function ($query) {
                $query->where('status', 'queued');
            }
        ]);
        
        if ($user) {
            $query->with(['reservations' => function ($q) use ($user) {
                $q->where('user_id', $user->id)->whereIn('status', ['reserved', 'queued']);
            }]);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereRaw('LOWER(title) LIKE ?', ['%' . strtolower($search) . '%'])
                  ->orWhereRaw('LOWER(author) LIKE ?', ['%' . strtolower($search) . '%']);
            });
        }

        // Filter by status (available/borrowed)
        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'available') {
                // Books with no active reservations
                $query->whereDoesntHave('reservations', function($q) {
                    $q->where('status', 'reserved');
                });
            } elseif ($status === 'borrowed') {
                // Books with active reservations
                $query->whereHas('reservations', function($q) {
                    $q->where('status', 'reserved');
                });
            }
        }

        $books = $query->paginate(10);
        
        // Add user's reservation status to each book if logged in
        if ($user) {
            $books->getCollection()->transform(function ($book) use ($user) {
                $userReservation = $book->reservations
                    ->where('user_id', $user->id)
                    ->whereIn('status', ['reserved', 'queued'])
                    ->first();
                    
                $book->user_reservation_status = $userReservation ? $userReservation->status : null;
                return $book;
            });
        }

        return view('books.index', compact('books'));
    }
}
