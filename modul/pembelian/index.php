<?php
require_once('koneksi.php');
?>
<div class="card mb-3">
    <div class="card-body">
        <form action="modul/pembelian/aksi_pembelian.php?act=insert" method="post">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="invoice_pembelian" class="form-label">Invoice</label>
                    <input type="text" class="form-control" name="invoice_pembelian" require>
                </div>
                <div class="col-md-4">
                    <label for="tanggal_pembelian" class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal_pembelian" require>
                </div>
                <div class="col-md-4">
                    <label for="nama_supplier" class="form-label">supplier</label>
                    <select name="supplier_id" class="form-select" require>
                        <?php
                        $q_sup = "SELECT * FROM tbl_supplier";
                        $exec_sup = mysqli_query($koneksi, $q_sup);
                        while($r_sup = mysqli_fetch_array($exec_sup)){
                        ?>
                        <option value="<?= $r_sup['supplier_id'] ?>">
                            <?= $r_sup['nama_supplier'] ?>
                        </option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="jumlah_pembelian" class="form-label">Jumlah</label>
                    <input type="number" class="form-control" name="jumlah_pembelian" id="jumlah_pembelian" oninput="hitungTotal();" require>
                </div>
                <div class="col-md-4">
                    <label for="harga_pembelian" class="form-label">Harga</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp.</span>
                        <input type="number" class="form-control" name="harga_pembelian" id="harga_pembelian" oninput="hitungTotal();" require>
                    </div>
                </div>
                <div class="col-md-4">
                    <label for="total_pembelian" class="form-label">Total</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp.</span>
                        <input type="number" class="form-control" name="total_pembelian" id="total_pembelian" readonly>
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
        <h3>Data Pembelian</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-stripped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>supplier</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Total</th>
                        <th>Keterangan</th>
                        <th><i class="bi bi-gear-fill"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT p.*, s.nama_supplier FROM tbl_pembelian p JOIN tbl_supplier s ON p.supplier_id = s.supplier_id";
                    $exec = mysqli_query($koneksi, $query);
                    $no = 0;
                    while($row = mysqli_fetch_array($exec)){
                          $no++;
                          ?>
                          <tr>
                              <td><?= $no ?></td>
                              <td><?= $row['invoice_pembelian'] ?></td>
                              <td><?= $row['tanggal_pembelian'] ?></td>
                              <td><?= $row['nama_supplier'] ?></td>
                              <td><?= $row['jumlah_pembelian'] ?></td>
                              <td><?= "Rp. " . number_format($row['harga_pembelian'], 2, ',', '.'); ?></td>
                              <td><?= "Rp. " . number_format($row['total_pembelian'], 2, ',', '.'); ?></td>
                              <td><?= $row['keterangan'] ?></td>
                              <td>
                                  <a href="#editPembelian<?= $row['pembelian_id'] ?>" class="text-decoration-none" data-bs-toggle="modal">
                                      <i class="bi bi-pencil-square text-success"></i>
                                  </a>
                                  <a href="modul/pembelian/aksi_pembelian.php?act=delete&id=<?= $row['pembelian_id']; ?>" class="text-decoration-none">
                                      <i class="bi bi-trash text-danger"></i>
                                  </a>
                              </td>
                              <!-- Modal -->
                              <div class="modal fade" id="editPembelian<?= $row['pembelian_id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                  <form action="modul/pembelian/aksi_pembelian.php?act=update&id=<?= $row['pembelian_id']; ?>" method="post">
                                      <div class="modal-dialog modal-lg">
                                          <div class="modal-content">
                                              <div class="modal-header">
                                                  <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Data Pembelian</h1>
                                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                              </div>
                                              <div class="modal-body">
                                                  <div class="row mb-3">
                                                      <div class="col-md-4">
                                                          <label for="invoice_pembelian" class="form-label">Invoice</label>
                                                          <input type="text" class="form-control" name="invoice_pembelian" value="<?= $row['invoice_pembelian'] ?>" readonly>
                                                      </div>
                                                      <div class="col-md-4">
                                                          <label for="tanggal_pembelian" class="form-label">Tanggal</label>
                                                          <input type="date" class="form-control" name="tanggal_pembelian" value="<?= $row['tanggal_pembelian'] ?>">
                                                      </div>
                                                      <div class="col-md-4">
                                                          <label for="supplier" class="form-label">Supplier</label>
                                                          <select name="supplier_id" class="form-select">
                                                              <?php
                                                              $q_sup = "SELECT * FROM tbl_supplier";
                                                              $exec_sup = mysqli_query($koneksi, $q_sup);
                                                              while($r_sup = mysqli_fetch_array($exec_sup)){
                                                              ?>
                                                              <option value="<?= $r_sup['supplier_id'] ?>" <?= $row['supplier_id'] === $r_sup['supplier_id'] ? 'selected' : ''; ?>>
                                                                  <?= $r_sup['nama_supplier'] ?>
                                                              </option>
                                                              <?php
                                                              }
                                                              ?>
                                                          </select>
                                                      </div>
                                                  </div>
                                                  <div class="row mb-3">
                                                      <div class="col-md-4">
                                                          <label for="jumlah_pembelian" class="form-label">Jumlah</label>
                                                          <input type="number" class="form-control" name="jumlah_pembelian" id="jumlah_edit_<?= $row['pembelian_id'] ?>" value="<?= $row['jumlah_pembelian'] ?>" oninput="hitungTotalEdit(<?= $row['pembelian_id'] ?>);">
                                                      </div>
                                                      <div class="col-md-4">
                                                          <label for="harga_pembelian" class="form-label">Harga</label>
                                                          <div class="input-group">
                                                              <span class="input-group-text">Rp.</span>
                                                              <input type="number" class="form-control" name="harga_pembelian" id="harga_edit_<?= $row['pembelian_id'] ?>" value="<?= $row['harga_pembelian'] ?>" oninput="hitungTotalEdit(<?= $row['pembelian_id'] ?>);">
                                                          </div>
                                                      </div>
                                                      <div class="col-md-4">
                                                          <label for="total_pembelian" class="form-label">Total</label>
                                                          <div class="input-group">
                                                              <span class="input-group-text">Rp.</span>
                                                              <input type="number" class="form-control" name="total_pembelian" id="total_edit_<?= $row['pembelian_id'] ?>" value="<?= $row['total_pembelian'] ?>" readonly>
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
                                                  <button type="submit" class="btn btn-primary">Save changes</button>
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
    var jumlah = document.getElementById('jumlah_pembelian').value;
    var harga = document.getElementById('harga_pembelian').value;
    var total = jumlah * harga;
    document.getElementById('total_pembelian').value = total;
}

function hitungTotalEdit(id) {
    var jumlah = document.getElementById('jumlah_edit_' + id).value;
    var harga = document.getElementById('harga_edit_' + id).value;
    var total = jumlah * harga;
    document.getElementById('total_edit_' + id).value = total;
}
</script>
