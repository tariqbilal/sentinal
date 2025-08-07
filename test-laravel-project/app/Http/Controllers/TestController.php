<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    // VULNERABLE: SQL Injection
    public function search(Request $request)
    {
        $search = $request->input("search");
        $users = DB::select("SELECT * FROM users WHERE name LIKE '%$search%'");
        return response()->json($users);
    }
    
    // VULNERABLE: XSS
    public function display(Request $request)
    {
        $data = $request->input("data");
        return view("test", ["data" => $data]);
    }
    
    // VULNERABLE: File Upload
    public function upload(Request $request)
    {
        if ($request->hasFile("file")) {
            $path = $request->file("file")->store("uploads");
            return response()->json(["path" => $path]);
        }
    }
    
    // VULNERABLE: Weak Auth
    public function admin(Request $request)
    {
        if ($request->input("admin") == 1) {
            return view("admin");
        }
    }
}