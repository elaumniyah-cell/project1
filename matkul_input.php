<h2>Input Mata Kuliah</h2>

<form action="matkul_proses.php" method="post">
    <div class="form-group">
        <label>Kode</label>
        <input type="text" name="matkul_kode" class="form-control" placeholder="Kode" required>
    </div>

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="matkul_nama" class="form-control" placeholder="Nama" required>
    </div>

    <div class="form-group">
        <label>SKS</label>
        <input type="number" name="matkul_sks" class="form-control" placeholder="SKS" required>
    </div>

    <div class="form-group">
        <label>Semester</label>
        <input type="number" name="matkul_semester" class="form-control" placeholder="Semester" required>
    </div>

    <button type="submit" name="btn_simpan" class="btn btn-primary">Simpan</button>
    <a href="index.php?page=matkul" class="btn btn-secondary">Batal</a>
</form>