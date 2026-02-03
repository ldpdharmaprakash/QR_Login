<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class QRLoginController extends Controller
{
    public function login($token)
    {
        $user = User::where('qr_token', $token)->first();

        if (!$user) {
            return redirect('/login')->with('error', 'Invalid or expired QR.');
        }

        Auth::login($user);

        return redirect($this->redirectRole($user));
    }

    private function redirectRole($user)
    {
        return match ($user->role) {
            'student' => '/student/dashboard',
            'staff' => '/staff/dashboard',
            'hod' => '/hod/dashboard',
            'warden' => '/warden/dashboard',
            'security' => '/security/dashboard',
            default => '/dashboard',
        };
    }

    public function regenerateQR(Request $request)
    {
        $user = Auth::user();
        $user->update(['qr_token' => \Illuminate\Support\Str::uuid()]);
        
        return back()->with('success', 'QR Code regenerated successfully!');
    }
}
