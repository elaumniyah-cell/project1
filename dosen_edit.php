<?php
require_once 'app/Koneksi.php';
require_once 'app/Dosen.php';

$id    = $_GET['id'];
$dosen = new Dosen();
$row   = $dosen->edit($id);
?>

<h2>Edit Dosen</h2>

<form action="dosen_proses.php" method="post">
    <input type="hidden" name="dosen_id" value="<?php echo $row['dosen_id']; ?>">

    <div class="form-group">
        <label>NIP</label>
        <input type="text" name="dosen_nip" class="form-control" value="<?php echo htmlspecialchars($row['dosen_nip']); ?>" required>
    </div>

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="dosen_nama" class="form-control" value="<?php echo htmlspecialchars($row['dosen_nama']); ?>" required>
    </div>

    <div class="form-group">
        <label>Golongan</label>
        <input type="text" name="dosen_golongan" class="form-control" value="<?php echo htmlspecialchars($row['dosen_golongan']); ?>" required>
    </div>

    <button type="submit" name="btn_update" class="btn btn-primary">Update</button>
    <a href="index.php?page=dosen" class="btn btn-secondary">Batal</a>
</form>