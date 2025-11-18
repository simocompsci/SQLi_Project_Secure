<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
  
    public function getAllUsers()
    {
        $users = User::where('id', '!=', 12)->get();

        return response()->json($users);
    }

   
    public function searchUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $name = $request->input('name');

        // Use parameterized binding - Laravel's Eloquent automatically escapes values
        // The ? placeholders are bound securely with the values array
        $result = User::whereRaw('name LIKE ?', ['%' . $name . '%'])->get();

        return response()->json($result);
    }

    
    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'name' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:150',
        ]);

        $user = User::findOrFail($id);

        $user->update($request->only(['name', 'email']));

        return response()->json(['message' => 'User updated.']);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return response()->json(['message' => 'User deleted.']);
    }
}
