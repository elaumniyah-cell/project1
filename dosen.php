<?php
require_once 'app/Koneksi.php';
require_once 'app/Dosen.php';

$dosen = new Dosen();
$data  = $dosen->tampil();
?>

<h2>Dosen</h2>
<a href="index.php?page=dosen_input" class="btn btn-primary">Input Dosen Baru</a>

<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>NIP</th>
            <th>Nama</th>
            <th>Golongan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($data as $row) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row['dosen_nip']); ?></td>
            <td><?php echo htmlspecialchars($row['dosen_nama']); ?></td>
            <td><?php echo htmlspecialchars($row['dosen_golongan']); ?></td>
            <td>
                <a href="index.php?page=dosen_edit&id=<?php echo $row['dosen_id']; ?>" class="btn btn-warning">Edit</a>
                <a href="dosen_proses.php?hapus=<?php echo $row['dosen_id']; ?>" class="btn btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>