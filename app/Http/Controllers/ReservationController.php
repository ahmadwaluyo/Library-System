<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Book;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\Redis;
use App\Mail\BookAvailable;

class ReservationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $activeReservations = Reservation::where('user_id', $user->id)
            ->where('status', 'reserved')
            ->with('book')
            ->latest()
            ->get();
            
        $queuedReservations = Reservation::where('user_id', $user->id)
            ->where('status', 'queued')
            ->with('book')
            ->latest()
            ->get();
            
        return view('reservations.index', compact('activeReservations', 'queuedReservations'));
    }

    public function store(Request $request)
    {
        $request->validate(['book_id' => 'required|exists:books,id']);
        
        $user = auth()->user(); 

        $book = Book::findOrFail($request->book_id);
        $stockKey = "book_stock_{$book->id}";

        // Initialize Redis key if missing
        if (!Redis::exists($stockKey)) {
            Redis::set($stockKey, $book->stock);
        }

        if (Redis::decr($stockKey) >= 0) {
            // Success
            $reservation = Reservation::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'status' => 'reserved',
            ]);
            
            // Sync DB
            $book->decrement('stock');

            // Send email notification
            try {
                \Mail::to($user->email)->send(new \App\Mail\ReservationCreated($reservation));
            } catch (\Exception $e) {
                \Log::error('Email sending failed: ' . $e->getMessage());
            }
            
            return redirect()->back()->with('success', 'Book reserved successfully!');
        } else {
            // Revert and Queue
            Redis::incr($stockKey);
            
            Reservation::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'status' => 'queued',
            ]);
            
            return redirect()->back()->with('warning', 'Book unavailable. You have been queued.');
        }
    }

    public function returnBook(Request $request)
    {
        $book = Book::findOrFail($request->book_id);
        
        // Find active reservation for this book (simplified for demo: just take latest reserved)
        $reservation = Reservation::where('book_id', $book->id)
            ->where('status', 'reserved')
            ->latest()
            ->first();

        if ($reservation) {
            $reservation->update(['status' => 'returned']);
            
            // Increment logic
            $stockKey = "book_stock_{$book->id}";
            Redis::incr($stockKey);
            $book->increment('stock');
            
            // Check Queue
            $nextInQueue = Reservation::where('book_id', $book->id)
                ->where('status', 'queued')
                ->oldest() // First come first serve
                ->first();
                
            if ($nextInQueue) {
                // Promote first in queue
                if (Redis::decr($stockKey) >= 0) {
                    $nextInQueue->update(['status' => 'reserved']);
                    $book->decrement('stock');
                    
                    // Send email notification
                    try {
                        \Mail::to($nextInQueue->user->email)->send(new \App\Mail\BookAvailable($book, $nextInQueue->user));
                    } catch (\Exception $e) {
                        \Log::error('Email sending failed: ' . $e->getMessage());
                    }
                    
                    return redirect()->back()->with('success', 'Book returned. Next user in queue has been notified!');
                }
            }

            return redirect()->back()->with('success', 'Book returned successfully.');
        }

        return redirect()->back()->with('error', 'No active reservation found.');
    }
}
