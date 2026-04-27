<?php
session_start();
require_once 'config/database.php';
include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Buat Surat Perintah Kerja (SPK)</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Form Rencana Produksi</h3>
                </div>
                <div class="card-body">
                    <form action="produksi_simpan.php" method="POST">
                        <div class="form-group">
                            <label>Pilih Produk yang Akan Dimasak</label>
                            <select name="id_barang_jadi" id="id_barang_jadi" class="form-control" required>
                                <option value="">-- Pilih Produk --</option>
                                <?php
                                // Mengambil barang jadi & satuannya dari tbl_barang yang terdaftar di BOM
                                $sql = "SELECT DISTINCT b.id_barang, b.nama_barang, b.satuan 
                                        FROM tbl_bom bom 
                                        JOIN tbl_barang b ON bom.id_barang_jadi = b.id_barang";
                                $res = mysqli_query($conn, $sql);
                                while($row = mysqli_fetch_assoc($res)) {
                                    // Simpan satuan di atribut data-satuan
                                    echo "<option value='{$row['id_barang']}' data-satuan='{$row['satuan']}'>{$row['nama_barang']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Target Produksi (<span id="label_satuan" class="text-primary">Satuan</span>)</label>
                            <div class="input-group">
                                <input type="number" name="qty_rencana" id="qty_rencana" class="form-control" placeholder="0" required>
                                <div class="input-group-append">
                                    <span class="input-group-text" id="addon_satuan">-</span>
                                </div>
                            </div>
                        </div>

                        <div id="tampil_resep" class="mt-4"></div>

                        <hr>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan SPK</button>
                        <a href="produksi.php" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('#id_barang_jadi').on('change', function(){
        // Ambil satuan dari atribut data-satuan yang dipilih
        var satuan = $(this).find(':selected').data('satuan');
        if(satuan) {
            $('#label_satuan').text(satuan);
            $('#addon_satuan').text(satuan);
        } else {
            $('#label_satuan').text('Satuan');
            $('#addon_satuan').text('-');
        }
        tarikResep();
    });

    $('#qty_rencana').on('keyup change', function(){
        tarikResep();
    });

    function tarikResep(){
        var id = $('#id_barang_jadi').val();
        var qty = $('#qty_rencana').val();
        if(id !== "" && qty > 0) {
            $.ajax({
                url: 'ajax_get_resep.php',
                type: 'POST',
                data: {id_barang: id, qty: qty},
                success: function(data){
                    $('#tampil_resep').html(data);
                }
            });
        } else {
            $('#tampil_resep').html('');
        }
    }
});
</script>

<?php include 'views/layout/footer.php'; ?>