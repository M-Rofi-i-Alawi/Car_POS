<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Brand;
use App\Models\Vehicle;
use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Users
        User::create([
            'name' => 'Owner Dealer',
            'email' => 'owner@posmobil.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);

        User::create([
            'name' => 'Admin Showroom',
            'email' => 'admin@posmobil.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Sales Executive',
            'email' => 'sales@posmobil.com',
            'password' => Hash::make('password'),
            'role' => 'sales',
        ]);

        // Create Brands
        $brands = [
            ['name' => 'Toyota', 'is_active' => true],
            ['name' => 'Honda', 'is_active' => true],
            ['name' => 'Suzuki', 'is_active' => true],
            ['name' => 'Mitsubishi', 'is_active' => true],
            ['name' => 'Daihatsu', 'is_active' => true],
            ['name' => 'Hyundai', 'is_active' => true],
            ['name' => 'BMW', 'is_active' => true],
            ['name' => 'Mercedes-Benz', 'is_active' => true],
            ['name' => 'Nissan', 'is_active' => true],
            ['name' => 'Mazda', 'is_active' => true],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }

        // Create Sample Vehicles
        $vehicles = [
            [
                'brand_id' => 1, 'model' => 'Avanza', 'variant' => '1.5 G',
                'year' => 2024, 'body_type' => 'MPV', 'fuel_type' => 'Bensin',
                'transmission' => 'CVT', 'engine_cc' => 1496, 'color' => 'Silver',
                'chassis_number' => 'MHKA1BA2JPJ100001', 'engine_number' => '2NRA100001',
                'condition' => 'baru', 'purchase_price' => 220000000,
                'selling_price' => 267000000, 'status' => 'tersedia',
                'description' => 'Toyota Avanza terbaru dengan fitur lengkap dan desain modern.',
            ],
            [
                'brand_id' => 1, 'model' => 'Fortuner', 'variant' => '2.4 VRZ',
                'year' => 2024, 'body_type' => 'SUV', 'fuel_type' => 'Diesel',
                'transmission' => 'Automatic', 'engine_cc' => 2393, 'color' => 'Putih',
                'chassis_number' => 'MHFGB8GS0P0100002', 'engine_number' => '2GDA100002',
                'condition' => 'baru', 'purchase_price' => 500000000,
                'selling_price' => 598000000, 'status' => 'tersedia',
                'description' => 'SUV premium dengan mesin diesel bertenaga besar.',
            ],
            [
                'brand_id' => 2, 'model' => 'Civic', 'variant' => 'RS',
                'year' => 2024, 'body_type' => 'Sedan', 'fuel_type' => 'Bensin',
                'transmission' => 'CVT', 'engine_cc' => 1498, 'color' => 'Hitam',
                'chassis_number' => 'MHRGM1670NP100003', 'engine_number' => 'L15CA100003',
                'condition' => 'baru', 'purchase_price' => 450000000,
                'selling_price' => 539900000, 'status' => 'tersedia',
                'description' => 'Sedan sporty dengan teknologi Honda Sensing.',
            ],
            [
                'brand_id' => 2, 'model' => 'HR-V', 'variant' => '1.5 SE',
                'year' => 2023, 'body_type' => 'SUV', 'fuel_type' => 'Bensin',
                'transmission' => 'CVT', 'engine_cc' => 1498, 'color' => 'Merah',
                'chassis_number' => 'MHRRV1870NP100004', 'engine_number' => 'L15BE100004',
                'condition' => 'baru', 'purchase_price' => 350000000,
                'selling_price' => 409900000, 'status' => 'tersedia',
                'description' => 'Compact SUV dengan desain elegan dan interior luas.',
            ],
            [
                'brand_id' => 3, 'model' => 'Ertiga', 'variant' => 'GX',
                'year' => 2024, 'body_type' => 'MPV', 'fuel_type' => 'Bensin',
                'transmission' => 'Automatic', 'engine_cc' => 1462, 'color' => 'Abu-abu',
                'chassis_number' => 'MHYE1SL2JKJ100005', 'engine_number' => 'K15BA100005',
                'condition' => 'baru', 'purchase_price' => 220000000,
                'selling_price' => 269000000, 'status' => 'tersedia',
                'description' => 'MPV keluarga yang efisien dan nyaman.',
            ],
            [
                'brand_id' => 4, 'model' => 'Xpander', 'variant' => 'Ultimate',
                'year' => 2024, 'body_type' => 'MPV', 'fuel_type' => 'Bensin',
                'transmission' => 'CVT', 'engine_cc' => 1499, 'color' => 'Putih',
                'chassis_number' => 'MHKYK3A0JPJ100006', 'engine_number' => '4A91A100006',
                'condition' => 'baru', 'purchase_price' => 255000000,
                'selling_price' => 309000000, 'status' => 'booking',
                'description' => 'MPV terlaris dengan fitur canggih dan desain dinamis.',
            ],
            [
                'brand_id' => 5, 'model' => 'Xenia', 'variant' => '1.3 R',
                'year' => 2024, 'body_type' => 'MPV', 'fuel_type' => 'Bensin',
                'transmission' => 'Automatic', 'engine_cc' => 1329, 'color' => 'Biru',
                'chassis_number' => 'MHKF1BA3JKJ100007', 'engine_number' => '1NRF100007',
                'condition' => 'baru', 'purchase_price' => 200000000,
                'selling_price' => 243000000, 'status' => 'tersedia',
                'description' => 'MPV terjangkau dengan fitur lengkap.',
            ],
            [
                'brand_id' => 7, 'model' => 'X5', 'variant' => 'xDrive40i',
                'year' => 2023, 'body_type' => 'SUV', 'fuel_type' => 'Bensin',
                'transmission' => 'Automatic', 'engine_cc' => 2998, 'color' => 'Hitam',
                'plate_number' => 'B 1234 ABC',
                'chassis_number' => 'WBAJA8C50NCH00008', 'engine_number' => 'B58A100008',
                'condition' => 'bekas', 'purchase_price' => 1100000000,
                'selling_price' => 1350000000, 'mileage_km' => 15000,
                'status' => 'tersedia',
                'description' => 'BMW X5 kondisi prima, service record lengkap.',
            ],
            [
                'brand_id' => 6, 'model' => 'Creta', 'variant' => 'Prime',
                'year' => 2024, 'body_type' => 'SUV', 'fuel_type' => 'Bensin',
                'transmission' => 'CVT', 'engine_cc' => 1497, 'color' => 'Putih',
                'chassis_number' => 'MHKSU81CAPJ100009', 'engine_number' => 'G4NJA100009',
                'condition' => 'baru', 'purchase_price' => 280000000,
                'selling_price' => 349000000, 'status' => 'tersedia',
                'description' => 'SUV modern dengan fitur keamanan canggih dari Hyundai.',
            ],
            [
                'brand_id' => 1, 'model' => 'Raize', 'variant' => '1.0T GR Sport',
                'year' => 2024, 'body_type' => 'SUV', 'fuel_type' => 'Bensin',
                'transmission' => 'CVT', 'engine_cc' => 996, 'color' => 'Merah-Hitam',
                'chassis_number' => 'MHKAA1BAJ0J100010', 'engine_number' => '1KRA100010',
                'condition' => 'baru', 'purchase_price' => 230000000,
                'selling_price' => 278900000, 'status' => 'tersedia',
                'description' => 'Compact SUV sporty dengan turbo engine.',
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }

        // Create Sample Customers
        $customers = [
            [
                'name' => 'Budi Santoso', 'phone' => '081234567890',
                'email' => 'budi@gmail.com', 'nik' => '3201010101010001',
                'address' => 'Jl. Merdeka No. 10, Bandung', 'city' => 'Bandung',
                'customer_type' => 'individu',
            ],
            [
                'name' => 'Siti Rahmawati', 'phone' => '082345678901',
                'email' => 'siti@gmail.com', 'nik' => '3201010101010002',
                'address' => 'Jl. Sudirman No. 25, Jakarta', 'city' => 'Jakarta',
                'customer_type' => 'individu',
            ],
            [
                'name' => 'PT Maju Bersama', 'phone' => '021555123456',
                'email' => 'procurement@majubersama.co.id',
                'address' => 'Jl. Gatot Subroto No. 100, Jakarta', 'city' => 'Jakarta',
                'customer_type' => 'perusahaan', 'company_name' => 'PT Maju Bersama',
            ],
            [
                'name' => 'Ahmad Wijaya', 'phone' => '085678901234',
                'email' => 'ahmad.w@gmail.com', 'nik' => '3201010101010003',
                'address' => 'Jl. Asia Afrika No. 50, Bandung', 'city' => 'Bandung',
                'customer_type' => 'individu',
            ],
            [
                'name' => 'CV Auto Jaya', 'phone' => '022789012345',
                'email' => 'info@autojaya.com',
                'address' => 'Jl. Soekarno Hatta No. 200, Bandung', 'city' => 'Bandung',
                'customer_type' => 'perusahaan', 'company_name' => 'CV Auto Jaya',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
