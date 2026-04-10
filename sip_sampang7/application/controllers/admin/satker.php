<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Satker extends CI_Controller 
{
	
	var $folder =   "admin/satker";
    var $tables =   "satker";
    var $pk     =   "id_satker";
    var $title  =   "Satker Auditi";
	
	// Load database
	
	public function __construct() {
		parent::__construct();
		$this->load->model('satker_model');
	}
	
	public function index() 
	{
		$satker = $this->satker_model->listing();
		$data = array('satker'	=> $satker);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/list',$data);
	}
	
	public function tambah() 
	{
	
		$valid = $this->form_validation;
	
		$valid->set_rules('nama_satker','Nama Satker Auditi', array( 'required' => 'Kode Temuan harus diisi'));
		$valid->set_rules('binaan','Inspektorat Pembina','required', array( 'required' => 'Inspektorat Pembina harus diisi'));
		$valid->set_rules('alamat_auditi','Alamat','required', array( 'required' => 'Alamat harus diisi'));
		   	
		if($valid->run()===FALSE) {
		// End validasi
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/tambah',$data);
		// masuk database
		}else{
			$i = $this->input;
			$data = array('nama_satker'				=> $i->post('nama_satker'),
						  'binaan'					=> $i->post('binaan'),
						  'alamat_auditi'			=> $i->post('alamat_auditi')
						);
			$this->satker_model->tambah($data);
			$this->session->set_flashdata('sukses','Satker Auditi telah ditambah');
			redirect(base_url('admin/satker'));
		}
	}
	
	public function edit($id_satker) 
	{
		$satker = $this->satker_model->detail($id_satker);
		
		$valid = $this->form_validation;
		$valid->set_rules('nama_satker','Nama Satker Auditi', array( 'required' => 'Satker Auditi harus diisi'));
		$valid->set_rules('binaan','Inspektorat Pembina','required', array( 'required' => 'Inspektorat Pembina harus diisi'));
		$valid->set_rules('alamat_auditi','Alamat','required', array( 'required' => 'Alamat harus diisi'));
		
		
		if($valid->run()===FALSE) {
		
		$data = array( 'satker'	=> $satker);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/edit',$data);
		
		}else{
			$i = $this->input;
			$data = array('nama_satker'				=> $i->post('nama_satker'),
						  'binaan'					=> $i->post('binaan'),
						  'alamat_auditi'			=> $i->post('alamat_auditi')
						);
			$this->satker_model->edit($data,$id_satker);
			$this->session->set_flashdata('sukses','Satker Auditi telah diedit');
			redirect(base_url('admin/satker'));
		}
	}
	
	public function delete($id_satker) {
		$data = array('id_satker'=> $id_satker);
		$this->satker_model->delete($data);
		$this->session->set_flashdata('sukses','Data Satker Auditi telah dihapus');
		redirect (base_url('admin/satker'));
	}
}