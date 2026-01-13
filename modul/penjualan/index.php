<?php
require_once('koneksi.php');
?>
<div class="card mb-3">
    <div class="card-body">
        <form action="modul/penjualan/aksi_penjualan.php?act=insert" method="post">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="invoice_penjualan" class="form-label">Invoice</label>
                    <input type="text" class="form-control" name="invoice_penjualan">
                </div>
                <div class="col-md-4">
                    <label for="tanggal_penjualan" class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal_penjualan" require>
                </div>
                <div class="col-md-4">
                    <label for="barang" class="form-label">Barang</label>
                    <select name="barang_id" class="form-select">
                        <?php
                        $q_barang = "SELECT * FROM tbl_barang";
                        $exec_barang = mysqli_query($koneksi, $q_barang);
                        while($r_barang = mysqli_fetch_array($exec_barang)){
                        ?>
                        <option value="<?= $r_barang['barang_id'] ?>">
                            <?= $r_barang['nama_barang'] ?>
                        </option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="pelanggan" class="form-label">Pelanggan</label>
                    <select name="pelanggan_id" class="form-select">
                        <?php
                        $q_pelanggan = "SELECT * FROM tbl_pelanggan";
                        $exec_pelanggan = mysqli_query($koneksi, $q_pelanggan);
                        while($r_pelanggan = mysqli_fetch_array($exec_pelanggan)){
                        ?>
                        <option value="<?= $r_pelanggan['pelanggan_id'] ?>">
                            <?= $r_pelanggan['nama_pelanggan'] ?>
                        </option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="jumlah_penjualan" class="form-label">Jumlah</label>
                    <input type="number" class="form-control" name="jumlah_penjualan" id="jumlah_penjualan" oninput="hitungTotal();">
                </div>
                <div class="col-md-3">
                    <label for="harga_penjualan" class="form-label">Harga</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp.</span>
                        <input type="number" class="form-control" name="harga_penjualan" id="harga_penjualan" oninput="hitungTotal();">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="total_penjualan" class="form-label">Total</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp.</span>
                        <input type="number" class="form-control" name="total_penjualan" id="total_penjualan" readonly>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control"></textarea>
                </div>
            </div>
            <hr class="text-secondary">
            <div class="row">
                <div class="d-flex">
                    <span class="me-auto text-gray">
                        <?php
                        if(isset($_SESSION['pesan'])){
                            echo $_SESSION['pesan'];
                            unset($_SESSION['pesan']);
                        }
                        ?>
                    </span>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h3>Data Penjualan</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-stripped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Nama Barang</th>
                        <th>Pelanggan</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Total</th>
                        <th>Keterangan</th>
                        <th><i class="bi bi-gear-fill"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT p.*, b.nama_barang, pl.nama_pelanggan FROM tbl_penjualan p JOIN tbl_barang b ON p.barang_id = b.barang_id JOIN tbl_pelanggan pl ON p.pelanggan_id = pl.pelanggan_id";
                    $exec = mysqli_query($koneksi, $query);
                    $no = 0;
                    while($row = mysqli_fetch_array($exec)){
                          $no++;
                          ?>
                          <tr>
                              <td><?= $no ?></td>
                              <td><?= $row['invoice_penjualan'] ?></td>
                              <td><?= $row['tanggal_penjualan'] ?></td>
                              <td><?= $row['nama_barang'] ?></td>
                              <td><?= $row['nama_pelanggan'] ?></td>
                              <td><?= $row['jumlah_penjualan'] ?></td>
                              <td><?= "Rp. " . number_format($row['harga_penjualan'], 2, ',', '.'); ?></td>
                              <td><?= "Rp. " . number_format($row['total_penjualan'], 2, ',', '.'); ?></td>
                              <td><?= $row['keterangan'] ?></td>
                              <td>
                                  <a href="#editPenjualan<?= $row['penjualan_id'] ?>" class="text-decoration-none" data-bs-toggle="modal">
                                      <i class="bi bi-pencil-square text-success"></i>
                                  </a>
                                  <a href="modul/penjualan/aksi_penjualan.php?act=delete&id=<?= $row['penjualan_id']; ?>" class="text-decoration-none">
                                      <i class="bi bi-trash text-danger"></i>
                                  </a>
                              </td>
                              <!-- Modal -->
                              <div class="modal fade" id="editPenjualan<?= $row['penjualan_id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                  <form action="modul/penjualan/aksi_penjualan.php?act=update&id=<?= $row['penjualan_id']; ?>" method="post">
                                      <div class="modal-dialog modal-lg">
                                          <div class="modal-content">
                                              <div class="modal-header">
                                                  <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Data Penjualan</h1>
                                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                              </div>
                                              <div class="modal-body">
                                                  <div class="row mb-3">
                                                      <div class="col-md-4">
                                                          <label for="invoice" class="form-label">Invoice</label>
                                                          <input type="text" class="form-control" name="invoice_penjualan" value="<?= $row['invoice_penjualan'] ?>" readonly>
                                                      </div>
                                                      <div class="col-md-4">
                                                          <label for="tanggal" class="form-label">Tanggal</label>
                                                          <input type="date" class="form-control" name="tanggal_penjualan" value="<?= $row['tanggal_penjualan'] ?>">
                                                      </div>
                                                      <div class="col-md-4">
                                                          <label for="barang" class="form-label">Barang</label>
                                                          <select name="barang_id" class="form-select">
                                                              <?php
                                                              $q_barang = "SELECT * FROM tbl_barang";
                                                              $exec_barang = mysqli_query($koneksi, $q_barang);
                                                              while($r_barang = mysqli_fetch_array($exec_barang)){
                                                              ?>
                                                              <option value="<?= $r_barang['barang_id'] ?>" <?= $r_barang['barang_id'] == $row['barang_id'] ? 'selected' : ''; ?>>
                                                                  <?= $r_barang['nama_barang'] ?>
                                                              </option>
                                                              <?php
                                                              }
                                                              ?>
                                                          </select>
                                                      </div>
                                                  </div>
                                                  <div class="row mb-3">
                                                      <div class="col-md-4">
                                                          <label for="pelanggan" class="form-label">Pelanggan</label>
                                                          <select name="pelanggan_id" class="form-select">
                                                              <?php
                                                              $q_pelanggan = "SELECT * FROM tbl_pelanggan";
                                                              $exec_pelanggan = mysqli_query($koneksi, $q_pelanggan);
                                                              while($r_pelanggan = mysqli_fetch_array($exec_pelanggan)){
                                                              ?>
                                                              <option value="<?= $r_pelanggan['pelanggan_id'] ?>" <?= $r_pelanggan['pelanggan_id'] == $row['pelanggan_id'] ? 'selected' : ''; ?>>
                                                                  <?= $r_pelanggan['nama_pelanggan'] ?>
                                                              </option>
                                                              <?php
                                                              }
                                                              ?>
                                                          </select>
                                                      </div>
                                                      <div class="col-md-2">
                                                          <label for="jumlah" class="form-label">Jumlah</label>
                                                          <input type="number" class="form-control" name="jumlah_penjualan" value="<?= $row['jumlah_penjualan'] ?>" id="jumlah_edit_<?= $row['penjualan_id'] ?>" oninput="hitungTotalEdit(<?= $row['penjualan_id'] ?>);">
                                                      </div>
                                                      <div class="col-md-3">
                                                          <label for="harga" class="form-label">Harga</label>
                                                          <div class="input-group">
                                                              <span class="input-group-text">Rp.</span>
                                                              <input type="number" class="form-control" name="harga_penjualan" value="<?= $row['harga_penjualan'] ?>" id="harga_edit_<?= $row['penjualan_id'] ?>" oninput="hitungTotalEdit(<?= $row['penjualan_id'] ?>);">
                                                          </div>
                                                      </div>
                                                      <div class="col-md-3">
                                                          <label for="total" class="form-label">Total</label>
                                                          <div class="input-group">
                                                              <span class="input-group-text">Rp.</span>
                                                              <input type="number" class="form-control" name="total_penjualan" value="<?= $row['total_penjualan'] ?>" id="total_edit_<?= $row['penjualan_id'] ?>" readonly>
                                                          </div>
                                                      </div>
                                                  </div>
                                                  <div class="row">
                                                      <div class="col-md-12">
                                                          <label for="keterangan" class="form-label">Keterangan</label>
                                                          <textarea name="keterangan" class="form-control"><?= $row['keterangan'] ?></textarea>
                                                      </div>
                                                  </div>
                                              </div>
                                              <div class="modal-footer">
                                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                  <button type="submit" class="btn btn-primary">Simpan</button>
                                              </div>
                                          </div>
                                      </div>
                                  </form>
                              </div>
                          </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
function hitungTotal() {
    var jumlah = document.getElementById('jumlah_penjualan').value;
    var harga = document.getElementById('harga_penjualan').value;
    var total = jumlah * harga;
    document.getElementById('total_penjualan').value = total;
}

function hitungTotalEdit(id) {
    var jumlah = document.getElementById('jumlah_edit_' + id).value;
    var harga = document.getElementById('harga_edit_' + id).value;
    var total = jumlah * harga;
    document.getElementById('total_edit_' + id).value = total;
}
</script>