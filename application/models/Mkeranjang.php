<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mkeranjang extends CI_Model {

    public function cek_keranjang($id_pengguna, $id_produk, $ukuran)
    {
        $this->db->where('id_pengguna', $id_pengguna);
        $this->db->where('id_produk', $id_pengguna);
        $this->db->where('ukuran', $ukuran);
        return $this->db->get('keranjang')->row_array();
    }

public function tambah_item($data)
{
$this->db->where('id_pengguna', $data['id_pengguna']);
$this->db->where('id_produk', $data['id_produk']);
$this->db->where('ukuran', $data['ukuran']);

$cek_item = $this->db->get('keranjang'); 

if ($cek_item->num_rows() > 0) {
    $item_lama = $cek_item->row();
    $qty_baru = $item_lama->qty + $data['qty'];
    
    $this->db->where('id_keranjang', $item_lama->id_keranjang);
    return $this->db->update('keranjang', ['qty' => $qty_baru]);
} else {
    return $this->db->insert('keranjang', $data);
}
}

public function get_total_transaksi_count() {
    return $this->db->query("SELECT COUNT(DISTINCT id_transaksi) as total FROM detail_transaksi")->row()->total;
}

    public function update_qty($id_keranjang, $qty_baru)
    {
        $this->db->where('id_keranjang', $id_keranjang);
        $this->db->update('keranjang', ['qty' => $qty_baru]);
    }

public function update_item($id_keranjang, $data)
{
$this->db->where('id_keranjang', $id_keranjang);
return $this->db->update('keranjang', $data);
}

public function get_keranjang_user($id_pengguna)
{
    $this->db->select('keranjang.*, produk.nama_produk, produk.harga_sewa, produk.foto_produk');
    $this->db->from('keranjang');
    $this->db->join('produk', 'keranjang.id_produk = produk.id_produk', 'left');
    $this->db->where('keranjang.id_pengguna', $id_pengguna);
    $this->db->order_by('keranjang.id_keranjang', 'DESC');
    return $this->db->get()->result_array();
}

public function hapus_item($id_keranjang)
{
$this->db->where('id_keranjang', $id_keranjang);
return $this->db->delete('keranjang'); 
}

public function get_pengaturan() {
    return $this->db->get_where('pengaturan_apriori', ['id' => 1])->row_array();
}

public function get_rekomendasi_apriori($id_produk_pemicu, $min_support = 2, $limit = 3, $max_id_training = 80) {
    
    $id_produk_pemicu = (int) $id_produk_pemicu;
    $min_support = (int) $min_support;
    $limit = (int) $limit;
    $max_id_training = (int) $max_id_training; // Batas 80% data Anda

    $sql = "
        SELECT 
            p.*, 
            COUNT(b.id_transaksi) AS kemunculan_bersama,
            (COUNT(b.id_transaksi) / (SELECT COUNT(id_transaksi) FROM detail_transaksi WHERE id_produk = ? AND id_transaksi <= $max_id_training) * 100) AS confidence
        FROM detail_transaksi a
        JOIN detail_transaksi b ON a.id_transaksi = b.id_transaksi AND a.id_produk != b.id_produk
        JOIN produk p ON p.id_produk = b.id_produk
        WHERE a.id_produk = ? 
        AND a.id_transaksi <= $max_id_training  -- FILTER SPLIT DATA TRAINING DI SINI
        GROUP BY b.id_produk
        HAVING COUNT(b.id_transaksi) >= $min_support
        ORDER BY confidence DESC, kemunculan_bersama DESC
        LIMIT $limit
    ";

    $query = $this->db->query($sql, array($id_produk_pemicu, $id_produk_pemicu));
    return $query->result_array();
}
}