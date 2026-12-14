<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\EventTrack;
use App\Models\Merchandise;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public const DEFAULT_PER_PAGE = 10;

    /**
     * @var list<int>
     */
    public const PER_PAGE_OPTIONS = [5, 10, 100];

    public function index(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->query('q', ''));
        $trackSlugs = EventTrack::slugMap();
        $selectedTracks = $this->resolveSelectedTracks($request, $trackSlugs);
        $perPage = $this->resolvePerPage($request);

        $merchandises = Merchandise::query()
            ->search($search)
            ->forTracks($selectedTracks)
            ->orderBy('id_barang')
            ->paginate($perPage)
            ->withQueryString();

        $perPageOptions = self::PER_PAGE_OPTIONS;

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => view('catalog._grid', compact('merchandises', 'perPage', 'perPageOptions'))->render(),
                'count' => $merchandises->total(),
                'search' => $search,
                'selectedTracks' => $selectedTracks,
                'perPage' => $perPage,
            ]);
        }

        $trackAccents = EventTrack::accentMap();
        $pillarTracks = EventTrack::where('show_as_pillar', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view(
            'catalog.index',
            compact(
                'merchandises',
                'trackSlugs',
                'trackAccents',
                'pillarTracks',
                'search',
                'selectedTracks',
                'perPage',
                'perPageOptions',
            ),
        );
    }

    private function resolvePerPage(Request $request): int
    {
        $requested = (int) $request->query('per_page', (string) self::DEFAULT_PER_PAGE);

        return in_array($requested, self::PER_PAGE_OPTIONS, true)
            ? $requested
            : self::DEFAULT_PER_PAGE;
    }

    /**
     * Parsing parameter `tracks` (slug dipisah koma seperti `?tracks=computing,earth-orbit`)
     * serta dukungan fallback untuk parameter `track` tunggal.
     *
     * @param  array<string, string>  $trackSlugs
     * @return list<string>
     */
    private function resolveSelectedTracks(Request $request, array $trackSlugs): array
    {
        $rawTokens = [];
        $tracksParam = $request->query('tracks');

        if (is_string($tracksParam) && trim($tracksParam) !== '') {
            $rawTokens = array_merge($rawTokens, explode(',', $tracksParam));
        } elseif (is_array($tracksParam)) {
            foreach ($tracksParam as $item) {
                if (is_string($item) && trim($item) !== '') {
                    $rawTokens[] = $item;
                }
            }
        }

        $singleTrack = trim((string) $request->query('track', ''));
        if ($singleTrack !== '') {
            $rawTokens[] = $singleTrack;
        }

        $validNames = array_values($trackSlugs);
        $resolved = [];

        foreach ($rawTokens as $token) {
            $clean = trim($token);
            if ($clean === '') {
                continue;
            }

            if (isset($trackSlugs[$clean])) {
                $resolved[] = $trackSlugs[$clean];
            } elseif (in_array($clean, $validNames, true)) {
                $resolved[] = $clean;
            }
        }

        return array_values(array_unique($resolved));
    }
}
