<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public function index()
	{
 		if ($this->session->userdata('logged_in') !== TRUE) {
        $this->session->set_flashdata('toast_error', 'Akses ditolak! Anda harus login terlebih dahulu.');
        redirect(base_url());
        return; 
    }

		$this->load->model("Mproduk");
		$this->load->model("Mtransaksi");
		$data["produk"] = $this->Mproduk->get_total_produk();
		$data["transaksi"] = $this->Mtransaksi->get_total_transaksi();
		$data['menu_active'] = 'dashboard';

		$this->load->view('templates/header', $data);
		$this->load->view('index', $data);
		$this->load->view('templates/footer');
	}

public function logout()
{
    $data_sesi = ['id_pengguna', 'email', 'role', 'logged_in'];
    $this->session->unset_userdata($data_sesi);

    $this->session->set_flashdata('toast_success', 'Anda telah berhasil logout.');

     redirect(base_url());
}
}
