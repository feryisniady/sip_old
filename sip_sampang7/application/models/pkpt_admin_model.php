<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pkpt_admin_model extends CI_Model {
	
	// Load database
	public function __construct() {
		parent::__construct();
		$this->load->database();
	}
	
	//Listing
	public function listing() {
		$this->db->select('*');
		$this->db->from('pkpt');
		$this->db->order_by('id_pkpt','ASC');
		$query = $this->db->get();
		return $query->result();
	}
	
	// detail pkpt
	public function detail($id_pkpt){
		$query = $this->db->get_where('pkpt',array('id_pkpt'  => $id_pkpt));
		return $query->row();
	}
	
	// Tambah
	public function tambah ($data) {
		$this->db->insert('pkpt',$data);
	}
	
	// Edit 
	public function edit ($data,$id_pkpt) {
		$this->db->where('id_pkpt',$id_pkpt);
		$this->db->update('pkpt',$data);
	}
	
	// Delete
	public function delete ($data){
		$this->db->where('id_pkpt',$data['id_pkpt']);
		$this->db->delete('pkpt',$data);
	}
}