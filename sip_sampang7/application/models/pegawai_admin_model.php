<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pegawai_admin_model extends CI_Model {
	
	// Load database
	public function __construct() {
		parent::__construct();
		$this->load->database();
	}
	
	//Listing
	public function listing() {
		$this->db->select('pegawai.*, level.nama_level');
		$this->db->from('pegawai');
		$level = array('1');
		$this->db->where_not_in('level', $level);
		
		
		// Join
		$this->db->join('level','level.id_level = pegawai.level', 'LEFT');
	
		// End join
		$this->db->order_by('id_pegawai','DESC');
		$query = $this->db->get();
		return $query->result();
	}
	
	
	// detail perpegawai
	public function detail($id_pegawai){
		$query = $this->db->get_where('pegawai',array('id_pegawai'  => $id_pegawai));
		return $query->row();
	}
	
	// Tambah
	public function tambah ($data) {
		$this->db->insert('pegawai',$data);
	}
	
	// Edit 
	public function edit ($data) {
		$this->db->where('id_pegawai',$data['id_pegawai']);
		$this->db->update('pegawai',$data);
	}
	
	// Delete
	public function delete ($data){
		$this->db->where('id_pegawai',$data['id_pegawai']);
		$this->db->delete('pegawai',$data);
	}
}