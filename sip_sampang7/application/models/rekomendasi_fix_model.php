<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekomendasi_fix_model extends CI_Model {
	
	// Load database
	public function __construct() {
		parent::__construct();
		$this->load->database();
	}
	
	// detail
	public function detail($id_rekomendasi_fix){
		$query = $this->db->get_where('rekomendasi_fix',array('id_rekomendasi_fix'  => $id_rekomendasi_fix));
		return $query->row();
	}
	
}