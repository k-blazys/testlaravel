<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate(
            ['email' => 'required|email', 'password' => 'required|string'],
            __('account.validation')
        );

        if (!Auth::attempt($credentials)) {
            return back()->withErrors(['email' => __('account.login_failed')])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], __('account.validation'));

        $user = DB::transaction(function () use ($data) {
            $client = Role::where('name', 'client')->firstOrFail();
            $user = User::create($data);
            $user->roles()->attach($client->id);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}