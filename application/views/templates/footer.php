<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<footer class="bg-white border-top py-5 mt-5 w-100">
  <div class="container-fluid px-0">

    <!-- Brand -->
    <div class="text-center mb-4">
      <h3 class="fw-bold text-dark mb-0">
        Rifa Collection
      </h3>
      <div class="text-muted small">
        Penyewaan Busana Adat Jawa
      </div>
    </div>

    <!-- Navigation -->
    <ul class="nav justify-content-center mb-4">
      <li class="nav-item">
        <a href="<?= base_url('welcome/beranda'); ?>" class="nav-link px-3 text-dark">Beranda</a>
      </li>
      <li class="nav-item">
        <a href="<?= base_url('welcome/carasewa'); ?>" class="nav-link px-3 text-dark">Cara Sewa</a>
      </li>
      <li class="nav-item">
        <a href="<?= base_url('welcome/faq'); ?>" class="nav-link px-3 text-dark">FAQ</a>
      </li>
      <li class="nav-item">
        <a href="<?= base_url('welcome/kontak'); ?>" class="nav-link px-3 text-dark">Kontak</a>
      </li>
    </ul>

    <!-- Copyright -->
    <p class="text-center text-muted small mb-0">
      © <?= date('Y'); ?> Rifa Collection · All Rights Reserved
    </p>

  </div>
</footer>

<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1055;">
    
    <div id="toastSukses" class="toast align-items-center text-bg-success border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body fw-semibold" id="pesanToastSukses">
                <?php if ($this->session->flashdata('toast_success')): ?>
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= $this->session->flashdata('toast_success'); ?>
                <?php endif; ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>

    <?php if ($this->session->flashdata('toast_error')): ?>
    <div class="toast align-items-center text-bg-danger border-0 shadow" id="toastError" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body fw-semibold" id="pesanToastError">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= $this->session->flashdata('toast_error'); ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    <?php endif; ?>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // Cek dan tampilkan jika ada Flashdata Sukses dari PHP
        <?php if ($this->session->flashdata('toast_success')): ?>
            let toastSuksesEl = document.getElementById('toastSukses');
            if(toastSuksesEl) {
                new bootstrap.Toast(toastSuksesEl, { delay: 3000 }).show();
            }
        <?php endif; ?>

        // Cek dan tampilkan jika ada Flashdata Error dari PHP
        <?php if ($this->session->flashdata('toast_error')): ?>
            let toastErrorEl = document.getElementById('toastError');
            if(toastErrorEl) {
                new bootstrap.Toast(toastErrorEl, { delay: 3000 }).show();
            }
        <?php endif; ?>
        
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
</html>
</html>