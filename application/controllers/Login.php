<?php
class Login extends CI_Controller{
  function __construct(){
		parent::__construct();
		$this->load->model('M_login','model');
    date_default_timezone_set('Asia/Jakarta');
  }

  public function index(){
    if ($this->session->userdata('admin_logged_in')) {
      redirect('admin/riwayat_transaksi');
    }

    $this->load->view('login');
  }

  public function masuk(){
      $username = $this->input->post('username');
      $password = $this->input->post('password');
      $data = $this->model->masuk($username, $password);
      if ($data) {
        $user_data = array(
          'admin_id_pegawai' => $data['id_pegawai'],
          'admin_nama_lengkap' => $data['nama_lengkap'],
          'admin_id_outlet' => $data['id_outlet'],
          'admin_outlet' => $data['outlet'],
          'admin_id_jabatan' => $data['id_jabatan'],
          'admin_jabatan' => $data['jabatan'],
          'admin_id_level' => $data['id_level'],
          'admin_level' => $data['level'],
          'admin_logged_in' => true
        );
        $this->session->sess_expiration = '2592000';
        $this->session->set_userdata($user_data);
        redirect('admin/riwayat_transaksi');
      }else {
        $this->session->set_flashdata('login_gagal', '1');
        redirect('login');
      }
  }

  public function keluar(){
    $this->session->unset_userdata('admin_id_pegawai');
    $this->session->unset_userdata('admin_nama_lengkap');
    $this->session->unset_userdata('admin_id_jabatan');
    $this->session->unset_userdata('admin_jabatan');
    $this->session->unset_userdata('admin_logged_in');
    $this->session->sess_destroy();
    redirect('login');
  }
}
