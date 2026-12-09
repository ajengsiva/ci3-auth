<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('form', 'url'));
        $this->load->library(array('form_validation', 'session'));
        $this->load->database();
    }

    public function index() {
        redirect('login');
    }

    public function register() {
        if ($this->session->userdata('is_logged_in')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('name', 'Nama', 'required|trim|min_length[3]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');
        $this->form_validation->set_rules('passconf', 'Konf. Password', 'required|trim|matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/register');
            return;
        }

        $email = $this->input->post('email', TRUE);
        if ($this->db->get_where('users', array('email' => $email))->row()) {
            $this->session->set_flashdata('error', 'Email sudah terdaftar!');
            redirect('register');
        }

        $data = array(
            'name'     => $this->input->post('name', TRUE),
            'email'    => $email,
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
        );

        $this->db->insert('users', $data);
        $this->session->set_flashdata('success', 'Registrasi berhasil. Silakan login.');
        redirect('login');
    }

    public function login() {
        if ($this->session->userdata('is_logged_in')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login');
            return;
        }

        $email = $this->input->post('email', TRUE);
        $user  = $this->db->get_where('users', array('email' => $email))->row();

        if ($user && password_verify($this->input->post('password'), $user->password)) {
            $this->session->sess_regenerate(TRUE);
            $this->session->set_userdata(array(
                'user_id'      => $user->id,
                'user_name'    => $user->name,
                'user_email'   => $user->email,
                'is_logged_in' => TRUE,
            ));
            redirect('dashboard');
        }

        $this->session->set_flashdata('error', 'Email atau password salah!');
        redirect('login');
    }

    public function forgot_password() {
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/forgot_password');
            return;
        }

        $email = $this->input->post('email', TRUE);
        $user  = $this->db->get_where('users', array('email' => $email))->row();
        if (!$user) {
            $this->session->set_flashdata('error', 'Email tidak terdaftar!');
            redirect('forgot-password');
        }

        $token = bin2hex(random_bytes(32));
        $this->db->where('id', $user->id);
        $this->db->update('users', array(
            'reset_token'      => $token,
            'reset_expires_at' => date('Y-m-d H:i:s', time() + 3600),
        ));

        $this->session->set_flashdata('reset_link', site_url('reset-password/' . $token));
        redirect('forgot-password');
    }

    public function reset_password($token = NULL) {
        if (!$token) {
            $this->session->set_flashdata('error', 'Token tidak valid atau kedaluwarsa!');
            redirect('forgot-password');
        }

        $user = $this->db->get_where('users', array('reset_token' => $token))->row();

        if (!$user || $user->reset_expires_at < date('Y-m-d H:i:s')) {
            $this->session->set_flashdata('error', 'Token tidak valid atau kedaluwarsa!');
            redirect('forgot-password');
        }

        $this->form_validation->set_rules('password', 'Password Baru', 'required|trim|min_length[6]');
        $this->form_validation->set_rules('passconf', 'Konfirmasi', 'required|trim|matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $data['token'] = $token;
            $this->load->view('auth/reset_password', $data);
            return;
        }

        $this->db->where('id', $user->id);
        $this->db->update('users', array(
            'password'         => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'reset_token'      => NULL,
            'reset_expires_at' => NULL,
        ));

        $this->session->set_flashdata('success', 'Password berhasil diubah, silakan login.');
        redirect('login');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}