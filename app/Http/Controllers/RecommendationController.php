<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Recommendation;
use App\Models\Track;
use App\Models\User;
use App\Services\RecommendationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecommendationController extends Controller
{
    public function index(Request $request, RecommendationService $service): View
    {
        $user = $request->user();

        $automatic = $service->forUser($user, 12);

        $received = Recommendation::where('to_user_id', $user->id)
            ->with(['from', 'recommendable'])
            ->latest()
            ->get();

        $newIds = $received->whereNull('read_at')->pluck('id');

        $sent = Recommendation::where('from_user_id', $user->id)
            ->with(['to', 'recommendable'])
            ->latest()
            ->limit(20)
            ->get();

        // Marca como lidas depois de montar a lista (para destacar as novas na tela).
        if ($newIds->isNotEmpty()) {
            Recommendation::whereIn('id', $newIds)->update(['read_at' => now()]);
        }

        return view('recommendations', compact('automatic', 'received', 'newIds', 'sent'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:album,track'],
            'id' => ['required', 'integer'],
            'email' => ['required', 'email', 'exists:users,email'],
            'message' => ['nullable', 'string', 'max:280'],
        ], [
            'email.exists' => 'Não encontrei nenhum usuário com esse e-mail.',
        ]);

        $recipient = User::where('email', $data['email'])->firstOrFail();

        if ($recipient->id === $request->user()->id) {
            return back()->withErrors(['email' => 'Você não pode recomendar para você mesmo.'])->withInput();
        }

        $item = $data['type'] === 'album'
            ? Album::findOrFail($data['id'])
            : Track::findOrFail($data['id']);

        $item->recommendations()->create([
            'from_user_id' => $request->user()->id,
            'to_user_id' => $recipient->id,
            'message' => $data['message'] ?? null,
        ]);

        return back()->with('status', "Recomendação enviada para {$recipient->name}!");
    }
}
