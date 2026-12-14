<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Merchandise;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public const DEFAULT_PER_PAGE = 10;

    /**
     * @var list<int>
     */
    public const PER_PAGE_OPTIONS = [5, 10, 100];

    public function index(Request $request): View
    {
        $allItems = Merchandise::orderByDesc('created_at')->get();

        $lowStockCount = $allItems
            ->where('stok', '>', 0)
            ->where('stok', '<=', Merchandise::LOW_STOCK_THRESHOLD)
            ->count();

        $stats = [
            'total_items' => $allItems->count(),
            'total_stock' => $allItems->sum('stok'),
            'low_stock_count' => $lowStockCount,
            'sold_out_count' => $allItems->where('stok', '<=', 0)->count(),
            'inventory_value' => $allItems->sum(fn (Merchandise $item): int => $item->harga * $item->stok),
        ];

        $requestedPerPage = (int) $request->query('per_page', (string) self::DEFAULT_PER_PAGE);
        $perPage = in_array($requestedPerPage, self::PER_PAGE_OPTIONS, true)
            ? $requestedPerPage
            : self::DEFAULT_PER_PAGE;

        $recentMerchandises = Merchandise::orderByDesc('created_at')
            ->orderBy('id_barang')
            ->paginate($perPage)
            ->withQueryString();

        $perPageOptions = self::PER_PAGE_OPTIONS;

        return view('admin.dashboard', compact('stats', 'recentMerchandises', 'perPage', 'perPageOptions'));
    }
}
