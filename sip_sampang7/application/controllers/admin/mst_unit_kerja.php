<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mst_unit_kerja extends CI_Controller 
{
	
	var $folder =   "admin/mst_unit_kerja";
    var $tables =   "unit_kerja";
    var $pk     =   "id_unit_kerja";
    var $title  =   "Unit Kerja Inspektorat";
	
	// Load database
	
	public function __construct() {
		parent::__construct();
		$this->load->model('mst_unit_kerja_model');
	}
	
	public function index() 
	{
		$mst_unit_kerja = $this->mst_unit_kerja_model->listing();
		$data = array('mst_unit_kerja'	=> $mst_unit_kerja);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/list',$data);
	}
	
	public function tambah() 
	{
	
		$valid = $this->form_validation;
		$valid->set_rules('nama_unit_kerja','Unit Kerja','required', array( 'required' => 'Unit Kerja harus diisi'));
		   	
		if($valid->run()===FALSE) {
		// End validasi
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/tambah',$data);
		// masuk database
		}else{
			$i = $this->input;
			$data = array('nama_unit_kerja'	=> $i->post('nama_unit_kerja'));
			$this->mst_unit_kerja_model->tambah($data);
			$this->session->set_flashdata('sukses','Unit Kerja telah ditambah');
			redirect(base_url('admin/mst_unit_kerja'));
		}
	}
	
	public function edit($id_mst_unit_kerja) 
	{
		$mst_unit_kerja = $this->mst_unit_kerja_model->detail($id_mst_unit_kerja);
		
		$valid = $this->form_validation;
		$valid->set_rules('nama_unit_kerja','Nama Unit Kerja','required', array( 'required' => 'Nama Unit Kerja harus diisi'));
		
		if($valid->run()===FALSE) {
		
		$data = array( 'mst_unit_kerja'	=> $mst_unit_kerja);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/edit',$data);
		
		}else{
			$i = $this->input;
			$data = array('nama_unit_kerja'=> $i->post ('nama_unit_kerja'));
			$this->mst_unit_kerja_model->edit($data,$id_mst_unit_kerja);
			$this->session->set_flashdata('sukses','Unit Kerja telah diedit');
			redirect(base_url('admin/mst_unit_kerja'));
		}
	}
	
	public function delete($id_mst_unit_kerja) {
		$data = array('id_mst_unit_kerja'=> $id_mst_unit_kerja);
		$this->mst_unit_kerja_model->delete($data);
		$this->session->set_flashdata('sukses','Data Unit Kerja telah dihapus');
		redirect (base_url('admin/mst_unit_kerja'));
	}
}