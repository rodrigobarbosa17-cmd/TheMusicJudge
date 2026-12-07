<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\ListeningStatus;
use App\Models\Track;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ListeningStatusController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:album,track'],
            'id' => ['required', 'integer'],
            'status' => ['required', Rule::in(array_keys(ListeningStatus::LABELS))],
            'progress' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ]);

        $item = $data['type'] === 'album'
            ? Album::findOrFail($data['id'])
            : Track::findOrFail($data['id']);

        // Progresso (nº de faixas ouvidas) só faz sentido para álbuns.
        $progress = null;
        if ($item instanceof Album) {
            $total = $item->tracks()->count();
            $progress = match ($data['status']) {
                'listened' => $total,
                'want' => null,
                default => min((int) ($data['progress'] ?? 0), $total),
            };
        }

        $item->listeningStatuses()->updateOrCreate(
            ['user_id' => $request->user()->id],
            ['status' => $data['status'], 'progress' => $progress]
        );

        return back()->with('status', 'Progresso atualizado!');
    }

    public function destroy(Request $request, ListeningStatus $status): RedirectResponse
    {
        abort_unless($status->user_id === $request->user()->id, 403);

        $status->delete();

        return back()->with('status', 'Removido da sua biblioteca.');
    }
}
