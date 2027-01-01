<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {

            $request->session()->regenerate();

            $user = Auth::user();

            // Admin Dashboard
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // Student Dashboard
            if ($user->role === 'student') {

                $student = Student::where('email', $user->email)->first();

                if ($student) {
                    return redirect()->route(
                        'students.dashboard',
                        $student->student_code
                    );
                }
            }

            // If role or student profile is invalid
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/index')->withErrors([
                'email' => 'Your account or student profile was not found.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Email or Password is incorrect.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/index');
    }
}
