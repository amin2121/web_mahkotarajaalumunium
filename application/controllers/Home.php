<?php
class Home extends CI_Controller{
  function __construct(){
		parent::__construct();
		$this->load->model('M_home','model');
    date_default_timezone_set('Asia/Jakarta');
  }

  public function index(){
    $data['data_produk'] = $this->model->data_produk_result();
    $data['produk_hightlight'] = $this->model->produk_hightlight_result();
    $data['nomor_telepon'] = $this->db->get('nomor_wa')->row_array()['nomor_wa'];
    $data['sosial_media'] = $this->db->get('sosial_media')->row_array();

    $this->load->view('templates/header');
    $this->load->view('home', $data);
    $this->load->view('templates/footer');
  }

  public function data_produk_result(){
		$data = $this->model->data_produk_result();
		echo json_encode($data);
  }
}
