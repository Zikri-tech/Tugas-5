<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login PHP</title>
    <style>
        .container {
            max-width: 500px;
            margin: 0 auto;  
            padding: 20px;
        }
        
        .output-center {
            text-align: center;    
            margin-top: 20px;
            padding: 15px;
            background-color: #f9f9f9;  
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        
        form div {
            margin-bottom: 12px;
        }
        
        input {
            padding: 8px;
            width: 100%;
            box-sizing: border-box;
        }
        
        button {
            padding: 8px 16px;
            cursor: pointer;
        }
        
        /* Membuat teks menjadi semi bold */
        .output-center strong {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Mahasiswa</h1>
        <form method="GET" action="">
            <div>
                <label>Nama</label> <br>
                <input name="nama" type="text" placeholder="Masukkan nama" value="<?php echo htmlspecialchars(@$_GET['nama']); ?>">
            </div>
            <div>
                <label>Npm</label> <br>
                <input name="npm" type="text" placeholder="Masukkan Npm" value="<?php echo htmlspecialchars(@$_GET['npm']); ?>">
            </div>
            <div>
                <label>Alamat</label> <br>
                <input name="alamat" type="text" placeholder="Masukkan alamat" value="<?php echo htmlspecialchars(@$_GET['alamat']); ?>">
            </div>
            <div>
                <button type="submit">Submit</button>
            </div>
        </form>
        <div class="output-center">
            <?php
            $nama = @$_GET['nama'];
            $npm = @$_GET['npm'];
            $alamat = @$_GET['alamat'];

            // Cek apakah ada data yang terisi
            $adaData = ($nama) || ($npm) || ($alamat);
            
            if ($adaData) {
                if ($nama) {
                    echo "<strong>Nama:</strong> {$nama} <br>";
                }
                if ($npm) {
                    echo "<strong>Npm:</strong> {$npm} <br>";
                }
                if ($alamat) {
                    echo "<strong>Alamat:</strong> {$alamat} <br>";
                }
            } else {
                // Ketika tidak ada data yang diisi 
                echo "<em>Data masih kosong</em>";
            }
            ?>
        </div>
    </div>
</body>
</html>