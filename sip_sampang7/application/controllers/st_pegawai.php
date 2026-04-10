<?php
class st_pegawai extends CI_Controller{
 
    var $folder =   "st_pegawai";
    var $tables =   "st_pegawai";
    var $pk     =   "id_st_pegawai";
    var $title  =   "Surat Tugas Pegawai";
    function __construct() {
        parent::__construct();
    }
    
    function index()
    { 
		$id     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM st_pegawai WHERE id_st_pegawai= '$id'  ORDER BY id_st ";

        $data['record']=  $this->db->query($query)->result();
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/view',$data);   
    }
	
    function data()
    {
      
		$id     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM st_pegawai WHERE id_st='$id'  ORDER BY id_st_pegawai ";
        $data['record']=  $this->db->query($query)->result();
		
		
		$id     =  $this->uri->segment(3);
		$query2  =  "SELECT * FROM st WHERE id_st='$id' ";
		$data['y']         = $this->db->query($query2)->row_array();
		
		
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/data',$data);   

    }
	
	function edit()
    {
        if(isset($_POST['submit']))
        {
            $id_st  					=   $this->input->post('id_st');
            $nip  					=   $this->input->post('nip');
            $jabatan_st  			=   $this->input->post('jabatan_st');
            $id 	 				= 	$this->input->post('id');
            $data  					=   array('id_st'=>$id_st,'nip'=>$nip, 'jabatan_st'=>$jabatan_st,'post_time'=> date('Y-m-d'),'inputer'	=> $this->session->userdata('nip')  );
            $this->mcrud->update($this->tables,$data, $this->pk,$id);
      
			 redirect($this->uri->segment(1).'/data/'.$id_st);
        }
        else
        {
			
			
			$query = "SELECT nip,nama FROM pegawai";
			$data['peg']=  $this->db->query($query)->result_array();
			
			
            $data['title']=  $this->title;
            $id          =  $this->uri->segment(3);
            $data['r']   =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();
			
            $this->template->load('template', $this->folder.'/edit',$data);
        }
    }
	
	function post()
    {
        if(isset($_POST['submit']))
        {
			$id_st = $this->input->post('id_st');
            $nm = $this->input->post('nip');
			$result = array();
			foreach($nm AS $key => $val)
			{
			$result[] = array
				(
					"id_st"  		=> $_POST['id_st'],
					"nip"  			=> $_POST['nip'][$key],
					"jabatan_st"  	=> $_POST['jabatan_st'][$key],
					'post_time'		=> date('Y-m-d'),
					'inputer'		=> $this->session->userdata('nip')
					
				);
			}    
           
			$test= $this->db->insert_batch('st_pegawai', $result); // fungsi  untuk menyimpan multi array ke database
            $this->session->set_flashdata('pesan', "<div class='alert alert-success'>Data Sudah Tersimpan </div>");
   
			 redirect($this->uri->segment(1).'/data/'.$id_st);
        }
        else
		{
			
			
			
			$nip    =  $this->session->userdata('nip');
			$id_st  	=  $this->uri->segment(3);
			$query  =  "SELECT * FROM st WHERE id_st='$id_st' ";
	
					
        $data['record']		=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		
		//Pegawai Auditor
			$query = "SELECT nip, nama, jabatan_pegawai FROM pegawai WHERE jabatan_pegawai in ('Inspektur Daerah','Sekretaris Inspektorat Daerah','Inspektur Pembantu Wilayah I','Inspektur Pembantu Wilayah II','Inspektur Pembantu Wilayah III','Inspektur Pembantu Bidang Investigatif','Auditor Kepegawaian','Auditor','P2UPD') AND status='1' ";
			$data['record_auditor']=  $this->db->query($query)->result_array();
			
			//jabatan st
			$query = "SELECT jabatan_st FROM jabatan_st ";
			$data['record_jabatan']=  $this->db->query($query)->result_array();
		
		
		$data['id_st']          =  $this->uri->segment(3);
        $data['title']=  $this->title;
         $this->template->load('template', $this->folder.'/post',$data);
        }
    }
	
	function delete()
    {
        $id     =  $this->uri->segment(3);
        $id_st     =  $this->uri->segment(4);
        $chekid = $this->db->get_where($this->tables,array($this->pk=>$id));
        if($chekid->num_rows()>0)
        {
            $this->mcrud->delete($this->tables,  $this->pk,  $this->uri->segment(3));
        }
       redirect (base_url().''.$this->uri->segment(1).'/data/'.$id_st);
    }
	
    
}
