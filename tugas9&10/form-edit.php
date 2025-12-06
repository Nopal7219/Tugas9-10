<?php
include("koneksi.php");

if( !isset($_GET['id']) ){
    header('Location: list-siswa.php');
}

$id = $_GET['id'];

$sql = "SELECT * FROM calon_siswa WHERE id=$id";
$query = mysqli_query($db, $sql);
$siswa = mysqli_fetch_assoc($query);

if( mysqli_num_rows($query) < 1 ){
    die("data tidak ditemukan...");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Formulir Edit Siswa | SMK Coding</title>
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
                <li><a href="list-siswa.php">Data Pendaftar</a></li>
            </ul>
        </nav>
    </header>

    <div class="container-content">
        <h2 class="page-title">Formulir Edit Siswa</h2>

        <form action="proses-edit.php" method="POST">
            <fieldset style="border:none; padding:0;">
                
                <input type="hidden" name="id" value="<?php echo $siswa['id'] ?>" />

                <label for="nama">Nama: </label>
                <input type="text" name="nama" placeholder="nama lengkap" value="<?php echo $siswa['nama'] ?>" />

                <label for="alamat">Alamat: </label>
                <textarea name="alamat"><?php echo $siswa['alamat'] ?></textarea>

                <label>Jenis Kelamin: </label>
                <?php $jk = $siswa['jenis_kelamin']; ?>
                <div style="background: #f8f9fa; padding: 10px; border: 1px solid #ced4da; border-radius: 4px; margin-bottom: 20px;">
                    <label style="display:inline-flex; align-items:center; margin-right: 20px;">
                        <input type="radio" name="jenis_kelamin" value="laki-laki" <?php echo ($jk == 'laki-laki') ? "checked": "" ?>> Laki-laki
                    </label>
                    <label style="display:inline-flex; align-items:center;">
                        <input type="radio" name="jenis_kelamin" value="perempuan" <?php echo ($jk == 'perempuan') ? "checked": "" ?>> Perempuan
                    </label>
                </div>

                <label for="agama">Agama: </label>
                <?php $agama = $siswa['agama']; ?>
                <select name="agama">
                    <option <?php echo ($agama == 'Islam') ? "selected": "" ?>>Islam</option>
                    <option <?php echo ($agama == 'Kristen') ? "selected": "" ?>>Kristen</option>
                    <option <?php echo ($agama == 'Hindu') ? "selected": "" ?>>Hindu</option>
                    <option <?php echo ($agama == 'Budha') ? "selected": "" ?>>Budha</option>
                    <option <?php echo ($agama == 'Atheis') ? "selected": "" ?>>Atheis</option>
                </select>

                <label for="sekolah_asal">Sekolah Asal: </label>
                <input type="text" name="sekolah_asal" placeholder="nama sekolah" value="<?php echo $siswa['sekolah_asal'] ?>" />

                <input type="submit" value="Simpan Perubahan" name="simpan" class="btn-oxford" style="width:100%; cursor:pointer;" />

            </fieldset>
        </form>
    </div>
</body>