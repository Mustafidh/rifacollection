<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mtransaksi extends CI_Model {

    public function get_total_transaksi() {
        return $this->db->count_all('transaksi'); 
    }
    
    public function get_transaksi_produk($limit, $offset, $keyword = null)
    {
        $this->db->select('
            transaksi.id_transaksi, 
            transaksi.kode_penyewaan, 
            GROUP_CONCAT(produk.nama_produk SEPARATOR ",") as daftar_produk
        ', FALSE); 
                
        $this->db->from('transaksi');
        $this->db->join('detail_transaksi', 'detail_transaksi.id_transaksi = transaksi.id_transaksi', 'left');
        $this->db->join('produk', 'produk.id_produk = detail_transaksi.id_produk', 'left');
        
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('transaksi.kode_penyewaan', $keyword);
            $this->db->or_like('transaksi.id_transaksi', $keyword);
            $this->db->or_like('produk.nama_produk', $keyword);
            $this->db->group_end();
        }
        
        $this->db->group_by('transaksi.id_transaksi');
        $this->db->order_by('transaksi.id_transaksi', 'ASC');

        $this->db->limit($limit, $offset);

        return $this->db->get()->result_array();
    }

public function get_produk() 
{
    return $this->db->get('produk')->result_array();
}

public function get_kode_otomatis() 
{
    $this->db->select('kode_penyewaan');
    $this->db->order_by('id_transaksi', 'DESC'); 
    $this->db->limit(1);
    $query = $this->db->get('transaksi');
    $data_terakhir = $query->row();

    if ($data_terakhir && $data_terakhir->kode_penyewaan) {
        $angka_terakhir = (int) substr($data_terakhir->kode_penyewaan, 4);
        $angka_baru = $angka_terakhir + 1;

        return 'PRC-' . sprintf('%02d', $angka_baru);
    } else {
        return 'PRC-01';
    }
}

    public function simpan_transaksi($kode_penyewaan, $produk_terpilih) 
    {
        $this->db->trans_start();

        $data_transaksi = [
            'kode_penyewaan' => $kode_penyewaan,
        ];
        $this->db->insert('transaksi', $data_transaksi);
        
        $id_transaksi = $this->db->insert_id();

        if (!empty($produk_terpilih)) {
            $data_detail = array();
            foreach ($produk_terpilih as $id_produk) {
                $data_detail[] = [
                    'id_transaksi' => $id_transaksi,
                    'id_produk'    => $id_produk
                ];
            }
            $this->db->insert_batch('detail_transaksi', $data_detail);
        }
        $this->db->trans_complete();

        return $this->db->trans_status();
    }
    public function get_produk_by_transaksi($kode_penyewaan)
    {
        $this->db->select('detail_transaksi.id_produk');
        $this->db->from('detail_transaksi');
        $this->db->join('transaksi', 'transaksi.id_transaksi = detail_transaksi.id_transaksi');
        $this->db->where('transaksi.kode_penyewaan', $kode_penyewaan);
        
        return $this->db->get()->result_array();
    }
    public function update_transaksi($kode_penyewaan, $produk_terpilih_array) 
    {
        $this->db->trans_start();

        $this->db->select('id_transaksi');
        $this->db->where('kode_penyewaan', $kode_penyewaan);
        $transaksi = $this->db->get('transaksi')->row();

        if ($transaksi) {
            $id_transaksi = $transaksi->id_transaksi;
            $this->db->where('id_transaksi', $id_transaksi);
            $this->db->delete('detail_transaksi'); 

            if (!empty($produk_terpilih_array)) {
                $data_insert = array();
                foreach ($produk_terpilih_array as $id_produk) {
                    $data_insert[] = array(
                        'id_transaksi' => $id_transaksi,
                        'id_produk'    => $id_produk
                    );
                }
                $this->db->insert_batch('detail_transaksi', $data_insert);
            }
        }

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function hapus_transaksi($kode_penyewaan)
    {
        $this->db->trans_start();

        $this->db->select('id_transaksi');
        $this->db->where('kode_penyewaan', $kode_penyewaan);
        $transaksi = $this->db->get('transaksi')->row();

        if ($transaksi) {
            $id_transaksi = $transaksi->id_transaksi;
            $this->db->where('id_transaksi', $id_transaksi);
            $this->db->delete('detail_transaksi');

            $this->db->where('id_transaksi', $id_transaksi);
            $this->db->delete('transaksi');
        }

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    
}