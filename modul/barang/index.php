<form action="modul/barang/aksi_barang.php?act=insert" method="post" autocomplete="off">
<div class="card mb-3">
    <div class="card-body">
        <form action="" method="post">
            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="nama_barang" class="form-label">Nama barang</label>
                    <input type="text" class="form-control" name="nama_barang" required>
                </div>
                <div class="mb-3 col-md-6">
                    <label for="harga_beli" class="form-label">Harga beli</label>
                    <input type="number" class="form-control" name="harga_beli" required>
                </div>
            </row>
            <div class="row">
                <div class="mb-3 col-md-6">
                    <label for="harga_jual" class="form-label">Harga jual</label>
                    <input type="number" class="form-control" name="harga_jual" required>
                </div>
                <div class="mb-3 col-md-6">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" class="form-control" name="stok" required>
                </div>
            </div>
            <div class="d-flex justify-content-between">
            <span class="text-muted">
                <?php
                if (isset($_SESSION['pesan'])) {
                    echo $_SESSION['pesan'];
                    unset($_SESSION['pesan']);
                }
                ?>
            </span>
            <div>
                <button type="reset" class="btn btn-secondary">Reset</button>
                <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
</div>
</form>
<div class="card">
    <div class="card-header">
    <h3>Data Barang</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                    <th>#</th>
                    <th>Barang</th>
                    <th>Harga beli</th>
                    <th>Harga jual</th>
                    <th>Stok</th>
                    <th><i class="bi bi-gear-fill"></i></th>
                </tr>
            </thead>
            <tbody>
                <!-- Data barang -->
                <?php
                $query = "SELECT * from tbl_barang";
                $exec = mysqli_query($koneksi, $query);
                $no = 1;
                while ($data = mysqli_fetch_array($exec)) {
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $data['nama_barang'] ?></td>
                    <td><?= $data['harga_beli'] ?></td>
                    <td><?= $data['harga_jual'] ?></td>
                    <td><?= $data['stok'] ?></td>
                    <td>
                        <a href="#editBarang<?= $data['barang_id'] ?>" class="text-decoration-none" data-bs-toggle="modal">
                            <i class="bi bi-pencil-square text-success"></i>
                        </a>
                        <a href="modul/barang/aksi_barang.php?act=delete&id=<?= $data['barang_id'] ?>" class="text-decoration-none">
                            <i class="bi bi-trash text-danger"></i>
                        </a>
                    </td>
                </tr>
                <!-- Modal Edit Barang -->
                <div class="modal fade" id="editBarang<?= $data['barang_id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <form action="modul/barang/aksi_barang.php?act=update&id=<?= $data['barang_id'] ?>" method="post">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit Barang</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label" for="nama_barang">Nama Barang</label>
                                        <input type="text" class="form-control" name="nama_barang" value="<?= $data['nama_barang'] ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="harga_beli">Harga Beli</label>
                                        <input type="number" class="form-control" name="harga_beli" value="<?= $data['harga_beli'] ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="harga_jual">Harga Jual</label>
                                        <input type="number" class="form-control" name="harga_jual" value="<?= $data['harga_jual'] ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="stok">Stok</label>
                                        <input type="number" class="form-control" name="stok" value="<?= $data['stok'] ?>">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save Change</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            <?php
                }
                ?>
        </tbody>
        </table>
    </div>
</div>
</div>

