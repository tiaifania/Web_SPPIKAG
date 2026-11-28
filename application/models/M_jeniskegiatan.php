<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_jeniskegiatan extends CI_Model {
    public function get_all() {
        return $this->db->get('jeniskegiatan')->result_array();
    }
}
