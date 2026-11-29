<?php
class Mapriori extends CI_Model {

public function get_pengaturan() {
    return $this->db->get_where('pengaturan_apriori', ['id' => 1])->row_array();
}

public function update_pengaturan($data) {
$this->db->where('id', 1); 
return $this->db->update('pengaturan_apriori', $data);
}
}
?>