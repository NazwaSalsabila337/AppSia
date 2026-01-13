<?php
require_once('koneksi.php');
?>
<div class="card mb-3">
    <div class="card-body">
        <form action="modul/jurnal/aksi_jurnal.php?act=insert" method="post">
            <div class="row">
                <div class="mb-3 col-md-4">
                    <label for="invoice" class="form-label">Invoice</label>
                    <select name="invoice" class="form-select" id="invoiceSection">
                        <option value="">Pilih Invoice</option>
                    </select>
                </div>
                <div class="mb-3 col-md-4">
                    <label for="jenis_invoice" class="form-label">Jenis Invoice</label>
                    <select name="jenis_invoice" class="form-select" onchange="fillInvoice(this)">
                        <option value="pembayaran">Pembayaran</option>
                        <option value="penjualan">Penjualan</option>
                        <option value="pembelian">Pembelian</option>
                    </select>
                </div>
                <div class="mb-3 col-md-4">
                    <label for="tanggal_jurnal" class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal_jurnal">
                </div>
            </div>
            <div class="row">
                <div class="mb-3 col-md-4">
                    <label for="nama-akun" class="form-label">Nama Akun</label>
                    <select name="akun_id" class="form-select" onchange="changeType(this)">
                        <?php
                        $q_akun = "SELECT * FROM tbl_akun";
                        $exec_akun = mysqli_query($koneksi, $q_akun);
                        while($r_akun = mysqli_fetch_array($exec_akun)){
                        ?>
                        <option value="<?= $r_akun['akun_id'] ?>" data-tipe="<?= $r_akun['tipe_saldo'] ?>">
                            <?= $r_akun['nama_akun'] ?>
                        </option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3 col-md-4">
                    <label for="nominal" class="form-label">Nominal</label>
                    <input type="number" name="nominal" class="form-control" required>
                </div>
                <div class="mb-3 col-md-4">
                    <label for="type" class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <option value="debit">Debit</option>
                        <option value="kredit">Kredit</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="mb-3 col">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea class="form-control" name="keterangan" rows="3"></textarea>
                </div>
            </div>
            <div class="row">
                <div class="mb-3 col">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h3>Data Jurnal</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Invoice</th>
                        <th>Jenis Invoice</th>
                        <th>Tanggal</th>
                        <th>Akun</th>
                        <th>Nominal</th>
                        <th>Type</th>
                        <th>Keterangan</th>
                        <th><i class="bi bi-gear-fill"></i></th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    $query = "SELECT j.jurnal_id,
                    CASE
                       WHEN j.pembayaran_id IS NOT NULL THEN 'Pembayaran'
                       WHEN j.pembelian_id IS NOT NULL THEN 'Pembelian'
                       WHEN j.penjualan_id IS NOT NULL THEN 'Penjualan'
                       ELSE 'Tidak Ada Jenis Invoice'
                    END as jenis_invoice,
                    CASE
                       WHEN j.pembayaran_id IS NOT NULL THEN p.invoice_pembayaran
                       WHEN j.pembelian_id IS NOT NULL THEN b.invoice_pembelian
                       WHEN j.penjualan_id IS NOT NULL THEN pe.invoice_penjualan
                       ELSE 'Tidak Ada Invoice'
                    END as invoice,
                    j.tanggal_jurnal, 
                    a.nama_akun, 
                    j.jurnal_id,
                    CASE 
                    WHEN j.debit_total > 0 THEN j.debit_total 
                    ELSE j.kredit_total 
                    END AS nominal,
                    j.keterangan, 
                    a.tipe_saldo as type 
                    FROM tbl_jurnal j
                    JOIN tbl_akun a ON j.akun_id = a.akun_id
                    LEFT JOIN tbl_pembayaran p ON j.pembayaran_id = p.pembayaran_id
                            LEFT JOIN tbl_pembelian b ON j.pembelian_id = b.pembelian_id
                            LEFT JOIN tbl_penjualan pe ON j.penjualan_id = pe.penjualan_id";
                    $exec = mysqli_query($koneksi, $query);
                    $no = 0;
                    while($row = mysqli_fetch_array($exec)){
                          $no++;
                          ?>
                    <tr>
                        <td><?= $no ?></td>
                        <td><?= $row['invoice'] ?></td>
                        <td><?= $row['jenis_invoice'] ?></td>
                        <td><?= $row['tanggal_jurnal'] ?></td>
                        <td><?= $row['nama_akun'] ?></td>
                        <td><?= "Rp. " . number_format($row['nominal'], 2, ',', '.') ?></td>
                        <td><?= $row['type'] ?></td>
                        <td><?= $row['keterangan'] ?></td>
                        <td>
                            <a href="#editJurnal" class="text-decoration-none" data-bs-toggle="modal">
                                <i class="bi bi-pencil-square text-success"></i>
                            </a>
                            <a href="modul/jurnal/aksi_jurnal.php?act=delete&id=<?=$row['jurnal_id']; ?>" class="text-decoration-none">
                                <i class="bi bi-trash text-danger"></i>
                            </a>
                        </td>
                        <!--Modal-->
                        <div class="modal fade" id="editJurnal" tabindex="-1" aria-labelledby="exampleModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                            <form action="modul/jurnal/aksi_jurnal.php?act=update&id=<?=$row['jurnal_id'] ?>" method="post">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fs-5" id="exampleModalLabel">Edit Jurnal</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="mb-3 col-md-4">
                                                <label for="invoice" class="form-label">Invoice</label>
                                                <select name="invoice" class="form-select" id="invoiceSection">
                                                    <option value="">Pilih Invoice</option>
                                                </select>
                                            </div>
                                            <div class="mb-3 col-md-4">
                                                <label for="jenis_invoice" class="form-label">Jenis Invoice</label>
                                                <select name="jenis_invoice" class="form-select" onchange="fillInvoice(this)">
                                                    <option value="pembayaran">Pembayaran</option>
                                                    <option value="penjualan">Penjualan</option>
                                                    <option value="pembelian">Pembelian</option>
                                                </select>
                                            </div>
                                            <div class="mb-3 col-md-4">
                                                <label for="tanggal_jurnal" class="form-label">Tanggal</label>
                                                <input type="date" class="form-control" name="tanggal_jurnal">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="mb-3 col-md-4">
                                                <label for="nama-akun" class="form-label">Nama Akun</label>
                                                <select name="akun_id" class="form-select" onchange="changeType(this)">
                                                    <?php
                                                    $q_akun = "SELECT * FROM tbl_akun";
                                                    $exec_akun = mysqli_query($koneksi, $q_akun);
                                                    while($r_akun = mysqli_fetch_array($exec_akun)){
                                                    ?>
                                                    <option value="<?= $r_akun['akun_id'] ?>" data-tipe="<?= $r_akun['tipe_saldo'] ?>">
                                                        <?= $r_akun['nama_akun'] ?>
                                                    </option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="mb-3 col-md-4">
                                                <label for="nominal" class="form-label">Nominal</label>
                                                <input type="number" class="form-control" name="nominal" value="<?= $row['nominal'] ?>">
                                            </div>
                                            <div class="mb-3 col-md-4">
                                                <label for="type" class="form-label">Type</label>
                                                <select class="form-select" name="type">
                                                    <option <?= $row['type'] == 'debit' ? 'selected' : '' ?> value="debit">Debit</option>
                                                    <option <?= $row['type'] == 'kredit' ? 'selected' : '' ?> value="kredit">Kredit</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="mb-3 col">
                                                <label for="keterangan" class="form-label">Keterangan</label>
                                                <textarea class="form-control" name="keterangan" rows="3"><?= $row['keterangan'] ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </div>
                            </form>
                            </div>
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

$('#editJurnal').on('shown.bs.modal', function () {
    // Panggil fungsi fillInvoice(this) di sini
    fillInvoice(this);
});

function changeType(select) {
    var selectedOption = select.options[select.selectedIndex];
    var tipeSaldo = selectedOption.getAttribute('data-tipe');
    var typeSelect = document.querySelector('select[name="type"]');
    if (tipeSaldo === 'debit') {
        typeSelect.value = 'debit';
    } else if (tipeSaldo === 'kredit') {
        typeSelect.value = 'kredit';
    }
}

function fillInvoice(select) {
    var selectedOption = select.options[select.selectedIndex].value;
    var invoiceInput = document.querySelector('select[name="invoice"]');
    
    fetch('get_invoices.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'jenis_invoice=' + selectedOption
    })
    .then(response => response.json())
    .then(data => {
        console.log(data);

        // Menghapus opsi invoice yang ada sebelumnya
        invoiceInput.innerHTML = '';

        // Menangani berbagai struktur data invoice yang berbeda
        if (Array.isArray(data)) {
            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item.pembayaran_id || item.pembelian_id || item.penjualan_id || '';
                option.textContent = item.invoice_pembayaran || item.invoice_pembelian || item.invoice_penjualan || '';
                invoiceInput.appendChild(option);
            });
        } else {
            const option = document.createElement('option');
            option.value = data.pembayaran_id || data.pembelian_id || data.penjualan_id || '';
            option.textContent = data.invoice_pembayaran || data.invoice_pembelian || data.invoice_penjualan || '';
            invoiceInput.appendChild(option);
        }
    })
    .catch(error => console.error(error));
}

function fillinvoice(select) {
    var selectedOption = select.options[select.selectedIndex].value;
    var invoiceInput = document.querySelector('select[name="invoice"]');
    
    fetch('get_invoices.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'jenis_invoice=' + selectedOption
    })
    .then(response => response.json())
    .then(data => {
        console.log(data);

        // Menghapus opsi invoice yang ada sebelumnya
        invoiceInput.innerHTML = '';

        // Menangani berbagai struktur data invoice yang berbeda
        if (Array.isArray(data)) {
            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item.pembayaran_id || item.pembelian_id || item.penjualan_id || '';
                option.textContent = item.invoice_pembayaran || item.invoice_pembelian || item.invoice_penjualan || '';
                invoiceInput.appendChild(option);
            });
        } else {
            const option = document.createElement('option');
            option.value = data.pembayaran_id || data.pembelian_id || data.penjualan_id || '';
            option.textContent = data.invoice_pembayaran || data.invoice_pembelian || data.invoice_penjualan || '';
            invoiceInput.appendChild(option);
        }
    })
    .catch(error => console.error(error));
}

</script>


