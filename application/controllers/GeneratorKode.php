<?php
defined('BASEPATH') or exit('No direct script access allowed');

class GeneratorKode extends CI_Controller
{

	public function RuangUnikJs()
	{
		must_login();
		// $sql = "SELECT id_,jenisRuang, LPAD(CONCAT(jenisRuang,id_, FLOOR(10000 + RAND() * 99999)),7,0) AS kode_unik FROM tb_ruang LIMIT 1";
		$sql = "SELECT 
		COALESCE(
			(SELECT LPAD(CONCAT(jenisRuang, id_, FLOOR(10000 + RAND() * 99999)), 7, 0)
			 FROM tb_ruang 
			 LIMIT 1),
			LPAD(CONCAT('1111111', 0, FLOOR(10000 + RAND() * 99999)), 7, 0)
		) AS kode_unik";
		$genKode = $this->db->query($sql)->row_array();
		echo json_encode(array('status'=>'ok','kode'=>$genKode['kode_unik']));
	}

	public function barangUnikJs()
	{
		must_login();
		// $sql = "SELECT id_,jenisRuang, LPAD(CONCAT(jenisRuang,id_, FLOOR(10000 + RAND() * 99999)),7,0) AS kode_unik FROM tb_ruang LIMIT 1";
		$sql = "SELECT 
		COALESCE(
			(SELECT LPAD(CONCAT(jenisRuang, id_, FLOOR(10000 + RAND() * 99999)), 7, 0)
			 FROM tb_ruang 
			 LIMIT 1),
			LPAD(CONCAT('2222222', 0, FLOOR(10000 + RAND() * 99999)), 7, 0)
		) AS kode_unik";
		$genKode = $this->db->query($sql)->row_array();
		echo json_encode(array('status'=>'ok','kode'=>$genKode['kode_unik']));
	}



}