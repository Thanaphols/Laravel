<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\lends;
use App\Models\categorys;
use App\Models\Book;
class Dashboardcontroller extends Controller
{
    function index(){
        $totalBooks = Book::count();
        $lendBooks = Lends::where('lends_status','borrowed')->count();
        $totalUser = User::count();
        return response()->json([
            'message' => 'success',
            'data' => [
                'total_books' => $totalBooks,
                'borrowed_books' => $lendBooks,
                'total_users' => $totalUser,
            ]
        ],200);
    }
}
