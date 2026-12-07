<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Models\User;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(User $user): View
    {
        $ratings = Rating::where('user_id', $user->id)
            ->with('rateable')
            ->latest()
            ->paginate(20);

        $total = Rating::where('user_id', $user->id)->count();
        $average = Rating::where('user_id', $user->id)->avg('score');

        return view('profile', compact('user', 'ratings', 'total', 'average'));
    }
}
