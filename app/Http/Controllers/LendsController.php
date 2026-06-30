<?php

namespace App\Http\Controllers;

use App\Models\lends;
use App\Models\Book;
use Illuminate\Http\Request;

class LendsController extends Controller
{
    public function index(Request $request)
    {
        $query = lends::with(['book.category', 'user'])->latest();

        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->whereHas('book', function($bq) use ($searchTerm) {
                    $bq->where('book_name', 'LIKE', '%' . $searchTerm . '%');
                })->orWhereHas('user', function($uq) use ($searchTerm) {
                    $uq->where('name', 'LIKE', '%' . $searchTerm . '%');
                });
            });
        }

        $lends = $query->paginate(10);

        return response()->json([
            'message' => 'success',
            'data' => $lends
        ], 200);
    }

    /**
     * Handle borrowing of a book.
     */
    public function borrowBook(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
        ]);

        // Check if the book is already borrowed
        $isAlreadyBorrowed = lends::where('book_id', $request->book_id)
            ->where('lends_status', 'borrowed')
            ->exists();

        if ($isAlreadyBorrowed) {
            return response()->json([
                'status' => 'error',
                'message' => 'หนังสือเล่มนี้กำลังถูกยืมอยู่ ไม่สามารถยืมซ้ำได้'
            ], 409);
        }

        $lend = lends::create([
            'user_id' => $request->user_id,
            'book_id' => $request->book_id,
            'start_date' => now(),
            'lends_status' => 'borrowed',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'ยืมหนังสือสำเร็จเรียบร้อยแล้ว!',
            'data' => $lend
        ], 201);
    }

    /**
     * Handle returning of a borrowed book.
     */
    public function returnBook(Request $request, $id)
    {
        $lend = lends::where('id', $id)
            ->where('lends_status', 'borrowed')
            ->firstOrFail();

        $lend->update([
            'lends_status' => 'returned',
            'end_date' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'คืนหนังสือเรียบร้อยแล้ว!',
            'data' => $lend
        ], 200);
    }
}
