<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_home extends CI_Model {

  public function data_produk_result() {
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
                            ORDER BY a.id ASC
                            LIMIT 6
                            ")->result_array();
  }

  public function produk_highlight_result() {
    return $this->db->query("SELECT
                              	a.id AS id_jenis_barang,
                              	a.nama_jenis_barang,
                              	b.harga_minimal,
                              	b.harga_maksimal,
                              	b.foto_barang,
                              	(SELECT
                              		SUBSTRING_INDEX(
                              			GROUP_CONCAT(br.foto_barang ORDER BY br.id SEPARATOR ','),
                              			',',
                              			6
                              		)
									FROM barang br
									WHERE br.id_jenis_barang = a.id
									AND br.foto_barang IS NOT NULL
									AND br.foto_barang <> ''
                              	) AS foto_barang_list,
								(SELECT
									GROUP_CONCAT(DISTINCT ku.kualitas_barang ORDER BY ku.kualitas_barang SEPARATOR ',')
									FROM barang br
									JOIN kualitas_barang ku ON br.id_kualitas = ku.id
									WHERE br.id_jenis_barang = a.id
									-- GROUP BY ku.id
                              	) AS kualitas_list,
                              	IFNULL(c.jumlah_terjual, '0') AS jumlah_terjual
                              FROM jenis_barang a
                              LEFT JOIN (SELECT
                              			b.id_jenis_barang,
                              			MIN(harga_jual_1) AS harga_minimal,
                              			MAX(harga_jual_1) AS harga_maksimal,
                              			MAX(b.foto_barang) as foto_barang
                              			FROM gudang a
                              			JOIN barang b ON a.id_barang = b.id
                              			GROUP BY b.id_jenis_barang) b ON a.id = b.id_jenis_barang
                              LEFT JOIN (SELECT
                              			b.id_jenis_barang,
                              			SUM(a.jumlah_beli) AS jumlah_terjual
                              			FROM penjualan_detail a
                              			JOIN barang b ON a.id_barang = b.id
                              			GROUP BY b.id_jenis_barang) c ON a.id = c.id_jenis_barang
                              ORDER BY IFNULL(c.jumlah_terjual, '0') DESC
                              LIMIT 6
                            ")->result_array();
  }
}

/* End of file M_area.php */
/* Location: ./application/models/kepegawaian/M_area.php */
