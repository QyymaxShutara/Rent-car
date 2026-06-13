<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// First, show current records
$rows = DB::table('inventaris barang')->get();
echo "=== CURRENT DATA ===\n";
foreach ($rows as $r) {
    echo "ID: {$r->id} | Jenis: " . $r->{'jenis Iphone'} . " | Status: {$r->ketersediaan} | Kondisi: " . $r->{'kondisi barang'} . "\n";
}

// Car data mapping - each unique car model
$carData = [
    1 => [
        'jenis Iphone' => 'Rolls Royce Ghost',
        'kondisi barang' => 'Mewah & Prima',
        'ketersediaan' => 'Tersedia',
        'img' => 'car_rollsroyce.png',
    ],
    2 => [
        'jenis Iphone' => 'Toyota Hiace',
        'kondisi barang' => 'Terawat Sempurna',
        'ketersediaan' => 'Tersedia',
        'img' => 'car_hiace.png',
    ],
    3 => [
        'jenis Iphone' => 'Toyota Alphard',
        'kondisi barang' => 'Mewah & Nyaman',
        'ketersediaan' => 'Tersedia',
        'img' => 'car_alphard.png',
    ],
    4 => [
        'jenis Iphone' => 'Mitsubishi Pajero Sport',
        'kondisi barang' => 'Prima & Tangguh',
        'ketersediaan' => 'Tersedia',
        'img' => 'car_pajero.png',
    ],
    5 => [
        'jenis Iphone' => 'Toyota Fortuner',
        'kondisi barang' => 'Tangguh & Gagah',
        'ketersediaan' => 'Tersedia',
        'img' => 'car_fortuner.png',
    ],
    6 => [
        'jenis Iphone' => 'BMW 520i',
        'kondisi barang' => 'Sporty & Elegan',
        'ketersediaan' => 'Disewa',
        'img' => 'car_bmw.png',
    ],
    7 => [
        'jenis Iphone' => 'Honda CR-V',
        'kondisi barang' => 'Terawat Baik',
        'ketersediaan' => 'Tersedia',
        'img' => 'car_crv.png',
    ],
    8 => [
        'jenis Iphone' => 'Toyota Avanza',
        'kondisi barang' => 'Ekonomis & Nyaman',
        'ketersediaan' => 'Tersedia',
        'img' => 'car_avanza.png',
    ],
];

echo "\n=== UPDATING RECORDS ===\n";
foreach ($rows as $r) {
    $id = $r->id;
    if (isset($carData[$id])) {
        $data = $carData[$id];
        DB::table('inventaris barang')->where('id', $id)->update([
            'jenis Iphone' => $data['jenis Iphone'],
            'kondisi barang' => $data['kondisi barang'],
            'ketersediaan' => $data['ketersediaan'],
        ]);
        echo "Updated ID {$id} -> {$data['jenis Iphone']}\n";
    } else {
        // For any extra records, cycle through car names
        $fallbackCars = ['Toyota Innova Zenix', 'Daihatsu Xenia', 'Honda Civic', 'Mercedes C-Class'];
        $carName = $fallbackCars[($id - 1) % count($fallbackCars)];
        DB::table('inventaris barang')->where('id', $id)->update([
            'jenis Iphone' => $carName,
            'kondisi barang' => 'Terawat Baik',
        ]);
        echo "Updated ID {$id} -> {$carName}\n";
    }
}

echo "\n=== UPDATED DATA ===\n";
$rows = DB::table('inventaris barang')->get();
foreach ($rows as $r) {
    echo "ID: {$r->id} | Jenis: " . $r->{'jenis Iphone'} . " | Status: {$r->ketersediaan}\n";
}
echo "\nDone!\n";
