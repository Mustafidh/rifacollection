<?php
$subtotal = 0;
if (!empty($keranjang)):
    foreach ($keranjang as $item): 
        // Hitung subtotal
        $subtotal += ($item['harga_sewa'] * $item['qty']);
?>

<div class="card border-0 shadow-sm mb-2 w-100">
  <div class="card-body p-2 d-flex align-items-center">

    <img src="<?= base_url('assets/uploads/'.$item['foto_produk']) ?>"
         class="rounded me-2 flex-shrink-0"
         style="width: 48px; height: 48px; object-fit: cover;">

    <div class="flex-grow-1 me-2" style="min-width: 0;">
      
      <div class="fw-semibold text-dark text-truncate" style="font-size: 0.80rem;">
        <?= htmlspecialchars($item['nama_produk']) ?>
      </div>

      <div class="d-flex flex-wrap align-items-center mt-1 gap-2" style="font-size: 0.70rem;">
        
        <div class="d-flex align-items-center">
          <span class="text-muted me-1">Ukuran:</span>
          <select class="form-select form-select-sm px-1 py-0 ubah-ukuran" 
                  data-id="<?= $item['id_keranjang'] ?>"
                  style="width: 45px; font-size: 0.70rem; height: 22px;">
            <option value="S" <?= ($item['ukuran'] == 'S') ? 'selected' : '' ?>>S</option>
             <option value="S" <?= ($item['ukuran'] == 'M') ? 'selected' : '' ?>>M</option>
            <option value="L" <?= ($item['ukuran'] == 'L') ? 'selected' : '' ?>>L</option>
            <option value="XL" <?= ($item['ukuran'] == 'XL') ? 'selected' : '' ?>>XL</option>
          </select>
        </div>

        <div class="d-flex align-items-center">
          <span class="text-muted me-1">Qty:</span>
          <input type="number" class="form-control form-control-sm px-1 py-0 text-center ubah-qty" 
                 data-id="<?= $item['id_keranjang'] ?>"
                 value="<?= $item['qty'] ?>" min="1"
                 style="width: 40px; font-size: 0.70rem; height: 22px;">
        </div>

      </div>
      <div class="text-dark fw-bold mt-1" style="font-size: 0.75rem;">
        Rp<?= number_format($item['harga_sewa'], 0, ',', '.') ?>
      </div>

    </div>

    <button class="btn btn-outline-dark btn-sm rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 btn-hapus-keranjang"
            data-id="<?= $item['id_keranjang'] ?>"
            style="width: 26px; height: 26px;">
      <i class="bi bi-x-lg" style="font-size: 10px;"></i>
    </button>

  </div>
</div>
  
<?php
    endforeach;
else:
?>
    <div class="text-center text-muted small py-4">
       <i class="bi bi-cart-x fs-3 mb-2 d-block"></i>
       Keranjang masih kosong
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
    <div class="small text-muted fw-semibold">Subtotal</div>
    <strong class="text-dark">
        Rp<?= number_format($subtotal, 0, ',', '.') ?>
    </strong>
</div>
<input type="hidden" id="hidden-subtotal" value="Rp<?= number_format($subtotal, 0, ',', '.') ?>">


<?php if (!empty($rekomendasi_produk)): ?>
    <div class="mt-4 pt-3 border-top">
        
        <div class="d-flex align-items-center mb-3">
            <div class="bg-light text-dark p-1 rounded-2 me-2 d-flex align-items-center justify-content-center">
                <i class="bi bi-bookmark-heart-fill"></i>
            </div>
            <div>
                <h6 class="mb-0 fw-bold">Sering Disewa Bersama</h6>
<small class="text-muted">Mungkin Anda juga butuh ini</small>
            </div>
        </div>

        <div class="row row-cols-2 g-2">
            <?php foreach($rekomendasi_produk as $r): ?>
            <div class="col">
                <div class="card h-100 border border-light-subtle shadow-sm rounded-3 overflow-hidden position-relative">
                    
                    <div class="position-absolute top-0 start-0 m-1 z-1">
                        <span class="badge bg-white text-dark border shadow-sm rounded-pill d-flex align-items-center" style="font-size: 0.60rem; padding: 2px 5px;">
                            <i class="bi bi-suit-heart-fill text-danger me-1" style="font-size: 8px;"></i> Cocok
                        </span>
                    </div>

                    <img src="<?= base_url('assets/uploads/'.$r['foto_produk']) ?>" 
                         class="card-img-top object-fit-cover" 
                         style="height: 100px;" 
                         alt="<?= htmlspecialchars($r['nama_produk']) ?>">
                    
                    <div class="card-body p-2 d-flex flex-column">
                        <div class="fw-semibold text-dark text-truncate mb-1" style="font-size: 0.75rem;" title="<?= htmlspecialchars($r['nama_produk']) ?>">
                            <?= htmlspecialchars($r['nama_produk']) ?>
                        </div>
                        
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <div class="fw-bold text-dark" style="font-size: 0.70rem;">
                                Rp<?= number_format($r['harga_sewa'], 0, ',', '.') ?>
                            </div>
                            
                            <div class="btn btn-sm btn-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 22px; height: 22px;">
                              <i class="bi bi-chevron-right small" style="font-size: 10px;"></i>
                            </div>
                        </div>
                    </div>
                    
                    <a href="javascript:void(0);" 
                       class="stretched-link" 
                       data-bs-toggle="modal" 
                       data-bs-target="#exampleModal<?= $r['id_produk']; ?>">
                    </a>
                </div>
            </div> <?php endforeach; ?>
        </div>

    </div>
  
<?php endif; ?>