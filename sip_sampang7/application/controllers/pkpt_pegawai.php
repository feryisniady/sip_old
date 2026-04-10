<?php
class pkpt_pegawai extends CI_Controller{
 
    var $folder =   "pkpt_pegawai";
    var $tables =   "pkpt_pegawai";
    var $pk     =   "id_pkpt_pegawai";
    var $title  =   "Program Kerja Pengawasan Tahunan Pegawai";
    function __construct() {
        parent::__construct();
    }
    
    function index()
    {
       if(isset($_POST['submit']))
        {
            $data['start'] =  $this->input->post('start');
            //$data['title'] =  $this->input->post('title');
                   }
        else
        {
            $data['start']="";
            //$data['title']="";
                   }
        $start 		=  $data['start'];
        //$title		 =  $data['title'];
      
		$query  =  "SELECT Pk.id_pkpt_pegawai, Pk.ID, Pk.nip, Pk.jabatan_st, Pk.id_pkpt,
					Ca.ID, Ca.title, Ca.start, Ca.end, Ca.description, Ca.id_pkpt,
					Peg.nip, Peg.nama, PT.id_pkpt, PT.tahun, PT.tgl_pkpt, PT.no_pkpt
					
					FROM calendar_events as Ca, pkpt_pegawai as Pk, pegawai as Peg, pkpt as PT
					WHERE Pk.ID=Ca.ID  AND Pk.id_pkpt=Pk.id_pkpt AND Pk.nip=Peg.nip
					AND YEAR (Ca.start) like '$start' ORDER BY Pk.id_pkpt_pegawai
					";

        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		
		//UNIT KERJA
			$query = "SELECT nama_unit_kerja FROM mst_unit_kerja";
			$data['record2']=  $this->db->query($query)->result_array();
		
		
		
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/view',$data);   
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
					"ID"  			=> $_POST['ID'][$key],
					"id_pkpt"  		=> $_POST['id_pkpt'][$key],
					"tahun"  		=> $_POST['tahun'][$key],
					"nip"  			=> $_POST['nip'][$key],
					"jabatan_st"  	=> $_POST['jabatan_st'][$key],
					"jlh"  			=> $_POST['jlh'][$key],
					"hp"  			=> $_POST['hp'][$key],
					"rincian"  		=> $_POST['rincian'][$key]
				);
			}    
           
			$test= $this->db->insert_batch('pkpt_pegawai', $result); // fungsi  untuk menyimpan multi array ke database
            $this->session->set_flashdata('pesan', "<div class='alert alert-success'>Data Sudah Tersimpan </div>");
            redirect('pkpt_pegawai');
        }
        else
        {
			
			$ID     =  $this->uri->segment(3);
			$id_pkpt     =  $this->uri->segment(4);
			
			$query  =  "SELECT Ca.ID, Ca.title, Ca.start, Ca.end, Ca.description, Ca.area_pengawasan, Ca.id_pkpt, Ca.jenis,PT.id_pkpt, PT.tahun, PT.tgl_pkpt, PT.no_pkpt
					
					FROM calendar_events as Ca, pkpt as PT
					WHERE PT.id_pkpt=Ca.id_pkpt AND  Ca.ID like '$ID' AND Ca.id_pkpt like '$id_pkpt' 
					";
		
			$data['record']=  $this->db->query($query)->result();
			$data['y']         = $this->db->query($query)->row_array();
			$data['ID']          =  $this->uri->segment(4);
			
			//Pegawai
			$query = "SELECT nip,nama,jabatan_pegawai FROM pegawai WHERE jabatan_pegawai in ('Inspektur Daerah','Sekretaris Inspektorat Daerah','Inspektur Pembantu Wilayah I','Inspektur Pembantu Wilayah II','Inspektur Pembantu Wilayah III','Inspektur Pembantu Bidang Investigatif', 'P2UPD', 'Auditor')";
			$data['record4']=  $this->db->query($query)->result_array();
			
			//Jabatan ST
			$query = "SELECT jabatan_st FROM jabatan_st";
			$data['record5']=  $this->db->query($query)->result_array();
			
		
			$data['title']=  $this->title;
			$this->template->load('template', $this->folder.'/post',$data);
			
        }
    }
	
    function edit()
    {
        if(isset($_POST['submit']))
        {
            $nip  				= $this->input->post('nip');
            $jabatan_st    		= $this->input->post('jabatan_st');
            $id_pkpt_pegawai 	= $this->input->post('id_pkpt_pegawai');
            $jlh 	 			= $this->input->post('jlh');
            $hp 				= $this->input->post('hp');
            $rincian 	 		= $this->input->post('rincian');
			
            $data   =   array('nip'=>$nip,'jabatan_st'=>$jabatan_st,'hp'=>$hp,'jlh'=>$jlh,'rincian'=>$rincian);
            $this->mcrud->update($this->tables,$data, $this->pk,$id_pkpt_pegawai);
            redirect(base_url('pkpt_pegawai'));
        }
        else
        {
            $data['title']=  $this->title;
            $id          =  $this->uri->segment(3);
            $data['r']   =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();
			
			$query = "SELECT nip,nama FROM pegawai";
			$data['record']=  $this->db->query($query)->result_array();
			
			$query = "SELECT jabatan_st FROM jabatan_st";
			$data['H']=  $this->db->query($query)->result_array();
			
            $this->template->load('template', $this->folder.'/edit',$data);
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
        redirect(base_url('pkpt_pegawai'));
    }
    
	function cetak()
		{   
			
		$start 	 =  $this->uri->segment(3);
		$title 	 =  $this->uri->segment(4);
		$query  =   " SELECT * FROM calendar_events WHERE YEAR(start) like '$start' AND title like '$title'  order by ID desc";
					
        $data['record']=  $this->db->query($query)->result();
		
		$data['ID']          =  $this->uri->segment(3);
		$this->load->view('pkpt_pegawai/cetak',$data);
       
		}	
}
