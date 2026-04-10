<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jabatan_pegawai extends CI_Controller 
{
	
	var $folder =   "admin/jabatan_pegawai";
    var $tables =   "jabatan_pegawai";
    var $pk     =   "id_jabatan_pegawai";
    var $title  =   "Jabatan Pegawai";
	
	// Load database
	
	public function __construct() {
		parent::__construct();
		$this->load->model('jabatan_pegawai_model');
		$this->load->model('mst_unit_kerja_model');
	}
	
	public function index() 
	{
		$jabatan_pegawai = $this->jabatan_pegawai_model->listing();
		$data = array('jabatan_pegawai'	=> $jabatan_pegawai);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/list',$data);
	}
	
	public function tambah() 
	{
		$mst_unit_kerja	= $this->mst_unit_kerja_model->listing();
	
		$valid = $this->form_validation;
	
		$valid->set_rules('id_mst_unit_kerja','Unit Kerja','required', array( 'required' => 'Unit Kerja harus diisi'));
		$valid->set_rules('nama_jabatan','Jabatan Pegawai','required', array( 'required' => 'Jabatan Pegawai harus diisi'));
		   	
		if($valid->run()===FALSE) {
		// End validasi
		$data = array(	'mst_unit_kerja'	=> $mst_unit_kerja );
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/tambah',$data);
		// masuk database
		}else{
			$i = $this->input;
			$data = array('id_mst_unit_kerja'	=> $i->post('id_mst_unit_kerja'),'nama_jabatan'	=> $i->post('nama_jabatan'));
			$this->jabatan_pegawai_model->tambah($data);
			$this->session->set_flashdata('sukses','Jabatan Pegawai telah ditambah');
			$data = array('mst_unit_kerja'=> $mst_unit_kerja,);
			redirect(base_url('admin/jabatan_pegawai'));
		}
	}
	
	public function edit($id_jabatan_pegawai) 
	{
		$jabatan_pegawai = $this->jabatan_pegawai_model->detail($id_jabatan_pegawai);
		$mst_unit_kerja	= $this->mst_unit_kerja_model->listing();
		
		$valid = $this->form_validation;
		$valid->set_rules('id_mst_unit_kerja','Nama Unit Kerja','required', array( 'required' => 'Nama Unit Kerja harus diisi'));
		$valid->set_rules('nama_jabatan','Nama Jabatan Pegawai','required', array( 'required' => 'Nama Jabatan Pegawai harus diisi'));
		
		if($valid->run()===FALSE) {
		
		$data = array('mst_unit_kerja'=> $mst_unit_kerja,'jabatan_pegawai'=> $jabatan_pegawai);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/edit',$data);
		
		}else{
			$i = $this->input;
			$data = array('id_mst_unit_kerja'=> $i->post ('id_mst_unit_kerja'),'nama_jabatan'=> $i->post ('nama_jabatan'));
			$this->jabatan_pegawai_model->edit($data,$id_jabatan_pegawai);
			$this->session->set_flashdata('sukses','Jabatan Pegawai telah diedit');
			
			redirect(base_url('admin/jabatan_pegawai'));
		}
	}
	
	public function delete($id_jabatan_pegawai) {
		$data = array('id_jabatan_pegawai'=> $id_jabatan_pegawai);
		$this->jabatan_pegawai_model->delete($data);
		$this->session->set_flashdata('sukses','Data Jabatan Pegawai telah dihapus');
		redirect (base_url('admin/jabatan_pegawai'));
	}
}