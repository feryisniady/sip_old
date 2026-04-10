<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Detail_pkpt_model extends CI_Model {
	
	// Load database
	public function __construct() {
		parent::__construct();
		$this->load->database();
	}
	
	public function listing() {
		$this->db->select('calendar_events.*, satker.nama_satker');
		$this->db->from('calendar_events');
		// Join
		$this->db->join('satker','satker.id_satker = calendar_events.tujuan', 'LEFT');
		
		
		// End join
		$this->db->order_by('ID','ASC');
		$query = $this->db->get();
		return $query->result();
	}
	
	// detail
	public function detail($ID){
		$query = $this->db->get_where('calendar_events',array('ID'  => $ID));
		return $query->row();
	}
	
	// Tambah
	public function tambah ($data) {
		$this->db->insert('calendar_events',$data);
	}
	
	// Edit 
	public function edit ($data,$ID) {
		$this->db->where('ID',$ID);
		$this->db->update('calendar_events',$data);
	}
	
	// Delete
	public function delete ($data){
		$this->db->where('ID',$data['ID']);
		$this->db->delete('calendar_events',$data);
	}
}