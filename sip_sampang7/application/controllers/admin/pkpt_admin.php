<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pkpt_admin extends CI_Controller 
{
	
	var $folder =   "admin/pkpt_admin";
    var $tables =   "pkpt";
    var $pk     =   "id_pkpt";
    var $title  =   "PKPT";
	
	// Load database
	
	public function __construct() {
		parent::__construct();
		$this->load->model('pkpt_admin_model');
	}
	
	public function index() 
	{
		$pkpt_admin = $this->pkpt_admin_model->listing();
		$data = array('pkpt_admin'	=> $pkpt_admin);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/list',$data);
	}
	
	public function tambah() 
	{
	
		$valid = $this->form_validation;
	
		$valid->set_rules('tahun','Tahun', array( 'required' => 'Tahun harus diisi'));
		$valid->set_rules('tgl_pkpt','Tanggal PKPT','required', array( 'required' => 'Tanggal PKPT harus diisi'));
		$valid->set_rules('no_pkpt','Nomor PKPT','required', array( 'required' => 'Nomor PKPT harus diisi'));
		   	
		if($valid->run()===FALSE) {
		// End validasi
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/tambah',$data);
		// masuk database
		}else{
			$i = $this->input;
			$data = array('tahun'				=> $i->post('tahun'),
						  'tgl_pkpt'			=> $i->post('tgl_pkpt'),
						  'no_pkpt'				=> $i->post('no_pkpt')
						);
			$this->pkpt_admin_model->tambah($data);
			$this->session->set_flashdata('sukses','PKPT telah ditambah');
			redirect(base_url('admin/pkpt_admin'));
		}
	}
	
	public function edit($id_pkpt) 
	{
		$pkpt_admin = $this->pkpt_admin_model->detail($id_pkpt);
		$valid = $this->form_validation;
		$valid->set_rules('tahun','Tahun', array( 'required' => 'Tahun harus diisi'));
		$valid->set_rules('tgl_pkpt','Tanggal PKPT','required', array( 'required' => 'Tanggal PKPT harus diisi'));
		$valid->set_rules('no_pkpt','Nomor PKPT','required', array( 'required' => 'Nomor PKPT harus diisi'));
		
		
		if($valid->run()===FALSE) {
		
		$data = array( 'pkpt_admin'	=> $pkpt_admin);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/edit',$data);
		
		}else{
			$i = $this->input;
			$data = array('tahun'				=> $i->post('tahun'),
						  'tgl_pkpt'			=> $i->post('tgl_pkpt'),
						  'no_pkpt'				=> $i->post('no_pkpt')
						);
			$this->pkpt_admin_model->edit($data,$id_pkpt);
			$this->session->set_flashdata('sukses','PKPT telah diedit');
			redirect(base_url('admin/pkpt_admin'));
		}
	}
	
	public function delete($id_pkpt) {
		$data = array('id_pkpt'=> $id_pkpt);
		$this->pkpt_admin_model->delete($data);
		$this->session->set_flashdata('sukses','Data PKPT telah dihapus');
		redirect (base_url('admin/pkpt_admin'));
	}
	public function view() 
	{
		$pkpt_admin = $this->pkpt_admin_model->listing();
		$data = array('pkpt_admin'	=> $pkpt_admin);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/view',$data);
	}
}