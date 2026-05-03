<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="index.php" class="brand-link">
        <span class="brand-text font-weight-light ml-3"><b>SIM-PRO</b> Pabrik</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block ml-2">Halo, Admin System</a>
            </div>
        </div>

        <nav class="mt-2 mb-5">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <li class="nav-item">
                    <a href="index.php" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">DATA MASTER</li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-database"></i>
                        <p>
                            Data Utama
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="master_bahan.php" class="nav-link">
                                <i class="far fa-circle nav-icon text-info"></i>
                                <p>Bahan Baku</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="master_produk.php" class="nav-link">
                                <i class="far fa-circle nav-icon text-info"></i>
                                <p>Produk & Harga</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="supplier.php" class="nav-link">
                                <i class="far fa-circle nav-icon text-info"></i>
                                <p>Data Supplier</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="master_pelanggan.php" class="nav-link">
                                <i class="far fa-circle nav-icon text-info"></i>
                                <p>Data Pelanggan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="master_bom.php" class="nav-link">
                                <i class="far fa-circle nav-icon text-info"></i>
                                <p>Setting BOM (Resep)</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-header">INVENTORY & LOGISTIK</li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-boxes"></i>
                        <p>
                            Manajemen Gudang
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="po.php" class="nav-link">
                                <i class="far fa-circle nav-icon text-warning"></i>
                                <p>Purchase Order (PO)</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="penerimaan.php" class="nav-link">
                                <i class="far fa-circle nav-icon text-warning"></i>
                                <p>Penerimaan Barang</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="gudang.php" class="nav-link">
                                <i class="far fa-circle nav-icon text-warning"></i>
                                <p>Stok Gudang</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="kartu_stok.php" class="nav-link">
                                <i class="far fa-circle nav-icon text-warning"></i>
                                <p>Kartu Stok / Mutasi</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-header">OPERASIONAL PABRIK</li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-industry"></i>
                        <p>
                            Produksi & Sales
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="produksi.php" class="nav-link">
                                <i class="far fa-circle nav-icon text-success"></i>
                                <p>Proses Produksi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="penjualan.php" class="nav-link">
                                <i class="far fa-circle nav-icon text-success"></i>
                                <p>Penjualan & Agen</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-header">LAPORAN & ANALISA</li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-file-invoice"></i>
                        <p>
                            Modul Laporan
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="laporan_penjualan.php" class="nav-link">
                                <i class="far fa-circle nav-icon text-primary"></i>
                                <p>Laporan Penjualan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="laporan_stok.php" class="nav-link">
                                <i class="far fa-circle nav-icon text-primary"></i>
                                <p>Laporan Stok Gudang</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-header">PENGATURAN SISTEM</li>
                <li class="nav-item">
                    <a href="pengaturan.php" class="nav-link">
                        <i class="nav-icon fas fa-cogs"></i>
                        <p>
                            Pengaturan
                            <span class="badge badge-info right">Baru</span>
                        </p>
                    </a>
                </li>
            </ul> 
            
            <ul class="nav nav-pills nav-sidebar flex-column mt-4" style="padding-right: 15px;">
                <li class="nav-item">
                    <a href="kosongkan_data.php" class="nav-link bg-danger text-center" onclick="return confirm('PERINGATAN! Yakin ingin mengosongkan SELURUH DATA SISTEM?');">
                        <i class="nav-icon fas fa-eraser text-white"></i>
                        <p class="text-white font-weight-bold">Kosongkan Data</p>
                    </a>
                </li>
            </ul>

        </nav>
    </div>
</aside>