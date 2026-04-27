<?php
session_start();
require_once 'config/database.php';
include 'views/layout/header.php';
include 'views/layout/sidebar.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1><i class="fas fa-shopping-cart"></i> Transaksi Penjualan Baru</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <div class="card card-primary">
                        <div class="card-header"><h3 class="card-title">Data Transaksi</h3></div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Pilih Pelanggan</label>
                                <select id="id_pelanggan" class="form-control" required>
                                    <option value="">-- Pilih Pelanggan --</option>
                                    <?php
                                    $res_pelanggan = mysqli_query($conn, "SELECT * FROM tbl_pelanggan");
                                    while($p = mysqli_fetch_assoc($res_pelanggan)){
                                        echo "<option value='{$p['id_pelanggan']}'>{$p['nama_pelanggan']} - [{$p['level_member']}]</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <hr>
                            
                            <div class="form-group">
                                <label>Pilih Produk Jadi</label>
                                <select id="id_barang" class="form-control">
                                    <option value="">-- Pilih Produk --</option>
                                    <?php
                                    // Hanya ambil produk jadi
                                    $res_brg = mysqli_query($conn, "SELECT b.id_barang, b.nama_barang FROM tbl_barang b JOIN tbl_kategori k ON b.id_kategori = k.id_kategori WHERE k.nama_kategori = 'Barang Jadi'");
                                    while($b = mysqli_fetch_assoc($res_brg)){
                                        echo "<option value='{$b['id_barang']}'>{$b['nama_barang']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Harga (Otomatis)</label>
                                        <input type="number" id="harga_satuan" class="form-control" readonly>
                                        <input type="hidden" id="stok_tersedia" value="0">
                                        <small id="info_level" class="text-success font-weight-bold"></small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Qty (Pcs/Ball)</label>
                                        <input type="number" id="qty_beli" class="form-control" min="1" value="1">
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="btnTambah" class="btn btn-primary btn-block"><i class="fas fa-plus"></i> Tambah ke Keranjang</button>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card card-success">
                        <div class="card-header"><h3 class="card-title">Keranjang Belanja</h3></div>
                        <div class="card-body">
                            <form action="penjualan_simpan.php" method="POST">
                                <input type="hidden" name="id_pelanggan_final" id="id_pelanggan_final">
                                
                                <table class="table table-bordered text-sm">
                                    <thead>
                                        <tr>
                                            <th>Nama Produk</th>
                                            <th>Harga</th>
                                            <th>Qty</th>
                                            <th>Subtotal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="keranjang">
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" class="text-right align-middle">GRAND TOTAL</th>
                                            <th><input type="number" name="grand_total" id="grand_total" class="form-control form-control-sm font-weight-bold" value="0" readonly></th>
                                            <th></th>
                                        </tr>
                                        <tr>
                                            <th colspan="3" class="text-right align-middle text-primary">JUMLAH DIBAYAR (Rp)</th>
                                            <th>
                                                <input type="number" name="jumlah_dibayar" id="jumlah_dibayar" class="form-control form-control-sm" placeholder="Isi 0 jika ngutang" required>
                                            </th>
                                            <th></th>
                                        </tr>
                                        <tr>
                                            <th colspan="3" class="text-right align-middle">KEMBALIAN / KURANG</th>
                                            <th><input type="text" id="status_kembalian" class="form-control form-control-sm font-weight-bold" value="0" readonly></th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                                
                                <div class="mt-3 float-right">
                                    <a href="penjualan.php" class="btn btn-default btn-lg mr-2"><i class="fas fa-arrow-left"></i> Kembali</a>
                                    <button type="submit" name="simpan_penjualan" class="btn btn-success btn-lg"><i class="fas fa-save"></i> Simpan Transaksi</button>
                                </div>
                                
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'views/layout/footer.php'; ?>

<script>
$(document).ready(function() {
    
    // 1. AJAX: Ambil Harga & Stok saat Barang dipilih
    $('#id_barang').change(function() {
        var id_brg = $(this).val();
        var id_pel = $('#id_pelanggan').val();
        
        if(id_pel == '') {
            alert('Pilih Pelanggan terlebih dahulu agar harga sesuai!');
            $(this).val('');
            return;
        }

        if(id_brg != '') {
            $.ajax({
                url: 'ajax_get_harga.php',
                type: 'POST',
                data: { id_barang: id_brg, id_pelanggan: id_pel },
                dataType: 'json',
                success: function(response) {
                    if(response.status == 'success') {
                        $('#harga_satuan').val(response.harga);
                        $('#stok_tersedia').val(response.stok); // Simpan stok ke input hidden
                        
                        // Tampilkan info sisa stok agar kasir tahu
                        var warnaStok = response.stok > 0 ? 'text-success' : 'text-danger';
                        $('#info_level').html('<span class="text-primary">Harga ' + response.level + '</span><br><span class="' + warnaStok + '">Sisa Stok: ' + response.stok + '</span>');
                    }
                }
            });
        } else {
            $('#harga_satuan').val('');
            $('#stok_tersedia').val('0');
            $('#info_level').text('');
        }
    });

    // 2. AJAX Update Harga Seluruh Keranjang saat Pelanggan Diganti
    $('#id_pelanggan').change(function() {
        var id_pel = $(this).val();
        $('#id_pelanggan_final').val(id_pel);

        // Update harga barang di input yang sedang aktif
        $('#id_barang').trigger('change');

        if(id_pel != '') {
            $('#keranjang tr').each(function() {
                var row = $(this);
                var id_brg = row.find('.input-id-barang').val();
                var qty = row.find('.input-qty').val();

                $.ajax({
                    url: 'ajax_get_harga.php',
                    type: 'POST',
                    data: { id_barang: id_brg, id_pelanggan: id_pel },
                    dataType: 'json',
                    success: function(response) {
                        if(response.status == 'success') {
                            var harga_baru = response.harga;
                            var subtotal_baru = parseInt(harga_baru) * parseInt(qty);

                            row.find('.input-harga').val(harga_baru);
                            row.find('.teks-harga').text(harga_baru);
                            
                            row.find('.input-subtotal').val(subtotal_baru);
                            row.find('.teks-subtotal').text(subtotal_baru);

                            hitungTotal();
                        }
                    }
                });
            });
        }
    });

    // 3. Tambah ke Keranjang
    $('#btnTambah').click(function() {
        var id_brg = $('#id_barang').val();
        var nama_brg = $('#id_barang option:selected').text();
        var harga = $('#harga_satuan').val();
        var qty_baru = parseInt($('#qty_beli').val());
        var stok = parseInt($('#stok_tersedia').val()); // Ambil nilai stok
        
        if(id_brg == '' || harga == '' || isNaN(qty_baru) || qty_baru <= 0) {
            alert('Pastikan produk dan Qty sudah diisi dengan benar!'); return;
        }

        // CEK DULU QTY DI KERANJANG (jika barang sudah pernah ditambahkan sebelumnya)
        var qty_lama_di_keranjang = 0;
        $('#keranjang tr').each(function() {
            var id_existing = $(this).find('.input-id-barang').val();
            if(id_existing == id_brg) {
                qty_lama_di_keranjang = parseInt($(this).find('.input-qty').val());
            }
        });

        // Total Qty yang diminta = Qty lama di keranjang + Qty yang baru mau diinput
        var total_qty_yg_diminta = qty_lama_di_keranjang + qty_baru;

        // ================= VALIDASI STOK =================
        if (total_qty_yg_diminta > stok) {
            if (qty_lama_di_keranjang > 0) {
                alert('Stok tidak mencukupi!\n\nSisa stok: ' + stok + '\nSudah ada di keranjang: ' + qty_lama_di_keranjang + '\nTambahan baru: ' + qty_baru);
            } else {
                alert('Stok tidak mencukupi!\n\nSisa stok saat ini hanya: ' + stok);
            }
            return; // Gagalkan masuk keranjang!
        }
        // =================================================

        var is_exist = false;

        $('#keranjang tr').each(function() {
            var row = $(this);
            var id_existing = row.find('.input-id-barang').val();

            if(id_existing == id_brg) {
                is_exist = true;
                
                // Gunakan total qty yang sudah divalidasi
                row.find('.input-qty').val(total_qty_yg_diminta);
                row.find('.teks-qty').text(total_qty_yg_diminta);

                var subtotal_baru = parseInt(harga) * total_qty_yg_diminta;
                row.find('.input-subtotal').val(subtotal_baru);
                row.find('.teks-subtotal').text(subtotal_baru);
            }
        });

        if(!is_exist) {
            var subtotal = parseInt(harga) * qty_baru;
            
            var html = '<tr>';
            html += '<td><input type="hidden" name="id_barang[]" class="input-id-barang" value="'+id_brg+'">'+nama_brg+'</td>';
            html += '<td><input type="hidden" name="harga[]" class="input-harga" value="'+harga+'"><span class="teks-harga">'+harga+'</span></td>';
            html += '<td><input type="hidden" name="qty[]" class="input-qty" value="'+qty_baru+'"><span class="teks-qty">'+qty_baru+'</span></td>';
            html += '<td class="subtotal_item"><input type="hidden" name="subtotal[]" class="input-subtotal" value="'+subtotal+'"><span class="teks-subtotal">'+subtotal+'</span></td>';
            html += '<td class="text-center"><button type="button" class="btn btn-danger btn-sm btn-hapus"><i class="fas fa-times"></i></button></td>';
            html += '</tr>';

            $('#keranjang').append(html);
        }
        
        $('#id_pelanggan_final').val($('#id_pelanggan').val());
        
        hitungTotal();
        
        // Reset form input barang
        $('#id_barang').val('');
        $('#harga_satuan').val('');
        $('#qty_beli').val('1');
        $('#stok_tersedia').val('0');
        $('#info_level').text('');
    });

    // 4. Hapus baris dari keranjang
    $(document).on('click', '.btn-hapus', function() {
        $(this).closest('tr').remove();
        hitungTotal();
    });

    // 5. Hitung Grand Total & Kembalian
    function hitungTotal() {
        var total = 0;
        $('.input-subtotal').each(function() {
            total += parseInt($(this).val());
        });
        $('#grand_total').val(total);
        hitungKembalian();
    }

    function hitungKembalian() {
        var grand_total = parseInt($('#grand_total').val()) || 0;
        var dibayar = parseInt($('#jumlah_dibayar').val()) || 0;
        var selisih = dibayar - grand_total;

        if(dibayar === 0) {
            $('#status_kembalian').val('Ngutang Full').removeClass('text-success').addClass('text-danger');
        } else if (selisih >= 0) {
            $('#status_kembalian').val('Kembali: Rp ' + selisih.toLocaleString('id-ID')).removeClass('text-danger').addClass('text-success');
        } else {
            $('#status_kembalian').val('Kurang: Rp ' + Math.abs(selisih).toLocaleString('id-ID')).removeClass('text-success').addClass('text-danger');
        }
    }

    $('#jumlah_dibayar').on('keyup change', function() {
        hitungKembalian();
    });

});
</script>