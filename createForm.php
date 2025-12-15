<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="index.php">kembali</a>
    <form method="POST">
        <label for="nama">Nama</label>
        <input type="text" name="nama" required></label>
        <br>
        <label for="email">Email</label>
        <input type="text" name="email" required></label>
        <br>
        <label for="no_hp">no hp</label>
        <input type="text" name="no_hp" required></label>
        <br>
        <label for="jenis_kelamin">Jenis Kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin" required>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>
        <br>
        <label for="tgl_lahir">tgl lahir</label>
        <input type="date" name="tgl_lahir" required></label>
        <br>
        <label for="alamat">alamat</label>
        <input type="text" name="alamat" required></label>
        <button type="submit" name="submit">SUBMIT EUY</button>
    </form>
    <?php
        require_once 'Controller/PendaftaranController.php';
        $pendaftaran = new PendaftaranController();
        if(isset($_POST['submit'])){
            $nama = $_POST['nama'];
            $email = $_POST['email'];
            $no_hp = $_POST['no_hp'];
            $jenis_kelamin = $_POST['jenis_kelamin'];
            $tgl_lahir = $_POST['tgl_lahir'];
            $alamat = $_POST['alamat'];
            
            $data = [
                'nama' => $nama,
                'email' => $email,
                'no_hp' => $no_hp,
                'jenis_kelamin' => $jenis_kelamin,
                'tgl_lahir' => $tgl_lahir,
                'alamat' => $alamat
            ];
            if($pendaftaran->addPendaftaran($data)){
                echo "<script>alert('Data Berhasil ditambahkan');
                window.location.href='index.php';
                </script>";
            }
        }
        
    ?>
</body>
</html>