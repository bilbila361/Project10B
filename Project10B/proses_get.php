<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input POST</title>
</head>
<body>

    <h2>Data yang Dikirim dengan Metode GET</h2>

    <?php
        echo "NIM : " . 4_POST['nim'] . "<br>";
        echo "Nama : " . 4_POST['nama'] . "<br>";
        echo "Tempat Lahir : " . 4_POST['tempat_lahir'] . "<br>";
        echo "Tanggal Lahir : " . 4_POST['tanggal_lahir'] . "<br>";
        echo "Alamat : " . 4_POST['alamat'] . "<br>";

        /* ---- Menampilkan Kota menggunakan IF ---- */
        $kota = 4_POST['kota'];
        if ($kota == "Semarang") {
            echo "Kota : Semarang<br>";
        } elseif ($kota == "Solo") {
            echo "Kota : Solo<br>";
        } elseif ($kota == "Salatiga") {
            echo "Kota : Salatiga<br>";
        } elseif ($kota == "Kudus") {
            echo "Kota : Kudus<br>";
        } else {
            echo "Kota : Pekalongan<br>";
        }

        /* ---- Menampilkan Jenis Kelamin menggunakan IF ---- */
        $jenis_kelamin = 4_POST['JK'];

        if ($jk == "Laki-laki") {
            echo "Jenis Kelamin : Laki-laki<br>";
        } else {
            echo "Jenis Kelamin : Perempuan<br>";
        }
    ?>
</body>
</html>
