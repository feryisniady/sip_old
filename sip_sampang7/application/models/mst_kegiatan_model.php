<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mst_kegiatan_model extends CI_Model {
	
	// Load database
	public function __construct() {
		parent::__construct();
		$this->load->database();
	}
	
	public function listing() {
		$this->db->select('mst_kegiatan.*, ');
		$this->db->from('mst_kegiatan');
		
		$this->db->order_by('id_kegiatan','ASC');
		$query = $this->db->get();
		return $query->result();
	}
	
	public function detail($id_kegiatan){
		$query = $this->db->get_where('mst_kegiatan',array('id_kegiatan'  => $id_kegiatan));
		return $query->row();
	}
	
	public function tambah ($data) {
		$this->db->insert('mst_kegiatan',$data);
	}
	 
	public function edit ($data,$id_kegiatan) {
		$this->db->where('id_kegiatan',$id_kegiatan);
		$this->db->update('mst_kegiatan',$data);
	}
	
	public function delete ($data){
		$this->db->where('id_kegiatan',$data['id_kegiatan']);
		$this->db->delete('mst_kegiatan',$data);
	}
}