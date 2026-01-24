<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_produk extends CI_Model {
  public function data_produk_result($limit, $offset, $cari, $kategori, $sort){
    $where_cari = '';
    if (!empty($cari)) {
      $cari = $this->db->escape_like_str($cari);
      $where_cari = " AND a.nama_jenis_barang LIKE '%$cari%'";
    }

    $where_kategori = '';
    if (!empty($kategori)) {
      $kategori = (int) $kategori;
      $where_kategori = " AND a.id_jenis_barang = $kategori";
    }

    $order = "ORDER BY a.id ASC";
    if ($sort === 'low') {
      $order = "ORDER BY CAST(b.harga_minimal AS SIGNED) ASC";
    } elseif ($sort === 'high') {
      $order = "ORDER BY CAST(b.harga_minimal AS SIGNED) DESC";
    }

    return $this->db->query("SELECT
                              	a.id AS id_jenis_barang,
                              	a.nama_jenis_barang,
                              	b.harga_minimal,
                              	b.harga_maksimal,
                              	b.foto_barang,
                              	IFNULL(c.jumlah_terjual, '0') AS jumlah_terjual
                              FROM jenis_barang a
                              LEFT JOIN (SELECT
                              			b.id_jenis_barang,
                              			MIN(harga_jual_1) AS harga_minimal,
                              			MAX(harga_jual_1) AS harga_maksimal,
                              			MAX(foto_barang) as foto_barang
                              			FROM gudang a
                              			JOIN barang b ON a.id_barang = b.id
                              			GROUP BY b.id_jenis_barang) b ON a.id = b.id_jenis_barang
                              LEFT JOIN (SELECT
                              			b.id_jenis_barang,
                              			SUM(a.jumlah_beli) AS jumlah_terjual
                              			FROM penjualan_detail a
                              			JOIN barang b ON a.id_barang = b.id
                              			GROUP BY b.id_jenis_barang) c ON a.id = c.id_jenis_barang
                              WHERE 1=1
                              $where_cari
                              $where_kategori
                              $order
                              LIMIT $limit OFFSET $offset
                             ")->result_array();
  }

  public function data_produk_row($id_jenis_barang){
    return $this->db->query("SELECT
                            	a.id AS id_jenis_barang,
                            	a.nama_jenis_barang,
                            	b.harga_minimal,
                            	b.harga_maksimal,
                            	b.foto_barang,
                            	IFNULL(c.jumlah_terjual, '0') AS jumlah_terjual
                            FROM jenis_barang a
                            LEFT JOIN (SELECT
                            			b.id_jenis_barang,
                            			MIN(harga_jual_1) AS harga_minimal,
                            			MAX(harga_jual_1) AS harga_maksimal,
                            			MAX(foto_barang) as foto_barang
                            			FROM gudang a
                            			JOIN barang b ON a.id_barang = b.id
                            			GROUP BY b.id_jenis_barang) b ON a.id = b.id_jenis_barang
                            LEFT JOIN (SELECT
                            			b.id_jenis_barang,
                            			SUM(a.jumlah_beli) AS jumlah_terjual
                            			FROM penjualan_detail a
                            			JOIN barang b ON a.id_barang = b.id
                            			GROUP BY b.id_jenis_barang) c ON a.id = c.id_jenis_barang
                              WHERE a.id = '$id_jenis_barang'
                            ")->row_array();
  }

  public function data_kualitas_result($id_jenis_barang){
    return $this->db->query("SELECT
                              b.id,
                              b.kualitas_barang
                              FROM barang a
                              INNER JOIN kualitas_barang b ON a.id_kualitas = b.id
                              WHERE a.id_jenis_barang = '$id_jenis_barang'
                              GROUP BY a.id_kualitas
                            ")->result_array();
  }

  public function data_ukuran_result(){
    $id_jenis_barang = $this->input->post('id_jenis_barang');
    $pilih_kualitas = $this->input->post('pilih_kualitas');
    return $this->db->query("SELECT
                              a.ukuran
                              FROM barang a
                              WHERE a.id_jenis_barang = '$id_jenis_barang'
                              AND a.id_kualitas = '$pilih_kualitas'
                              GROUP BY a.ukuran
                            ")->result_array();
  }

  public function data_produk_count($cari = null, $kategori = null){
    $where_cari = '';
    if (!empty($cari)) {
      $cari = $this->db->escape_like_str($cari);
      $where_cari = "AND a.nama_jenis_barang LIKE '%$cari%'";
    }

    $where_kategori = '';
    if (!empty($kategori)) {
      $kategori = (int) $kategori;
      $where_kategori = "AND a.id_jenis_barang = $kategori";
    }

    return $this->db->query("SELECT
                              	COUNT(a.id) as total
                              FROM jenis_barang a
                              LEFT JOIN (SELECT
                              			b.id_jenis_barang,
                              			MIN(harga_jual_1) AS harga_minimal,
                              			MAX(harga_jual_1) AS harga_maksimal,
                              			MAX(foto_barang) as foto_barang
                              			FROM gudang a
                              			JOIN barang b ON a.id_barang = b.id
                              			GROUP BY b.id_jenis_barang) b ON a.id = b.id_jenis_barang
                              LEFT JOIN (SELECT
                              			b.id_jenis_barang,
                              			SUM(a.jumlah_beli) AS jumlah_terjual
                              			FROM penjualan_detail a
                              			JOIN barang b ON a.id_barang = b.id
                              			GROUP BY b.id_jenis_barang) c ON a.id = c.id_jenis_barang
                              WHERE 1=1
                              $where_cari
                              $where_kategori
                            ")->row_array()['total'];
  }

  public function data_jenis_barang_result(){
    return $this->db->get('jenis_barang')->result_array();
  }

  public function cek_barang(){
    $pilih_kualitas = $this->input->post('pilih_kualitas');
    $pilih_ukuran = $this->input->post('pilih_ukuran');
    $jenis_barang = $this->input->post('jenis_barang');

    if ($pilih_kualitas != '' && $pilih_ukuran != '') {
      $this->db->select('a.*, b.harga_jual_1 AS harga_jual, b.stok, c.kualitas_barang, d.nama_jenis_barang', false);
      $this->db->select('GROUP_CONCAT(f.foto ORDER BY f.id SEPARATOR \',\') AS barang_foto', false);
      $this->db->from('barang a');
      $this->db->join('gudang b', 'a.id = b.id_barang');
      $this->db->join('kualitas_barang c', 'a.id_kualitas = c.id');
      $this->db->join('jenis_barang d', 'a.id_jenis_barang = d.id');
      $this->db->join('barang_foto f', 'f.id_barang = a.id', 'left');
      $this->db->where('a.id_kualitas', $pilih_kualitas);
      $this->db->where('a.ukuran', $pilih_ukuran);
      $this->db->where('a.id_jenis_barang', $jenis_barang);
      $this->db->group_by('a.id');

      return $this->db->get()->row_array();
    }
  }
}

/* End of file M_area.php */
/* Location: ./application/models/kepegawaian/M_area.php */
