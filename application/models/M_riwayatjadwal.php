<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_riwayatjadwal extends CI_Model {
    public function __construct() {
        parent::__construct();
        $this->ensure_schema();
    }

    private function ensure_schema() {
        if ($this->db->table_exists('riwayatjadwal')) {
            if (!$this->db->field_exists('is_active', 'riwayatjadwal')) {
                $this->db->query("ALTER TABLE riwayatjadwal ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1");
            }
        }
    }

    public function get_all() {
        return $this->db->order_by('tanggal_pembuatan', 'DESC')->get('riwayatjadwal')->result_array();
    }

    public function get_active() {
        $this->ensure_schema();
        return $this->db->where('is_active', 1)->order_by('id_riwayatJadwal', 'DESC')->get('riwayatjadwal')->row_array();
    }

    public function archive_active() {
        $this->ensure_schema();
        $this->db->where('is_active', 1)->update('riwayatjadwal', ['is_active' => 0]);
        return true;
    }

    public function set_active($id) {
        $this->ensure_schema();
        $this->db->update('riwayatjadwal', ['is_active' => 0]);
        $this->db->where('id_riwayatJadwal', $id)->update('riwayatjadwal', ['is_active' => 1]);
        return true;
    }

    public function insert($data) {
        $this->ensure_schema();
        // Arsipkan jadwal yang sedang aktif sebelumnya
        $this->archive_active();

        if (!isset($data['is_active'])) {
            $data['is_active'] = 1;
        }

        $this->db->insert('riwayatjadwal', $data);
        return $this->db->insert_id();
    }

    public function get_by_id($id) {
        return $this->db->get_where('riwayatjadwal', ['id_riwayatJadwal' => $id])->row_array();
    }

    public function delete($id) {
        $this->db->where('id_riwayatJadwal', $id);
        return $this->db->delete('riwayatjadwal');
    }
}
