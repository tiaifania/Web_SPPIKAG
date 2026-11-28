<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_matakuliah extends CI_Model {
    public function get_all() {
        return $this->db->get('matakuliah')->result_array();
    }

    public function check_duplicate($kode_mataKuliah, $exclude_id = null) {
        $this->db->where('kode_mataKuliah', trim($kode_mataKuliah));
        if ($exclude_id !== null) {
            $this->db->where('id_mataKuliah !=', $exclude_id);
        }
        return $this->db->get('matakuliah')->num_rows() > 0;
    }

    public function insert($data) {
        return $this->db->insert('matakuliah', $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where('matakuliah', ['id_mataKuliah' => $id])->row_array();
    }

    public function update($id, $data) {
        $this->db->where('id_mataKuliah', $id);
        return $this->db->update('matakuliah', $data);
    }

    public function delete($id) {
        $this->db->where('id_mataKuliah', $id);
        return $this->db->delete('matakuliah');
    }

    public function get_active_by_semester($semester) {
        return $this->db->select('m.*')
            ->from('matakuliah m')
            ->join('dosenpengampu dp', 'm.id_mataKuliah = dp.kode_mataKuliah')
            ->where('dp.jenis_semester', $semester)
            ->group_by('m.id_mataKuliah')
            ->get()
            ->result_array();
    }
}
