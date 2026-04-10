<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kode_temuan_model extends CI_Model {
	
	// Load database
	public function __construct() {
		parent::__construct();
		$this->load->database();
	}
	
	//Listing
	public function listing() {
		$this->db->select('*');
		$this->db->from('kode_temuan');
		$this->db->order_by('id_temu','ASC');
		$query = $this->db->get();
		return $query->result();
	}
	
	// detail kode_temuan
	public function detail($id_temu){
		$query = $this->db->get_where('kode_temuan',array('id_temu'  => $id_temu));
		return $query->row();
	}
	
	// Tambah
	public function tambah ($data) {
		$this->db->insert('kode_temuan',$data);
	}
	
	// Edit 
	public function edit ($data,$id_temu) {
		$this->db->where('id_temu',$id_temu);
		$this->db->update('kode_temuan',$data);
	}
	
	// Delete
	public function delete ($data){
		$this->db->where('id_temu',$data['id_temu']);
		$this->db->delete('kode_temuan',$data);
	}
}