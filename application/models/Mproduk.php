<?php
class Mproduk extends CI_Model {
    function tampil(){
        $q = $this->db->get("produk");

        $d = $q->result_array();

        return $d;

    }
   
    public function get_total_produk() {
        return $this->db->count_all('produk');
    }
    
    public function get_produk_pagination($limit, $start) {
        $this->db->limit($limit, $start);
        $query = $this->db->get('produk');
        return $query->result_array();
    }

   public function get_produk_dan_gambar($limit = null, $start = 0, $keyword = null) {
    $this->db->select('produk.id_produk, produk.nama_produk, produk.deskripsi_produk, produk.harga_sewa, produk.stok, produk.foto_produk, 
                       GROUP_CONCAT(gambar_produk.nama_gambar ORDER BY gambar_produk.id_gambar) as nama_gambar'); 
    $this->db->from('produk');
    $this->db->join('gambar_produk', 'produk.id_produk = gambar_produk.id_produk', 'left');
    
    if ($keyword) {
        $this->db->like('produk.nama_produk', $keyword);
    }
    
    $this->db->group_by('produk.id_produk');
    
    if ($limit != null) {
        $this->db->limit($limit, $start);
    }
    
    $query = $this->db->get();
    return $query->result_array();
}

public function hapus($id_produk)
{
    $this->db->where('id_produk', $id_produk);
    $gambars = $this->db->get('gambar_produk')->result_array();

    foreach ($gambars as $gambar) {
        $file_path = FCPATH . 'assets/uploads/' . $gambar['nama_gambar'];
        if (file_exists($file_path)) {
            @unlink($file_path); 
        }
    }

    $this->db->where('id_produk', $id_produk);
    $this->db->delete('gambar_produk');

    $this->db->where('id_produk', $id_produk);
    $produk = $this->db->get('produk')->row_array();
    if ($produk && !empty($produk['foto_produk'])) {
        $file_produk = FCPATH . 'assets/uploads/' . $produk['foto_produk'];
        if (file_exists($file_produk)) {
            @unlink($file_produk);
        }
    }

    $this->db->where('id_produk', $id_produk);
    return $this->db->delete('produk');
}

}