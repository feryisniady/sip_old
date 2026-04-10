<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pkpt extends CI_Controller 
{
	
	var $folder =   "pkpt";
    var $tables =   "pkpt";
    var $pk     =   "id_pkpt";
    var $title  =   "PKPT";
	
	// Load database
	
	public function __construct() {
		parent::__construct();
		$this->load->model('pkpt_model');
	}
	
	public function index() 
	{
		$pkpt = $this->pkpt_model->listing();
		$data = array('pkpt'	=> $pkpt);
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
			$this->pkpt_model->tambah($data);
			$this->session->set_flashdata('sukses','PKPT telah ditambah');
			redirect(base_url('pkpt'));
		}
	}
	
	public function edit($id_pkpt) 
	{
		$pkpt = $this->pkpt_model->detail($id_pkpt);
		$valid = $this->form_validation;
		$valid->set_rules('tahun','Tahun', array( 'required' => 'Tahun harus diisi'));
		$valid->set_rules('tgl_pkpt','Tanggal PKPT','required', array( 'required' => 'Tanggal PKPT harus diisi'));
		$valid->set_rules('no_pkpt','Nomor PKPT','required', array( 'required' => 'Nomor PKPT harus diisi'));
		
		
		if($valid->run()===FALSE) {
		
		$data = array( 'pkpt'	=> $pkpt);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/edit',$data);
		
		}else{
			$i = $this->input;
			$data = array('tahun'				=> $i->post('tahun'),
						  'tgl_pkpt'			=> $i->post('tgl_pkpt'),
						  'no_pkpt'				=> $i->post('no_pkpt')
						);
			$this->pkpt_model->edit($data,$id_pkpt);
			$this->session->set_flashdata('sukses','PKPT telah diedit');
			redirect(base_url('pkpt'));
		}
	}
	
	public function delete($id_pkpt) {
		$data = array('id_pkpt'=> $id_pkpt);
		$this->pkpt_model->delete($data);
		$this->session->set_flashdata('sukses','Data PKPT telah dihapus');
		redirect (base_url('pkpt'));
	}
	public function view() 
	{
		$pkpt = $this->pkpt_model->listing();
		$data = array('pkpt'	=> $pkpt);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/view',$data);
	}
	
	
	function cetak1()
		{
		$id     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM pkpt WHERE id_pkpt=$id ";
					
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		
		$query2  =  "SELECT * FROM calendar_events WHERE id_pkpt='$id'  ORDER BY ID ";
        $data['CA']=  $this->db->query($query2)->result();
		
		
		
        $data['title']=  $this->title;
		$this->load->view('pkpt/cetak',$data);
		
		
       
		}	
		
	function cetak(){
        
		$this->load->library('pdfgenerator');
		 
		
		$id     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM pkpt WHERE id_pkpt=$id ";
					
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		
		$query2  =  "SELECT * FROM calendar_events WHERE id_pkpt='$id'  ORDER BY ID ";
        $data['CA']=  $this->db->query($query2)->result();
        $data['r']=  $this->db->query($query2)->row_array();
		 
		
			
		$html = $this->load->view('pkpt/cetak', $data, true);
		$filename = 'PKPT'.time();
		$this->pdfgenerator->generate($html, $filename, true, 'F4', 'landscape');
		
		
		
    }
	
	
}