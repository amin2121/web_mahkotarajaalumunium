<?php
class Tentang_kami extends CI_Controller{
    function __construct(){
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index() {
        $data['nomor_telepon'] = $this->db->get('nomor_wa')->row_array()['nomor_wa'];
        $data['sosial_media'] = $this->db->get('sosial_media')->row_array();

        $this->load->view('templates/header', $data);
        $this->load->view('tentang_kami');
        $this->load->view('templates/footer');
    }
}
