<?php
class surat_tugas_2 extends CI_Controller{
    
    var $folder =   "surat_tugas_2";
    var $tables =   "surat_tugas_2";
    var $pk     =   "id_st";
    var $title  =   "ST2";
    function __construct() {
        parent::__construct();
    }
  
	
		
	function index()
    {       
		
		$query  =  "SELECT * FROM surat_tugas_2 ";	
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/view',$data);   
    }
	
    function post()
    {
        if(isset($_POST['submit']))
        {
            $no_st 			=   $this->input->post('no_st');
            $nip 				=   $this->input->post('nip');
          
            $data   				=   array('no_st'=>$no_st,'nip'=>$nip);
           
            $this->db->insert($this->tables,$data);
            redirect($this->uri->segment(1));
        }
        else
        {
            $data['title']=  $this->title;
            $this->template->load('template', $this->folder.'/post',$data);
        }
    }
	
	function pickPegawai()
    {       
		
		$query  =  "SELECT * FROM surat_tugas_2 ";	
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/pickPegawai',$data);   
    }
   
}
