<?php

namespace App\Http\Controllers;

use App\Models\ListeningStatus;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LibraryController extends Controller
{
    public function index(Request $request): View
    {
        $groups = ListeningStatus::where('user_id', $request->user()->id)
            ->with('listenable')
            ->latest('updated_at')
            ->get()
            ->groupBy('status');

        return view('library', compact('groups'));
    }
}
