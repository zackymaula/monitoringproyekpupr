<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Staf extends CI_Controller
{

    public function index()
    {
        $data['title'] = 'Beranda';

        $this->load->view('../../templates/header', $data);
        $this->load->view('../../templates/sidebar', $data);
        $this->load->view('v_staf');
        $this->load->view('../../templates/footer');
    }
}
