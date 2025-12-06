<?php include("koneksi.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pendaftar | SMK Coding</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="oxford-header">
        <div class="brand">
            <h1>SMK <span>Coding</span></h1>
        </div>
        <nav class="oxford-nav">
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li><a href="list-siswa.php" class="active">Data Pendaftar</a></li>
            </ul>
        </nav>
    </header>

    <div class="container-content">
        <h2 class="page-title">Data Siswa Terdaftar</h2>

        <div style="margin-bottom: 20px; text-align: right;">
            <a href="form-daftar.php" class="btn-oxford" style="padding: 10px 20px; font-size: 0.9rem;">+ Tambah Siswa Baru</a>
        </div>

        <table class="oxford-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Alamat</th>
                    <th>Jenis Kelamin</th>
                    <th>Agama</th>
                    <th>Sekolah Asal</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM calon_siswa";
                $query = mysqli_query($db, $sql);
                while($siswa = mysqli_fetch_array($query)){
                    echo "<tr>";
                    echo "<td>".$siswa['id']."</td>";
                    echo "<td><strong>".$siswa['nama']."</strong></td>"; 
                    echo "<td>".$siswa['alamat']."</td>";
                    echo "<td>".ucfirst($siswa['jenis_kelamin'])."</td>"; 
                    echo "<td>".$siswa['agama']."</td>";
                    echo "<td>".$siswa['sekolah_asal']."</td>";
                    echo "<td>";
                    echo "<a href='form-edit.php?id=".$siswa['id']."' class='action-btn btn-edit'>Edit</a>";
                    echo "<a href='hapus.php?id=".$siswa['id']."' class='action-btn btn-hapus'>Hapus</a>";
                    echo "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <p style="margin-top:20px; color: var(--text-dark);">Total Pendaftar: <strong><?php echo mysqli_num_rows($query) ?></strong> Siswa</p>
    </div>
</body>
</html>