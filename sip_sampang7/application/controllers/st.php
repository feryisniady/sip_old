<?php
class st extends CI_Controller{
    
    var $folder =   "st";
    var $tables =   "st";
    var $pk     =   "id_st";
    var $title  =   "Surat Tugas";
    function __construct() {
        parent::__construct();
    }
    
    function index()
    {
       if(isset($_POST['submit']))
        {
            $data['start'] =  $this->input->post('start');
        }
        else
        {
            $data['start']="";
        }
        $start 		=  $data['start'];
       
		$query  =  "SELECT * FROM st WHERE tahun like '$start'  ORDER BY id_st
					";
	
        $data['record']=  $this->db->query($query)->result();
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/view',$data);   

    }
	
 
	function post()
    {
        if(isset($_POST['submit']))
        {
            $tahun 				=   $this->input->post('tahun');
            $nama_unit_kerja 	=   $this->input->post('nama_unit_kerja');
            $no_st 				=   $this->input->post('no_st');
            $dasar_penugasan 	=   $this->input->post('dasar_penugasan');
            $tgl_st 			=   $this->input->post('tgl_st');
            $tujuan 			=   $this->input->post('tujuan');
            $jenis				=   $this->input->post('jenis');
            $kegiatan			=   $this->input->post('kegiatan');
            $start				=   $this->input->post('start');
            $end				=   $this->input->post('end');
            
            $ttd				=   $this->input->post('ttd');
          
            $data   				=   array('tahun'=>$tahun,'nama_unit_kerja'=>$nama_unit_kerja,'no_st'=>$no_st,									'dasar_penugasan'=>$dasar_penugasan,'tgl_st'=>$tgl_st,'tujuan'=>$tujuan,'jenis'										=>$jenis,'kegiatan'=>$kegiatan,'start'=>$start,
												'end'=>$end,'ttd'=>$ttd, 'post_time'=> date('Y-m-d'),'inputer'	=> $this->session->userdata('nip') );
           
            $this->db->insert($this->tables,$data);
            redirect($this->uri->segment(1));
        }
        else
        {
			//Unit KERJA
			$query = "SELECT id_mst_unit_kerja,nama_unit_kerja FROM mst_unit_kerja WHERE id_mst_unit_kerja in ('5','6','7','8')";
			$data['record_unit']=  $this->db->query($query)->result_array();
			
			//tanda tangan
			$query = "SELECT nip, nama FROM pegawai WHERE jabatan_pegawai in ('Inspektur Daerah','Sekretaris Inspektorat Daerah','Kepala Inspektur Pembantu Wilayah I','Kepala Inspektur Pembantu Wilayah II','Kepala Inspektur Pembantu Wilayah III') AND status='1' ";
			$data['record_ttd']=  $this->db->query($query)->result_array();
		
            $data['title']=  $this->title;
            $this->template->load('template', $this->folder.'/post',$data);
        }
    }
	
    function edit()
    {
        if(isset($_POST['submit']))
        {
            $tahun  				=   $this->input->post('tahun');
			$nama_unit_kerja 		=   $this->input->post('nama_unit_kerja');
            $no_st  				=   $this->input->post('no_st');
			$dasar_penugasan 		=   $this->input->post('dasar_penugasan');
			$tgl_st 				=   $this->input->post('tgl_st');
            $tujuan  				=   $this->input->post('tujuan');
            $jenis  				=   $this->input->post('jenis');
            $kegiatan  				=   $this->input->post('kegiatan');
            $start  				=   $this->input->post('start');
            $end  					=   $this->input->post('end');
            $ttd  					=   $this->input->post('ttd');
  
            $id 	 				= 	$this->input->post('id');
            $data  					=   array('tahun'=>$tahun,'nama_unit_kerja'=>$nama_unit_kerja,'no_st'=>$no_st,									'dasar_penugasan'=>$dasar_penugasan,'tgl_st'=>$tgl_st,'tujuan'=>$tujuan,
											  'jenis'=>$jenis,'kegiatan'=>$kegiatan,'start'=>$start,'end'=>$end,'ttd'=>$ttd
											  );
            $this->mcrud->update($this->tables,$data, $this->pk,$id);
            redirect($this->uri->segment(1));
        }
        else
        {
			
			//Unit KERJA
			$query = "SELECT id_mst_unit_kerja,nama_unit_kerja FROM mst_unit_kerja WHERE id_mst_unit_kerja in ('5','6','7','9')";
			$data['record_unit']=  $this->db->query($query)->result_array();
			
			//tanda tangan
			$query = "SELECT nip, nama FROM pegawai WHERE jabatan_pegawai in ('Inspektur Daerah','Sekretaris Inspektorat Daerah','Kepala Inspektur Pembantu Wilayah I','Kepala Inspektur Pembantu Wilayah II','Kepala Inspektur Pembantu Wilayah III') AND status='1' ";
			$data['record_ttd']=  $this->db->query($query)->result_array();
			
            $data['title']=  $this->title;
            $id          =  $this->uri->segment(3);
            $data['r']   =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();
			
			
			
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
        redirect($this->uri->segment(1));
    }
	
	function st_pegawai()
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
            redirect('st');
        }
        else
		{
			$query = "SELECT nip, nama, jabatan_pegawai FROM pegawai WHERE jabatan_pegawai in ('Inspektur Daerah','Sekretaris Inspektorat Daerah','Inspektur Pembantu Wilayah I','Inspektur Pembantu Wilayah II','Inspektur Pembantu Wilayah III','Inspektur Pembantu Bidang Investigatif','Auditor Kepegawaian','Auditor','P2UPD') AND status='1' ";
			$data['record_auditor']=  $this->db->query($query)->result_array();
			
		
			//jabatan st
			$query = "SELECT jabatan_st FROM jabatan_st ";
			$data['record_jabatan']=  $this->db->query($query)->result_array();
			
			$nip    =  $this->session->userdata('nip');
			$id_st  	=  $this->uri->segment(3);
			$query  =  "SELECT * FROM st WHERE id_st=$id_st ORDER BY id_st
					";
	
					
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		$data['id_st']          =  $this->uri->segment(3);
        $data['title']=  $this->title;
         $this->template->load('template', $this->folder.'/st_pegawai',$data);
        }
    }
    
	
	function detail()
		{
		$id     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM st WHERE id_st='$id' ";
					
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		
		$query2  =  "SELECT * FROM st_pegawai WHERE id_st=$id  ORDER BY id_st_pegawai ";
        $data['p']=  $this->db->query($query2)->result();
		
		
        $data['title']=  $this->title;
       
		$this->template->load('template', $this->folder.'/detail',$data);
       
		}	
		
	function cetak()
		{
		$id     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM st WHERE id_st=$id ";
					
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		
		$query2  =  "SELECT * FROM st_pegawai WHERE id_st='$id'  ORDER BY id_st_pegawai ";
        $data['p']=  $this->db->query($query2)->result();
		
		
		
        $data['title']=  $this->title;
		$this->load->view('st/cetak',$data);
		
		
       
		}	
	
	 function km5()
    { 
		$id_st     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM st_pegawai WHERE id_st= '$id_st'  ORDER BY id_st_pegawai ";

        $data['record']=  $this->db->query($query)->result();
		
		
		$nip    =  $this->session->userdata('nip');
		$id_st  =  $this->uri->segment(3);
		$query  =  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
					S.id_st, S.tahun, S.no_st, S.tgl_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.ttd,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Ketua Tim'
					 AND Peg.nip=$nip
					";
					
					
        $data['record_st']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		
		
        $data['title']=  $this->title;
        $this->load->view('st/km5',$data);
    }
	
	
   
}
