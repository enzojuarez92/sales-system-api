<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::paginate(5);
        return response()->json($user);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'name'        => 'required|max:30',
        'lastname'    => 'required|max:30',
        'gender'      => 'required|min:1|max:1',
        'document'    => 'required|min:5|max:10|unique:users,document',
        'dateOfBirth' => 'required|date',
        'email'       => 'required|min:5|max:60|email|unique:users,email',
        'username'    => 'required|min:5|max:30|unique:users,username',
    ]);

    $user = User::create([
        'name'        => $validated['name'],
        'lastname'    => $validated['lastname'],
        'gender'      => $validated['gender'],
        'document'    => $validated['document'],
        'dateOfBirth' => $validated['dateOfBirth'],
        'email'       => $validated['email'],
        'username'    => $validated['username'],
        'password'    => bcrypt($validated['document'])
    ]);

    return response()->json($user, 201);
}

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        try{
            $user = User::find($id);
            return response()->json($user,200);
        }catch(Exception $e){
            return $e;
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
{
    $validated = $request->validate([
        'name'        => 'required|max:30',
        'lastname'    => 'required|max:30',
        'gender'      => 'required|min:1|max:1',
        'document'    => 'required|min:5|max:10|unique:users,document,' . $user->id,
        'dateOfBirth' => 'required|date',
        'email'       => 'required|min:5|max:60|email|unique:users,email,' . $user->id,
        'username'    => 'required|min:5|max:30|unique:users,username,' . $user->id,
    ]);

    $user->update($validated);

    return response()->json($user, 200);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return response()->json($user,'200');
    }
}
