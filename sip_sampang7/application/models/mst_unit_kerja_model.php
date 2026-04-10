<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mst_unit_kerja_model extends CI_Model {
	
	// Load database
	public function __construct() {
		parent::__construct();
		$this->load->database();
	}
	
	//Listing
	public function listing() {
		$this->db->select('*');
		$this->db->from('mst_unit_kerja');
		$this->db->order_by('id_mst_unit_kerja','ASC');
		$query = $this->db->get();
		return $query->result();
	}
	
	// detail unit_kerja
	public function detail($id_mst_unit_kerja){
		$query = $this->db->get_where('mst_unit_kerja',array('id_mst_unit_kerja'  => $id_mst_unit_kerja));
		return $query->row();
	}
	
	// Tambah
	public function tambah ($data) {
		$this->db->insert('mst_unit_kerja',$data);
	}
	
	// Edit 
	public function edit ($data,$id_mst_unit_kerja) {
		$this->db->where('id_mst_unit_kerja',$id_mst_unit_kerja);
		$this->db->update('mst_unit_kerja',$data);
	}
	
	// Delete
	public function delete ($data){
		$this->db->where('id_mst_unit_kerja',$data['id_mst_unit_kerja']);
		$this->db->delete('mst_unit_kerja',$data);
	}
}