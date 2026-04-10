<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kode_rekomendasi_model extends CI_Model {
	
	// Load database
	public function __construct() {
		parent::__construct();
		$this->load->database();
	}
	
	//Listing
	public function listing() {
		$this->db->select('*');
		$this->db->from('kode_rekomen');
		$this->db->order_by('id_rekomen','ASC');
		$query = $this->db->get();
		return $query->result();
	}
	
	// detail kode_rekomen
	public function detail($id_rekomen){
		$query = $this->db->get_where('kode_rekomen',array('id_rekomen'  => $id_rekomen));
		return $query->row();
	}
	
	// Tambah
	public function tambah ($data) {
		$this->db->insert('kode_rekomen',$data);
	}
	
	// Edit 
	public function edit ($data,$id_rekomen) {
		$this->db->where('id_rekomen',$id_rekomen);
		$this->db->update('kode_rekomen',$data);
	}
	
	// Delete
	public function delete ($data){
		$this->db->where('id_rekomen',$data['id_rekomen']);
		$this->db->delete('kode_rekomen',$data);
	}
}