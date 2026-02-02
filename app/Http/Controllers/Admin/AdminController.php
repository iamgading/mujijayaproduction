<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'products' => \App\Models\Product::count(),
            'categories' => \App\Models\Category::count(),
            'contacts' => \App\Models\Contact::count(),
            'users' => \App\Models\User::where('role', 'admin')->count(),
        ];

        $recentProducts = \App\Models\Product::latest()->take(5)->get();
        $recentContacts = \App\Models\Contact::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentProducts', 'recentContacts'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
