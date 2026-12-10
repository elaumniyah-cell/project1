<h2>Input Dosen</h2>

<form action="dosen_proses.php" method="post">
    <div class="form-group">
        <label>NIP</label>
        <input type="text" name="dosen_nip" class="form-control" placeholder="NIP" required>
    </div>

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="dosen_nama" class="form-control" placeholder="Nama" required>
    </div>

    <div class="form-group">
        <label>Golongan</label>
        <input type="text" name="dosen_golongan" class="form-control" placeholder="Golongan" required>
    </div>

    <button type="submit" name="btn_simpan" class="btn btn-primary">Simpan</button>
    <a href="index.php?page=dosen" class="btn btn-secondary">Batal</a>
</form>