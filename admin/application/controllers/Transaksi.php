<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

	public function index()
{
    if ($this->session->userdata('logged_in') !== TRUE) {
        $this->session->set_flashdata('toast_error', 'Akses ditolak! Anda harus login terlebih dahulu.');
        redirect(base_url());
        return; 
    }
    $this->load->model('Mtransaksi');
    $this->load->model('Mapriori');
    $this->load->library('pagination');
    
    $query = $this->input->get('query'); 
    
    $config['base_url'] = base_url('admin/transaksi/index');
    
    $config['page_query_string'] = TRUE; 
    $config['reuse_query_string'] = TRUE; 

    $config['total_rows'] = $this->Mtransaksi->get_total_transaksi($query);
    $config['per_page'] = 5;  

    $config['full_tag_open'] = '<nav class="app-pagination"><ul class="pagination justify-content-center" style="gap: 5px;">';
    $config['full_tag_close'] = '</ul></nav>';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" style="color: #ffffff; background-color: #212529; border: 1px solid #212529; padding: 8px 16px; border-radius: 50px;">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['attributes'] = array(
        'class' => 'page-link',
        'style' => 'color: #212529; background-color: #ffffff; border: 1px solid #ddd; padding: 8px 16px; border-radius: 50px;'
    );

    $this->pagination->initialize($config);

    $page = $this->input->get('per_page') ? $this->input->get('per_page') : 0;

    $data['data_transaksi'] = $this->Mtransaksi->get_transaksi_produk($config['per_page'], $page, $query);
    $data['page'] = $page;
    $data['start_number'] = $page + 1;
    $data['pagination'] = $this->pagination->create_links();
    $data['menu_active'] = 'transaksi';
    $data['pengaturan'] = $this->Mapriori->get_pengaturan();
    $this->load->view('templates/header', $data);
    $this->load->view('transaksi', $data);
    $this->load->view('templates/footer');
}

public function tambah()
{
    if ($this->session->userdata('logged_in') !== TRUE) {
        $this->session->set_flashdata('toast_error', 'Akses ditolak! Anda harus login terlebih dahulu.');
        redirect(base_url());
        return; 
    }
    $this->load->model('Mtransaksi');

    if ($this->input->post()) {
        
        $kode_penyewaan = $this->input->post('kode_penyewaan');
        $produk_terpilih = $this->input->post('produk'); 
        
        $simpan = $this->Mtransaksi->simpan_transaksi($kode_penyewaan, $produk_terpilih);

        if ($simpan) {
            $this->session->set_flashdata('toast_success', 'Transaksi berhasil ditambahkan!.');

            $limit_per_halaman = 5;
            
            $total_data = $this->Mtransaksi->get_total_transaksi(''); 
            
            $last_offset = floor(($total_data - 1) / $limit_per_halaman) * $limit_per_halaman;
            
            if ($last_offset < 0) {
                $last_offset = 0;
            }

            redirect('admin/transaksi/index?per_page=' . $last_offset);

        } else {
            $this->session->set_flashdata('toast_error', 'Transaksi gagal ditambahkan!.');
            $url_kembali = $this->input->post('url_kembali');
            redirect($url_kembali ? $url_kembali : 'admin/transaksi');
        }
        return; 
    }

    $data['daftar_produk'] = $this->Mtransaksi->get_produk();
    $data['kode_penyewaan'] = $this->Mtransaksi->get_kode_otomatis();
    
    $page_kembali = $this->input->get('kembali');
    $data['url_kembali'] = !empty($page_kembali) 
        ? base_url('admin/transaksi/index/' . $page_kembali) 
        : base_url('admin/transaksi');

    $this->load->view('templates/header', $data);
    $this->load->view('transaksi_tambah', $data);
    $this->load->view('templates/footer');
}

public function edit($kode_penyewaan = NULL)
{
    if ($this->session->userdata('logged_in') !== TRUE) {
        $this->session->set_flashdata('toast_error', 'Akses ditolak! Anda harus login terlebih dahulu.');
        redirect(base_url());
        return; 
    }
    $this->load->model('Mtransaksi');

    if ($this->input->post()) {
        
        $kode_post = $this->input->post('kode_penyewaan'); 
        
        $produk_terpilih = $this->input->post('produk'); 
        $url_kembali = $this->input->post('url_kembali'); 
        
        $update = $this->Mtransaksi->update_transaksi($kode_post, $produk_terpilih);

        if ($update) {
            $this->session->set_flashdata('toast_success', 'Transaksi berhasil diubah!.');
        } else {
            $this->session->set_flashdata('toast_error', 'Transaksi gagal diubah!.');
        }

        if (!empty($url_kembali)) {
            redirect($url_kembali);
        } else {
            redirect('admin/transaksi');
        }
        
        return;
    }
    
    if (empty($kode_penyewaan)) {
        $this->session->set_flashdata('toast_error', 'Kode penyewaan tidak ditemukan!.');
        redirect('admin/transaksi');
    }
    
    $data['daftar_produk'] = $this->Mtransaksi->get_produk();

    $produk_terpilih_db = $this->Mtransaksi->get_produk_by_transaksi($kode_penyewaan); 
    
    if (!empty($produk_terpilih_db)) {
        $data['produk_terpilih'] = array_column($produk_terpilih_db, 'id_produk');
    } else {
        $data['produk_terpilih'] = array();
    }

    $data['kode_penyewaan'] = $kode_penyewaan;

    $page_kembali = $this->input->get('kembali');
    
    if (!empty($page_kembali) || $page_kembali === '0') {
        $data['url_kembali'] = base_url('admin/transaksi/index?per_page=' . $page_kembali);
    } else {
        $data['url_kembali'] = base_url('admin/transaksi');
    }

    $this->load->view('templates/header', $data);
    $this->load->view('transaksi_edit', $data); 
    $this->load->view('templates/footer');
}

public function hapus($kode_penyewaan = NULL)
{
    if ($this->session->userdata('logged_in') !== TRUE) {
        $this->session->set_flashdata('toast_error', 'Akses ditolak! Anda harus login terlebih dahulu.');
        redirect(base_url());
        return; 
    }
    if (empty($kode_penyewaan)) {
        $this->session->set_flashdata('toast_error', 'Data transaksi tidak ditemukan!.');
        redirect('admin/transaksi');
    }

    $this->load->model('Mtransaksi');

    $page_kembali = $this->input->get('kembali');

    $hapus = $this->Mtransaksi->hapus_transaksi($kode_penyewaan);

    if ($hapus) {
        $this->session->set_flashdata('toast_success', 'Transaksi berhasil dihapus!.');
    } else {
        $this->session->set_flashdata('toast_error', 'Transaksi gagal terhapus!.');
    }

    if (!empty($page_kembali) || $page_kembali === '0') {
        redirect('admin/transaksi/index?per_page=' . $page_kembali);
    } else {
        redirect('admin/transaksi');
    }
}
}
