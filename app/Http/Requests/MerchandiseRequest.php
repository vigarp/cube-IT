<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\EventTrack;
use App\Models\Merchandise;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MerchandiseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var Merchandise|null $merchandise */
        $merchandise = $this->route('merchandise');
        $idBarangUnique = Rule::unique('merchandises', 'id_barang');

        if ($merchandise instanceof Merchandise) {
            $idBarangUnique->ignore($merchandise->id);
        }

        $imagePresenceRule = $this->isMethod('post') ? 'required' : 'nullable';

        return [
            'id_barang' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9\-]+$/', $idBarangUnique],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:60', Rule::in(Merchandise::CATEGORIES)],
            'event_terkait' => ['required', 'string', 'max:120', Rule::in(EventTrack::trackNames())],
            'harga' => ['required', 'integer', 'min:0', 'max:100000000'],
            'stok' => ['required', 'integer', 'min:0', 'max:100000'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'gambar' => [$imagePresenceRule, 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'id_barang.required' => 'ID Barang wajib diisi.',
            'id_barang.unique' => 'ID Barang sudah digunakan, silakan gunakan kode lain.',
            'id_barang.regex' => 'ID Barang hanya boleh berisi huruf, angka, dan tanda hubung (-).',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori yang dipilih tidak valid.',
            'event_terkait.required' => 'Event terkait wajib dipilih.',
            'event_terkait.in' => 'Event terkait yang dipilih tidak valid.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka bulat.',
            'harga.min' => 'Harga tidak boleh negatif.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka bulat.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'gambar.required' => 'Gambar produk wajib diunggah.',
            'gambar.mimes' => 'Format gambar harus PNG, JPG, JPEG, WEBP, atau SVG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
