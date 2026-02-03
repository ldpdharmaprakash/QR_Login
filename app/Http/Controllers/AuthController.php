<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AuthController extends Controller
{
    // Show registration form
    public function showRegister(): View
    {
        return view('auth.register');
    }

    // Handle user registration
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'qr_token' => Str::uuid(), // Generate unique QR token
            'role' => 'user',
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Registration successful! Your QR code has been generated.');
    }

    // Show login form
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // Handle traditional login
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            return redirect()->route('dashboard')
                ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // Handle QR login
    public function qrLogin(string $qrToken): RedirectResponse
    {
        $user = User::where('qr_token', $qrToken)->first();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Invalid QR code. Please try again.');
        }

        Auth::login($user);
        
        return redirect()->route('dashboard')
            ->with('success', 'Welcome back, ' . $user->name . '! You logged in via QR code.');
    }

    // Show QR login scanner page
    public function showQRLogin(): View
    {
        return view('auth.qr-login');
    }

    // Logout user
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully.');
    }

    // Show user dashboard
    public function dashboard(): View
    {
        $user = Auth::user();
        return view('dashboard', compact('user'));
    }

    // Regenerate QR token
    public function regenerateQR(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $user->update(['qr_token' => Str::uuid()]);
        
        return back()->with('success', 'Your QR code has been regenerated successfully.');
    }

    // Show profile
    public function profile(): View
    {
        $user = Auth::user();
        return view('auth.profile', compact('user'));
    }

    // Update profile
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully!');
    }
}
