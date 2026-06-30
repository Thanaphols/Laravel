<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class Bookcontroller extends Controller 
{
    function index () {
        $query = Book::with('category')->latest()->get();
        return response()->json([
            'message' => 'ดึงข้อมูลสำเร็จ',
            'data' => $query,
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'book_name'   => 'required|string',
            'year'        => 'nullable|integer',
            'category_id' => 'required|exists:categorys,id',
            'image_path'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);
        $data = $request->all();

        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('books_images', 'public');
            $data['image_path'] = $path;
        } else {
            // 🚫 [กรณีที่ 2: ไม่มีรูป] บังคับให้เป็น null เพื่อไม่ให้เศษข้อมูลเก่าค้างคา
            $data['image_path'] = null;
        }

        // 3. บันทึกข้อมูลลงตาราง books
        $book = Book::create($data);

        return response()->json([
            'status'  => 'success',
            'message' => $request->hasFile('image_path') ? 'เพิ่มหนังสือพร้อมรูปภาพสำเร็จ!' : 'เพิ่มหนังสือ (ไม่มีรูปภาพ) สำเร็จ!',
            'data'    => $book
        ], 201);
    }
    public function updateBook(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'book_name'   => 'required|string',
            'year'        => 'nullable|integer',
            'category_id' => 'required|exists:categorys,id',
            'image_path'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $data = $request->all();
        if ($request->hasFile('image_path')) {
            
            if ($book->image_path && Storage::disk('public')->exists($book->image_path)) {
                Storage::disk('public')->delete($book->image_path);
            }

            $path = $request->file('image_path')->store('books_images', 'public');
            $data['image_path'] = $path;
        }
        $book->update($data);
        return response()->json([
            'status'  => 'success',
            'message' => 'อัปเดตข้อมูลหนังสือเรียบร้อยแล้ว!',
            'data'    => $book
        ], 200);
    }
    public function deleteBook($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'ลบหนังสือออกจากคลัง (Soft Delete) เรียบร้อยแล้ว!'
        ], 200);
        // return response()->json([
        //     'message'=>'delete ',
        // ]);
    }
}
