<?php

namespace App\Http\Controllers;

use App\Models\User;
use Hash;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('is_admin',0)->get();
        return view('admin.create.create-user',compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|string|email|max:255|unique:users,email',
            'user_password' => 'required|string',
            'user_confirm_password' => 'required|same:user_password',
        ]);

        // Create user
        $user = new User();
        $user->name = $request->user_name;
        $user->email = $request->user_email;
        $user->password = Hash::make($request->user_password);
        $user->save();

        // Redirect or return response
        return redirect()->back()->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('admin.edit.edit-user', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  User $user)
    {
        $request->validate([
             'user_name' => 'required|string|max:255',
             'user_email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
             'user_password' => 'nullable|string|min:8',
             'user_confirm_password' => 'same:user_password',
         ]);

         $user->name = $request->user_name;
         $user->email = $request->user_email;

         // Update password only if provided
         if (!empty($request->user_password)) {
             $user->password = Hash::make($request->user_password);
         }

         $user->save();

         return redirect()->back()->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.create')->with('success', 'User deleted successfully.');
    }
}
