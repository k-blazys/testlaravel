<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = session('users', config('demo_users'));

        return view('admin.users.index', ['users' => $users]);
    }

    public function edit(int $id)
    {
        $users = session('users', config('demo_users'));
        abort_unless(isset($users[$id]), 404);

        return view('admin.users.edit', ['id' => $id, 'user' => $users[$id]]);
    }

    public function update(Request $request, int $id)
    {
        $users = session('users', config('demo_users'));
        abort_unless(isset($users[$id]), 404);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
        ], [
            'required' => __('admin.required'),
            'email.email' => __('admin.invalid_email'),
            'max' => __('admin.too_long'),
        ]);

        $users[$id] = $data;
        session(['users' => $users]);

        return redirect()->route('admin.users.index')->with('success', __('admin.saved'));
    }
}