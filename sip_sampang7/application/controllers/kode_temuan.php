<?php
class kode_temuan extends CI_Controller{
    
    var $folder =   "kode_temuan";
    var $tables =   "kode_temuan";
    var $pk     =   "id_temu";
    var $title  =   "Library Kode Temuan";
    function __construct() {
        parent::__construct();
    }
    
    function index()
    {
      
        $query  =   "SELECT * FROM kode_temuan";
        $data['record']=  $this->db->query($query)->result();
		$data['desc']="";
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/list',$data);   

    }
	   
    
}
