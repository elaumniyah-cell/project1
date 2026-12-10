<?php
require_once 'app/Koneksi.php';
require_once 'app/Matakuliah.php';

$matkul = new Matakuliah();
$data   = $matkul->tampil();
?>

<h2>Mata Kuliah</h2>
<a href="index.php?page=matkul_input" class="btn btn-primary">Input Mata Kuliah Baru</a>

<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>SKS</th>
            <th>Semester</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($data as $row) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row['matkul_kode']); ?></td>
            <td><?php echo htmlspecialchars($row['matkul_nama']); ?></td>
            <td><?php echo htmlspecialchars($row['matkul_sks']); ?></td>
            <td><?php echo htmlspecialchars($row['matkul_semester']); ?></td>
            <td>
                <a href="index.php?page=matkul_edit&id=<?php echo $row['matkul_id']; ?>" class="btn btn-warning">Edit</a>
                <a href="matkul_proses.php?hapus=<?php echo $row['matkul_id']; ?>" class="btn btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>