<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Merchandise;
use Illuminate\Database\Seeder;

class MerchandiseSeeder extends Seeder
{
    /**
     * Seed 7 official merchandise items for CUBE-IT 2026.
     */
    public function run(): void
    {
        $items = [
            [
                'id_barang' => 'MRC-001',
                'gambar' => '/images/merch/mrc-001.svg',
                'nama_barang' => 'Official Oversized Tee "CUBE-IT 2026"',
                'kategori' => 'Baju',
                'event_terkait' => 'CUBE-IT 2026: Main Event',
                'harga' => 150000,
                'stok' => 50,
                'deskripsi' => 'Kaos oversized berbahan katun combed 24s premium dengan sablon '
                    .'plastisol bertema CUBE-IT 2026 Main Event. Nyaman dipakai harian '
                    .'maupun saat menghadiri expo.',
            ],
            [
                'id_barang' => 'MRC-002',
                'gambar' => '/images/merch/mrc-002.svg',
                'nama_barang' => 'Trucker Hat Bordir "Zero Latency 6G"',
                'kategori' => 'Topi',
                'event_terkait' => 'CUBE-IT 2026: Beyond Connectivity',
                'harga' => 85000,
                'stok' => 4,
                'deskripsi' => 'Topi trucker edisi terbatas zona Beyond Connectivity (6G) dengan '
                    .'bordir timbul "Zero Latency 6G" dan panel jaring breathable untuk '
                    .'aktivitas outdoor.',
            ],
            [
                'id_barang' => 'MRC-003',
                'gambar' => '/images/merch/mrc-003.svg',
                'nama_barang' => 'Varsity Jacket "Quantum Superposition"',
                'kategori' => 'Jaket',
                'event_terkait' => 'CUBE-IT 2026: Computing',
                'harga' => 295000,
                'stok' => 15,
                'deskripsi' => 'Jaket varsity eksklusif berbahan fleece tebal dengan patch bordir '
                    .'sirkuit kuantum dan aksen warna biru zona Computing.',
            ],
            [
                'id_barang' => 'MRC-004',
                'gambar' => '/images/merch/mrc-004.svg',
                'nama_barang' => 'Vacuum Tumbler "Clean Reactor Core"',
                'kategori' => 'Tumbler',
                'event_terkait' => 'CUBE-IT 2026: Utility & Energy',
                'harga' => 95000,
                'stok' => 30,
                'deskripsi' => 'Tumbler stainless steel 500ml berinsulasi vakum ganda yang menjaga '
                    .'suhu panas atau dingin hingga 12 jam, dilengkapi grafir laser energi '
                    .'nuklir sipil bersih.',
            ],
            [
                'id_barang' => 'MRC-005',
                'gambar' => '/images/merch/mrc-005.svg',
                'nama_barang' => 'Acrylic Keychain Mini SMR Reactor',
                'kategori' => 'Keychain',
                'event_terkait' => 'CUBE-IT 2026: Utility & Energy',
                'harga' => 25000,
                'stok' => 85,
                'deskripsi' => 'Gantungan kunci akrilik double-layer berpotongan presisi laser '
                    .'berbentuk mini Small Modular Reactor (SMR) lengkap dengan ring metal '
                    .'anti karat.',
            ],
            [
                'id_barang' => 'MRC-006',
                'gambar' => '/images/merch/mrc-006.svg',
                'nama_barang' => 'Canvas Totebag "LEO Orbit Grid"',
                'kategori' => 'Tas Totebag',
                'event_terkait' => 'CUBE-IT 2026: Earth Orbit',
                'harga' => 65000,
                'stok' => 40,
                'deskripsi' => 'Totebag kanvas marsoto tebal dengan ilustrasi konstelasi satelit '
                    .'orbit rendah (LEO), muat laptop 14 inci serta dilengkapi resleting utama.',
            ],
            [
                'id_barang' => 'MRC-007',
                'gambar' => '/images/merch/mrc-007.svg',
                'nama_barang' => 'Rubber Keychain Bloch Sphere Qubit',
                'kategori' => 'Keychain',
                'event_terkait' => 'CUBE-IT 2026: Computing',
                'harga' => 30000,
                'stok' => 0,
                'deskripsi' => 'Gantungan kunci PVC rubber 3D bertema Bloch Sphere Qubit koleksi '
                    .'zona Computing. Edisi kolektor yang sangat diminati peserta.',
            ],
        ];

        foreach ($items as $item) {
            Merchandise::updateOrCreate(
                ['id_barang' => $item['id_barang']],
                $item,
            );
        }
    }
}
