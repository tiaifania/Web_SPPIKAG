<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_detailriwayatjadwal extends CI_Model {
    public function get_by_riwayat_id($id_riwayat) {
        $this->db->select('drj.*, mk.nama_mataKuliah, mk.sks_mataKuliah, d.nama_dosen, r.nama_ruang, g.kode_grupBelajar');
        $this->db->from('detailriwayatjadwal drj');
        $this->db->join('matakuliah mk', 'drj.kode_mataKuliah = mk.id_mataKuliah');
        $this->db->join('dosen d', 'drj.kode_dosen = d.id_dosen');
        $this->db->join('ruang r', 'drj.kode_ruangan = r.id_ruang');
        $this->db->join('grupbelajar g', 'drj.kode_Grup = g.id_grupBelajar');
        $this->db->where('drj.id_riwayatJadwal', $id_riwayat);
        return $this->db->get()->result_array();
    }

    public function insert($data) {
        return $this->db->insert('detailriwayatjadwal', $data);
    }

    public function delete_by_riwayat_id($id_riwayat) {
        $this->db->where('id_riwayatJadwal', $id_riwayat);
        return $this->db->delete('detailriwayatjadwal');
    }

    public function get_conflicts($id_riwayat, $hari, $kode_dosen, $kode_Grup, $kode_ruangan, $jam_mulai, $jam_selesai, $exclude_id = null) {
        $this->db->select('detailriwayatjadwal.*, matakuliah.nama_mataKuliah, dosen.nama_dosen, grupbelajar.kode_grupBelajar, ruang.nama_ruang');
        $this->db->from('detailriwayatjadwal');
        $this->db->join('matakuliah', 'matakuliah.id_mataKuliah = detailriwayatjadwal.kode_mataKuliah');
        $this->db->join('dosen', 'dosen.id_dosen = detailriwayatjadwal.kode_dosen');
        $this->db->join('grupbelajar', 'grupbelajar.id_grupBelajar = detailriwayatjadwal.kode_Grup');
        $this->db->join('ruang', 'ruang.id_ruang = detailriwayatjadwal.kode_ruangan');
        $this->db->where('detailriwayatjadwal.id_riwayatJadwal', $id_riwayat);
        if ($exclude_id !== null) {
            $this->db->where('detailriwayatjadwal.id_detailRiwayatJadwal !=', $exclude_id);
        }
        $this->db->where('detailriwayatjadwal.hari', $hari);
        $this->db->group_start();
        $this->db->where('detailriwayatjadwal.kode_dosen', $kode_dosen);
        $this->db->or_where('detailriwayatjadwal.kode_Grup', $kode_Grup);
        $this->db->or_where('detailriwayatjadwal.kode_ruangan', $kode_ruangan);
        $this->db->group_end();
        $this->db->where('detailriwayatjadwal.jam_mulai <', $jam_selesai);
        $this->db->where('detailriwayatjadwal.jam_selesai >', $jam_mulai);
        
        return $this->db->get()->result_array();
    }

    public function get_by_id($id) {
        return $this->db->get_where('detailriwayatjadwal', ['id_detailRiwayatJadwal' => $id])->row_array();
    }

    public function update($id, $data) {
        $this->db->where('id_detailRiwayatJadwal', $id);
        return $this->db->update('detailriwayatjadwal', $data);
    }

    public function delete($id) {
        $this->db->where('id_detailRiwayatJadwal', $id);
        return $this->db->delete('detailriwayatjadwal');
    }

    public function get_where($condition) {
        return $this->db->get_where('detailriwayatjadwal', $condition)->result_array();
    }
}
