<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_kelas extends CI_Model {
    public function get_all() {
        return $this->db->get('grupbelajar')->result_array();
    }

    public function count_all() {
        return $this->db->count_all('grupbelajar');
    }

    public function check_duplicate($kode_grupBelajar, $exclude_id = null) {
        $this->db->where('kode_grupBelajar', trim($kode_grupBelajar));
        if ($exclude_id !== null) {
            $this->db->where('id_grupBelajar !=', $exclude_id);
        }
        return $this->db->get('grupbelajar')->num_rows() > 0;
    }

    public function insert($data) {
        return $this->db->insert('grupbelajar', $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where('grupbelajar', ['id_grupBelajar' => $id])->row_array();
    }

    public function update($id, $data) {
        $this->db->where('id_grupBelajar', $id);
        return $this->db->update('grupbelajar', $data);
    }

    public function delete($id) {
        $this->db->where('id_grupBelajar', $id);
        return $this->db->delete('grupbelajar');
    }
}
