<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    
    public function getProfile(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:users,id'
        ]);

        $id = (int) $request->query('id');

        $result = User::select('id','name','email')->where('id', $id)->get();

        return response()->json([
            'status' => 'success',
            'data' => $result
        ]);
    }

   
    public function updateUser(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:users,id',
            'name' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:150'
        ]);

        $id = $request->input('id');

        $user = User::findOrFail($id);

        $user->update($request->only(['name','email']));

        return response()->json([
            'status' => 'success',
            'rows_affected' => 1
        ]);
    }
}
