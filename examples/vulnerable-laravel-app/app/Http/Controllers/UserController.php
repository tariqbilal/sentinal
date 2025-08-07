<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UserController extends Controller
{
    // VULNERABLE: SQL Injection
    public function searchUsers(Request $request)
    {
        $searchTerm = $request->input('search');
        
        // VULNERABLE: Direct variable interpolation in SQL
        $users = DB::select("SELECT * FROM users WHERE name LIKE '%$searchTerm%'");
        
        // VULNERABLE: Raw query with user input
        $users2 = DB::raw("SELECT * FROM users WHERE email = '$searchTerm'");
        
        return response()->json($users);
    }

    // VULNERABLE: XSS - No output escaping
    public function displayUser(Request $request)
    {
        $userData = $request->input('user_data');
        
        // VULNERABLE: Direct output without escaping
        return view('user.profile', ['userData' => $userData]);
    }

    // VULNERABLE: File Upload without validation
    public function uploadAvatar(Request $request)
    {
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            
            // VULNERABLE: No file type validation
            $path = $file->store('avatars');
            
            return response()->json(['path' => $path]);
        }
    }

    // VULNERABLE: Missing CSRF protection
    public function updateProfile(Request $request)
    {
        // VULNERABLE: No CSRF token validation
        $user = auth()->user();
        $user->update($request->all());
        
        return response()->json(['message' => 'Profile updated']);
    }

    // VULNERABLE: Authentication bypass
    public function adminPanel(Request $request)
    {
        // VULNERABLE: Weak authentication check
        if ($request->input('is_admin') == 1) {
            return view('admin.panel');
        }
        
        return redirect('/');
    }
}
