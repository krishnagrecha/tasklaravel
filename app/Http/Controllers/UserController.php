<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('user.index', ['users' => $users]);
    }

    public function create()
    {
        $users = User::all();
        return view('user.create', compact('users'));
    }

    public function store(Request $request)
    {
        $user = new User;

        if ($request->hasFile('image_file')) {
            $image = $request->file('image_file');
            $filename = time() . '_' . $image->getClientOriginalName();

            if (!file_exists(public_path('images/users'))) {
                mkdir(public_path('images/users'), 0777, true);
            }

            $image->move(public_path('images/users'), $filename);

            $imagePath = 'images/users/' . $filename;
            $user->image_file = $imagePath;
        }

        $user->name = $request->name;
        $user->number = $request->number;
        $user->email = $request->email;
        
        $user->password = $request->password;

        $user->save();

        return redirect()->route('users.index');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('user.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($request->hasFile('image_file')) {
            $image = $request->file('image_file');
            $filename = time() . '_' . $image->getClientOriginalName();

            if (!file_exists(public_path('images/users'))) {
                mkdir(public_path('images/users'), 0777, true);
            }

            $image->move(public_path('images/users'), $filename);

            $imagePath = 'images/users/' . $filename;
            $user->image_file = $imagePath;
        }

        $user->name = $request->name;
        $user->number = $request->number;
        $user->email = $request->email;

        // Only update password if provided
        if ($request->filled('password')) {
            $user->password = $request->password;
        }

        $user->save();

        return redirect()->route('users.index');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index');
    }
}
