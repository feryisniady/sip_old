<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Detail_pkpt extends CI_Controller 
{
	
	var $folder =   "detail_pkpt";
    var $tables =   "calendar_events";
    var $pk     =   "ID";
    var $title  =   "PKPT";
	
	// Load database
	
	public function __construct() {
		parent::__construct();
		//$this->load->model('detail_pkpt_model');
		$this->load->model('mst_kegiatan_model');
		$this->load->model('mst_unit_kerja_model');
		$this->load->model('satker_model');
	}
	
	
	
	function detail()
    {
			
		//Unit Kerja
		$query = "SELECT nama_unit_kerja FROM mst_unit_kerja";
		$data['record_unit_kerja']=  $this->db->query($query)->result_array();
		
		//jenis Pengawasan
		$query = "SELECT id_kegiatan, jenis FROM mst_kegiatan";
		$data['record_jenis']=  $this->db->query($query)->result_array();
		
		//Tahun Pengawasan
		$query = "SELECT id, nilai FROM mst_tahun_audit";
		$data['record_tahun_pengawasan']=  $this->db->query($query)->result_array();
		
		//Resiko
		$query = "SELECT id, keterangan FROM mst_tingkat_resiko";
		$data['record_resiko']=  $this->db->query($query)->result_array();
		
		//Satker
		$query = "SELECT id_satker, nama_satker FROM satker";
		$data['record_satker']=  $this->db->query($query)->result_array();
	  
	  
		$id_pkpt     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM calendar_events WHERE id_pkpt='$id_pkpt'  ORDER BY id_pkpt ";
        $data['record']=  $this->db->query($query)->result();
		
		$id_pkpt     =  $this->uri->segment(3);
		$query2  =  "SELECT * FROM pkpt WHERE id_pkpt='$id_pkpt' ";
		$data['y']         = $this->db->query($query2)->row_array();
		
	
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/list',$data);   

    }

	 function save()
    {
			
			$id_pkpt 			=   $this->input->post('id_pkpt');
            $title 				=   $this->input->post('title');
            $th_pengawasan 		=   $this->input->post('th_pengawasan');
            $jenis 				=   $this->input->post('jenis');	
            $skala_resiko 		=   $this->input->post('skala_resiko');	
            $area_pengawasan 	=   $this->input->post('area_pengawasan');	
            $sasaran 			=   $this->input->post('sasaran');	
            $start 				=   $this->input->post('start');	
            $end 				=   $this->input->post('end');	
            $rpl 				=   $this->input->post('rpl');	
            $jml_laporan 		=   $this->input->post('jml_laporan');	
            $sarpras 			=   $this->input->post('sarpras');	
            $color 				=   $this->input->post('color');	
			
			$satker = array();
			foreach ($_POST['kota2'] as $kota2) {
				array_push($satker, $kota2);
			}
			
			$kota2 = serialize($satker);
		
			$data   =   array('id_pkpt'=>$id_pkpt,'title'=>$title,'th_pengawasan'=>$th_pengawasan,'jenis'=>$jenis,
						'skala_resiko'=>$skala_resiko,'area_pengawasan'=>$area_pengawasan,'sasaran'=>$sasaran,'start'=>$start,'end'=>$end,'rpl'=>$rpl,'jml_laporan'=>$jml_laporan,'sarpras'=>$sarpras,'color'=>$color,'satker'=>$kota2,'inputer'=> $this->session->userdata('nip'),'tanggal_post'=> date('Y-m-d')	);
			$this->db->insert($this->tables,$data);
			
			redirect('detail_pkpt/detail/'.$id_pkpt);
		}
		
		
		
		
		function edit()
		{
        if(isset($_POST['submit']))
        {
            $id_pkpt  				=   $this->input->post('id_pkpt');	
            $title  				=   $this->input->post('title');	
            $th_pengawasan  		=   $this->input->post('th_pengawasan');	
            $jenis  				=   $this->input->post('jenis');	
            $skala_resiko  			=   $this->input->post('skala_resiko');	
            $area_pengawasan  		=   $this->input->post('area_pengawasan');	
            $sasaran  				=   $this->input->post('sasaran');	
            $start  				=   $this->input->post('start');	
            $end  					=   $this->input->post('end');	
            $jml_laporan  			=   $this->input->post('jml_laporan');	
            $rpl  					=   $this->input->post('rpl');	
            $sarpras  				=   $this->input->post('sarpras');	
            $color  				=   $this->input->post('color');

			$satker = array();
			foreach ($_POST['kota2'] as $kota2) {
				array_push($satker, $kota2);
			}
			
			$kota2 = serialize($satker);			
		
  
            $id 	= 	$this->input->post('id');
            $data   =   array('id_pkpt'=>$id_pkpt,'title'=>$title,'th_pengawasan'=>$th_pengawasan,'jenis'=>$jenis,
						'skala_resiko'=>$skala_resiko,'area_pengawasan'=>$area_pengawasan,'sasaran'=>$sasaran,'start'=>$start,'end'=>$end,'rpl'=>$rpl,'jml_laporan'=>$jml_laporan,'sarpras'=>$sarpras,'color'=>$color,'satker'=>$kota2,'inputer'=> $this->session->userdata('nip'),'tanggal_post'=> date('Y-m-d')	);
						
            $this->mcrud->update($this->tables,$data, $this->pk,$id);
            redirect('detail_pkpt/detail/'.$id_pkpt);
        }
        else
        {
			
			//Unit Kerja
			$query = "SELECT nama_unit_kerja FROM mst_unit_kerja";
			$data['record_unit_kerja']=  $this->db->query($query)->result_array();
			
			//jenis Pengawasan
			$query = "SELECT id_kegiatan, jenis FROM mst_kegiatan";
			$data['record_jenis']=  $this->db->query($query)->result_array();
			
			
			//Tahun Pengawasan
			$query = "SELECT id, nilai FROM mst_tahun_audit";
			$data['record_tahun_pengawasan']=  $this->db->query($query)->result_array();
			
			//Resiko
			$query = "SELECT id, keterangan FROM mst_tingkat_resiko";
			$data['record_resiko']=  $this->db->query($query)->result_array();
			
			//Satker
			$query = "SELECT id_satker, nama_satker FROM satker";
			$data['record_satker']=  $this->db->query($query)->result_array();
		  
		  
			$id_pkpt     =  $this->uri->segment(3);
			$query  =  "SELECT * FROM calendar_events WHERE id_pkpt='$id_pkpt'  ORDER BY id_pkpt ";
			$data['record']=  $this->db->query($query)->result();
			
			$id_pkpt     =  $this->uri->segment(3);
			$query2  =  "SELECT * FROM pkpt WHERE id_pkpt='$id_pkpt' ";
			$data['y']         = $this->db->query($query2)->row_array();
			
            $data['title']=  $this->title;
            $id          =  $this->uri->segment(3);
            $data['r']   =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();
			

			
            $this->template->load('template', $this->folder.'/edit',$data);
        }
    }
	
	function delete()
    {
        $id     =  $this->uri->segment(3);
        $id     =  $this->uri->segment(3);
        $chekid = $this->db->get_where($this->tables,array($this->pk=>$id));
        if($chekid->num_rows()>0)
        {
            $this->mcrud->delete($this->tables,  $this->pk,  $this->uri->segment(3));
        }
        redirect('pkpt');
    }
          
   

}