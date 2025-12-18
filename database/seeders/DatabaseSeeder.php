<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Supplier;
use App\Models\Sparepart;
use App\Models\Location;
use App\Models\Route;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default users with different roles
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@logistik.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Staff Gudang',
            'email' => 'staff@logistik.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        User::create([
            'name' => 'Budi Driver',
            'email' => 'driver@logistik.com',
            'password' => Hash::make('password'),
            'role' => 'driver',
        ]);

        // Create sample suppliers
        $suppliers = [
            ['nama' => 'PT. Astra Otoparts', 'alamat' => 'Jakarta Utara', 'telepon' => '021-12345678', 'email' => 'supplier@astra.com'],
            ['nama' => 'CV. Mitra Sparepart', 'alamat' => 'Bandung', 'telepon' => '022-87654321', 'email' => 'info@mitrasparepart.com'],
            ['nama' => 'UD. Jaya Motor Parts', 'alamat' => 'Surabaya', 'telepon' => '031-11223344', 'email' => 'jaya@motorparts.com'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        // Create sample spareparts (otomotif)
        $spareparts = [
            ['kode' => 'SP001', 'nama' => 'Kampas Rem Depan', 'kategori' => 'Rem', 'stok' => 100, 'harga' => 150000, 'supplier_id' => 1],
            ['kode' => 'SP002', 'nama' => 'Filter Oli', 'kategori' => 'Filter', 'stok' => 200, 'harga' => 45000, 'supplier_id' => 1],
            ['kode' => 'SP003', 'nama' => 'Busi NGK Iridium', 'kategori' => 'Pengapian', 'stok' => 150, 'harga' => 85000, 'supplier_id' => 2],
            ['kode' => 'SP004', 'nama' => 'Aki 12V 45Ah', 'kategori' => 'Elektrikal', 'stok' => 50, 'harga' => 850000, 'supplier_id' => 2],
            ['kode' => 'SP005', 'nama' => 'Timing Belt', 'kategori' => 'Mesin', 'stok' => 30, 'harga' => 350000, 'supplier_id' => 3],
            ['kode' => 'SP006', 'nama' => 'Shock Absorber', 'kategori' => 'Suspensi', 'stok' => 40, 'harga' => 450000, 'supplier_id' => 3],
            ['kode' => 'SP007', 'nama' => 'Radiator Cap', 'kategori' => 'Pendingin', 'stok' => 80, 'harga' => 75000, 'supplier_id' => 1],
            ['kode' => 'SP008', 'nama' => 'Clutch Disc', 'kategori' => 'Kopling', 'stok' => 25, 'harga' => 550000, 'supplier_id' => 2],
        ];

        foreach ($spareparts as $sparepart) {
            Sparepart::create($sparepart);
        }

        // Create sample locations (depot and customers) - Bandung area
        $locations = [
            ['nama' => 'Gudang Pusat', 'alamat' => 'Jl. Soekarno Hatta No. 100, Bandung', 'latitude' => -6.9147, 'longitude' => 107.6098, 'tipe' => 'depot'],
            ['nama' => 'Bengkel Maju Jaya', 'alamat' => 'Jl. Cihampelas No. 50, Bandung', 'latitude' => -6.8937, 'longitude' => 107.6037, 'tipe' => 'customer'],
            ['nama' => 'Toko Sparepart ABC', 'alamat' => 'Jl. Asia Afrika No. 25, Bandung', 'latitude' => -6.9214, 'longitude' => 107.6070, 'tipe' => 'customer'],
            ['nama' => 'Auto Service Center', 'alamat' => 'Jl. Dago No. 75, Bandung', 'latitude' => -6.8853, 'longitude' => 107.6143, 'tipe' => 'customer'],
            ['nama' => 'Bengkel Bersama', 'alamat' => 'Jl. Pasteur No. 30, Bandung', 'latitude' => -6.8945, 'longitude' => 107.5940, 'tipe' => 'customer'],
            ['nama' => 'Motor Parts Shop', 'alamat' => 'Jl. Dipatiukur No. 45, Bandung', 'latitude' => -6.8875, 'longitude' => 107.6225, 'tipe' => 'customer'],
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }

        // Create routes between locations (edges for Dijkstra)
        // Format: [origin_id, destination_id, jarak_km, waktu_tempuh_menit]
        $routes = [
            // From Gudang Pusat (1)
            [1, 2, 5.2, 15],  // Gudang -> Bengkel Maju Jaya
            [1, 3, 2.1, 8],   // Gudang -> Toko ABC
            [1, 4, 6.5, 20],  // Gudang -> Auto Service
            [1, 5, 4.3, 12],  // Gudang -> Bengkel Bersama
            [1, 6, 7.1, 22],  // Gudang -> Motor Parts Shop
            
            // Between customers (bidirectional)
            [2, 3, 3.5, 10],  // Maju Jaya <-> Toko ABC
            [3, 2, 3.5, 10],
            [2, 4, 4.2, 12],  // Maju Jaya <-> Auto Service
            [4, 2, 4.2, 12],
            [2, 5, 3.8, 11],  // Maju Jaya <-> Bengkel Bersama
            [5, 2, 3.8, 11],
            [3, 4, 5.0, 15],  // Toko ABC <-> Auto Service
            [4, 3, 5.0, 15],
            [3, 5, 2.8, 9],   // Toko ABC <-> Bengkel Bersama
            [5, 3, 2.8, 9],
            [4, 5, 4.5, 14],  // Auto Service <-> Bengkel Bersama
            [5, 4, 4.5, 14],
            [4, 6, 2.3, 7],   // Auto Service <-> Motor Parts
            [6, 4, 2.3, 7],
            [5, 6, 5.8, 18],  // Bengkel Bersama <-> Motor Parts
            [6, 5, 5.8, 18],
            [2, 6, 5.5, 16],  // Maju Jaya <-> Motor Parts
            [6, 2, 5.5, 16],
            [3, 6, 4.8, 14],  // Toko ABC <-> Motor Parts
            [6, 3, 4.8, 14],
            
            // Back to depot
            [2, 1, 5.2, 15],
            [3, 1, 2.1, 8],
            [4, 1, 6.5, 20],
            [5, 1, 4.3, 12],
            [6, 1, 7.1, 22],
        ];

        foreach ($routes as $route) {
            Route::create([
                'origin_id' => $route[0],
                'destination_id' => $route[1],
                'jarak_km' => $route[2],
                'waktu_tempuh_menit' => $route[3],
            ]);
        }
    }
}
