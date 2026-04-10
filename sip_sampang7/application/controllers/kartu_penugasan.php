<?php

include_once(APPPATH."third_party/Autoloader.php");

use PhpOffice\PhpWord\Autoloader;
Autoloader::register();


class kartu_penugasan extends CI_Controller{
    
    var $folder =   "kartu_penugasan";
    var $tables =   "kartu_penugasan";
    var $pk     =   "id_kartu_penugasan";
    var $title  =   "Kartu Penugasan Ketua Tim";
	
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
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.kegiatan,S.ttd, S.nama_unit_kerja,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Ketua Tim'
					 AND Peg.nip=$nip
					";
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		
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
            $id_st 						=   $this->input->post('id_st');
            $tahun 						=   $this->input->post('tahun');
            $no_kp 						=   $this->input->post('no_kp');
            $kegiatan 					=   $this->input->post('kegiatan');
            $tujuan_satker				=   $this->input->post('tujuan_satker');
            $alamat 					=   $this->input->post('alamat');
            $no_pkpt 					=   $this->input->post('no_pkpt');
            $program 					=   $this->input->post('program');
            $sasaran 					=   $this->input->post('sasaran');
            $tujuan 					=   $this->input->post('tujuan');
            $irban 						=   $this->input->post('irban');
            $dalnis 					=   $this->input->post('dalnis');
            $nip 						=   $this->input->post('nip');
            $no_st 						=   $this->input->post('no_st');
            $tgl_st 					=   $this->input->post('tgl_st');
            $start 						=   $this->input->post('start');
            $end 						=   $this->input->post('end');
            $rencana_kunjungan 			=   $this->input->post('rencana_kunjungan');
            $rencana_rma_bulan 			=   $this->input->post('rencana_rma_bulan');
            $rencana_rpl_bulan 			=   $this->input->post('rencana_rpl_bulan');
            $rencana_konsep_rpl 		=   $this->input->post('rencana_konsep_rpl');
            $realisasi_waktu 			=   $this->input->post('realisasi_waktu');
           
            $data   		=   array('id_st'=>$id_st,'tahun'=>$tahun,'no_kp'=>$no_kp,'kegiatan'=>$kegiatan,'tujuan_satker'=>$tujuan_satker, 
										'alamat'=>$alamat, 'no_pkpt'=>$no_pkpt,	'tahun'=>$tahun,'program'=>$program,'sasaran'=>$sasaran,
										'tujuan'=>$tujuan,'irban'=>$irban,'dalnis'=>$dalnis,'nip'=>$nip,'no_st'=>$no_st,'tgl_st'=>$tgl_st,
										'start'=>$start,'end'=>$end,'rencana_kunjungan'=>$rencana_kunjungan,'rencana_rma_bulan'=>$rencana_rma_bulan,
										'rencana_rpl_bulan'=>$rencana_rpl_bulan,'rencana_konsep_rpl'=>$rencana_konsep_rpl, 'realisasi_waktu' => date('Y-m-d'), 'inputer'=> $this->session->userdata('nip'),'post_time'=> date('Y-m-d')	);
            $this->db->insert($this->tables,$data);
			redirect (base_url().''.$this->uri->segment(1).'/data/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
			
        }
        else
        {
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
			
			//bulan
			$query = "SELECT id_bulan,nama_bulan FROM mst_bulan ";
			$data['bulan']=  $this->db->query($query)->result_array();
			
			//Dalnis
			$id_st  	=  $this->uri->segment(3);
			$query2  	=  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
						S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.kegiatan,S.ttd
						FROM st as S, st_pegawai as SP
						WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st AND SP.jabatan_st='Pengendali Teknis'
						";
			$data['dalnis']  = $this->db->query($query2)->row_array();
			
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
            $no_kp  				=   $this->input->post('no_kp');
			$kegiatan 				=   $this->input->post('kegiatan');
			$nip 						=   $this->input->post('nip');
			$alamat 					=   $this->input->post('alamat');
			$no_pkpt 					=   $this->input->post('no_pkpt');
			$program 					=   $this->input->post('program');
			$sasaran 					=   $this->input->post('sasaran');
			$tujuan 					=   $this->input->post('tujuan');
			$irban 						=   $this->input->post('irban');
			$dalnis 						=   $this->input->post('dalnis');
			$no_st 						=   $this->input->post('no_st');
			$tgl_st 						=   $this->input->post('tgl_st');
			$start 						=   $this->input->post('start');
			$end 						=   $this->input->post('end');
			$rencana_kunjungan 						=   $this->input->post('rencana_kunjungan');
			$rencana_rma_bulan 						=   $this->input->post('rencana_rma_bulan');
			$rencana_rpl_bulan 						=   $this->input->post('rencana_rpl_bulan');
			$rencana_konsep_rpl 						=   $this->input->post('rencana_konsep_rpl');
  
  
            $id 	 				= 	$this->input->post('id');
            $data  					=   array('id_st'=>$id_st, 'tujuan_satker'=>$tujuan_satker,'tahun'=>$tahun, 'no_kp'=>$no_kp,
											  'kegiatan'=>$kegiatan,'nip'=>$nip,'alamat'=>$alamat,'no_pkpt'=>$no_pkpt, 'program'=>$program,
											  'sasaran'=>$sasaran,'tujuan'=>$tujuan,'irban'=>$irban,'dalnis'=>$dalnis,'no_st'=>$no_st,
											  'tgl_st'=>$tgl_st,'start'=>$start,'end'=>$end,'rencana_kunjungan'=>$rencana_kunjungan,
											  'rencana_rma_bulan'=>$rencana_rma_bulan,'rencana_rpl_bulan'=>$rencana_rpl_bulan,
											  'rencana_konsep_rpl'=>$rencana_konsep_rpl,'inputer'=> $this->session->userdata('nip'),'post_time'=> date('Y-m-d')	);
					
            $this->mcrud->update($this->tables,$data, $this->pk,$id);
            redirect (base_url().''.$this->uri->segment(1).'/data/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {	
			//PKPT
			$query = "SELECT id_pkpt,tahun,tgl_pkpt,no_pkpt FROM pkpt ";
			$data['pkpt']=  $this->db->query($query)->result_array();
			
            $data['title']	=  $this->title;
            $id 	 		=  $this->uri->segment(3);
            $id_st          =  $this->uri->segment(4);
            $tujuan_satker  =  $this->uri->segment(5);
            $tahun          =  $this->uri->segment(6);
            $data['r']  	 =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();
            $this->template->load('template', $this->folder.'/edit',$data);
        }
    }
	

	function cetak()
    {   //st heading
	
		//$this->load->library('pdfgenerator');
		
		$nip    =  $this->session->userdata('nip');
		$id_kartu_pengawasan  =  $this->uri->segment(3);
		$id_st  =  $this->uri->segment(4);
		$query  =  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.kegiatan,S.ttd,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Ketua Tim'
					 AND Peg.nip=$nip
					";
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		
		//data kartu penugasan
		$id_kartu_pengawasan  =  $this->uri->segment(3);
		$id_st  =  $this->uri->segment(4);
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
		$id_st  =  $this->uri->segment(4);
		$st_pegawai  =  "SELECT SP.id_st_pegawai,SP.id_st, SP.nip, SP.jabatan_st,
								ST.id_st
					FROM st_pegawai as SP, st as ST
					WHERE SP.id_st=$id_st AND ST.jenis='1' AND SP.id_st=ST.id_st 
					";
		
        $data['record2']	 =  $this->db->query($st_pegawai)->result();
		$data['STT']         = $this->db->query($st_pegawai)->row_array();
		
	
		//ses
		$query  			 =  "SELECT * FROM pegawai WHERE  jabatan_pegawai='Sekretaris Inspektorat Daerah'";
		$data['ses']         = $this->db->query($query)->row_array();
		
		//inspektur daerah
		$query  =  "SELECT * FROM pegawai WHERE  jabatan_pegawai='Inspektur Daerah'";
		$data['insp']         = $this->db->query($query)->row_array();
		
		
		
        $data['title']=  $this->title;
		$this->load->view('kartu_penugasan/cetak',$data);
	
		//for dum pdf
		//$html = $this->load->view('kartu_penugasan/cetak', $data, true);
		//$filename = 'Kartu Penugasan'.time();
		//$this->pdfgenerator->generate($html, $filename, true, 'F4', 'portrait');
    }
	
	
	function word()
    {   //st heading
	
		//$this->load->library('pdfgenerator');
		
		$nip    =  $this->session->userdata('nip');
		$id_kartu_pengawasan  =  $this->uri->segment(3);
		$id_st  =  $this->uri->segment(4);
		$query  =  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.kegiatan,S.ttd,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Ketua Tim'
					 AND Peg.nip=$nip
					";
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		
		//data kartu penugasan
		$id_kartu_pengawasan  =  $this->uri->segment(3);
		$id_st  =  $this->uri->segment(4);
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
		$id_st  =  $this->uri->segment(4);
		$st_pegawai  =  "SELECT SP.id_st_pegawai,SP.id_st, SP.nip, SP.jabatan_st,
								ST.id_st
					FROM st_pegawai as SP, st as ST
					WHERE SP.id_st=$id_st AND ST.jenis='1' AND SP.id_st=ST.id_st 
					";
		
        $data['record2']	 =  $this->db->query($st_pegawai)->result();
		$data['STT']         = $this->db->query($st_pegawai)->row_array();
		
	
		//ses
		$query  			 =  "SELECT * FROM pegawai WHERE  jabatan_pegawai='Sekretaris Inspektorat Daerah'";
		$data['ses']         = $this->db->query($query)->row_array();
		
		//inspektur daerah
		$query  =  "SELECT * FROM pegawai WHERE  jabatan_pegawai='Inspektur Daerah'";
		$data['insp']         = $this->db->query($query)->row_array();
		
		
		
        $data['title']=  $this->title;
		$this->load->view('kartu_penugasan/word',$data);
	
		//for dum pdf
		//$html = $this->load->view('kartu_penugasan/cetak', $data, true);
		//$filename = 'Kartu Penugasan'.time();
		//$this->pdfgenerator->generate($html, $filename, true, 'F4', 'portrait');
    }
	
	
	function phpofficeword()
    {   //st heading
	
		
		$phpWord = new \PhpOffice\PhpWord\PhpWord();
		
		$section = $phpWord->addSection();
		
		$section->addText(
			'"Learn from yesterday, live for today, hope for tomorrow. '
				. 'The important thing is not to stop questioning." '
				. '(Albert Einstein)'
		);
        
		
		$filename = date('Y-m-d H:i:s') . '.docx';		
		
		header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document'); //mime type
        header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
        header('Cache-Control: max-age=0'); //no cache
        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $objWriter->save('php://output');
		
    }
	
	
	
	
	

}
