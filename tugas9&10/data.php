<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Data Pendaftar</title>
<link rel="stylesheet" href="style.css" />
</head>
<body>
<div class="navbar">
<div class="logo">Website <span>Seadanya</span></div>
<div class="nav-links">
<a href="index.php">BERANDA</a> 
<a href="data.php">DATA PENDAFTAR</a>
</div>
</div>


<div class="container">
<h2>Data Siswa Terdaftar</h2>
<a class="btn" style="float:right; margin-bottom:10px;" href="index.php">+ TAMBAH SISWA BARU</a>


<table>
<tr>
<th>No</th>
<th>Nama Lengkap</th>
<th>Alamat</th>
<th>Jenis Kelamin</th>
<th>Agama</th>
<th>Sekolah Asal</th>
<th>Tindakan</th>
</tr>

<?php

$data_pendaftar = [
    [
        'no' => 1,
        'nama' => 'Muhammad Nawfal Alfanni D',
        'alamat' => 'Kos Pak Cak Su',
        'jk' => 'Laki-laki',
        'agama' => 'Islam',
        'sekolah' => 'SMAN 3 Bandung'
    ]
];

foreach ($data_pendaftar as $pendaftar) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($pendaftar['no']) . "</td>";
    echo "<td>" . htmlspecialchars($pendaftar['nama']) . "</td>";
    echo "<td>" . htmlspecialchars($pendaftar['alamat']) . "</td>";
    echo "<td>" . htmlspecialchars($pendaftar['jk']) . "</td>";
    echo "<td>" . htmlspecialchars($pendaftar['agama']) . "</td>";
    echo "<td>" . htmlspecialchars($pendaftar['sekolah']) . "</td>";
    echo "<td>";
    echo "<button class='edit-btn'>Edit</button>";
    echo "<button class='delete-btn'>Hapus</button>";
    echo "</td>";
    echo "</tr>";
}

$total_pendaftar = count($data_pendaftar);

?>

</table>


<p>Total Pendaftar: <?php echo $total_pendaftar; ?> Siswa</p>
</div>
</body>
</html>