<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_dosen extends CI_Model {
    public function get_all() {
        return $this->db->get('dosen')->result_array();
    }

    public function count_all() {
        return $this->db->count_all('dosen');
    }

    public function get_beban_dosen($semester) {
        $this->db->select('d.id_dosen, d.kode_dosen, d.nama_dosen, COALESCE(SUM(mk.sks_mataKuliah), 0) AS total_sks');
        $this->db->from('dosen d');
        $this->db->join('dosenpengampu dp', 'd.id_dosen = dp.kode_dosen AND dp.jenis_semester = ' . $this->db->escape($semester), 'left');
        $this->db->join('matakuliah mk', 'dp.kode_mataKuliah = mk.id_mataKuliah', 'left');
        $this->db->group_by(['d.id_dosen', 'd.kode_dosen', 'd.nama_dosen']);
        return $this->db->get()->result_array();
    }

    public function check_duplicate($kode_dosen, $exclude_id = null) {
        $this->db->where('kode_dosen', trim($kode_dosen));
        if ($exclude_id !== null) {
            $this->db->where('id_dosen !=', $exclude_id);
        }
        return $this->db->get('dosen')->num_rows() > 0;
    }

    public function insert($data) {
        return $this->db->insert('dosen', $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where('dosen', ['id_dosen' => $id])->row_array();
    }

    public function update($id, $data) {
        $this->db->where('id_dosen', $id);
        return $this->db->update('dosen', $data);
    }

    public function delete($id) {
        $this->db->where('id_dosen', $id);
        return $this->db->delete('dosen');
    }
}
