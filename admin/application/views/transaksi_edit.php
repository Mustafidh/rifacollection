<div class="col-lg-10 col-md-9">
    <div class="app-wrapper">
        <div class="app-content pt-3 p-md-3 p-lg-3">
            <div class="container-xl">

                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10 mt-4">

                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div class="card-header bg-white text-dark border-0 p-3">
                                <h4 class="mb-0 fw-bolder text-center">Edit Riwayat Transaksi</h4>
                            </div>
                            
                            <div class="card-body p-4 bg-white">
                                <form action="<?= base_url('admin/transaksi/edit/' . $kode_penyewaan); ?>" method="post">
                                    <input type="hidden" name="url_kembali" value="<?= $url_kembali; ?>">
                                    <input type="hidden" name="kode_penyewaan" value="<?= $kode_penyewaan; ?>">
                                    <div class="row g-3">
                                    <div class="col-12 mt-4">
                                        <label class="form-label fw-bold text-dark small mb-2">Pilih Produk yang Disewa</label>
                                        
                                        <select class="selectpicker form-control border-dark shadow-none rounded-3"
                                                name="produk[]" 
                                                multiple 
                                                data-live-search="true" 
                                                data-selected-text-format="count > 3"
                                                data-container="body" 
                                                data-size="5"
                                                title="-- Pilih Satu atau Lebih Produk --" required>
                                            
                                            <?php if(!empty($daftar_produk)) : ?>
                                                <?php foreach ($daftar_produk as $p) : ?>
                                                    
                                                    <?php 
                                                        // Cek apakah id_produk ini ada di dalam array $produk_terpilih dari database
                                                        $is_selected = '';
                                                        if (isset($produk_terpilih) && in_array($p['id_produk'], $produk_terpilih)) {
                                                            $is_selected = 'selected';
                                                        }
                                                    ?>

                                                    <option value="<?= $p['id_produk']; ?>" <?= $is_selected; ?>>
                                                        <?= htmlspecialchars($p['nama_produk']); ?> 
                                                    </option>

                                                <?php endforeach; ?>
                                            <?php else : ?>
                                                <option disabled>Data produk belum tersedia</option>
                                            <?php endif; ?>

                                        </select>
                                        
                                        <div class="form-text small text-muted mt-2">
                                            *Gunakan fitur pencarian. Anda bisa menambah atau membatalkan (uncheck) pilihan produk untuk transaksi ini.
                                        </div>
                                    </div>

                                    <div class="col-12 text-end mt-4 pt-3 border-top border-light-subtle">
                                        <a href="<?= !empty($url_kembali) ? $url_kembali : base_url('admin/transaksi'); ?>" class="btn btn-light fw-bold px-4 py-2 rounded-2 me-2">Batal</a>
                                        <button type="submit" class="btn btn-dark fw-bold px-4 py-2 rounded-2 border-0 border-dark">
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>