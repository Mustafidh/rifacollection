<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Apriori extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Mapriori');
    }

    public function pengaturan() {
        
        if ($this->input->server('REQUEST_METHOD') === 'POST') {           
            $data_update = [
                'min_support'  => $this->input->post('min_support'),
                'limit_tampil' => $this->input->post('limit_tampil')
            ];
            $update = $this->Mapriori->update_pengaturan($data_update);

            if ($update) {
                $this->session->set_flashdata('toast_success', 'Pengaturan berhasil tersimpan!.');
            } else {
                $this->session->set_flashdata('toast_error', 'Pengaturan gagal tersimpan!.');
            }
            redirect('admin/transaksi');
        }
    }
}
?>