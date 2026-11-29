<div class="col-lg-10 col-md-9">
<div class="app-wrapper">
<div class="app-content pt-3 p-md-3 p-lg-4">

<div class="container-xl">

<div class="row justify-content-center">
<div class="col-lg-8 col-md-10">

<div class="card border-0 shadow-sm">
<div class="card-body p-4">

<h4 class="text-center fw-bold mb-4">Ubah Produk</h4>

<form action="<?php echo site_url('admin/inventaris/edit/' . $produk['id_produk']); ?>" method="post" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Nama Produk</label>
<input type="text" class="form-control"
name="nama_produk"
value="<?= set_value('nama_produk', $produk['nama_produk']); ?>">
<small class="text-danger"><?php echo form_error("nama_produk"); ?></small>
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Harga / Hari</label>
<input type="text" class="form-control"
name="harga_sewa"
value="<?= set_value('harga_sewa', $produk['harga_sewa']); ?>">
<small class="text-danger"><?php echo form_error("harga_sewa"); ?></small>
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Stok</label>
<input type="text" class="form-control"
name="stok"
value="<?= set_value('stok', $produk['stok']); ?>">
<small class="text-danger"><?php echo form_error("stok"); ?></small>
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Gambar Utama</label>
<input type="file" class="form-control" name="foto_produk">

<?php if (!empty($produk['foto_produk'])): ?>
<div class="mt-2">
<img src="<?= $this->config->item('url_uploads') . $produk['foto_produk']; ?>"
style="width:110px;border-radius:6px;">
</div>
<?php endif; ?>
</div>

<div class="col-12 mb-3">
<label class="form-label fw-semibold">Deskripsi</label>
<textarea class="form-control"
name="deskripsi_produk"
rows="2"><?= set_value('deskripsi_produk', $produk['deskripsi_produk']); ?></textarea>
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Gambar Lainnya</label>
<input type="file" class="form-control" name="gambar_tambahan[]" multiple>
</div>

<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Gambar Lama</label>

<div class="d-flex flex-wrap gap-2">

<?php foreach ($gambar_tambahan as $gambar) : ?>
<img src="<?= $this->config->item('url_uploads') . $gambar['nama_gambar']; ?>"
style="width:110px;height:70px;object-fit:cover;border-radius:5px;">
<?php endforeach; ?>

</div>

</div>
<input type="hidden" name="page" value="<?= $page ?>">

</div>
<div class="d-grid mt-3">
<button type="submit" class="btn btn-dark fw-semibold py-2">
Simpan Perubahan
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