<?php
require_once 'app/Koneksi.php';
require_once 'app/Matakuliah.php';

$id     = $_GET['id'];
$matkul = new Matakuliah();
$row    = $matkul->edit($id);
?>

<h2>Edit Mata Kuliah</h2>

<form action="matkul_proses.php" method="post">
    <input type="hidden" name="matkul_id" value="<?php echo $row['matkul_id']; ?>">

    <div class="form-group">
        <label>Kode</label>
        <input type="text" name="matkul_kode" class="form-control" value="<?php echo htmlspecialchars($row['matkul_kode']); ?>" required>
    </div>

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="matkul_nama" class="form-control" value="<?php echo htmlspecialchars($row['matkul_nama']); ?>" required>
    </div>

    <div class="form-group">
        <label>SKS</label>
        <input type="number" name="matkul_sks" class="form-control" value="<?php echo htmlspecialchars($row['matkul_sks']); ?>" required>
    </div>

    <div class="form-group">
        <label>Semester</label>
        <input type="number" name="matkul_semester" class="form-control" value="<?php echo htmlspecialchars($row['matkul_semester']); ?>" required>
    </div>

    <button type="submit" name="btn_update" class="btn btn-primary">Update</button>
    <a href="index.php?page=matkul" class="btn btn-secondary">Batal</a>
</form>