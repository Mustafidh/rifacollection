<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mpengguna extends CI_Model {

    public function get_user_by_email($email)
    {
        return $this->db->get_where('pengguna', ['email' => $email])->row();
    }
     public function insert_pengguna($data) {
        return $this->db->insert('pengguna', $data);
    }
}
