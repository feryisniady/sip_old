<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pegawai extends CI_Controller {
	
	var $folder =   "pegawai";
    var $tables =   "pegawai";
    var $pk     =   "id_pegawai";
    var $title  =   "Pegawai";
	// Load database
	public function __construct(){
		parent::__construct();
		$this->load->model('pegawai_model');
		$this->load->model('level_model');
		$this->load->model('jabatan_pegawai_model');
		$this->load->model('mst_unit_kerja_model');
	}
	
	// Index
	public function index() 
	{
		$pegawai = $this->pegawai_model->listing();
		$data = array('pegawai'	=> $pegawai);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/list',$data);
	}
	
	public function tambah() 
	{
		$level				= $this->level_model->listing();
		$jabatan_pegawai	= $this->jabatan_pegawai_model->listing();
		$unit_kerja			= $this->mst_unit_kerja_model->listing();
		
		
		// Validasi
		$v = $this->form_validation;	
		$v->set_rules('nip','NIP Pegawai','required|is_unique[pegawai.nip]',
			array(	'required'		=> 'NIP Pegawai harus diisi',
					'is_unique'		=> 'NIP Pegawai: <strong>'.$this->input->post('nip').
									   '</strong> sudah ada. Buat NIP yang berbeda'));
		$v->set_rules('nama','Nama Pegawai','required', array('required'=> 'Nama Pegawai harus diisi'));
		$v->set_rules('gelar_depan','Gelar Depan','', array('required'=> 'Gelar Depan harus diisi'));
		$v->set_rules('gelar_belakang','Gelar Belakang','', array('required'=> 'Gelar Belakang harus diisi'));
		$v->set_rules('golongan','Golongan','', array('required'=> 'Golongan harus diisi'));
		$v->set_rules('unit','Unit Kerja','required', array('required'=> 'Unit Kerja harus diisi'));
		$v->set_rules('jabatan_pegawai','Jabatan Pegawai','required', array('required'=> 'Jabatan Pegawai harus diisi'));
		$v->set_rules('bagian','Bagian','required', array('required'=> 'Bagian harus diisi'));
		$v->set_rules('password','Password','required', array('required'=> 'Password harus diisi'));
		$v->set_rules('level','Level','required', array('required'=> 'Level harus diisi'));
		$v->set_rules('status','Status','required', array('required'=> 'Status harus diisi'));
		$v->set_rules('tempat_lahir','Tempat Lahir');
		$v->set_rules('tanggal_lahir','Tanggal Lahir');
		$v->set_rules('alamat','Alamat');
		$v->set_rules('agama','Agama');
		$v->set_rules('golongan_darah','Golongan Darah','required', array('required'=> 'Golongan Darah harus diisi'));
		$v->set_rules('status_pernikahan','Status Pernikahan','required', array('required'=> 'Status Pernikahan harus diisi'));
		$v->set_rules('no_telp','Nomor Telp');
		$v->set_rules('nik','NIK');
		$v->set_rules('npwp','NPWP');
		
		if($v->run()) {
			$config['upload_path'] 		= './assets/upload/image/';
			$config['allowed_types'] 	= 'gif|jpg|png|svg';
			$config['max_size']			= '12000'; // KB	
			$this->load->library('upload', $config);
			if(! $this->upload->do_upload('gambar')) {
		// End validasi
		
		$data = array(	'level'	=> $level, 'jabatan_pegawai' => $jabatan_pegawai,'unit_kerja' => $unit_kerja,
					'error'=> $this->upload->display_errors()
		);
		
		$this->template->load('template', $this->folder.'/tambah',$data);
		// Masuk database
		}else{
			$upload_data				= array('uploads' =>$this->upload->data());
			$config['image_library']	= 'gd2';
			$config['source_image'] 	= './assets/upload/image/'.$upload_data['uploads']['file_name']; 
			$config['new_image'] 		= './assets/upload/image/thumbs/';
			$config['create_thumb'] 	= TRUE;
			$config['quality'] 			= "100%";
			$config['maintain_ratio'] 	= TRUE;
			$config['width'] 			= 360; // Pixel
			$config['height'] 			= 200; // Pixel
			$config['x_axis'] 			= 0;
			$config['y_axis'] 			= 0;
			$config['thumb_marker'] 	= '';
			$this->load->library('image_lib', $config);
			$this->image_lib->resize();
			
			// Proses ke database
			$i = $this->input;
			$data = array(	'nip'					=> $i->post('nip'),
							'nama'					=> $i->post('nama'),
							'gelar_depan'			=> $i->post('gelar_depan'),
							'gelar_belakang'		=> $i->post('gelar_belakang'),
							'golongan'				=> $i->post('golongan'),
							'jabatan_pegawai'		=> $i->post('jabatan_pegawai'),
							'unit'					=> $i->post('unit'),
							'password' 				=> md5($i->post('password')),
							'bagian'				=> $i->post('bagian'),
							'level'					=> $i->post('level'),
							'status'				=> $i->post('status'),
							'tempat_lahir'			=> $i->post('tempat_lahir'),
							'tanggal_lahir'			=> $i->post('tanggal_lahir'),
							'alamat'				=> $i->post('alamat'),
							'agama'					=> $i->post('agama'),
							'golongan_darah'		=> $i->post('golongan_darah'),
							'status_pernikahan'		=> $i->post('status_pernikahan'),
							'no_telp'				=> $i->post('no_telp'),
							'nik'					=> $i->post('nik'),
							'npwp'					=> $i->post('npwp'),
							'gambar'				=> $upload_data['uploads']['file_name']
							);
							
			$this->pegawai_model->tambah($data);
			
			$this->session->set_flashdata('sukses','Pegawai telah ditambah');
			
			$data = array('level'=> $level,'jabatan_pegawai'=> $jabatan_pegawai, 'unit_kerja'=> $unit_kerja);
			$data['title']=  $this->title;
			redirect(base_url('pegawai'));
		}}
		// End masuk database
		$data = array('level'=> $level,'jabatan_pegawai'=> $jabatan_pegawai, 'unit_kerja'=> $unit_kerja);
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/tambah',$data);
	}
	
	// Edit
	public function edit($id_pegawai) {
		$pegawai			= $this->pegawai_model->detail($id_pegawai);
		$level				= $this->level_model->listing();
		$jabatan_pegawai	= $this->jabatan_pegawai_model->listing();
		$unit_kerja			= $this->mst_unit_kerja_model->listing();
		
		// Validasi
		$v = $this->form_validation;

		$v->set_rules('nip','NIP Pegawai','required', array('required'=> 'NIP Pegawai harus diisi'));
		$v->set_rules('nama','Nama Pegawai','required', array('required'=> 'Nama Pegawai harus diisi'));
		$v->set_rules('gelar_depan','Gelar Depan','', array('required'=> 'Gelar Depan harus diisi'));
		$v->set_rules('gelar_belakang','Gelar Belakang','', array('required'=> 'Gelar Belakang harus diisi'));
		$v->set_rules('golongan','Golongan','', array('required'=> 'Golongan harus diisi'));
		$v->set_rules('unit','Unit Kerja','required', array('required'=> 'Unit Kerja harus diisi'));
		$v->set_rules('jabatan_pegawai','Jabatan Pegawai','required', array('required'=> 'Jabatan Pegawai harus diisi'));
		$v->set_rules('bagian','Bagian','required', array('required'=> 'Bagian harus diisi'));
		$v->set_rules('level','Level','required', array('required'=> 'Level harus diisi'));
		$v->set_rules('status','Status','required', array('required'=> 'Status harus diisi'));
		$v->set_rules('tempat_lahir','Tempat Lahir');
		$v->set_rules('tanggal_lahir','Tanggal Lahir');
		$v->set_rules('alamat','Alamat');
		$v->set_rules('agama','Agama');
		$v->set_rules('golongan_darah','Golongan Darah','required', array('required'=> 'Golongan Darah harus diisi'));
		$v->set_rules('status_pernikahan','Status Pernikahan','required', array('required'=> 'Status Pernikahan harus diisi'));
		$v->set_rules('no_telp','Nomor Telp');
		$v->set_rules('nik','NIK');
		$v->set_rules('npwp','NPWP');
		
		if($v->run()) {
			if(!empty($_FILES['gambar']['name'])) {
			$config['upload_path'] 		= './assets/upload/image/';
			$config['allowed_types'] 	= 'gif|jpg|png|svg';
			$config['max_size']			= '12000'; // KB	
			$this->load->library('upload', $config);
			if(! $this->upload->do_upload('gambar')) {
		// End validasi
		$data = array( 	'pegawai'	=> $pegawai, 'level'=> $level, 'jabatan_pegawai'=> $jabatan_pegawai, 'unit_kerja'=> $unit_kerja,
						'error'		=> $this->upload->display_errors(),
						'isi'		=> 'pegawai/edit');
						
			$this->template->load('template', $this->folder.'/edit',$data);
		// Masuk database
		}else{
			$upload_data				= array('uploads' =>$this->upload->data());
			// Image Editor
			$config['image_library']	= 'gd2';
			$config['source_image'] 	= './assets/upload/image/'.$upload_data['uploads']['file_name']; 
			$config['new_image'] 		= './assets/upload/image/thumbs/';
			$config['create_thumb'] 	= TRUE;
			$config['quality'] 			= "100%";
			$config['maintain_ratio'] 	= TRUE;
			$config['width'] 			= 360; // Pixel
			$config['height'] 			= 200; // Pixel
			$config['x_axis'] 			= 0;
			$config['y_axis'] 			= 0;
			$config['thumb_marker'] 	= '';
			$this->load->library('image_lib', $config);
			$this->image_lib->resize();
			
			// Proses ke database
			$i = $this->input;				
			$data = array(	'id_pegawai'			=> $id_pegawai,
							'nip'					=> $i->post('nip'),
							'nama'					=> $i->post('nama'),
							'gelar_depan'			=> $i->post('gelar_depan'),
							'gelar_belakang'		=> $i->post('gelar_belakang'),
							'golongan'				=> $i->post('golongan'),
							'jabatan_pegawai'		=> $i->post('jabatan_pegawai'),
							'unit'					=> $i->post('unit'),
							'bagian'				=> $i->post('bagian'),
							'level'					=> $i->post('level'),
							'status'				=> $i->post('status'),
							'tempat_lahir'			=> $i->post('tempat_lahir'),
							'tanggal_lahir'			=> $i->post('tanggal_lahir'),
							'alamat'				=> $i->post('alamat'),
							'agama'					=> $i->post('agama'),
							'golongan_darah'		=> $i->post('golongan_darah'),
							'status_pernikahan'		=> $i->post('status_pernikahan'),
							'no_telp'				=> $i->post('no_telp'),
							'nik'					=> $i->post('nik'),
							'npwp'					=> $i->post('npwp'),
							'gambar'				=> $upload_data['uploads']['file_name']
							);
							
					
			$this->pegawai_model->edit($data);
			$this->session->set_flashdata('sukses','Pegawai telah diedit');
			redirect(base_url('pegawai'));
		}}else{
			// Proses ke database
			$i = $this->input;
			$data = array(	
							'id_pegawai'			=> $id_pegawai,
							'nip'					=> $i->post('nip'),
							'nama'					=> $i->post('nama'),
							'gelar_depan'			=> $i->post('gelar_depan'),
							'gelar_belakang'		=> $i->post('gelar_belakang'),
							'golongan'				=> $i->post('golongan'),
							'jabatan_pegawai'		=> $i->post('jabatan_pegawai'),
							'unit'					=> $i->post('unit'),
							'bagian'				=> $i->post('bagian'),
							'level'					=> $i->post('level'),
							'status'				=> $i->post('status'),
							'tempat_lahir'			=> $i->post('tempat_lahir'),
							'tanggal_lahir'			=> $i->post('tanggal_lahir'),
							'alamat'				=> $i->post('alamat'),
							'agama'					=> $i->post('agama'),
							'golongan_darah'		=> $i->post('golongan_darah'),
							'status_pernikahan'		=> $i->post('status_pernikahan'),
							'no_telp'				=> $i->post('no_telp'),
							'nik'					=> $i->post('nik'),
							'npwp'					=> $i->post('npwp'),
							);
							
			$this->pegawai_model->edit($data);
			$this->session->set_flashdata('sukses','Pegawai telah diedit');
			redirect(base_url('pegawai'));
		}}
		// End masuk database
		$data = array(	'pegawai'	=> $pegawai, 'level'=> $level, 'jabatan_pegawai'=> $jabatan_pegawai, 'unit_kerja'=> $unit_kerja); 
		$data['title']=  $this->title;
		$this->template->load('template', $this->folder.'/edit',$data);
	}

	// Delete
	public function delete($id_pegawai) {
		$data = array('id_pegawai'	=> $id_pegawai);
		$this->pegawai_model->delete($data);
		$this->session->set_flashdata('sukses','Data telah didelete');
		redirect(base_url('pegawai'));
	}
	
	
	public function cetak() 
	{
		
		$this->load->library('pdfgenerator');
		
		$pegawai = $this->pegawai_model->listing();
		$data = array('pegawai'	=> $pegawai);
		
		$html = $this->load->view('pegawai/cetak', $data, true);
		$filename = 'PKPT'.time();
		$this->pdfgenerator->generate($html, $filename, true, 'A4', 'portrait');
	
	}

	
	
	function profile()
    {
        $id=  $this->session->userdata('id_pegawai');
        if(isset($_POST['submit']))
        {
            $nama=  $this->input->post('nama');
            $nip=  $this->input->post('nip');
            $password=  $this->input->post('password');
            $data    =  array('nama'=>$nama,'nip'=>$nip,'password'=>  md5($password));
            $this->mcrud->update($this->tables,$data, $this->pk,$id);
            redirect('dashboard');
        }
        else
        {
            $data['title']=  $this->title;
            $data['r']   =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();
            $this->template->load('template', $this->folder.'/profile',$data);
        }
    }
	

	function teman_kerja()
		{
		
		$query  =  "SELECT * FROM pegawai  ";
	
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
        $data['title']=  $this->title;
       
		$this->load->view('pegawai/teman_kerja',$data);
       
		}	
	
	
	
}