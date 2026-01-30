<?php
class Produk extends CI_Controller{
  function __construct(){
		parent::__construct();
		$this->load->model('M_produk','model');
    date_default_timezone_set('Asia/Jakarta');
  }

  public function index() {
    $cari = $this->input->get('cari', true);
    $kategori = $this->input->get('kategori', true);
    $sort = $this->input->get('sort', true);
    $limit = (int) $this->input->get('limit', true);
    $data['kategori'] = $kategori;
    $data['sort'] = $sort;
    $data['limit'] = $limit;
    $data['nomor_telepon'] = $this->db->get('nomor_wa')->row_array()['nomor_wa'];
    $data['sosial_media'] = $this->db->get('sosial_media')->row_array();

    if ($limit <= 0) $limit = 6;

      $page   = (int) $this->input->get('page', true);
      $offset = ($page > 1) ? ($page - 1) * $limit : 0;

      $data['data_produk'] = $this->model->data_produk_result($limit, $offset, $cari, $kategori, $sort);
      $data['data_jenis_barang'] = $this->model->data_jenis_barang_result();
      $total_data = $this->model->data_produk_count($cari, $kategori);

    $data['pagination'] = [
      'total_rows' => $total_data,
      'per_page' => $limit,
      'offset' => $offset,
      'base_url'   => base_url('produk?'.http_build_query([
          'cari' => $cari,
          'kategori' => $kategori,
          'sort' => $sort,
          'limit' => $limit
      ]))
    ];

    $this->load->view('templates/header');
    $this->load->view('produk', $data);
    $this->load->view('templates/footer');
  }

  public function detail($id_jenis_barang) {
    $data['id_jenis_barang'] = $id_jenis_barang;
    $data['data_produk'] = $this->model->data_produk_row($id_jenis_barang);
    $data['data_kualitas'] = $this->model->data_kualitas_result($id_jenis_barang);
    $data['data_ukuran'] = $this->model->data_ukuran_result($id_jenis_barang);

    $data['nomor_telepon'] = $this->db->get('nomor_wa')->row_array()['nomor_wa'];
    $data['sosial_media'] = $this->db->get('sosial_media')->row_array();

    $this->load->view('templates/header');
    $this->load->view('detail', $data);
    $this->load->view('templates/footer');
  }

  public function data_ukuran_result(){
    $data = $this->model->data_ukuran_result();

		$this->output
        ->set_status_header(200)
        ->set_content_type('application/json', 'utf-8')
        ->set_output(json_encode($data,  JSON_PRETTY_PRINT))
        ->_display();
        exit;
  }

  public function cek_barang(){
    $data = $this->model->cek_barang();

		$this->output
        ->set_status_header(200)
        ->set_content_type('application/json', 'utf-8')
        ->set_output(json_encode($data,  JSON_PRETTY_PRINT))
        ->_display();
        exit;
  }
}
