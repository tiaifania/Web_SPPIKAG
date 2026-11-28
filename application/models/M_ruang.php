<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_ruang extends CI_Model {
    public function get_all() {
        return $this->db->get('ruang')->result_array();
    }

    public function count_all() {
        return $this->db->count_all('ruang');
    }

    public function check_duplicate($kode_ruang, $exclude_id = null) {
        $this->db->where('kode_ruang', trim($kode_ruang));
        if ($exclude_id !== null) {
            $this->db->where('id_ruang !=', $exclude_id);
        }
        return $this->db->get('ruang')->num_rows() > 0;
    }

    public function insert($data) {
        return $this->db->insert('ruang', $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where('ruang', ['id_ruang' => $id])->row_array();
    }

    public function update($id, $data) {
        $this->db->where('id_ruang', $id);
        return $this->db->update('ruang', $data);
    }

    public function delete($id) {
        $this->db->where('id_ruang', $id);
        return $this->db->delete('ruang');
    }
}
