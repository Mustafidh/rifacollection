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
    <link rel="stylesheet" href="<?= $this->config->item('url_css'); ?>styles.css?v=<?= time(); ?>">
    <title>Rifa Collection</title>
</head>
<body class="bg-light">
    <!-- Navbar Bootstrap 5.3 -->
<nav class="navbar navbar-expand-lg">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand fw-bold" href="<?= base_url('welcome/carasewa'); ?>">
      Rifa Collection
    </a>

    <!-- Toggler -->
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" 
            data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="mainNav">

      <!-- Left -->
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3 mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?php if($menu_active=='beranda') echo 'active'; ?> fw-medium" href="<?= base_url('welcome/beranda'); ?>">Beranda</a>
        </li>
      <li class="nav-item"><a href="<?= base_url('welcome/carasewa'); ?>" class="nav-link fw-medium <?php if($menu_active=='carasewa') echo 'active'; ?>">Cara Sewa</a></li>
      <li class="nav-item"><a href="<?= base_url('welcome/faq'); ?>" class="nav-link fw-medium <?php if($menu_active=='faq') echo 'active'; ?>">FAQ</a></li>
      <li class="nav-item"><a href="<?= base_url('welcome/kontak'); ?>" class="nav-link fw-medium <?php if($menu_active=='kontak') echo 'active'; ?>">Kontak</a></li>
      </ul>

<?php if ($this->session->userdata('logged_in')): ?>
<form class="d-flex ms-lg-4 mt-2 mt-lg-0" id="search-orders" role="search" action="<?= base_url('welcome/beranda'); ?>" method="get">
  
  <input class="form-control rounded-pill px-3" type="search" name="query" 
         placeholder="Cari busana..." aria-label="Search" value="<?= $this->input->get('query'); ?>">

  <button class="btn btn-dark ms-2 rounded-pill px-3 d-flex align-items-center justify-content-center" type="submit">
    <i class="bi bi-search"></i>
  </button>
</form>


  <a href="<?= base_url('welcome/logout'); ?>" 
     class="btn btn-outline-danger btn-sm fw-semibold ms-2">
     Keluar
  </a>
<?php else: ?>
  <a href="<?= base_url('welcome'); ?>" 
     class="btn btn-outline-primary btn-sm fw-semibold ms-2">
     Masuk
  </a>
<?php endif; ?>
  </div>
    </div>
  </div>
</nav>
