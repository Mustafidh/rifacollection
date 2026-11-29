<div class="col-lg-10 col-md-9">
    <div class="app-wrapper">
        <div class="app-content pt-3 p-md-3 p-lg-3">
            <div class="container-xl">
                
                <div class="row g-3 mb-4 align-items-center justify-content-between">
                    <div class="col-auto">
                        <h1 class="app-page-title mb-0">Pengaturan Apriori</h1>
                    </div>
                </div>
                
                <div class="app-card shadow-sm mb-4 border border-dark border-0 rounded-4 overflow-hidden">
                    <div class="app-card-header p-3 bg-dark text-white border-bottom border-dark border-2">
                        <h4 class="mb-0 fw-bolder">Parameter Algoritma</h4>
                        <p class="mb-0 text-white-50 small mt-1">Atur tingkat sensitivitas rekomendasi produk yang muncul di halaman keranjang pengguna.</p>
                    </div>
                    <div class="app-card-body p-3 bg-white">
<form action="<?= base_url('admin/apriori/pengaturan'); ?>" method="post">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-bold text-dark small mb-2">
                Minimum Support (Min. Transaksi Bersama)</label>
            <input type="number" name="min_support" 
                    class="form-control bg-light border-dark border-0 shadow-none rounded-3" 
                    value="<?= isset($pengaturan['min_support']) ? $pengaturan['min_support'] : 2 ?>" min="1">
            <div class="form-text small text-muted mt-1">Berapa kali dua produk harus disewa bersamaan agar dianggap saling berkaitan?</div>
        </div>
        
        <div class="col-md-6">
            <label class="form-label fw-bold text-dark small mb-2">
                Batas Tampil (Jumlah Rekomendasi)</label>
            <input type="number" name="limit_tampil" 
                    class="form-control bg-light border-dark border-0 shadow-none rounded-3" 
                    value="<?= isset($pengaturan['limit_tampil']) ? $pengaturan['limit_tampil'] : 4 ?>" min="1" max="12">
            <div class="form-text small text-muted mt-1">Maksimal jumlah kartu produk 
                rekomendasi yang muncul di sidebar.</div>
        </div>
        
        <div class="col-12 text-end mt-3 pt-2 border-top border-light-subtle">
            <button type="submit" class="btn btn-dark fw-bold px-4 py-2 rounded-2 border-0 border-dark">
                Simpan Pengaturan
            </button>
        </div>
    </div>
</form>
                    </div>
                </div>

                <div class="row g-3 mb-3 mt-4 align-items-center justify-content-between">
                    <div class="col-auto">
                        <h4 class="mb-0 fw-bold text-dark">Riwayat Transaksi</h4>
                    </div>
                    
                    <div class="col-auto">
                        <div class="d-flex align-items-center gap-2"> 
                            <form class="table-search-form row gx-1 align-items-center m-0" action="<?= base_url('admin/transaksi/index'); ?>" method="get">
                                <div class="col-auto">
                                    <input type="text" name="query" class="form-control search-orders" placeholder="Cari..." value="<?= $this->input->get('query'); ?>">
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-dark fw-bold border-2 border-dark rounded-2">Search</button>
                                </div>
                            </form>

                            <a class="btn btn-dark fw-bold border-2 border-dark rounded-2" href="<?= base_url('admin/transaksi/tambah?kembali=' . $offset) ?>">
                                Tambah Transaksi
                            </a>
                        </div>
                    </div>
                </div>

                <div class="tab-content" id="orders-table-tab-content">
                    <div class="tab-pane fade show active" id="orders-all" role="tabpanel">
                        <div class="app-card app-card-orders-table shadow-sm mb-3 border border-dark border-0 rounded-4 overflow-hidden">
                            <div class="app-card-body p-0">
                                <div class="table-responsive">
                                   <table class="table table-hover mb-0 text-center align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="cell py-2 border-bottom-0">No</th>
                                            <th class="cell py-2 border-bottom-0">Kode Penyewaan</th>
                                            <th class="cell py-2 border-bottom-0">Produk yang Disewa</th>
                                            <th class="cell py-2 border-bottom-0">Opsi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white">
                                        <?php if(!empty($data_transaksi)): ?>
                                            <?php foreach ($data_transaksi as $k => $v) : ?>
                                            <tr>
                                                <td class="cell fw-bold text-muted"><?= $start_number + $k; ?></td>                                         
                                                <td class="cell">
                                                    <span class="fw-medium text-dark">
                                                        <?= htmlspecialchars($v['kode_penyewaan']); ?>
                                                    </span>
                                                </td>
                                                <td class="cell text-start py-2">
                                                <?php 
                                                    $list_produk = explode(',', $v['daftar_produk']); 
                                                    foreach ($list_produk as $produk) : 
                                                        $produk = trim($produk);
                                                        if(!empty($produk)):
                                                ?>
                                                    <span class="badge bg-white text-dark border-0 border-secondary-subtle fw-medium mb-1 me-1 px-2 py-1 shadow-sm">
                                                        <?= htmlspecialchars($produk); ?>
                                                    </span>
                                                <?php 
                                                        endif;
                                                    endforeach; 
                                                ?>
                                                </td>
                                                <td class="cell py-2">
                                                   <a class="btn btn-sm btn-warning me-1 py-2 mb-1 px-3 fw-bold text-white" 
													href="<?= base_url('admin/transaksi/edit/'.$v['kode_penyewaan'].'?kembali='.$page); ?>">Edit</a>
													<a class="btn btn-sm btn-danger py-2 px-3 mb-1 fw-bold text-white" 
													href="<?= base_url('admin/transaksi/hapus/' . $v['kode_penyewaan'] . '?kembali=' . $page); ?>">Hapus</a>
                                                </td>
                                            </tr>
                                            <?php endforeach ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="py-4 text-muted fw-medium">Belum ada data transaksi yang tersimpan.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-center mt-3">
                            <?= $pagination; ?>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>