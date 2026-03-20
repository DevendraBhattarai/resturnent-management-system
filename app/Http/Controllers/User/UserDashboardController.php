<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get user statistics
        $stats = [
            'total_orders' => $user->orders()->count(),
            'active_orders' => $user->orders()->active()->count(),
            'upcoming_reservations' => $user->reservations()->upcoming()->count(),
            'rewards_points' => 850, // Implement your rewards system
        ];
        
        return view('user.dashboard', compact('stats'));
    }
}