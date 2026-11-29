<div class="container py-4">
        <div class="row justify-content-center gy-3">
          <!-- Kiri: katalog (1 of 3) -->
          <div class="col">
            <h5 class="mb-3">Katalog Produk</h5>

            <!-- grid cards: 3 kolom pada lg, 2 pada md, 1 pada xs -->
           <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
    <?php foreach($dataproduk as $p): ?>
     

    <div class="col">
    <div class="card product-card shadow-sm border-0 h-100" 
         style="cursor: pointer;"
         data-bs-toggle="modal" 
         data-bs-target="#exampleModal<?= $p['id_produk']; ?>">
         
      <div class="ratio ratio-4x3">
    <img src="<?= base_url('assets/uploads/'.$p['foto_produk']) ?>" 
         class="card-img-top object-fit-cover" 
         alt="<?= htmlspecialchars($p['nama_produk']) ?>">
</div>
             
        <div class="card-body d-flex flex-column">
            <h6 class="fw-semibold mb-4"><?= htmlspecialchars($p['nama_produk']) ?></h6>
            
            <div class="mt-auto d-flex justify-content-between align-items-end">
                <div>
                    <div class="fw-bold">Rp. <?= number_format($p['harga_sewa'], 0, ',', '.') ?>/Hari</div>
                    <div class="small text-muted">Stok: <?= $p['stok'] ?></div>
                </div>
                
                <span class="btn btn-dark fw-bold tambahProdukButton">
                    Detail
                </span>
            </div>
        </div>
    </div>
</div>

    <div class="modal fade" id="exampleModal<?= $p['id_produk']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content border-0 rounded-3 shadow-lg">

      <!-- HEADER -->
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold" id="exampleModalLabel">Detail Produk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- BODY -->
      <div class="modal-body pt-3">

        <div class="row g-4 align-items-start">

          <!-- ========================= -->
          <!-- FOTO PRODUK (CAROUSEL)    -->
          <!-- ========================= -->
          <div class="col-lg-5">

            <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
              <div class="carousel-inner rounded shadow-sm">
                    <!-- Menampilkan gambar utama -->
                    <div class="carousel-item active">
                        <img src="<?= base_url('assets/uploads/'.$p['foto_produk']) ?>"
                            class="d-block w-100 rounded" alt="Foto Utama" data-bs-toggle="modal" data-bs-target="#imageModal" data-bs-image="<?= base_url('assets/uploads/'.$p['foto_produk']) ?>">
                    </div>

                    <?php 
                    // Memeriksa apakah ada gambar tambahan
                    if (!empty($p['nama_gambar'])) {
                        // Memisahkan nama gambar yang digabungkan dengan koma
                        $gambar_gabung = explode(',', $p['nama_gambar']); 
                        $isActive = false; // Gambar pertama di luar loop akan diberikan class 'active'

                        // Loop untuk menampilkan gambar-gambar dalam carousel
                        foreach ($gambar_gabung as $index => $gambar): 
                    ?>
                        <div class="carousel-item <?php echo $isActive ? 'active' : ''; ?>">
                            <img src="<?= base_url('assets/uploads/'.$gambar) ?>" class="d-block w-100 rounded" alt="Foto <?php echo $index + 1; ?>" data-bs-toggle="modal" data-bs-target="#imageModal" data-bs-image="<?= base_url('assets/uploads/'.$gambar) ?>">
                        </div>
                        <?php 
                        endforeach; 
                    }
                    ?>
              </div>

              <!-- Control -->
              <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
              </button>

            </div>

          </div>

          <!-- ========================= -->
          <!-- DETAIL PRODUK             -->
          <!-- ========================= -->
         <div class="col-lg-7">

    <h4 class="fw-semibold mb-1"><?= htmlspecialchars($p['nama_produk']) ?></h4>

    <div class="fs-4 fw-bold text-dark mb-1">Rp<?= number_format($p['harga_sewa'], 0, ',', '.') ?></div>

    <?php $stok = (int)$p['stok']; // Simpan stok ke variabel agar mudah dicek ?>
    <div class="text-muted small mb-3">
        Stok Tersedia: <?= $stok > 0 ? $stok : '<span class="text-danger fw-bold">Habis</span>' ?>
    </div>

    <hr class="my-3">

    <div class="mb-3">
        <label class="form-label small fw-semibold">Pilih Ukuran</label>
        <select class="form-select form-select-sm" id="ukuran_<?= $p['id_produk'] ?>" style="max-width: 160px;" <?= $stok <= 0 ? 'disabled' : '' ?>>
            <option value="S">S</option>
            <option value="M" selected>M</option>
            <option value="L" selected>L</option>
            <option value="XL">XL</option>
        </select>
    </div>

    <div class="mb-4">
        <label class="form-label small fw-semibold">Jumlah</label>
        <input type="number" 
               id="qty_<?= $p['id_produk'] ?>" 
               class="form-control form-control-sm" 
               value="<?= $stok > 0 ? 1 : 0 ?>" 
               min="<?= $stok > 0 ? 1 : 0 ?>" 
               max="<?= $stok ?>" 
               <?= $stok <= 0 ? 'disabled' : '' ?> 
               style="max-width: 120px;">
        <?php if($stok > 0): ?>
            <small class="text-muted" style="font-size: 0.70rem;">Maksimal Jumlah Produk: <?= $stok ?></small>
        <?php endif; ?>
    </div>

    <hr class="my-3">

    <h6 class="fw-bold">Deskripsi Produk</h6>
    <p class="text-muted small lh-sm">
        <?= htmlspecialchars($p['deskripsi_produk']) ?>
    </p>

    <button type="button" 
            class="btn btn-dark w-100 py-2 fw-bold mt-3 rounded-3 btn-tambah-keranjang"
            data-id="<?= $p['id_produk'] ?>"
            data-nama="<?= htmlspecialchars($p['nama_produk']) ?>"
            data-harga="<?= $p['harga_sewa'] ?>"
            data-foto="<?= $p['foto_produk'] ?>"
            data-stok="<?= $stok ?>"
            <?= $stok <= 0 ? 'disabled' : '' ?>>
        <?= $stok <= 0 ? 'Stok Habis' : 'Tambah ke Keranjang' ?>
    </button>


          </div>

        </div>

      </div>

    </div>
  </div>
</div>

      <!-- Modal untuk Preview Gambar -->
<!-- Modal untuk Preview Gambar -->
<!-- Modal untuk Preview Gambar -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 shadow-lg">
            <!-- Header Modal -->
            <div class="modal-header border-0 bg-light">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body Modal -->
            <div class="modal-body p-0">
                <!-- Card Foto Besar (Photocard Design) -->
                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-0 d-flex justify-content-center align-items-center">
                        <!-- Gambar dengan pengaturan styling photocard -->
                        <img id="modalImage" src="" alt="Gambar Preview" class="img-fluid rounded-3 shadow-lg">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <?php endforeach; ?>
    </div> <div class="mt-5 mb-4 d-flex justify-content-center">
    <?= $pagination; ?>
      </ul>
    </nav>


          </div>
          </div>



        <!-- Kolom Kanan -->
<div class="col-12 col-lg-3">
  <div class="position-relative" style="min-height: 400px;">
      <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-3"> <h5 class="mb-3 fw-bold" style="font-size: 1.2rem;">
            Keranjang</h5>

          <div id="cart-items" class="vstack mb-3">
            <?php 
              // Memanggil file keranjang
              $this->load->view('keranjang'); 
            ?>
          </div>
        </div>
      </div>
  </div>
</div>
     
     
        </div>
        </div>
<script>
// 1. Event untuk mengganti gambar di dalam modal (Vanilla JavaScript)
document.querySelectorAll('[data-bs-toggle="modal"]').forEach(item => {
    item.addEventListener('click', function () {
        var imageSrc = this.getAttribute('data-bs-image');     // Mengambil URL gambar
        document.getElementById('modalImage').src = imageSrc;  // Set gambar ke dalam modal
    });
}); // <-- Sebelumnya bagian ini terlewat (penutup forEach)
$(document).ready(function() {
    
    // ==========================================
    // EVENT AJAX TAMBAH KERANJANG SAJA
    // (Pengecekan refresh sudah diurus oleh PHP di atas)
    // ==========================================
    $(document).on('click', '.btn-tambah-keranjang', function(e) {
        e.preventDefault();
        
        let btn = $(this);
        
        let id_produk = btn.data('id');
        let nama = btn.data('nama');
        let harga = btn.data('harga');
        let foto = btn.data('foto');
        
        let ukuran = $('#ukuran_' + id_produk).val();
        let qty = $('#qty_' + id_produk).val();

        let originalText = btn.html();
        btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menambahkan...');
        btn.prop('disabled', true); 

       $.ajax({
            url: "<?= base_url('welcome/tambah_keranjang') ?>",
            type: "POST",
            data: {
                id_produk: id_produk,
                nama: nama,
                harga: harga,
                foto: foto,
                ukuran: ukuran,
                qty: qty
            },
            success: function(response) {
                $('#cart-items').html(response);
                
                btn.html(originalText);
                btn.prop('disabled', false);
                $('#exampleModal' + id_produk).modal('hide');

                // TAMPILKAN TOAST INSTAN VIA AJAX
                $('#pesanToastSukses').html('<i class="bi bi-check-circle-fill me-2"></i> Produk berhasil ditambahkan ke keranjang!');
                let toastEl = document.getElementById('toastSukses');
                if(toastEl) {
                    let toast = new bootstrap.Toast(toastEl, { delay: 3000 });
                    toast.show();
                }
            },
            error: function() {
                alert('Gagal menambahkan ke keranjang. Silakan coba lagi.');
                btn.html(originalText);
                btn.prop('disabled', false);
            }
        }); 
    }); 

});

$(document).on('click', '.btn-hapus-keranjang', function(e) {
    e.preventDefault();
    
    let btn = $(this);
    let id_keranjang = btn.data('id'); 
    
    let originalHtml = btn.html();
    btn.html('<span class="spinner-border text-secondary" style="width: 12px; height: 12px; border-width: 2px;" role="status"></span>');
    btn.prop('disabled', true);

    $.ajax({
        url: "<?= base_url('welcome/hapus_keranjang') ?>",
        type: "POST",
        data: {
            id_keranjang: id_keranjang
        },
        success: function(response) {
            // 1. Update isi keranjang (hilang instan)
            $('#cart-items').html(response);
            
            // 2. MUNCULKAN TOAST INSTAN TANPA REFRESH
            $('#pesanToastSukses').html('<i class="bi bi-check-circle-fill me-2"></i> Produk berhasil dihapus!'); // Set pesannya
            let toastEl = document.getElementById('toastSukses');
            let toast = new bootstrap.Toast(toastEl, { delay: 3000 }); // Hilang otomatis dalam 3 detik
            toast.show();
        },
        error: function() {
            alert('Gagal menghapus produk. Silakan coba lagi.');
            btn.html(originalHtml);
            btn.prop('disabled', false);
        }
    });
});

// Script Update Ukuran dan Qty secara Real-time
$(document).on('change', '.ubah-ukuran, .ubah-qty', function() {
    let el = $(this);
    let id_keranjang = el.data('id');
    
    // Cari wadah card terdekat untuk mengambil nilai ukuran & qty secara bersamaan
    let card = el.closest('.card');
    let ukuran_baru = card.find('.ubah-ukuran').val();
    let qty_baru = card.find('.ubah-qty').val();

    // Buat efek redup sedikit saat loading
    card.css('opacity', '0.5');

    // Kirim via AJAX
    $.ajax({
        url: "<?= base_url('welcome/update_keranjang') ?>",
        type: "POST",
        data: {
            id_keranjang: id_keranjang,
            ukuran: ukuran_baru,
            qty: qty_baru
        },
        success: function(response) {
            // Timpa ulang keranjang (Subtotal otomatis berhitung ulang!)
            $('#cart-items').html(response);
            
            // Panggil Toast Sukses agar user tahu data tersimpan
            $('#pesanToastSukses').html('<i class="bi bi-arrow-repeat me-2"></i> Keranjang diperbarui!');
            let toastEl = document.getElementById('toastSukses');
            if(toastEl) {
                let toast = new bootstrap.Toast(toastEl, { delay: 2000 });
                toast.show();
            }
        },
        error: function() {
            alert('Gagal memperbarui keranjang.');
            card.css('opacity', '1'); // Kembalikan efek redup jika gagal
        }
    });
});

// Membatasi ketikan manual pada kolom jumlah agar tidak melebihi stok
$(document).on('input', 'input[type="number"]', function() {
    let max = parseInt($(this).attr('max'));
    let min = parseInt($(this).attr('min')) || 1;
    let val = parseInt($(this).val());

    // Jika ketikan melebihi batas maksimal stok
    if (val > max) {
        $(this).val(max);
        // (Opsional) Munculkan alert kecil atau toast jika mau
        // alert('Maksimal pembelian adalah ' + max);
    } 
    
    // Jika ketikan kurang dari 1 atau minus
    if (val < min && $(this).val() !== '') {
        $(this).val(min);
    }
});
</script>