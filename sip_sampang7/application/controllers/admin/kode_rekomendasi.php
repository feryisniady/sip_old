<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kode_rekomendasi extends CI_Controller 
{
	
	var $folder =   "admin/kode_rekomendasi";
    var $tables =   "kode_rekomendasi";
    var $pk     =   "id_rekomen";
    var $title  =   "Kode Rekomendasi Permenpan 41 Tahun 2011";
	
	// Load database
	
	public function __construct() {
		parent::__construct();
		$this->load->model('kode_rekomendasi_model');
	}
	
	public function index() 
	{
		$kode_rekomendasi = $this->kode_rekomendasi_model->listing();
		$data = array('kode_rekomendasi'	=> $kode_rekomendasi);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/list',$data);
	}
	
	public function tambah() 
	{
		$valid = $this->form_validation;
	
		$valid->set_rules('kode','Kode Rekomendasi','required', array( 'required' => 'Kode Rekomendasi harus diisi'));
		$valid->set_rules('ket','Keterangan','required', array( 'required' => 'Keterangan harus diisi'));
		   	
		if($valid->run()===FALSE) {
		// End validasi
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/tambah',$data);
		// masuk database
		}else{
			$i = $this->input;
			$data = array('kode'=> $i->post('kode'),'ket'=> $i->post('ket'));
			$this->kode_rekomendasi_model->tambah($data);
			$this->session->set_flashdata('sukses','Kode Rekomendasi telah ditambah');
			redirect(base_url('admin/kode_rekomendasi'));
		}
	}
	
	public function edit($id_rekomen) 
	{
		$kode_rekomendasi = $this->kode_rekomendasi_model->detail($id_rekomen);
		
		$valid = $this->form_validation;
		$valid->set_rules('kode','Kode Rekomendasi','required', array( 'required' => 'Kode Rekomendasi harus diisi'));
		$valid->set_rules('ket','Keterangan','required', array( 'required' => 'Keterangan harus diisi'));

		
		if($valid->run()===FALSE) {
		
		$data = array( 'kode_rekomendasi'=> $kode_rekomendasi);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/edit',$data);
		
		}else{
			$i = $this->input;
			$data = array('kode'=> $i->post ('kode'),'ket'=> $i->post('ket') );
			$this->kode_rekomendasi_model->edit($data,$id_rekomen);
			$this->session->set_flashdata('sukses','Kode Rekomendasi telah diedit');
			redirect(base_url('admin/kode_rekomendasi'));
		}
	}
	
	public function delete($id_rekomen) {
		$data = array('id_rekomen'=> $id_rekomen);
		$this->kode_rekomendasi_model->delete($data);
		$this->session->set_flashdata('sukses','Data Kode Rekomendasi telah dihapus');
		redirect (base_url('admin/kode_rekomendasi'));
	}
}