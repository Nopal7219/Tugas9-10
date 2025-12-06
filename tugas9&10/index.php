<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portal Akademik - Pendaftaran Mahasiswa Baru</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <div class="navbar">
        <div class="logo">Website <span>Seadanya</span></div>
        <div class="nav-links">
            <a href="index.php">BERANDA</a> <a href="data.php">DATA PENDAFTAR</a>
        </div>
    </div>

    <div class="hero">
        <h1>Selamat Datang di Kampus kami</h1>
        <p>Semoga betah.</p>
        <a class="btn" href="#formulir">DAFTAR SEKARANG</a>
    </div>

    <div class="container" id="formulir">
        <h2>Formulir Penerimaan Mahasiswa Baru</h2>
        <p>Silakan lengkapi data berikut dengan benar.</p>

        <form action="" method="post"> <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" placeholder="Masukkan nama sesuai ijazah" />

            <label>Alamat Domisili</label>
            <textarea rows="3" name="alamat_domisili" placeholder="Masukkan alamat lengkap"></textarea>

            <label>Jenis Kelamin</label>
            <div class="radio-group">
                <label><input type="radio" name="jk" value="Laki-laki" /> Laki-laki</label>
                <label><input type="radio" name="jk" value="Perempuan" /> Perempuan</label>
            </div>

            <label>Agama</label>
            <select name="agama">
                <option value="">-- Pilih Agama --</option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
            </select>

            <label>Sekolah Asal</label>
            <input type="text" name="sekolah_asal" placeholder="Nama sekolah sebelumnya" />

            <button type="submit" class="btn submit-btn">KIRIM PENDAFTARAN</button>
        </form>
    </div>
</body>
</html>