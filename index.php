<?php
    ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No Handphone</th>
            <th>Jenis Kelamin</th>
            <th>Tanggal Lahir</th>
            <th>Alamat</th>
            <th colspan="2">Aksi</th>
        </tr>
        <tr>
            <?php 
            require_once 'Controller/PendaftaranController.php';
            $pendaftaran = new PendaftaranController();
            $datas = $pendaftaran->getAlldata();
            foreach ($datas as $data):
            $i = 1;
            ?>
            <tr>
                <td><?=$i++?></td>
                <td><?=$data['nama']?></td>
                <td><?=$data['email']?></td>
                <td><?=$data['no_hp']?></td>
                <td><?=$data['jenis_kelamin']?></td>
                <td><?=$data['tgl_lahir']?></td>
                <td><?=$data['alamat']?></td>
                <td>
                    <a href="edit.php?id=<?= $data['id'] ?>">Edit</a>
                </td>
                <td>
                <a href="#">Hapus</a> |
                <form method="POST" action="<?$_SERVER['PHP_SELF']?>" onsubmit="return confirm('Apakah anda yakin?')">
                    <input type="hidden" name="id" value="<?=  $data['id'] ?>">
                    <input type="submit" name="delete" value="Delete">
                </form>
            </td>
            </tr>
            <?php 
            endforeach;
            if(isset($_POST['delete'])){
                $pendaftaran->deletePendaftaran($_POST['id']);
                header('Refresh:0');
            }
            ?>
        </tr>
    </table>
    <a href="createForm.php">Tambah Data</a>
    <!-- <a href="edit.php">Tambah Data</a> -->
</body>
</html>