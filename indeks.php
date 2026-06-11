<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login PHP</title>
</head>
<body>
    <h1>Data Mahasiswa</h1>
    <form>
        <div>
            <label>Nama</label> <br>
            <input name="nama" type="text" placeholder="Masukkan nama">
        </div>
        <div>
            <label>Npm</label> <br>
            <input name="npm" type="text" placeholder="Masukkan Npm">
        </div>
        <div>
            <label>Alamat</label> <br>
            <input name="alamat" type="text" placeholder="Masukkan alamat">
        </div>
        <div>
            <button>Submit</button>
        </div>
    </form>

    <?php
    $nama = @$_GET['nama'];
    $npm = @$_GET['npm'];
    $alamat = @$_GET['alamat'];

    // variabel nama dan alamat muncul disini
    if ($nama) {
        echo "<strong>Nama:</strong> {$nama} <br>";
    }
    if ($npm) {
        echo "<strong>Npm:</strong> {$npm} <br>";
    }
    if ($alamat) {
        echo "<strong>Alamat:</strong> {$alamat} <br>";
    }
    
    ?>
</body>
</html>