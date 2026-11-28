<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_user extends CI_Model {
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_by_username($username) {
        return $this->db
            ->where('username', $username)
            ->limit(1)
            ->get('user')
            ->row_array();
    }

    public function authenticate($username, $password) {
        $user = $this->get_by_username($username);
        if (!$user) {
            return false;
        }

        if (password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }
}
