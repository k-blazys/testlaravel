<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function users()
    {
        return User::select('id', 'name as first_name', 'last_name', 'email');
    }

    public function index()
    {
        $users = $this->users()->orderBy('last_name')->orderBy('name')
            ->get()->keyBy('id')->all();

        return view('admin.users.index', ['users' => $users]);
    }

    public function edit(int $id)
    {
        return view('admin.users.edit', [
            'id' => $id,
            'user' => $this->users()->findOrFail($id),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
        ], [
            'required' => __('admin.required'),
            'email.email' => __('admin.invalid_email'),
            'email.unique' => __('account.validation.unique'),
            'max' => __('admin.too_long'),
        ]);

        $user->update([
            'name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', __('admin.saved'));
    }
}