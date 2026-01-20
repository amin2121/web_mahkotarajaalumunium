<?php
class M_login extends CI_Model{
  function __construct(){
    parent::__construct();
		$this->load->database();
  }

  public function masuk($username, $password){
    $sql = $this->db->query("SELECT
                             a.*,
                             b.nama AS nama_lengkap,
                             c.id AS id_jabatan,
                             c.jabatan,
                             d.id AS id_outlet,
                             d.nama_outlet AS outlet,
                             e.level
                             FROM cnf_user a
                             INNER JOIN kp_pegawai b ON a.id_pegawai = b.id
                             INNER JOIN kp_jabatan c ON b.id_jabatan = c.id
                             INNER JOIN mst_outlet d ON b.id_outlet = d.id
                             INNER JOIN cnf_level e ON a.id_level = e.id
                             WHERE a.username = '$username'
                             AND a.password = '$password'
                            ");

    if ($sql->num_rows() == 1) {
      return $sql->row_array();
    }else {
      return false;
    }
  }
}
