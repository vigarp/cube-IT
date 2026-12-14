<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\EventTrackRequest;
use App\Models\EventTrack;
use App\Models\Merchandise;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminEventTrackController extends Controller
{
    private const ROUTE_INDEX = 'admin.tracks.index';

    public function index(): View
    {
        $tracks = EventTrack::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $merchandiseCounts = Merchandise::selectRaw('event_terkait, COUNT(*) as total')
            ->groupBy('event_terkait')
            ->pluck('total', 'event_terkait')
            ->all();

        $nextOrder = ((int) $tracks->max('sort_order')) + 1;

        return view(
            'admin.tracks.index',
            compact('tracks', 'merchandiseCounts', 'nextOrder'),
        );
    }

    public function store(EventTrackRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? (((int) EventTrack::max('sort_order')) + 1);

        EventTrack::create($data);

        return redirect()
            ->route(self::ROUTE_INDEX)
            ->with('success', 'Event track berhasil ditambahkan.');
    }

    public function update(EventTrackRequest $request, EventTrack $track): RedirectResponse
    {
        $data = $request->validated();
        $previousName = $track->name;

        DB::transaction(function () use ($track, $data, $previousName): void {
            $track->update($data);

            if ($previousName !== $data['name']) {
                Merchandise::where('event_terkait', $previousName)
                    ->update(['event_terkait' => $data['name']]);
            }
        });

        return redirect()
            ->route(self::ROUTE_INDEX)
            ->with('success', 'Event track berhasil diperbarui.');
    }

    public function destroy(EventTrack $track): RedirectResponse
    {
        $usedCount = Merchandise::where('event_terkait', $track->name)->count();

        if ($usedCount > 0) {
            return redirect()
                ->route(self::ROUTE_INDEX)
                ->with(
                    'error',
                    sprintf(
                        'Track "%s" masih digunakan oleh %d merchandise. Pindahkan item terlebih dahulu.',
                        $track->name,
                        $usedCount,
                    ),
                );
        }

        $track->delete();

        return redirect()
            ->route(self::ROUTE_INDEX)
            ->with('success', 'Event track berhasil dihapus.');
    }
}
