<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->where('status', '!=', 'suspended')->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
        }

        if ($user->role === 'seller') {
            $seller = $user->sellerProfile;
            if ($seller && $seller->status === 'pending') {
                return back()->withErrors(['email' => 'Your seller account is pending admin approval.'])->onlyInput('email');
            }
            if ($seller && $seller->status === 'suspended') {
                return back()->withErrors(['email' => 'Your seller account has been suspended.'])->onlyInput('email');
            }
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->to(match ($user->role) {
            'admin' => route('admin.dashboard'),
            'seller' => route('seller.dashboard'),
            default => route('customer.dashboard'),
        })->with('success', 'Welcome back, ' . $user->name . '!');
    }

    public function showRegister(Request $request)
    {
        return view('auth.register', ['type' => $request->get('type', 'customer')]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:6'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:customer,seller'],
            'shop_name' => ['nullable', 'string', 'max:150'],
            'shop_description' => ['nullable', 'string'],
        ]);

        if ($data['role'] === 'seller' && empty($data['shop_name'])) {
            return back()->withErrors(['shop_name' => 'Shop name is required for sellers.'])->withInput();
        }

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'phone' => $data['phone'] ?? null,
                'role' => $data['role'],
                'status' => 'active',
            ]);

            if ($data['role'] === 'seller') {
                Seller::create([
                    'user_id' => $user->id,
                    'shop_name' => $data['shop_name'],
                    'shop_description' => $data['shop_description'] ?? null,
                    'status' => 'pending',
                ]);
            }
        });

        return redirect()->route('login')->with('success', $data['role'] === 'seller'
            ? 'Seller account created! Awaiting admin approval.'
            : 'Account created! Please login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
