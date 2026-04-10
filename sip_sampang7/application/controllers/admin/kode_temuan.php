<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kode_temuan extends CI_Controller 
{
	
	var $folder =   "admin/kode_temuan";
    var $tables =   "kode_temuan";
    var $pk     =   "id_temu";
    var $title  =   "Kode Temuan Permenpan 41 Tahun 2011";
	
	// Load database
	
	public function __construct() {
		parent::__construct();
		$this->load->model('kode_temuan_model');
	}
	
	public function index() 
	{
		$kode_temuan = $this->kode_temuan_model->listing();
		$data = array('kode_temuan'	=> $kode_temuan);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/list',$data);
	}
	
	public function tambah() 
	{
	
		$valid = $this->form_validation;
	
		$valid->set_rules('kode','Kode Temuan','required', array( 'required' => 'Kode Temuan harus diisi'));
		$valid->set_rules('ket','Keterangan','required', array( 'required' => 'Keterangan harus diisi'));
		$valid->set_rules('alternatif','Alternatif Kode Rekomendasi','required', array( 'required' => 'Alternatif Kode Rekomendasi harus diisi'));
		   	
		if($valid->run()===FALSE) {
		// End validasi
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/tambah',$data);
		// masuk database
		}else{
			$i = $this->input;
			$data = array('kode'				=> $i->post('kode'),
						  'ket'					=> $i->post('ket'),
						  'alternatif'			=> $i->post('alternatif')
						);
			$this->kode_temuan_model->tambah($data);
			$this->session->set_flashdata('sukses','Kode Temuan telah ditambah');
			redirect(base_url('admin/kode_temuan'));
		}
	}
	
	public function edit($id_temu) 
	{
		$kode_temuan = $this->kode_temuan_model->detail($id_temu);
		
		$valid = $this->form_validation;
		$valid->set_rules('kode','Kode Temuan','required', array( 'required' => 'Kode temuan harus diisi'));
		$valid->set_rules('ket','Keterangan','required', array( 'required' => 'Keterangan harus diisi'));
		$valid->set_rules('alternatif','Alternatif Kode Rekomendasi','required', array( 'required' => 'Alternatif Kode Rekomendasi harus diisi'));
		
		if($valid->run()===FALSE) {
		
		$data = array( 'kode_temuan'		=> $kode_temuan);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/edit',$data);
		
		}else{
			$i = $this->input;
			$data = array('kode'				=> $i->post ('kode'),
						  'ket'					=> $i->post('ket'),
						  'alternatif'			=> $i->post('alternatif')
			);
			$this->kode_temuan_model->edit($data,$id_temu);
			$this->session->set_flashdata('sukses','Kode Temuan telah diedit');
			redirect(base_url('admin/kode_temuan'));
		}
	}
	
	public function delete($id_temu) {
		$data = array('id_temu'=> $id_temu);
		$this->kode_temuan_model->delete($data);
		$this->session->set_flashdata('sukses','Data Kode Temuan telah dihapus');
		redirect (base_url('admin/kode_temuan'));
	}
}