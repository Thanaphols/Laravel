<?php

namespace App\Http\Controllers;
use App\Models\categorys;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
class CategorysController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Categorys::withCount('books');
        if($request->has('search') && $request->search != ''){
            $searchTerm = $request->search;
            $query->where('category_name', 'LIKE', '%' . $searchTerm . '%');
            }
        $category = $query->paginate(4);
        return response()->json([
            'message'=> 'success',
            'data'=> $category,
        ],200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
       
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
         $Validdata = $request->validate([
            'category_name'=> 'required|string|max:255',
        ]);
        $checkName = Categorys::where('category_name',$Validdata['category_name'])->first();
        if($checkName){
            return response()->json([
                'message' => 'มีหมวดหมู่นี้แล้ว',
            ],409);
        }
        $category = Categorys::create($Validdata);
        return response()->json([
            'message' => 'success',
            'data' => $category,
        ],201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\categorys  $categorys
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
        $query = Categorys::select('id','category_name')->get();
        return response()->json([
            'message' => 'ดึงข้อมูลหมวดหมู่สำเร็จ',
            'data' => $query,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\categorys  $categorys
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, string $id)
    {
       
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\categorys  $categorys
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, string $id)
    {
         $category = Categorys::findOrFail($id);
        $validData = $request->validate([
            'category_name' => 'required|string|max:255',
        ]);
        $checkName = Categorys::where('category_name', $request->category_name)
                            ->where('id', '!=', $id)
                            ->first();
        if ($checkName) {
            return response()->json([
                'status' => 'error',
                'message' => 'ชื่อหมวดหมู่นี้มีอยู่ในระบบแล้ว',
            ], 409); 
        }
        $category->update($validData);
        
        return response()->json([   
            'status' => 'success',
            'message' => 'แก้ไขหมวดหมู่สำเร็จ',
            'data' => $category
        ], 200);
    }
    public function delete(Request $request,string $id)
    {
        $user = Categorys::findOrFail($id);
        $user->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'ลบหมวดหมู่สำเร็จ'
        ],200);
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\categorys  $categorys
     * @return \Illuminate\Http\Response
     */
    public function destroy(categorys $categorys)
    {
        //
    }
}
