<?php
/**
 * Script untuk migrasi data contoh dari backup.html ke database
 * Jalankan file ini sekali untuk menginisialisasi data
 */

require_once 'config/database.php';

$conn = getDBConnection();

// Data contoh fasilitas
$fasilitasContoh = [
    [
        'nama' => 'Kantor Desa Ujungwatu',
        'kategori' => 'Kantor Pemerintahan',
        'latitude' => -6.4220,
        'longitude' => 110.9325,
        'deskripsi' => 'Pusat administrasi dan pelayanan masyarakat desa.'
    ],
    [
        'nama' => 'SD Negeri (Contoh)',
        'kategori' => 'Pendidikan',
        'latitude' => -6.4240,
        'longitude' => 110.9340,
        'deskripsi' => 'Sekolah dasar sebagai fasilitas pendidikan dasar.'
    ],
    [
        'nama' => 'Posyandu (Contoh)',
        'kategori' => 'Kesehatan',
        'latitude' => -6.4260,
        'longitude' => 110.9315,
        'deskripsi' => 'Pos pelayanan terpadu untuk ibu dan anak.'
    ],
    [
        'nama' => 'Masjid (Contoh)',
        'kategori' => 'Ibadah',
        'latitude' => -6.4230,
        'longitude' => 110.9305,
        'deskripsi' => 'Fasilitas ibadah utama di desa.'
    ]
];

// Data contoh infrastruktur
$infrastrukturContoh = [
    [
        'nama' => 'Jalan Utama Desa (contoh)',
        'jenis' => 'Jalan',
        'warna' => null,
        'koordinat' => [
            [-6.4200, 110.9290],
            [-6.4215, 110.9320],
            [-6.4230, 110.9350],
            [-6.4260, 110.9380]
        ]
    ]
];

// Data contoh lahan
$lahanContoh = [
    [
        'nama' => 'Zona Permukiman (contoh)',
        'jenis' => 'Permukiman',
        'warna' => null,
        'koordinat' => [
            [-6.4225, 110.9305],
            [-6.4225, 110.9325],
            [-6.4245, 110.9325],
            [-6.4245, 110.9305],
            [-6.4225, 110.9305]
        ]
    ],
    [
        'nama' => 'Persawahan Selatan (contoh)',
        'jenis' => 'Persawahan',
        'warna' => null,
        'koordinat' => [
            [-6.4270, 110.9350],
            [-6.4270, 110.9380],
            [-6.4300, 110.9380],
            [-6.4300, 110.9350],
            [-6.4270, 110.9350]
        ]
    ],
    [
        'nama' => 'Tambak Utara (contoh)',
        'jenis' => 'Tambak',
        'warna' => null,
        'koordinat' => [
            [-6.4320, 110.9250],
            [-6.4320, 110.9280],
            [-6.4350, 110.9280],
            [-6.4350, 110.9250],
            [-6.4320, 110.9250]
        ]
    ]
];

echo "<h2>Migrasi Data ke Database</h2>";

// Insert fasilitas
echo "<h3>Memigrasikan data fasilitas...</h3>";
$stmtFas = $conn->prepare("INSERT INTO fasilitas (nama, kategori, latitude, longitude, deskripsi) VALUES (?, ?, ?, ?, ?)");
foreach ($fasilitasContoh as $fas) {
    $stmtFas->bind_param("ssdds", $fas['nama'], $fas['kategori'], $fas['latitude'], $fas['longitude'], $fas['deskripsi']);
    if ($stmtFas->execute()) {
        echo "✓ Fasilitas '{$fas['nama']}' berhasil ditambahkan<br>";
    } else {
        echo "✗ Gagal menambahkan fasilitas '{$fas['nama']}': " . $stmtFas->error . "<br>";
    }
}
$stmtFas->close();

// Insert infrastruktur
echo "<h3>Memigrasikan data infrastruktur...</h3>";
$stmtInfra = $conn->prepare("INSERT INTO infrastruktur (nama, jenis, warna, koordinat) VALUES (?, ?, ?, ?)");
foreach ($infrastrukturContoh as $infra) {
    $koordinatJson = json_encode($infra['koordinat'], JSON_UNESCAPED_UNICODE);
    $stmtInfra->bind_param("ssss", $infra['nama'], $infra['jenis'], $infra['warna'], $koordinatJson);
    if ($stmtInfra->execute()) {
        echo "✓ Infrastruktur '{$infra['nama']}' berhasil ditambahkan<br>";
    } else {
        echo "✗ Gagal menambahkan infrastruktur '{$infra['nama']}': " . $stmtInfra->error . "<br>";
    }
}
$stmtInfra->close();

// Insert lahan
echo "<h3>Memigrasikan data lahan...</h3>";
$stmtLahan = $conn->prepare("INSERT INTO lahan (nama, jenis, warna, koordinat) VALUES (?, ?, ?, ?)");
foreach ($lahanContoh as $lahan) {
    $koordinatJson = json_encode($lahan['koordinat'], JSON_UNESCAPED_UNICODE);
    $stmtLahan->bind_param("ssss", $lahan['nama'], $lahan['jenis'], $lahan['warna'], $koordinatJson);
    if ($stmtLahan->execute()) {
        echo "✓ Lahan '{$lahan['nama']}' berhasil ditambahkan<br>";
    } else {
        echo "✗ Gagal menambahkan lahan '{$lahan['nama']}': " . $stmtLahan->error . "<br>";
    }
}
$stmtLahan->close();

echo "<h3 style='color: green;'>Migrasi selesai!</h3>";
echo "<p><a href='index.html'>Kembali ke aplikasi</a></p>";

$conn->close();

