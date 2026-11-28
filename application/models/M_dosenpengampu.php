<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_dosenpengampu extends CI_Model {
    public function get_all() {
        return $this->db->get('dosenpengampu')->result_array();
    }

    public function insert($data) {
        return $this->db->insert('dosenpengampu', $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where('dosenpengampu', ['id_dosenPengampu' => $id])->row_array();
    }

    public function update($id, $data) {
        $this->db->where('id_dosenPengampu', $id);
        return $this->db->update('dosenpengampu', $data);
    }

    public function get_where($condition) {
        return $this->db->get_where('dosenpengampu', $condition)->result_array();
    }

    public function update_where($condition, $data) {
        $this->db->where($condition);
        return $this->db->update('dosenpengampu', $data);
    }

    public function delete($id) {
        $this->db->where('id_dosenPengampu', $id);
        return $this->db->delete('dosenpengampu');
    }

    public function get_options_by_semester($semester) {
        return $this->db->select('dp.id_dosenPengampu, d.kode_dosen, d.nama_dosen, m.kode_mataKuliah, m.nama_mataKuliah, k.kode_grupBelajar')
            ->from('dosenpengampu dp')
            ->join('dosen d', 'dp.kode_dosen = d.id_dosen')
            ->join('matakuliah m', 'dp.kode_mataKuliah = m.id_mataKuliah')
            ->join('grupbelajar k', 'dp.kode_Grup = k.id_grupBelajar')
            ->where('dp.jenis_semester', $semester)
            ->get()
            ->result_array();
    }

    public function get_by_relations($kode_mataKuliah, $kode_dosen, $kode_Grup) {
        return $this->db->get_where('dosenpengampu', [
            'kode_mataKuliah' => $kode_mataKuliah,
            'kode_dosen'      => $kode_dosen,
            'kode_Grup'       => $kode_Grup
        ])->row_array();
    }

    public function count_distinct_matakuliah($semester) {
        $this->db->select('kode_mataKuliah');
        $this->db->from('dosenpengampu');
        $this->db->where('jenis_semester', $semester);
        $this->db->group_by('kode_mataKuliah');
        return $this->db->count_all_results();
    }

    public function count_penugasan($semester) {
        $this->db->from('dosenpengampu');
        $this->db->where('jenis_semester', $semester);
        return $this->db->count_all_results();
    }

    public function delete_where($condition) {
        $this->db->where($condition);
        return $this->db->delete('dosenpengampu');
    }
}
