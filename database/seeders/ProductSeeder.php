<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $catalog = [
            'Elektronik' => ['ELK', ['Mouse Nirkabel', 'Keyboard Mekanik', 'Kabel USB', 'Adaptor Daya', 'Hub USB', 'Kamera Web', 'Speaker Mini', 'Headset', 'Power Bank', 'Lampu USB']],
            'Furnitur' => ['FRN', ['Meja Kerja', 'Kursi Kantor', 'Rak Buku', 'Bangku Kayu', 'Meja Samping', 'Lemari Kecil', 'Rak Dinding', 'Rak Sepatu', 'Meja Lipat', 'Laci Arsip']],
            'Alat Tulis' => ['ATK', ['Buku Catatan', 'Pensil', 'Pulpen', 'Penghapus', 'Penggaris', 'Spidol', 'Klip Kertas', 'Map Arsip', 'Kertas A4', 'Stabilo']],
            'Aksesori' => ['AKS', ['Tas Kanvas', 'Dompet Kartu', 'Gantungan Kunci', 'Topi Katun', 'Kacamata', 'Tali Jam', 'Sarung Laptop', 'Tempat Kartu', 'Pita Rambut', 'Pin Logam']],
            'Peralatan Rumah' => ['RMT', ['Botol Minum', 'Cangkir Keramik', 'Wadah Makanan', 'Piring Kaca', 'Sapu Lantai', 'Keset Kain', 'Keranjang Cucian', 'Dispenser Sabun', 'Rak Piring', 'Talenan Kayu']],
        ];

        foreach ($catalog as $categoryName => [$prefix, $products]) {
            $category = Category::query()->where('name', $categoryName)->firstOrFail();

            foreach ($products as $index => $name) {
                $category->products()->create([
                    'name' => $name,
                    'sku' => sprintf('%s-%03d', $prefix, $index + 1),
                    'price' => 150000 + $index * 5000,
                    'stock' => $index * 3,
                ]);
            }
        }
    }
}
