<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;

class ProfileController extends Controller
{
    /**
     * Display user profile with activated packages
     */
    public function index()
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        $activeSubscription = $user->activeSubscription;
        $allSubscriptions = $user->subscriptions()->with('package')->orderBy('created_at', 'desc')->get();

        return view('profile.index', [
            'title' => 'My Profile - ProPay',
            'user' => $user,
            'activeSubscription' => $activeSubscription,
            'allSubscriptions' => $allSubscriptions,
        ]);
    }
}
