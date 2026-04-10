<?php
class anggaran_waktu_hp extends CI_Controller{
 
    var $folder =   "anggaran_waktu_hp";
    var $tables =   "anggaran_waktu_hp";
    var $pk     =   "id_anggaran_waktu_hp";
    var $title  =   "Anggaran Waktu Hari Pengawasan";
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
             //redirect('st');
			 redirect($this->uri->segment(1).'/data/'.$id_st);
        }
        else
        {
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
            //redirect('st');
			redirect (base_url().''.$this->uri->segment(1).'/data/'.$id_st);
        }
        else
		{
			$nip    =  $this->session->userdata('nip');
			$id_st  	=  $this->uri->segment(3);
			$query  =  "SELECT * FROM st ORDER BY id_st ";
			$data['record']=  $this->db->query($query)->result();
			$data['y']         = $this->db->query($query)->row_array();
	
	
			$id_st     =  $this->uri->segment(5);
			$query     =  "SELECT * FROM st_pegawai WHERE id_st='11' AND jabatan_st='Pengendali Teknis' ORDER BY id_st_pegawai ";
			$data['record_st']=  $this->db->query($query)->result();
			
			
			$id_st     =  $this->uri->segment(5);
			$query     =  "SELECT * FROM st_pegawai WHERE id_st=$id_st  ORDER BY id_st_pegawai ";
			$data['record_st']=  $this->db->query($query)->result();
		
		$data['id_st']          =  $this->uri->segment(3);
        $data['title']=  $this->title;
         $this->template->load('template', $this->folder.'/post',$data);
        }
    }
	
	function delete()
    {
        $id     =  $this->uri->segment(3);
        $chekid = $this->db->get_where($this->tables,array($this->pk=>$id));
        if($chekid->num_rows()>0)
        {
            $this->mcrud->delete($this->tables,  $this->pk,  $this->uri->segment(3));
        }
        //redirect($this->uri->segment(1));
		redirect('st');
    }
	
    
}
