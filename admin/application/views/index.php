
<main class="col-lg-10 col-md-9 p-4">
  <div class="app-content pt-3 p-md-3 p-lg-4">
    <div class="container-xl">
              
      <h4 class="app-page-title fw-bold">Dashboard</h4>
              
      <div class="container mt-4">
        
        <div class="row g-3">
          
          <div class="col-lg-8 d-flex">
            <div class="card shadow border-0 w-100">
              <div class="card-body p-4">
                <h2 class="fw-bold mb-2">Sugeng Rawuh, Admin!</h2>
                <p class="mb-0">
                  Selamat datang di panel admin Rifa Collection.
                  Melalui halaman ini Anda dapat mengelola website anda.
                </p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 d-flex">
            <div class="card shadow border-0 text-center w-100">
              <div class="card-body p-4 d-flex flex-column justify-content-center">
                <h5 class="fw-medium mb-3">Total Produk</h5>
                <h2 class="fw-bold" id="total-produk">
                  <?= $produk ?>
                </h2>
              </div>
            </div>
          </div>

        </div> <div class="row g-3 mt-1">
          
          <div class="col-12 d-flex">
            <div class="card shadow border-0 text-center w-100 bg-dark text-white"> 
              <div class="card-body p-4 d-flex flex-column justify-content-center">
                <h5 class="fw-medium mb-3">Total Transaksi</h5>
                <h2 class="fw-bold" id="total-transaksi">
                  <?= $transaksi ?> 
                </h2>
              </div>
            </div>
          </div>

        </div> </div>
    </div>
  </div>
</main>
