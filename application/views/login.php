<div class="bg-light d-flex justify-content-center align-items-center vh-100">
    
    <main>
        <div class="card shadow-lg p-4 rounded-top">
            <h3 class="text-center mb-4 fw-bold">Masuk</h3>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger text-center fw-semibold fade-in" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    <?= $error; ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('welcome/auth') ?>" method="POST">
                <div class="mb-3 fw-bold">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="Masukkan Email">
                     <span class="text-danger small"><?php echo form_error('email'); ?></span>
                </div>
                <div class="mb-3 fw-bold">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan Kata Sandi">
                    <span class="text-danger small"><?php echo form_error('password'); ?></span>
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-bold">Masuk</button>
            </form>
        </div>

            <div class="card shadow-lg" style="width: 24rem;">
            <div class="position-relative">
                <img src="<?= base_url('assets/bg/bg.jpg') ?>" alt="Gambar Bawah" class="img-fluid w-100 rounded-1">
                <div class="position-absolute top-0 start-0 w-100 h-100 rounded-1 bg-dark bg-opacity-10"></div>
            
                <div class="position-absolute top-50 start-50 translate-middle text-center text-white px-3">
                    <h3 class="fw-bold">Sugeng Rawuh!</h3>
                    <p>Selamat datang di Rifa Collection!</p>
                </div>
        </div>
    </main>
</div>