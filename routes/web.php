<?php

use Illuminate\Support\Facades\Route;

$daftarKamar = [
    [
        'slug' => 'kamar-a1',
        'nama' => 'Kamar A1',
        'kategori' => 'Deluxe',
        'harga' => 2700000,
        'harga_format' => '2.700.000',
        'status' => 'Tersedia',
        'featured' => true,
        'luas' => '4 x 5 Meter',
        'kapasitas' => '1 Orang',
        'arah' => 'Jendela Menghadap Utara',
        'foto' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=900&q=80',
        'galeri' => [
            'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=600&q=80',
        ],
        'ringkas' => ['SpringBed', 'En-suite', 'AC'],
        'fasilitas' => ['Kasur Queen Size', 'AC 1 PK', 'Kamar Mandi Dalam', 'High-Speed WiFi', 'Meja Kerja Premium', 'Lemari Pakaian Built-in'],
        'deskripsi' => [
            'Kamar Deluxe A1 menawarkan pengalaman tinggal yang eksklusif dan tenang, dirancang khusus untuk profesional dan mahasiswa yang mengutamakan kenyamanan serta privasi. Dengan desain interior modern klasik yang memadukan elemen kayu premium dan palet warna menenangkan, ruangan ini memberikan suasana berkelas sejak langkah pertama.',
            'Terletak di lantai satu dengan akses langsung ke taman dalam, kamar ini mendapatkan sirkulasi udara yang optimal dan cahaya alami berlimpah di pagi hari. Furniture custom-built memastikan setiap sudut ruangan dimanfaatkan secara fungsional tanpa mengorbankan estetika.',
        ],
    ],
    [
        'slug' => 'kamar-a2',
        'nama' => 'Kamar A2',
        'kategori' => 'Deluxe',
        'harga' => 2700000,
        'harga_format' => '2.700.000',
        'status' => 'Terisi',
        'featured' => false,
        'luas' => '4 x 5 Meter',
        'kapasitas' => '1 Orang',
        'arah' => 'Jendela Menghadap Timur',
        'foto' => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=900&q=80',
        'galeri' => [
            'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?auto=format&fit=crop&w=600&q=80',
        ],
        'ringkas' => ['SpringBed', 'En-suite', 'AC'],
        'fasilitas' => ['Kasur Queen Size', 'AC 1 PK', 'Kamar Mandi Dalam', 'High-Speed WiFi', 'Meja Kerja Premium', 'Lemari Pakaian Built-in'],
        'deskripsi' => [
            'Kamar Deluxe A2 dirancang dengan pencahayaan hangat dan tata ruang ergonomis yang cocok untuk istirahat maupun bekerja dari kamar.',
        ],
    ],
    [
        'slug' => 'kamar-a3',
        'nama' => 'Kamar A3',
        'kategori' => 'Deluxe',
        'harga' => 2700000,
        'harga_format' => '2.700.000',
        'status' => 'Tersedia',
        'featured' => false,
        'luas' => '4 x 5 Meter',
        'kapasitas' => '1 Orang',
        'arah' => 'Jendela Menghadap Selatan',
        'foto' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=900&q=80',
        'galeri' => [
            'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?auto=format&fit=crop&w=600&q=80',
        ],
        'ringkas' => ['SpringBed', 'En-suite', 'AC'],
        'fasilitas' => ['Kasur Queen Size', 'AC 1 PK', 'Kamar Mandi Dalam', 'High-Speed WiFi', 'Meja Kerja Premium', 'Lemari Pakaian Built-in'],
        'deskripsi' => [
            'Kamar Deluxe A3 menawarkan kenyamanan ekstra dengan area kerja luas dan sirkulasi udara yang baik sepanjang hari.',
        ],
    ],
    [
        'slug' => 'kamar-a4',
        'nama' => 'Kamar A4',
        'kategori' => 'Deluxe',
        'harga' => 2700000,
        'harga_format' => '2.700.000',
        'status' => 'Tersedia',
        'featured' => false,
        'luas' => '4 x 5 Meter',
        'kapasitas' => '1 Orang',
        'arah' => 'Jendela Menghadap Barat',
        'foto' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=900&q=80',
        'galeri' => [
            'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=900&q=80',
            'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?auto=format&fit=crop&w=600&q=80',
        ],
        'ringkas' => ['SpringBed', 'En-suite', 'AC'],
        'fasilitas' => ['Kasur Queen Size', 'AC 1 PK', 'Kamar Mandi Dalam', 'High-Speed WiFi', 'Meja Kerja Premium', 'Lemari Pakaian Built-in'],
        'deskripsi' => [
            'Kamar Deluxe A4 hadir dengan nuansa minimalis kayu dan pencahayaan alami yang membuat ruangan terasa lapang dan tenang.',
        ],
    ],
];

Route::get('/kamar', function() use ($daftarKamar) {
    return view('kamar.index', compact('daftarKamar'));
})->name('kamar.index');

Route::get('/kamar/{slug}', function (string $slug) use ($daftarKamar) {
    $kamar = collect($daftarKamar)->firstWhere('slug', $slug);
    abort_if(! $kamar, 404);

    $aturanKos = [
        'Akses kunci 24 jam dengan smart lock.',
        'Dilarang membawa hewan peliharaan.',
        'Tamu menginap wajib melapor ke admin.',
        'Dilarang merokok di dalam kamar (area merokok tersedia di balkon).',
        'Menjaga ketenangan di atas jam 22.00 WIB.',
    ];

    return view('kamar.show', compact('kamar', 'aturanKos'));
})->name('kamar.show');
