<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran | SMK Coding</title>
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
                <li><a href="list-siswa.php">Data Pendaftar</a></li>
            </ul>
        </nav>
    </header>

    <div class="container-content">
        <h2 class="page-title">Formulir Penerimaan Siswa Baru</h2>
        <p style="margin-bottom: 25px; color: #666;">Silakan lengkapi data diri Anda di bawah ini dengan benar.</p>

        <form action="proses-pendaftaran.php" method="POST">
            <fieldset style="border: none; padding: 0;">
                
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap sesuai ijazah" required />

                <label for="alamat">Alamat Domisili</label>
                <textarea name="alamat" rows="3" placeholder="Alamat lengkap beserta kode pos" required></textarea>

                <label style="margin-bottom: 10px; display:block;">Jenis Kelamin</label>
                <div style="background: #f8f9fa; padding: 10px; border: 1px solid #ced4da; border-radius: 4px; margin-bottom: 20px;">
                    <label style="display:inline-flex; align-items:center; margin-right: 20px; font-weight: normal; cursor: pointer;">
                        <input type="radio" name="jenis_kelamin" value="laki-laki" style="margin-right: 8px;"> Laki-laki
                    </label>
                    <label style="display:inline-flex; align-items:center; font-weight: normal; cursor: pointer;">
                        <input type="radio" name="jenis_kelamin" value="perempuan" style="margin-right: 8px;"> Perempuan
                    </label>
                </div>

                <label for="agama">Agama</label>
                <select name="agama">
                    <option value="" disabled selected>-- Pilih Agama --</option>
                    <option>Islam</option>
                    <option>Kristen</option>
                    <option>Hindu</option>
                    <option>Budha</option>
                    <option>Atheis</option>
                </select>

                <label for="sekolah_asal">Sekolah Asal</label>
                <input type="text" name="sekolah_asal" placeholder="Nama sekolah sebelumnya" required />

                <input type="submit" value="Kirim Pendaftaran" name="daftar" class="btn-oxford" style="width: 100%; margin-top: 10px; cursor: pointer;" />
                
            </fieldset>
        </form>
    </div>

</body>
</html>