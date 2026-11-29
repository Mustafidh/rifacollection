<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventaris extends CI_Controller {
    
public function index()
{
    if ($this->session->userdata('logged_in') !== TRUE) {
    $this->session->set_flashdata('toast_error', 
    'Akses ditolak! Anda harus login terlebih dahulu.');
    redirect(base_url());
    return; 
}
    $this->load->model("Mproduk");
    $this->load->library('pagination');

    $query = $this->input->get('query'); 
    if ($query) {
        $this->db->like('nama_produk', $query);
    }

    $config['base_url'] = base_url('admin/inventaris/index');
    if ($query) {
        $config['total_rows'] = $this->db->count_all_results('produk');
    } else {
        $config['total_rows'] = $this->Mproduk->get_total_produk();
    }
    
    $config['per_page'] = 5;  
    $config['uri_segment'] = 3;  

    $config['full_tag_open'] = '<nav class="app-pagination">
    <ul class="pagination justify-content-center" style="gap: 5px;">';
    $config['full_tag_close'] = '</ul></nav>';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" 
    style="color: #ffffff; 
    background-color: #212529; border: 1px solid #212529; padding: 8px 16px;
    border-radius: 50px;">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['attributes'] = array(
        'class' => 'page-link',
        'style' => 'color: #212529; background-color: #ffffff; 
        border: 1px solid #ddd; padding: 8px 16px; border-radius: 50px;'
    );

    $this->pagination->initialize($config);
    $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
    $this->db->limit($config['per_page'], $page);
    if ($query) {
        $this->db->like('nama_produk', $query);
    }

    $q = $this->db->get('produk');
    $data['produk'] = $q->result_array();

    $start_number = $page + 1;
    $data['start_number'] = $start_number;

    $data['pagination'] = $this->pagination->create_links();

    $data['menu_active'] = 'inventaris';
    $this->load->view("templates/header", $data);
    $this->load->view("inventaris_tampil", $data);
    $this->load->view("templates/footer");
}


public function tambah(){
    if ($this->session->userdata('logged_in') !== TRUE) {
        $this->session->set_flashdata('toast_error', 
        'Akses ditolak! Anda harus login terlebih dahulu.');
        redirect(base_url());
        return; 
    }
    $this->load->model("Mproduk");
    $this->load->library('session');
    $this->load->library('form_validation');
    $this->load->library('upload');

    $inputan = $this->input->post();

    $this->form_validation->set_rules("nama_produk", "Nama Produk", "required");
    $this->form_validation->set_rules("harga_sewa", "Harga/Hari", "required|numeric");
    $this->form_validation->set_rules("deskripsi_produk", "Deskripsi", "required");
    $this->form_validation->set_rules("stok", "Stok", "required|integer");
    $this->form_validation->set_message("required", "%s wajib diisi");
    $this->form_validation->set_message("numeric", "%s harus berupa angka");
    $this->form_validation->set_message("integer", "%s harus berupa angka bulat");

    if ($this->form_validation->run() == TRUE) {
        $config['upload_path'] = $this->config->item("assets_uploads");
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['file_name'] = uniqid();
        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto_produk')) {
            $upload_data = $this->upload->data();
            $inputan['foto_produk'] = $upload_data['file_name'];

            $inputan['id_admin'] = 1;
            $id_produk = $this->Mproduk->simpan($inputan);

            if (!empty($_FILES['gambar_tambahan']['name'][0])) {
                $files = $_FILES;
                $count = count($_FILES['gambar_tambahan']['name']);
                $gambar_tambahan = [];

                for ($i = 0; $i < $count; $i++) {
                    $_FILES['file']['name'] = $files['gambar_tambahan']['name'][$i];
                    $_FILES['file']['type'] = $files['gambar_tambahan']['type'][$i];
                    $_FILES['file']['tmp_name'] = $files['gambar_tambahan']
                    ['tmp_name'][$i];
                    $_FILES['file']['error'] = $files['gambar_tambahan']['error'][$i];
                    $_FILES['file']['size'] = $files['gambar_tambahan']['size'][$i];

                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('file')) {
                        $upload_data = $this->upload->data();
                        $gambar_tambahan[] = [
                            'nama_gambar' => $upload_data['file_name'],
                            'id_produk' => $id_produk
                        ];
                    }
                }

                if (!empty($gambar_tambahan)) {
                    $this->Mproduk->simpan_gambar_tambahan($gambar_tambahan);
                }
            }

            $total_produk = $this->Mproduk->get_total_produk();
            $per_page = 5;
            $halaman_terakhir = ceil($total_produk / $per_page);

            $this->session->set_flashdata('toast_success', 'Produk berhasil disimpan!.');

            redirect('admin/inventaris/index/' . (($halaman_terakhir - 1) * $per_page));
        } else {
            $this->session->set_flashdata('toast_error', 'Produk gagal disimpan!.');
            redirect('admin/inventaris/tambah');
        }
    }

    $this->load->view("templates/header");
    $this->load->view("inventaris_tambah", $data);
    $this->load->view("templates/footer");
}
  
      
function hapus($id_produk){
if ($this->session->userdata('logged_in') !== TRUE) {
    $this->session->set_flashdata('toast_error', 'Akses ditolak! Anda harus login terlebih dahulu.');
    redirect(base_url());
    return; 
}
$this->load->model("Mproduk");
$this->Mproduk->hapus($id_produk);

$total_produk = $this->Mproduk->get_total_produk();
$per_page = 5;
$halaman_terakhir = ceil($total_produk / $per_page);

$offset = ($halaman_terakhir > 0) ? ($halaman_terakhir - 1) * $per_page : 0;

$this->session->set_flashdata('toast_success','Data produk telah terhapus!');

redirect('admin/inventaris/index/' . $offset);
}
  
function edit($id_produk){
if ($this->session->userdata('logged_in') !== TRUE) {
    $this->session->set_flashdata('toast_error', 'Akses ditolak! Anda harus login terlebih dahulu.');
    redirect(base_url());
    return; 
}
$this->load->model("Mproduk");
$this->load->library('session');
$this->load->library('form_validation');

$data["produk"] = $this->Mproduk->detail($id_produk);

$data["gambar_tambahan"] = $this->Mproduk->get_gambar_tambahan($id_produk);

$inputan = $this->input->post();
$this->form_validation->set_rules("nama_produk", "Nama Produk", "required");
$this->form_validation->set_rules("harga_sewa", "Harga/Hari", "required|numeric");
$this->form_validation->set_rules("stok", "Stok", "required|integer");
$this->form_validation->set_rules("deskripsi_produk", "Deskripsi", "required");
$this->form_validation->set_message("required", "%s wajib diisi");
$this->form_validation->set_message("numeric", "%s harus berupa angka");
$this->form_validation->set_message("integer", "%s harus berupa angka bulat");

if ($this->form_validation->run() == TRUE) {

    $this->Mproduk->edit($inputan, $id_produk);

    $config['upload_path'] = $this->config->item("assets_uploads");
    $config['allowed_types'] = 'gif|jpg|jpeg|png';
    $config['file_name'] = uniqid();
    $this->load->library('upload', $config);

    if (!empty($_FILES['gambar_tambahan']['name'][0])) {
        $files = $_FILES['gambar_tambahan'];
        $gambar_tambahan = [];

        for ($i = 0; $i < count($files['name']); $i++) {
            $_FILES['file']['name'] = $files['name'][$i];
            $_FILES['file']['type'] = $files['type'][$i];
            $_FILES['file']['tmp_name'] = $files['tmp_name'][$i];
            $_FILES['file']['error'] = $files['error'][$i];
            $_FILES['file']['size'] = $files['size'][$i];

            if ($this->upload->do_upload('file')) {
                $upload_data = $this->upload->data();
                $gambar_tambahan[] = [
                    'id_produk' => $id_produk,
                    'nama_gambar' => $upload_data['file_name']
                ];
            }
        }
        if (!empty($gambar_tambahan)) {
            $this->Mproduk->simpan_gambar_tambahan($gambar_tambahan);
        }
    }
    $this->session->set_flashdata('toast_success', 'Produk berhasil diubah!');
    redirect('admin/inventaris/index/');
}
$this->load->view("templates/header");
$this->load->view("inventaris_edit", $data);
$this->load->view("templates/footer");
}

  }