<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');

        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $this->output->set_header('Cache-Control: post-check=0, pre-check=0', FALSE);
        $this->output->set_header('Pragma: no-cache');

        if (!$this->session->userdata('is_logged_in')) {
            if ($this->input->is_ajax_request()) {
                $this->json_response(401, ['status' => false, 'pesan' => 'Sesi berakhir. Silakan login kembali.']);
                exit;
            }
            redirect('login');
            exit;
        }

        $this->load->model('Mahasiswa_model');
    }

    private function json_response($code, $payload) {
        $this->output
            ->set_status_header($code)
            ->set_content_type('application/json')
            ->set_output(json_encode($payload));
    }

    public function index() {
        $data = [
            'nama'  => $this->session->userdata('user_name'),
            'email' => $this->session->userdata('user_email')
        ];
        $this->load->view('mahasiswa/index', $data);
    }

    public function get_mahasiswa($id = null) {
        if ($id === null) {
            $rows = $this->Mahasiswa_model->get_all();
            $this->json_response(200, $rows);
            return;
        }

        if (!ctype_digit((string) $id)) {
            $this->json_response(400, ['error' => 'ID tidak valid']);
            return;
        }

        $row = $this->Mahasiswa_model->get_by_id((int) $id);
        if (!$row) {
            $this->json_response(404, ['error' => 'Data tidak ditemukan']);
            return;
        }

        $this->json_response(200, $row);
    }

    public function store() {
        $nim   = trim((string) $this->input->post('nim', TRUE));
        $nama  = trim((string) $this->input->post('nama', TRUE));
        $email = trim((string) $this->input->post('email', TRUE));

        if ($nim === '' || $nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->json_response(400, ['status' => false, 'pesan' => 'Lengkapi NIM, Nama, dan Email yang valid.']);
            return;
        }

        $ok = $this->Mahasiswa_model->insert_data([
            'nim'   => $nim,
            'nama'  => $nama,
            'email' => $email
        ]);

        $this->json_response($ok ? 201 : 500, [
            'status' => (bool) $ok,
            'pesan'  => $ok ? 'Data mahasiswa berhasil ditambahkan.' : 'Gagal menambah data.'
        ]);
    }

    public function update() {
        $id    = trim((string) $this->input->post('id', TRUE));
        $nim   = trim((string) $this->input->post('nim', TRUE));
        $nama  = trim((string) $this->input->post('nama', TRUE));
        $email = trim((string) $this->input->post('email', TRUE));

        if (!ctype_digit($id) || $nim === '' || $nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->json_response(400, ['status' => false, 'pesan' => 'Data tidak valid.']);
            return;
        }

        $ok = $this->Mahasiswa_model->update_data((int) $id, [
            'nim'   => $nim,
            'nama'  => $nama,
            'email' => $email
        ]);

        $this->json_response($ok ? 200 : 500, [
            'status' => (bool) $ok,
            'pesan'  => $ok ? 'Data mahasiswa berhasil diperbarui.' : 'Gagal memperbarui data.'
        ]);
    }

    public function delete($id = null) {
        $id = $id ?? $this->input->post('id', TRUE);
        if (!ctype_digit((string) $id)) {
            $this->json_response(400, ['status' => false, 'pesan' => 'ID tidak valid.']);
            return;
        }

        $ok = $this->Mahasiswa_model->delete_data((int) $id);
        $this->json_response($ok ? 200 : 500, [
            'status' => (bool) $ok,
            'pesan'  => $ok ? 'Data mahasiswa berhasil dihapus.' : 'Gagal menghapus data.'
        ]);
    }
}