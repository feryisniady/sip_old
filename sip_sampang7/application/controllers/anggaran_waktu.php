<?php
class anggaran_waktu extends CI_Controller{
    
    var $folder =   "anggaran_waktu";
    var $tables =   "anggaran_waktu";
    var $pk     =   "id_anggaran_waktu";
    var $title  =   "Formulir Anggaran Waktu";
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
		
		$nip          =  $this->session->userdata('nip');
		$query  	  =  "SELECT * FROM surat_tugas WHERE jenis='1' AND nip=$nip AND tahun like '$start'";
		
		$query  =  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.kegiatan,S.ttd,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip 
					AND S.tahun like '$start' AND Peg.nip=$nip
					";
		
        $data['record']=  $this->db->query($query)->result();
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/view',$data);   
    }
		
	function data()
    {   //st heading
		$nip    =  $this->session->userdata('nip');
		$id_st  =  $this->uri->segment(3);
		$query  =  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.kegiatan,S.ttd,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Ketua Tim'
					 AND Peg.nip=$nip
					";
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		
		//data anggaran waktu
		$id_st  =  $this->uri->segment(3);
		$query  =  "SELECT AW.id_anggaran_waktu,AW.id_kartu_penugasan, AW.persiapan_start, AW.persiapan_end, AW.pelaksanaan_start, AW.pelaksanaan_end, AW.penyelesaian_start, AW.penyelesaian_end,
					ST.id_st, ST.tahun, ST.no_st, ST.jenis, ST.kegiatan,  ST.start, ST.end,
					KP.id_kartu_penugasan, KP.alamat, KP.no_kp
					FROM anggaran_waktu as AW, st as ST, kartu_penugasan as KP
					WHERE AW.id_st=$id_st AND ST.id_st=AW.id_st AND AW.id_kartu_penugasan=KP.id_kartu_penugasan
					";
        $data['record_aw']=  $this->db->query($query)->result();
		$data['aw']         = $this->db->query($query)->row_array();
		
	
		
		//data kartu penugasan
		$id_st  =  $this->uri->segment(3);
		$query  =  "SELECT KP.id_kartu_penugasan, KP.id_st,KP.tujuan_satker,KP.tahun, KP.no_kp, KP.kegiatan, KP.nip, KP.alamat, KP.no_pkpt,
					KP.program, KP.sasaran, KP.tujuan, KP.irban, KP.dalnis, KP.tgl_st, KP.realisasi_waktu,KP.rencana_kunjungan,KP.rencana_rma_bulan,
					realisasi_rma_bulan,rencana_rpl_bulan,rencana_konsep_rpl,
					ST.id_st, ST.tahun, ST.no_st, ST.jenis, ST.kegiatan,  ST.start, ST.end
					FROM kartu_penugasan as KP, st as ST
					WHERE KP.id_st=$id_st AND ST.id_st=KP.id_st
					";
        $data['record_kp']=  $this->db->query($query)->result();
		$data['kp']         = $this->db->query($query)->row_array();
		
		
		//Surat tugas
		$id_st  =  $this->uri->segment(3);
		$st_pegawai  =  "SELECT SP.id_st_pegawai,SP.id_st, SP.nip, SP.jabatan_st,
								ST.id_st
					FROM st_pegawai as SP, st as ST
					WHERE SP.id_st=$id_st AND ST.jenis='1' AND SP.id_st=ST.id_st 
					";
		
        $data['record2']=  $this->db->query($st_pegawai)->result();
		$data['STT']         = $this->db->query($st_pegawai)->row_array();
		
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/data',$data);   
    }
	
	function post()
    {
        if(isset($_POST['submit']))
        {
            $id_kartu_penugasan 		=   $this->input->post('id_kartu_penugasan');
            $id_st 						=   $this->input->post('id_st');
			$tujuan_satker				=   $this->input->post('tujuan_satker');
            $tahun 						=   $this->input->post('tahun');
			$nip 						=   $this->input->post('nip');
            $persiapan_start 			=   $this->input->post('persiapan_start');
            $persiapan_end 				=   $this->input->post('persiapan_end');
            $pelaksanaan_start 			=   $this->input->post('pelaksanaan_start');
            $pelaksanaan_end 			=   $this->input->post('pelaksanaan_end');
            $penyelesaian_start 		=   $this->input->post('penyelesaian_start');
            $penyelesaian_end			=   $this->input->post('penyelesaian_end');
            
            $data   		=   array('id_kartu_penugasan'=>$id_kartu_penugasan,'id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker,'tahun'=>$tahun,
										'nip'=>$nip, 
										'persiapan_start'=>$persiapan_start, 'persiapan_end'=>$persiapan_end,
										'pelaksanaan_start'=>$pelaksanaan_start,'pelaksanaan_end'=>$pelaksanaan_end,'penyelesaian_start'=>$penyelesaian_start,
										'penyelesaian_end'=>$penyelesaian_end, 'inputer'=> $this->session->userdata('nip'),'post_time'=> date('Y-m-d')	);
            $this->db->insert($this->tables,$data);
			redirect (base_url().''.$this->uri->segment(1).'/data/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
			
        }
        else
        {
			//data kartu pengawasan
			$nip    =  $this->session->userdata('nip');
			$id_st  =  $this->uri->segment(3);
			$query  =  "SELECT KP.id_kartu_penugasan, KP.id_st, KP.no_kp, KP.alamat, KP.sasaran,
					S.id_st, S.tahun, S.no_st, S.tgl_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.kegiatan,S.ttd,
					Peg.nip, Peg.nama
					
					FROM kartu_penugasan as KP, st as S, pegawai as Peg
					WHERE KP.id_st=$id_st  AND KP.id_st=S.id_st  AND KP.nip=Peg.nip 
					 AND Peg.nip=$nip
					";
			$data['record_kp']=  $this->db->query($query)->result();
			$data['y']         = $this->db->query($query)->row_array();
			
			
			//data surat tugas
			$nip    =  $this->session->userdata('nip');
			$id_st  =  $this->uri->segment(3);
			$query  =  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
					S.id_st, S.tahun, S.no_st, S.tgl_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.kegiatan,S.ttd,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Ketua Tim'
					 AND Peg.nip=$nip
					";
			$data['record']=  $this->db->query($query)->result();
			$data['y']         = $this->db->query($query)->row_array();
			
			//PKPT
			$query = "SELECT id_pkpt,tahun,tgl_pkpt,no_pkpt FROM pkpt ";
			$data['pkpt']=  $this->db->query($query)->result_array();
			
            $data['title']=  $this->title;
            $this->template->load('template', $this->folder.'/post',$data);
        }
    }
	
	function edit()
    {
        if(isset($_POST['submit']))
        {
            $id_st  				=   $this->input->post('id_st');
            $tujuan_satker  		=   $this->input->post('tujuan_satker');
			$tahun 					=   $this->input->post('tahun');
            $persiapan_start 			=   $this->input->post('persiapan_start');
            $persiapan_end 				=   $this->input->post('persiapan_end');
            $pelaksanaan_start 			=   $this->input->post('pelaksanaan_start');
            $pelaksanaan_end 			=   $this->input->post('pelaksanaan_end');
            $penyelesaian_start 		=   $this->input->post('penyelesaian_start');
            $penyelesaian_end			=   $this->input->post('penyelesaian_end');
  
  
            $id 	 				= 	$this->input->post('id');
            $data  					=   array('id_st'=>$id_st, 'tujuan_satker'=>$tujuan_satker,'tahun'=>$tahun, 'persiapan_start'=>$persiapan_start,
											  'persiapan_end'=>$persiapan_end,'pelaksanaan_start'=>$pelaksanaan_start,'pelaksanaan_end'=>$pelaksanaan_end,
											  'penyelesaian_start'=>$penyelesaian_start, 'penyelesaian_end'=>$penyelesaian_end,
											  'inputer'=> $this->session->userdata('nip'),'post_time'=> date('Y-m-d')	);
					
            $this->mcrud->update($this->tables,$data, $this->pk,$id);
            redirect (base_url().''.$this->uri->segment(1).'/data/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {	
			$data['title']	=  $this->title;
            $id 	 		=  $this->uri->segment(3);
            $id_st          =  $this->uri->segment(4);
            $tujuan_satker  =  $this->uri->segment(5);
            $tahun          =  $this->uri->segment(6);
			
			//PKPT
			$query = "SELECT id_pkpt,tahun,tgl_pkpt,no_pkpt FROM pkpt ";
			$data['pkpt']=  $this->db->query($query)->result_array();
			
			//Surat tugas
			$id_st  	 =  $this->uri->segment(4);
			$query2  =  "SELECT AW.id_anggaran_waktu, AW.id_kartu_penugasan, AW.id_st, 
								ST.id_st, ST.start, ST.end
					FROM anggaran_waktu as AW, st as ST
					WHERE AW.id_st=$id_st AND AW.id_st=ST.id_st ";
					
			$data['ST']=  $this->db->query($query2)->result_array();
			
			
            $data['r']  	 =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();
            $this->template->load('template', $this->folder.'/edit',$data);
        }
    }
	
	
	
	

}
