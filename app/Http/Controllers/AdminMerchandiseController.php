<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Requests\MerchandiseRequest;
use App\Models\Merchandise;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class AdminMerchandiseController extends Controller
{
    use HandlesImageUpload;

    private const ROUTE_INDEX = 'admin.merchandises.index';

    public function index(): View
    {
        $merchandises = Merchandise::orderBy('id_barang')->get();

        return view('admin.merchandises.index', compact('merchandises'));
    }

    public function create(): View
    {
        $categories = Merchandise::CATEGORIES;
        $tracks = Merchandise::EVENT_TRACKS;
        $suggestedId = $this->generateNextItemCode();

        return view('admin.merchandises.create', compact('categories', 'tracks', 'suggestedId'));
    }

    public function store(MerchandiseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['id_barang'] = strtoupper($data['id_barang']);
        $data['gambar'] = $this->storeImage($request->file('gambar'));

        Merchandise::create($data);

        return redirect()
            ->route(self::ROUTE_INDEX)
            ->with('success', 'Data merchandise berhasil ditambahkan.');
    }

    public function show(Merchandise $merchandise): View
    {
        return view('admin.merchandises.show', compact('merchandise'));
    }

    public function edit(Merchandise $merchandise): View
    {
        $categories = Merchandise::CATEGORIES;
        $tracks = Merchandise::EVENT_TRACKS;

        return view('admin.merchandises.edit', compact('merchandise', 'categories', 'tracks'));
    }

    public function update(MerchandiseRequest $request, Merchandise $merchandise): RedirectResponse
    {
        $data = $request->validated();
        $data['id_barang'] = strtoupper($data['id_barang']);

        if ($request->hasFile('gambar')) {
            $this->deleteImage($merchandise->gambar);
            $data['gambar'] = $this->storeImage($request->file('gambar'));
        } else {
            unset($data['gambar']);
        }

        $merchandise->update($data);

        return redirect()
            ->route(self::ROUTE_INDEX)
            ->with('success', 'Data merchandise berhasil diperbarui.');
    }

    public function destroy(Merchandise $merchandise): RedirectResponse
    {
        $this->deleteImage($merchandise->gambar);
        $merchandise->delete();

        return redirect()
            ->route(self::ROUTE_INDEX)
            ->with('success', 'Data merchandise berhasil dihapus.');
    }

    public function exportPdf(): Response
    {
        $merchandises = Merchandise::orderBy('id_barang')->get();
        $totalStock = $merchandises->sum('stok');
        $totalValuation = $merchandises->sum(fn (Merchandise $item): int => $item->harga * $item->stok);

        $pdf = Pdf::loadView(
            'admin.merchandises.pdf',
            compact('merchandises', 'totalStock', 'totalValuation'),
        )->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-merchandise-cubeit-2026.pdf');
    }

    private function generateNextItemCode(): string
    {
        $maxNumber = Merchandise::pluck('id_barang')
            ->map(function (string $code): int {
                if (preg_match('/(\d+)$/', $code, $matches) === 1) {
                    return (int) $matches[1];
                }

                return 0;
            })
            ->max() ?? 0;

        return sprintf('MRC-%03d', $maxNumber + 1);
    }
}
