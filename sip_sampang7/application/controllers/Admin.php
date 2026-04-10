<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */


	public function __construct()
	{
		parent::__construct();
		$this->load->model('pegawai_admin_model');
		$this->load->model('level_model');
		$this->load->model('jabatan_pegawai_model');
		$this->load->model('mst_unit_kerja_model');
	}

	public function index()
	{
		$data['script'] = $this->load->view('admin/script/login', null, TRUE);
		$this->load->view('admin/template/head');
		$this->load->view('admin/login');
		$this->load->view('admin/template/script',$data);
	}

	public function logout()
    {
        // hancurkan semua sesi
        $this->session->sess_destroy();
        redirect(base_url('admin'));
    }

    public function login(){
    	$username=$this->input->post('username');
        $password=$this->input->post('password');
        $data=$this->m_login->doLogin($username,$password);
        echo json_encode($data);
    }
}
