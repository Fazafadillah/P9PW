<?php
require_once 'Controller/PendaftaranController.php';
$pendaftaran = new PendaftaranController();

/* VALIDASI ID */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid");
}

$id = (int) $_GET['id'];
$data = $pendaftaran->getById($id);

/* VALIDASI DATA */
if (!$data) {
    die("Data tidak ditemukan");
}

/* PROSES UPDATE */
if (isset($_POST['update'])) {
    $updateData = [
        'nama' => $_POST['nama'],
        'email' => $_POST['email'],
        'no_hp' => $_POST['no_hp'],
        'jenis_kelamin' => $_POST['jenis_kelamin'],
        'tgl_lahir' => $_POST['tgl_lahir'],
        'alamat' => $_POST['alamat']
    ];

    if ($pendaftaran->update($id, $updateData)) {
        echo "<script>
            alert('Data berhasil diupdate');
            window.location.href = 'index.php';
        </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
</head>
<body>

<h2>Edit Data Pendaftaran</h2>

<form method="POST">
    <label>Nama</label><br>
    <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required><br><br>

    <label>No Handphone</label><br>
    <input type="text" name="no_hp" value="<?= htmlspecialchars($data['no_hp']) ?>" required><br><br>

    <label>Jenis Kelamin</label><br>
    <select name="jenis_kelamin" required>
        <option value="Laki-laki" <?= $data['jenis_kelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
        <option value="Perempuan" <?= $data['jenis_kelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
    </select><br><br>

    <label>Tanggal Lahir</label><br>
    <input type="date" name="tgl_lahir" value="<?= $data['tgl_lahir'] ?>" required><br><br>

    <label>Alamat</label><br>
    <input type="text" name="alamat" value="<?= htmlspecialchars($data['alamat']) ?>" required><br><br>

    <button type="submit" name="update">Update</button>
    <a href="index.php">Batal</a>
</form>

</body>
</html>
