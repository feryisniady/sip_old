<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jabatan_pegawai_model extends CI_Model {
	
	// Load database
	public function __construct() {
		parent::__construct();
		$this->load->database();
	}
	
	//Listing
	
	public function listing() {
		$this->db->select('jabatan_pegawai.*, mst_unit_kerja.nama_unit_kerja');
		$this->db->from('jabatan_pegawai');
		// Join
		$this->db->join('mst_unit_kerja','mst_unit_kerja.id_mst_unit_kerja = jabatan_pegawai.id_mst_unit_kerja', 'LEFT');
		
		
		// End join
		$this->db->order_by('id_jabatan_pegawai','ASC');
		$query = $this->db->get();
		return $query->result();
	}
	
	// detail 
	public function detail($id_jabatan_pegawai){
		$query = $this->db->get_where('jabatan_pegawai',array('id_jabatan_pegawai'  => $id_jabatan_pegawai));
		return $query->row();
	}
	
	// Tambah
	public function tambah ($data) {
		$this->db->insert('jabatan_pegawai',$data);
	}
	
	// Edit 
	public function edit ($data,$id_jabatan_pegawai) {
		$this->db->where('id_jabatan_pegawai',$id_jabatan_pegawai);
		$this->db->update('jabatan_pegawai',$data);
	}
	
	// Delete
	public function delete ($data){
		$this->db->where('id_jabatan_pegawai',$data['id_jabatan_pegawai']);
		$this->db->delete('jabatan_pegawai',$data);
	}
}