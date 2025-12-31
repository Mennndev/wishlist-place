<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $stats = [
            'total' => Wishlist::count(),
            'visited' => Wishlist::visited()->count(),
            'pending' => Wishlist::pending()->count(),
        ];

        $recentWishlists = Wishlist::with('creator')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentWishlists'));
    }
}
