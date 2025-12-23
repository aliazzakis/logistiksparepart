<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Supplier;
use App\Models\Sparepart;
use App\Models\Customer;
use App\Models\Depot;
use App\Models\Route;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::create(['name' => 'Administrator', 'email' => 'admin@logistik.com', 'password' => Hash::make('password'), 'role' => 'admin']);
        User::create(['name' => 'Staff Gudang', 'email' => 'staff@logistik.com', 'password' => Hash::make('password'), 'role' => 'staff']);
        User::create(['name' => 'Budi Driver', 'email' => 'driver@logistik.com', 'password' => Hash::make('password'), 'role' => 'driver']);
        User::create(['name' => 'Andi Driver', 'email' => 'driver2@logistik.com', 'password' => Hash::make('password'), 'role' => 'driver']);

        // Suppliers
        Supplier::create(['nama' => 'PT. Astra Otoparts', 'telepon' => '021-12345678', 'email' => 'sales@astra.com', 'alamat' => 'Jakarta']);
        Supplier::create(['nama' => 'CV. Maju Jaya Parts', 'telepon' => '022-87654321', 'email' => 'info@majujaya.com', 'alamat' => 'Bandung']);
        Supplier::create(['nama' => 'UD. Berkah Motor', 'telepon' => '024-11223344', 'email' => 'berkah@motor.com', 'alamat' => 'Semarang']);

        // Spareparts
        Sparepart::create(['kode' => 'SP001', 'nama' => 'Kampas Rem Depan', 'kategori' => 'Rem', 'stok' => 100, 'harga' => 150000, 'supplier_id' => 1]);
        Sparepart::create(['kode' => 'SP002', 'nama' => 'Kampas Rem Belakang', 'kategori' => 'Rem', 'stok' => 85, 'harga' => 120000, 'supplier_id' => 1]);
        Sparepart::create(['kode' => 'SP003', 'nama' => 'Filter Oli', 'kategori' => 'Filter', 'stok' => 200, 'harga' => 45000, 'supplier_id' => 2]);
        Sparepart::create(['kode' => 'SP004', 'nama' => 'Filter Udara', 'kategori' => 'Filter', 'stok' => 150, 'harga' => 65000, 'supplier_id' => 2]);
        Sparepart::create(['kode' => 'SP005', 'nama' => 'Busi NGK Iridium', 'kategori' => 'Kelistrikan', 'stok' => 300, 'harga' => 85000, 'supplier_id' => 3]);
        Sparepart::create(['kode' => 'SP006', 'nama' => 'Aki 12V 45Ah', 'kategori' => 'Kelistrikan', 'stok' => 50, 'harga' => 850000, 'supplier_id' => 3]);
        Sparepart::create(['kode' => 'SP007', 'nama' => 'Oli Mesin 10W-40 1L', 'kategori' => 'Oli', 'stok' => 500, 'harga' => 75000, 'supplier_id' => 1]);
        Sparepart::create(['kode' => 'SP008', 'nama' => 'Bearing Roda Depan', 'kategori' => 'Roda', 'stok' => 80, 'harga' => 180000, 'supplier_id' => 2]);
        Sparepart::create(['kode' => 'SP009', 'nama' => 'V-Belt Alternator', 'kategori' => 'Mesin', 'stok' => 5, 'harga' => 125000, 'supplier_id' => 3]);
        Sparepart::create(['kode' => 'SP010', 'nama' => 'Radiator Coolant 1L', 'kategori' => 'Pendingin', 'stok' => 120, 'harga' => 55000, 'supplier_id' => 1]);

        // Depot
        $depot = Depot::create([
            'nama' => 'Gudang Pusat Bandung',
            'alamat' => 'Jl. Soekarno Hatta No. 123, Bandung',
            'latitude' => -6.9147,
            'longitude' => 107.6098,
        ]);

        // Customers (each with single address)
        $customers = [
            ['nama' => 'Bengkel Maju Jaya', 'telepon' => '022-1234567', 'email' => 'bengkel.maju@email.com', 'alamat' => 'Jl. Baros No. 45, Cimahi', 'latitude' => -6.8721, 'longitude' => 107.5420],
            ['nama' => 'Bengkel Sejahtera Motor', 'telepon' => '022-7654321', 'email' => 'sejahtera@motor.com', 'alamat' => 'Jl. Ir. H. Juanda No. 50, Dago, Bandung', 'latitude' => -6.8854, 'longitude' => 107.6129],
            ['nama' => 'Toko Onderdil Prima', 'telepon' => '022-9998887', 'email' => 'prima@onderdil.com', 'alamat' => 'Jl. Jend. A. Yani No. 100, Cicaheum, Bandung', 'latitude' => -6.9076, 'longitude' => 107.6548],
            ['nama' => 'CV. Abadi Sparepart', 'telepon' => '022-5556667', 'email' => 'abadi@sparepart.com', 'alamat' => 'Jl. Gedebage No. 20, Bandung', 'latitude' => -6.9340, 'longitude' => 107.6920],
            ['nama' => 'Bengkel Berkah Jaya', 'telepon' => '022-3334445', 'email' => 'berkah@bengkel.com', 'alamat' => 'Jl. Buah Batu No. 200, Bandung', 'latitude' => -6.9423, 'longitude' => 107.6339],
            ['nama' => 'Toko Sparepart Murah', 'telepon' => '022-1112223', 'email' => 'murah@sparepart.com', 'alamat' => 'Jl. Kopo No. 150, Bandung', 'latitude' => -6.9475, 'longitude' => 107.5785],
            ['nama' => 'Bengkel Jaya Motor', 'telepon' => '022-4445556', 'email' => 'jaya@motor.com', 'alamat' => 'Jl. Raya Lembang No. 88, Lembang', 'latitude' => -6.8118, 'longitude' => 107.6178],
            ['nama' => 'CV. Motor Parts', 'telepon' => '022-6667778', 'email' => 'motor@parts.com', 'alamat' => 'Jl. AH Nasution No. 75, Ujung Berung', 'latitude' => -6.9120, 'longitude' => 107.7010],
        ];

        foreach ($customers as $c) {
            Customer::create($c);
        }

        // Routes - Create all connections between depot and customers
        $allCustomers = Customer::all();

        // Depot to all customers (and reverse)
        foreach ($allCustomers as $cust) {
            $distance = $this->calculateDistance($depot->latitude, $depot->longitude, $cust->latitude, $cust->longitude);
            $time = round($distance * 3);

            Route::create([
                'origin_type' => 'depot', 'origin_id' => $depot->id,
                'destination_type' => 'customer', 'destination_id' => $cust->id,
                'jarak_km' => $distance, 'waktu_tempuh_menit' => $time,
            ]);
            Route::create([
                'origin_type' => 'customer', 'origin_id' => $cust->id,
                'destination_type' => 'depot', 'destination_id' => $depot->id,
                'jarak_km' => $distance, 'waktu_tempuh_menit' => $time,
            ]);
        }

        // Customer to customer
        foreach ($allCustomers as $from) {
            foreach ($allCustomers as $to) {
                if ($from->id !== $to->id) {
                    $distance = $this->calculateDistance($from->latitude, $from->longitude, $to->latitude, $to->longitude);
                    $time = round($distance * 3);
                    Route::create([
                        'origin_type' => 'customer', 'origin_id' => $from->id,
                        'destination_type' => 'customer', 'destination_id' => $to->id,
                        'jarak_km' => $distance, 'waktu_tempuh_menit' => $time,
                    ]);
                }
            }
        }
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371;
        $latDiff = deg2rad($lat2 - $lat1);
        $lonDiff = deg2rad($lon2 - $lon1);
        $a = sin($latDiff / 2) * sin($latDiff / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($lonDiff / 2) * sin($lonDiff / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return round($earthRadius * $c, 2);
    }
}
