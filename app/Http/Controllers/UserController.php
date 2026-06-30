<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
class UserController extends Controller
{
    public function show(Request $request)
    {
         $user = User::all();
            return response()->json([
                'status'=>'success',
                'data' => $user
            ],200);
        // return view('books', compact('user'));
    }
    public function showUser(string $name)
        {
            $user = User::where('name',$name)->firstOrFail();
            return response()->json([
                'status' => 'success',
                'data' => $user
            ],200);
        }

    public function findNameUser(string $name)
        {
            $user = User::where('name',$name)->get();
            return response()->json([
                'status'=>'success',
                'data' => $user
            ],200);
        }    
    public function findOneUser(string $find)
        {
            $user = User::where('name',$find)->first();
            return response()->json([
                'status' => 'success',
                'data' => $user
            ],200);
        }    
    public function findLimitUser(string $name)
        {
            $user = User::where('name',$name)->limit(3)->get();
            return response()->json([
                'status' => 'success',
                'data' => $user
            ],200);
        }    
    public function paginateUser(Request $request)
        {
            $user = User::paginate(2);
            return response()->json([
                'status' => 'success',
                'data' => $user
            ],200);
        } 
    public function addUser(Request $request) {
        $Validdata = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ]);
        
        $checkName = User::where('email',$Validdata['email'])->first();
        if($checkName){
            return response()->json([
                'message' => 'มี email นี้ในระบบแล้ว',
            ],409);
        }
        $Validdata['password'] = Hash::make($Validdata['password']);
        $user = User::create($Validdata);
        return response()->json([
            'message'=> 'User Add',
            'data' => $user
        ],201);
    }
    public function userUpdate(Request $request,string $id)
        {
            $user = User::findOrFail($id);

            $validData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
            ]);
            
            $user->update($validData);
            return response()->json([   
                'status' => 'success',
                'message' => 'update Successfully',
                'data' => $user
            ],200);
        }
        public function deleteUser(string $id)
            {
                $user = User::findOrFail($id);
                $user->delete();
                return response()->json([
                    'status' => 'success',
                    'message' => 'Delete User Successfully'
                ],200);
            }
        public function deleteUserReal(string $id)
        {
            $user = User::findOrFail($id);
            $user->forceDelete();
            return response()->json([
                'staus' => 'success',
                'message' => 'Delete Successfully'
            ],200);
        }
        public function dashboardData(){
            // $validData = [
                
            // ]
        }
}
