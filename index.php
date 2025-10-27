<?php
// 1. Definisikan array data kecamatan Sleman
$kecamatan_sleman = [
    "Berbah",
    "Cangkringan",
    "Depok",
    "Gamping",
    "Godean",
    "Kalasan",
    "Minggir",
    "Mlati",
    "Moyudan",
    "Ngaglik",
    "Ngemplak",
    "Prambanan",
    "Seyegan",
    "Sleman",
    "Tempel",
    "Turi",
    "Pakem"
];

// 2. Mulai output HTML
echo "<!DOCTYPE html>";
echo "<html lang='id'>";
echo "<head>";
echo "    <meta charset='UTF-8'>";
echo "    <title>Daftar Kecamatan Kabupaten Sleman</title>";
echo "    <style>";
echo "        body { font-family: Arial, sans-serif; margin: 20px; }";
echo "        h1 { color: #333; }";
echo "        table { width: 400px; border-collapse: collapse; margin-top: 20px; }";
echo "        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }";
echo "        th { background-color: #f2f2f2; color: #333; }";
echo "        td:first-child { text-align: center; }"; // Untuk kolom Nomor
echo "    </style>";
echo "</head>";
echo "<body>";
echo "    <h1>Daftar Kecamatan Kabupaten Sleman</h1>";
echo "    <table>";

// 3. Header Tabel (Kolom Nomor dan Kecamatan)
echo "        <thead>";
echo "            <tr>";
echo "                <th>Nomor</th>";
echo "                <th>Kecamatan</th>";
echo "            </tr>";
echo "        </thead>";

// 4. Isi Tabel (Looping menggunakan PHP)
echo "        <tbody>";

$nomor = 1; // Inisialisasi variabel nomor

foreach ($kecamatan_sleman as $nama_kecamatan) {
    echo "            <tr>";
    // Kolom Nomor: Menggunakan variabel $nomor
    echo "                <td>" . $nomor . "</td>";
    // Kolom Kecamatan: Menggunakan nilai dari array
    echo "                <td>" . htmlspecialchars($nama_kecamatan) . "</td>";
    echo "            </tr>";
    
    $nomor++; // Tambahkan nomor untuk baris berikutnya
}

echo "        </tbody>";
echo "    </table>";
echo "    <p>Total Kecamatan: " . count($kecamatan_sleman) . "</p>";
echo "</body>";
echo "</html>";

?>