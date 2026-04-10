<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mst_kegiatan extends CI_Controller 
{
	
	var $folder =   "admin/mst_kegiatan";
    var $tables =   "mst_kegiatan";
    var $pk     =   "id_kegiatan";
    var $title  =   "Master Kegiatan";
	
	// Load database
	
	public function __construct() {
		parent::__construct();
		$this->load->model('mst_kegiatan_model');
	}
	
	// Index
	public function index() 
	{
		$mst_kegiatan = $this->mst_kegiatan_model->listing();
		$data = array('mst_kegiatan'	=> $mst_kegiatan);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/list',$data);
	}
	
	// Tambah
	public function tambah() {
		
		// Validasi
		$valid = $this->form_validation;
		$valid->set_rules('jenis','Jenis Kegiatan','required', array( 'required' => 'Jenis Kegiatan harus diisi'));					   
		
		if($valid->run()===FALSE) {
		// End validasi
		
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/tambah',$data);
		// masuk database
		}else{
			$i = $this->input;
			$data = array( 	'jenis'	=> $i->post('jenis'));
			
			$this->mst_kegiatan_model->tambah($data);
			$this->session->set_flashdata('sukses','Jenis Kegiatan telah ditambah');
			
			redirect(base_url('admin/mst_kegiatan'));
		}
	}
	
	public function edit($id_kegiatan) {
		$mst_kegiatan = $this->mst_kegiatan_model->detail($id_kegiatan);
		
		$valid = $this->form_validation;
		$valid->set_rules('jenis','Jenis Kegiatan','required', array( 'required' => 'Jenis Kegiatan harus diisi'));
	
		if($valid->run()===FALSE) {
		// End validasi
		
		$data = array( 'mst_kegiatan'	=> $mst_kegiatan);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/edit',$data);
		// masuk database
		}else{
			$i = $this->input;
			$data = array( 'jenis'	=> $i->post('jenis'));
			$this->mst_kegiatan_model->edit($data,$id_kegiatan);
			$this->session->set_flashdata('sukses','Jenis Kegiatan telah diedit');
			redirect(base_url('admin/mst_kegiatan'));
		}
	}
	
	// Delete 
	public function delete($id_kegiatan) {
		$data = array('id_kegiatan'=> $id_kegiatan);
		$this->mst_kegiatan_model->delete($data);
		$this->session->set_flashdata('sukses','Data Jenis Kegiatan telah dihapus');
		redirect (base_url('admin/mst_kegiatan'));
	}
}