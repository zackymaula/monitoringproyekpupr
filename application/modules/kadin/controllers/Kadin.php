<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kadin extends CI_Controller
{

    public function index()
    {
        $data['title'] = 'Beranda';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_kadin');
        $this->load->view('../../templates/footer');
    }
}
