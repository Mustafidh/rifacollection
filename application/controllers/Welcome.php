<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mproduk');
        $this->load->model('Mpengguna');
		$this->load->helper('url');
        $this->load->library('session');
    }

    public function index(){
        $this->load->view('templates/header');
        $this->load->view('login');
        $this->load->view('templates/footer');
    }

public function auth()
{
    $this->load->model("Mpengguna");
    
    $this->form_validation->set_rules('email', 'Email', 'required|valid_email', [
        'required' => 'Kolom %s wajib diisi.',
        'valid_email' => 'Kolom %s harus berisi email yang valid.'
    ]);
    $this->form_validation->set_rules('password', 'Password', 'required', [
        'required' => 'Kolom %s wajib diisi.'
    ]);

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('templates/header');
        $this->load->view('login');
        $this->load->view('templates/footer');
    } else {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $pengguna = $this->Mpengguna->get_user_by_email($email);

        if (!$pengguna) {
            $this->session->set_flashdata('toast_error', 'Email tidak ditemukan!');
            redirect('welcome');
        } elseif (!password_verify($password, $pengguna->password)) {
            $this->session->set_flashdata('toast_error', 'Kata sandi salah!');
            redirect('welcome');
        } else {
            $this->session->set_userdata([
                'id_pengguna' => $pengguna->id_pengguna,
                'email'       => $pengguna->email,
                'role'        => $pengguna->role,
                'logged_in'   => TRUE
            ]);
            $this->session->set_flashdata('toast_success', 'Selamat datang! Login berhasil sebagai ' . $pengguna->role);
            if ($pengguna->role == 'admin') {
                redirect('admin/welcome');
            } else {
                redirect('welcome/beranda');
            }
        }
    }
}

public function beranda()
{
    if (!$this->session->userdata('logged_in')) { 
        redirect('welcome/index'); 
    }
    $this->load->model('Mkeranjang');
    $this->load->model("Mproduk");
    $this->load->library('pagination');
    $data['menu_active'] = 'beranda';

    $query = $this->input->get('query');
    
    $config['base_url'] = base_url('welcome/beranda');
    
  
    if ($query) {
        $this->db->like('nama_produk', $query);
        $config['total_rows'] = $this->db->count_all_results('produk');
    } else {
        $config['total_rows'] = $this->Mproduk->get_total_produk(); 
    }

    $config['per_page'] = 9;
    $config['uri_segment'] = 3;
    $config['reuse_query_string'] = TRUE;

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

    $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

    $data['dataproduk'] = $this->Mproduk->get_produk_dan_gambar($config['per_page'], $page, $query);

    $data['start_number'] = $page + 1;
    $data['pagination'] = $this->pagination->create_links();
    
    $id_pengguna = $this->session->userdata('id_pengguna'); 
    
    $data['keranjang'] = $this->Mkeranjang->get_keranjang_user($id_pengguna);

    if (empty($data['keranjang'])) {
        $data['rekomendasi_produk'] = array(); 
    } else {
        $id_produk_pemicu = $data['keranjang'][0]['id_produk'];
        $data['rekomendasi_produk'] = $this->Mkeranjang->get_rekomendasi_apriori($id_produk_pemicu, 4); 
    }


    $this->load->view('templates/header', $data);
    $this->load->view('index', $data);
    $this->load->view('templates/footer', $data);
}

public function tambah_keranjang()
{
    $this->load->model('Mkeranjang');
    $this->load->model('Mproduk'); 

    $id_user = $this->session->userdata('id_pengguna');
    $id_produk_pemicu = $this->input->post('id_produk'); 

    $data_keranjang = [
        'id_pengguna'  => $id_user,
        'id_keranjang' => $this->input->post('id_keranjang'),
        'id_produk'    => $id_produk_pemicu,
        'ukuran'       => $this->input->post('ukuran'),
        'qty'          => $this->input->post('qty')
    ];
    
    $this->Mkeranjang->tambah_item($data_keranjang);
    
    $total_transaksi = $this->Mkeranjang->get_total_transaksi_count(); 
    $batas_training = floor($total_transaksi * 0.8);
    $data_testing = $total_transaksi - $batas_training;

    $pengaturan = $this->Mkeranjang->get_pengaturan();
    $min_support = !empty($pengaturan['min_support']) ? $pengaturan['min_support'] : 2;
    $limit_tampil = !empty($pengaturan['limit_tampil']) ? $pengaturan['limit_tampil'] : 4;

    $data['rekomendasi_produk'] = $this->Mkeranjang->get_rekomendasi_apriori(
        $id_produk_pemicu, 
        $min_support, 
        $limit_tampil, 
        $batas_training
    );

    $data['keranjang'] = $this->Mkeranjang->get_keranjang_user($id_user);
    $data['toast_success'] = 'Produk berhasil ditambahkan!';
    
    $this->load->view('keranjang', $data);
}

   function logout()
{
    $this->session->unset_userdata(['id_pengguna', 'email', 'role', 'logged_in']);
    $this->session->set_flashdata('toast_success', 'Logout berhasil!');
    redirect('welcome');
}

public function hapus_keranjang()
{
    $this->load->model('Mkeranjang');
    $id_user = $this->session->userdata('id_pengguna');
    
    $id_keranjang = $this->input->post('id_keranjang');
    
    if ($id_keranjang) {
        $this->Mkeranjang->hapus_item($id_keranjang);
    }
    
    $data['keranjang'] = $this->Mkeranjang->get_keranjang_user($id_user);
    
    $this->load->view('keranjang', $data);
}

public function update_keranjang()
{
    $this->load->model('Mkeranjang');
    $this->load->model('Mproduk');
    $id_user = $this->session->userdata('id_pengguna');
    
    $id_keranjang = $this->input->post('id_keranjang');
    $ukuran = $this->input->post('ukuran');
    $qty = $this->input->post('qty');
    
    if ($id_keranjang && $qty > 0) {
        $data_update = [
            'ukuran' => $ukuran,
            'qty'    => $qty
        ];
        $this->Mkeranjang->update_item($id_keranjang, $data_update);
    }
    
    $data['keranjang'] = $this->Mkeranjang->get_keranjang_user($id_user);

    if (empty($data['keranjang'])) {
        $data['rekomendasi_produk'] = array(); 
    } else {
        $id_produk_pemicu = $data['keranjang'][0]['id_produk'];
        
        $data['rekomendasi_produk'] = $this->Mkeranjang->get_rekomendasi_apriori($id_produk_pemicu, 4); 
    }
    $this->load->view('keranjang', $data);
}

public function carasewa(){
        $data['menu_active'] = 'carasewa';
        $this->load->view('templates/header', $data);
        $this->load->view('carasewa');
        $this->load->view('templates/footer', $data);
    }

public function faq(){
        $data['menu_active'] = 'faq';
        $this->load->view('templates/header', $data);
        $this->load->view('faq');
        $this->load->view('templates/footer', $data);
    }

public function kontak(){
        $data['menu_active'] = 'kontak';
        $this->load->view('templates/header', $data);
        $this->load->view('kontak');
        $this->load->view('templates/footer', $data);
    }

}


