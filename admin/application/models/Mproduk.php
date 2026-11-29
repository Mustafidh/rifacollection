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
    



    function simpan($inputan){
    $config['upload_path'] = $this->config->item("assets_uploads");
    $config['allowed_types'] = 'gif|jpg|jpeg|png';
    $config['file_name'] = uniqid();

    $this->load->library('upload', $config);

    $ngupload = $this->upload->do_upload("foto_produk");
    if ($ngupload) {
        $inputan['foto_produk'] = $this->upload->data("file_name");
    }

    $this->db->insert('produk', [
        'nama_produk' => $inputan['nama_produk'],
        'harga_sewa' => $inputan['harga_sewa'],
        'stok' => $inputan['stok'],
        'deskripsi_produk' => $inputan['deskripsi_produk'],
        'foto_produk' => $inputan['foto_produk'],
    ]);

    return $this->db->insert_id();
}
public function simpan_gambar_tambahan($gambar_tambahan)
{
    $this->db->insert_batch('gambar_produk', $gambar_tambahan);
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

function detail($id_produk){
    $this->db->where('id_produk', $id_produk);
    $q = $this->db->get("produk");

    $d = $q->row_array();
    return $d;
}
function get_gambar_tambahan($id_produk)
{
    $this->db->where('id_produk', $id_produk);
    return $this->db->get('gambar_produk')->result_array();
}


function edit($inputan, $id_produk)
{
    $config['upload_path'] = $this->config->item("assets_uploads");
    $config['allowed_types'] = 'gif|jpg|jpeg|png';
    $config['file_name'] = uniqid();

    $this->load->library('upload', $config);

    if (!empty($_FILES['foto_produk']['name'])) {
        $ngupload = $this->upload->do_upload("foto_produk");
        if ($ngupload) {
            $inputan['foto_produk'] = $this->upload->data("file_name");
        } else {
            return [
                'status' => false,
                'error' => $this->upload->display_errors(),
            ];
        }
    } else {
        unset($inputan['foto_produk']);
    }

    $this->db->where('id_produk', $id_produk);
    $this->db->update('produk', [
        'nama_produk' => $inputan['nama_produk'],
        'harga_sewa' => $inputan['harga_sewa'],
        'stok' => $inputan['stok'],
        'deskripsi_produk' => $inputan['deskripsi_produk'],
    ] + (isset($inputan['foto_produk']) ? ['foto_produk' => $inputan['foto_produk']] : []));
}
    public function get_kategori()
    {
        return $this->db->get('kategori')->result_array();
    }
}