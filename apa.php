<?php
include 'tong.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM saya WHERE id = $id");
    header("Location: apa.php");
    exit();
}

// Ambil semua data
$sql = "SELECT * FROM saya ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pendaftaran</title>
    <link rel="stylesheet" type="text/css" href="style/apa.css">
   
</head>
<body>

<?php include 'navigasi.php'; ?>

<h1>Daftar Pendaftar</h1>

<?php if ($result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Layanan</th>
                <th>Merk Mobil</th>
                <th>No. Telepon</th>
                <th>Plat Mobil</th>
                <th>Pesan</th>
                <th>Setuju?</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['firstName']) ?></td>
                <td><?= htmlspecialchars($row['service']) ?></td>
                <td><?= htmlspecialchars($row['merk']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['plat']) ?></td>
                <td><?= htmlspecialchars($row['address']) ?></td>
                <td><?= $row['terms'] ? 'Ya' : 'Tidak' ?></td>
                <td>
                    <a href="apaedit.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                    <a href="apa.php?delete=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Belum ada data pendaftaran.</p>
<?php endif; ?>

<?php $conn->close(); ?>

</body>
</html>
