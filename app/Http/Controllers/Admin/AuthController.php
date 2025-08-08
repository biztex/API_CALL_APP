<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        $admin = Admin::where('email', $cred['email'])->first();

        if (!$admin || !Hash::check($cred['password'], $admin->password)) {
            return back()->withInput()->with('error', 'IDまたはパスワードが正しくありません。');
        }

        $request->session()->put('admin_id', $admin->id);
        $request->session()->regenerate();

        return redirect()->route('prompts.index')->with('success', 'ログインしました。');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'ログアウトしました。');
    }

    public function showPassword()
    {
        return view('auth.password');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required','min:8','confirmed'],
        ]);

        $admin = Admin::find($request->session()->get('admin_id'));

        if (!$admin || !Hash::check($data['current_password'], $admin->password)) {
            return back()->with('error', '現在のパスワードが違います。');
        }

        $admin->password = Hash::make($data['password']);
        $admin->save();

        return back()->with('success', 'パスワードを更新しました。');
    }

    public function showRegister()
    {
        // Allow public registration only if no admins exist; otherwise require login
        if (\App\Models\Admin::count() > 0 && !session()->has('admin_id')) {
            return redirect()->route('admin.login')->with('error', '登録は管理者のみ可能です。ログインしてください。');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // If there is at least one admin and the user is not logged in, block registration
        if (\App\Models\Admin::count() > 0 && !session()->has('admin_id')) {
            return redirect()->route('admin.login')->with('error', '登録は管理者のみ可能です。ログインしてください。');
        }

        $data = $request->validate([
            'email' => ['required','email','max:255','unique:admins,email'],
            'password' => ['required','min:8','confirmed'],
        ]);

        $admin = Admin::create([
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Auto-login if not already logged in
        if (!session()->has('admin_id')) {
            $request->session()->put('admin_id', $admin->id);
            $request->session()->regenerate();
        }

        return redirect()->route('prompts.index')->with('success', '管理者を登録しました。');
    }
}
