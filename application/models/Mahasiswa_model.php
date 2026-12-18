<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {

    public function get_all() {
        return $this->db->order_by('id', 'DESC')->get('mahasiswa')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('mahasiswa', ['id' => (int) $id])->row();
    }

    public function insert_data($data) {
        return $this->db->insert('mahasiswa', $data);
    }

    public function update_data($id, $data) {
        return $this->db->where('id', (int) $id)->update('mahasiswa', $data);
    }

    public function delete_data($id) {
        return $this->db->where('id', (int) $id)->delete('mahasiswa');
    }
}