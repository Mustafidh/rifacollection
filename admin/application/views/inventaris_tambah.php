<div class="col-lg-10 col-md-9">
<div class="app-wrapper">
<div class="app-content pt-3 p-md-3 p-lg-4">

<div class="container-xl">

<div class="row justify-content-center">
<div class="col-lg-7 col-md-9">

<div class="card border-0 shadow-sm">

<div class="card-body p-4 p-md-5">

<h4 class="text-center fw-bold mb-4">Tambah Produk</h4>

<form action="<?php echo site_url('admin/inventaris/tambah'); ?>" method="post" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label fw-semibold">Nama Produk</label>
<input type="text" 
class="form-control" 
placeholder="Masukkan Nama Produk"
name="nama_produk"
value="<?php echo set_value('nama_produk'); ?>">

<small class="text-danger">
<?php echo form_error("nama_produk"); ?>
</small>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Harga / Hari</label>
<input type="text" 
class="form-control"
placeholder="Masukkan Harga"
name="harga_sewa"
value="<?php echo set_value('harga_sewa'); ?>">

<small class="text-danger">
<?php echo form_error("harga_sewa"); ?>
</small>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Stok</label>
<input type="text" 
class="form-control"
placeholder="Masukkan Stok"
name="stok"
value="<?php echo set_value('stok'); ?>">

<small class="text-danger">
<?php echo form_error("stok"); ?>
</small>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Deskripsi</label>
<textarea 
class="form-control"
name="deskripsi_produk"
rows="4"
placeholder="Masukkan Deskripsi"></textarea>
</div>

<div class="mb-3">
<label class="form-label fw-semibold">Gambar Utama</label>
<input type="file" 
class="form-control"
name="foto_produk"
required>
</div>

<div class="mb-4">
<label class="form-label fw-semibold">Gambar Lainnya</label>
<input type="file" 
class="form-control"
name="gambar_tambahan[]"
multiple>
</div>

<div class="d-grid">
<button type="submit" class="btn btn-dark fw-semibold py-2">
Tambah Produk
</button>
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