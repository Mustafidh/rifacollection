
</div>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3">
  <?php if ($this->session->flashdata('toast_success')): ?>
    <div class="toast align-items-center text-bg-success border-0" role="alert" data-bs-delay="3000">
      <div class="d-flex">
        <div class="toast-body fw-semibold" id="pesanToastSukses">
          <i class="bi bi-check-circle-fill me-2"></i>
          <?= $this->session->flashdata('toast_success') ? $this->session->flashdata('toast_success') : ''; ?>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
  <?php endif; ?>

  <?php if ($this->session->flashdata('toast_error')): ?>
    <div class="toast align-items-center text-bg-danger border-0" role="alert" data-bs-delay="3000">
      <div class="d-flex">
        <div class="toast-body fw-semibold" id="pesanToastError">
          <i class="bi bi-exclamation-triangle-fill me-2"></i>
          <?= $this->session->flashdata('toast_error'); ?>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
  <?php endif; ?>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const toastElList = document.querySelectorAll('.toast');
  
    toastElList.forEach(function(toastEl) {
      const toast = new bootstrap.Toast(toastEl);
      toast.show();
    });
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
</body>
</html>