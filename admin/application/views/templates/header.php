<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/styles.css'); ?>">

<title>Admin Rifa Collection</title>
</head>

<body>
<nav class="navbar navbar-dark bg-dark px-3 py-2">

  <!-- Tombol sidebar (mobile saja) -->
  <button class="btn btn-dark d-lg-none me-2"
          type="button"
          data-bs-toggle="offcanvas"
          data-bs-target="#sidebar">
    <i class="bi bi-list"></i>
  </button>

  <!-- Brand -->
  <span class="navbar-brand fw-bold ms-5">
    Rifa Collection
  </span>

</nav>
<div class="container-fluid">
<div class="row min-vh-100 flex-column flex-md-row">

<!-- SIDEBAR -->
<div class="col-lg-2 col-md-3 p-0 bg-dark">

<div class="offcanvas-lg offcanvas-start sidebar text-white bg-dark"
     tabindex="-1"
     id="sidebar">

  <!-- HEADER MOBILE -->
  <div class="offcanvas-header d-lg- bg-dark">
    <h5 class="offcanvas-title">Rifa Admin</h5>
  </div>

  <!-- BODY -->
  <div class="offcanvas-body d-flex flex-column p-3 min-vh-100">

    <div class="text-center mb-4">
      <h5 class="fw-bold mb-0">Rifa Admin</h5>
      <small class="text-secondary">Management Panel</small>
    </div>

    <hr class="border-secondary">

    <!-- MENU -->
    <ul class="nav flex-column gap-1">

      <li class="nav-item">
        <a class="nav-link <?php if($menu_active=='dashboard') echo 'active'; ?>"
           href="<?= base_url('admin/welcome'); ?>">
          <i class="bi bi-speedometer2 me-2"></i>
          Dashboard
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php if($menu_active=='inventaris') echo 'active'; ?>"
           href="<?= base_url('admin/inventaris'); ?>">
          <i class="bi bi-box-seam me-2"></i>
          Inventaris
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?php if($menu_active=='transaksi') echo 'active'; ?>"
           href="<?= base_url('admin/transaksi'); ?>">
          <i class="bi bi-cart-check-fill me-2"></i>
           Transaksi
        </a>
      </li>
<div class="mt-auto pt-3 border-top border-secondary">
      <a href="<?= base_url('welcome/logout'); ?>" class="btn btn-outline-light w-100 btn-sm">
        <i class="bi bi-box-arrow-right me-1"></i>
        Logout
      </a>
    </div>
    </ul>
    <!-- LOGOUT -->
    

  </div>
</div>
</div>