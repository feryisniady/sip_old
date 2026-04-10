<?php
class dashboard extends CI_Controller{
	
	var $folder =   "grafik";
    var $tables =   "simpulan_ketua";
    var $pk     =   "id_simpulan_ketua";
    var $title  =   "Tren Jumlah Temuan";



   function __construct() {
        parent::__construct();
	   $this->load->model('mread');
    }
            
    function index()
    {	
	   $data['report'] = $this->mread->report();
        $this->template->load('template', 'dashboard',$data);
    }
}