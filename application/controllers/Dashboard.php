<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');

        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        $this->output->set_header('Cache-Control: post-check=0, pre-check=0', FALSE);
        $this->output->set_header('Pragma: no-cache');

        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
            exit;
        }
    }

    public function index() {
    $data = [
        'nama'  => $this->session->userdata('user_name'),
        'email' => $this->session->userdata('user_email')
    ];
    $this->load->view('dashboard', $data);
}
}