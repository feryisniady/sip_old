<?php

class monitoring extends CI_Controller{

	var $folder =   "monitoring";
	var $title  =   "Surat Tugas Pegawai";

	function __construct() {

		parent::__construct();
		$this->load->model('q_fery_model', 'qfery');

	}

	public function index()

	{ 
		$q 	= "SELECT * FROM `st` WHERE NOT EXISTS (SELECT * FROM `kartu_penugasan` WHERE kartu_penugasan.`id_st` = st.`id_st`)";
		$data = [

			'title' => "Dashboard",
			'data'	=>  $this->db->query($q)->result_array()
		];

		$this->load->view('monitoring/data',$data);
        // $this->template->load('template', $this->folder.'/data',$data);   

	}




}

