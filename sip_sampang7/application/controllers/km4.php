<?php
class km4 extends CI_Controller{
    
    var $folder =   "km4";
    var $tables =   "km4";
    var $pk     =   "id_km4";
    var $title  =   "LEMBAR PERENCANAAN PENGAWASAN";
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
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.ttd,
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
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.ttd, S.nama_unit_kerja,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Pengendali Teknis'
					 AND Peg.nip=$nip
					";
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		

		//data km4
		$id_st  =  $this->uri->segment(3);
		$query  =  "SELECT K.id_km4, K.tujuan_satker, K.tahun, K.id_st, K.dasar_penugasan, K.jenis_penugasan, K.tujuan_pengawasan, K.sasaran, K.start, K.end,
					K.alamat,K.no_kp, K.dalnis, K.ketua_tim, K.status_ketua_tim, K.irban_wil, K.kp,K.jenis_tujuan_sasaran,K.misi_tujuan,K.informasi,K.lhp_terakhir,
					K.lhp_ekstern,K.perundangan,K.perencanaan_penugasan,K.tao_fao,K.program_pengawasan,K.anggaran_waktu,K.perencanaan_pengawasan_selesai,
					ST.id_st, ST.tahun, ST.no_st, ST.jenis, ST.kegiatan,  ST.start, ST.end
					FROM km4 as K, st as ST
					WHERE K.id_st=$id_st AND ST.id_st=K.id_st
					";
        $data['record_km4']=  $this->db->query($query)->result();
		$data['km']         = $this->db->query($query)->row_array();
		
		
	
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/data',$data);   
    }
	
	function post()
    {
        if(isset($_POST['submit']))
        {
            $id_st 					=   $this->input->post('id_st');
            $tujuan_satker 			=   $this->input->post('tujuan_satker');
            $tahun 					=   $this->input->post('tahun');
            $dasar_penugasan 		=   $this->input->post('dasar_penugasan');
            $jenis_penugasan 			=   $this->input->post('jenis_penugasan');
            $tujuan_pengawasan 			=   $this->input->post('tujuan_pengawasan');
            $sasaran 			=   $this->input->post('sasaran');
            $start 			=   $this->input->post('start');
            $end 			=   $this->input->post('end');
            $alamat 			=   $this->input->post('alamat');
            $no_kp 			=   $this->input->post('no_kp');
            $dalnis 			=   $this->input->post('dalnis');
            $ketua_tim 			=   $this->input->post('ketua_tim');
            $status_ketua_tim 			=   $this->input->post('status_ketua_tim');
            $irban_wil 			=   $this->input->post('irban_wil');
            $kp 			=   $this->input->post('kp');
            $jenis_tujuan_sasaran 			=   $this->input->post('jenis_tujuan_sasaran');
            $misi_tujuan 			=   $this->input->post('misi_tujuan');
            $informasi 			=   $this->input->post('informasi');
            $lhp_terakhir 			=   $this->input->post('lhp_terakhir');
            $lhp_ekstern 			=   $this->input->post('lhp_ekstern');
            $perundangan 			=   $this->input->post('perundangan');
            $perencanaan_penugasan 			=   $this->input->post('perencanaan_penugasan');
            $tao_fao 			=   $this->input->post('tao_fao');
            $program_pengawasan 			=   $this->input->post('program_pengawasan');
            $anggaran_waktu 			=   $this->input->post('anggaran_waktu');
            $perencanaan_pengawasan_selesai 			=   $this->input->post('perencanaan_pengawasan_selesai');
          
           
          
            $data   		=   array('id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker,'tahun'=>$tahun,'dasar_penugasan'=>$dasar_penugasan,
				'jenis_penugasan'=>$jenis_penugasan,'tujuan_pengawasan'=>$tujuan_pengawasan, 'sasaran'=>$sasaran,	'start'=>$start,
				'end'=>$end,'alamat'=>$alamat, 'no_kp'=>$no_kp,	'dalnis'=>$dalnis,
				'ketua_tim'=>$ketua_tim,'status_ketua_tim'=>$status_ketua_tim, 'irban_wil'=>$irban_wil,	'kp'=>$kp,
				'jenis_tujuan_sasaran'=>$jenis_tujuan_sasaran,'misi_tujuan'=>$misi_tujuan, 'informasi'=>$informasi,	'lhp_terakhir'=>$lhp_terakhir,
				'lhp_ekstern'=>$lhp_ekstern,'perundangan'=>$perundangan, 'perencanaan_penugasan'=>$perencanaan_penugasan,'tao_fao'=>$tao_fao,
				'program_pengawasan'=>$program_pengawasan,'anggaran_waktu'=>$anggaran_waktu, 'perencanaan_pengawasan_selesai'=>$perencanaan_pengawasan_selesai,'inputer'=> $this->session->userdata('nip'),'post_time'=> date('Y-m-d')	);
				
				
            $this->db->insert($this->tables,$data);
			redirect (base_url().''.$this->uri->segment(1).'/data/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
			
        }
        else
        {
			$nip    =  $this->session->userdata('nip');
			$id_st  =  $this->uri->segment(3);
			$query  =  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
							S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.ttd,
							Peg.nip, Peg.nama
							
							FROM st as S, st_pegawai as SP, pegawai as Peg
							WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Pengendali Teknis'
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
			$st_pegawai  =  "SELECT SP.id_st_pegawai,SP.id_st, SP.nip, SP.jabatan_st,ST.id_st
						FROM st_pegawai as SP, st as ST
						WHERE SP.id_st=$id_st AND ST.jenis='1' AND SP.id_st=ST.id_st 
						";
	
			$data['record2']=  $this->db->query($st_pegawai)->result();
			$data['STT']         = $this->db->query($st_pegawai)->row_array();
			
			//status KT
			$cek = "SELECT * FROM mst_status_ketua";
			$data['status_kt']=  $this->db->query($cek)->result_array();
			
			//Irban
			$ban = "SELECT * FROM pegawai WHERE jabatan_pegawai in ('Inspektur Daerah','Sekretaris Inspektorat Daerah','Kepala Inspektur Pembantu Wilayah I','Kepala Inspektur Pembantu Wilayah II','Kepala Inspektur Pembantu Wilayah III') AND status='1'";	
			$data['irban']=  $this->db->query($ban)->result_array();

			//cheklist
			$cek = "SELECT * FROM mst_cheklist";
			$data['cek']=  $this->db->query($cek)->result_array();
			
			
            $data['title']=  $this->title;
            $this->template->load('template', $this->folder.'/post',$data);
        }
    }
	
	 function edit()
    {
        if(isset($_POST['submit']))
        {
            $id_km4 				=   $this->input->post('id_km4');
            $id_st 					=   $this->input->post('id_st');
            $tujuan_satker 			=   $this->input->post('tujuan_satker');
            $tahun 					=   $this->input->post('tahun');
            $dasar_penugasan 		=   $this->input->post('dasar_penugasan');
            $jenis_penugasan 		=   $this->input->post('jenis_penugasan');
            $tujuan_pengawasan 		=   $this->input->post('tujuan_pengawasan');
            $sasaran 				=   $this->input->post('sasaran');
            $start 					=   $this->input->post('start');
            $end 					=   $this->input->post('end');
            $alamat 			=   $this->input->post('alamat');
            $no_kp 			=   $this->input->post('no_kp');
            $dalnis 			=   $this->input->post('dalnis');
            $ketua_tim 			=   $this->input->post('ketua_tim');
            $status_ketua_tim 			=   $this->input->post('status_ketua_tim');
            $irban_wil 			=   $this->input->post('irban_wil');
            $kp 			=   $this->input->post('kp');
            $jenis_tujuan_sasaran 			=   $this->input->post('jenis_tujuan_sasaran');
            $misi_tujuan 			=   $this->input->post('misi_tujuan');
            $informasi 			=   $this->input->post('informasi');
            $lhp_terakhir 			=   $this->input->post('lhp_terakhir');
            $lhp_ekstern 			=   $this->input->post('lhp_ekstern');
            $perundangan 			=   $this->input->post('perundangan');
            $perencanaan_penugasan 			=   $this->input->post('perencanaan_penugasan');
            $tao_fao 			=   $this->input->post('tao_fao');
            $program_pengawasan 			=   $this->input->post('program_pengawasan');
            $anggaran_waktu 			=   $this->input->post('anggaran_waktu');
            $perencanaan_pengawasan_selesai 			=   $this->input->post('perencanaan_pengawasan_selesai');
     	
            $data   		=   array('id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker,'tahun'=>$tahun,'dasar_penugasan'=>$dasar_penugasan,
				'jenis_penugasan'=>$jenis_penugasan,'tujuan_pengawasan'=>$tujuan_pengawasan, 'sasaran'=>$sasaran,	'start'=>$start,
				'end'=>$end,'alamat'=>$alamat, 'no_kp'=>$no_kp,	'dalnis'=>$dalnis,
				'ketua_tim'=>$ketua_tim,'status_ketua_tim'=>$status_ketua_tim, 'irban_wil'=>$irban_wil,	'kp'=>$kp,
				'jenis_tujuan_sasaran'=>$jenis_tujuan_sasaran,'misi_tujuan'=>$misi_tujuan, 'informasi'=>$informasi,	'lhp_terakhir'=>$lhp_terakhir,
				'lhp_ekstern'=>$lhp_ekstern,'perundangan'=>$perundangan, 'perencanaan_penugasan'=>$perencanaan_penugasan,'tao_fao'=>$tao_fao,
				'program_pengawasan'=>$program_pengawasan,'anggaran_waktu'=>$anggaran_waktu, 'perencanaan_pengawasan_selesai'=>$perencanaan_pengawasan_selesai,'inputer'=> $this->session->userdata('nip'),'post_time'=> date('Y-m-d')	);
								
            $this->mcrud->update($this->tables,$data, $this->pk,$id_km4);
           redirect (base_url().''.$this->uri->segment(1).'/data/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {
            $data['title']	=  $this->title;
            $id 	 		=  $this->uri->segment(3);
            $id_st          =  $this->uri->segment(4);
            $tujuan_satker  =  $this->uri->segment(5);
            $tahun          =  $this->uri->segment(6);
		
			//status KT
			$cek = "SELECT * FROM mst_status_ketua";
			$data['status_kt']=  $this->db->query($cek)->result_array();
			
			
			//Irban
			$ban = "SELECT * FROM pegawai WHERE jabatan_pegawai in ('1','2','3','4','5') AND status='1'";	
			$data['irban']=  $this->db->query($ban)->result_array();
			
			//cheklist
			$cek = "SELECT * FROM mst_cheklist";
			$data['cek']=  $this->db->query($cek)->result_array();
			
            $data['r']  	=  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();
            $this->template->load('template', $this->folder.'/edit',$data);
        }
    }
	
	function cetak()
    {   //st heading
		$nip    =  $this->session->userdata('nip');
		$id_st  =  $this->uri->segment(4);
		$query  =  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.ttd,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Pengendali Teknis'
					 AND Peg.nip=$nip
					";
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		

		//data km4
		$id_km4  =  $this->uri->segment(3);
		$id_st  =  $this->uri->segment(4);
		$query  =  "SELECT K.id_km4, K.tujuan_satker, K.tahun, K.id_st, K.dasar_penugasan, K.jenis_penugasan, K.tujuan_pengawasan, K.sasaran, K.start, K.end,
					K.alamat,K.no_kp, K.dalnis, K.ketua_tim, K.status_ketua_tim, K.irban_wil, K.kp,K.jenis_tujuan_sasaran,K.misi_tujuan,K.informasi,K.lhp_terakhir,
					K.lhp_ekstern,K.perundangan,K.perencanaan_penugasan,K.tao_fao,K.program_pengawasan,K.anggaran_waktu,K.perencanaan_pengawasan_selesai,
					ST.id_st, ST.tahun, ST.no_st, ST.jenis, ST.kegiatan,  ST.start, ST.end
					FROM km4 as K, st as ST
					WHERE K.id_km4=$id_km4 AND K.id_st=$id_st AND ST.id_st=K.id_st
					";
        $data['record_km4']=  $this->db->query($query)->result();
		$data['km']         = $this->db->query($query)->row_array();
		
		
	
        $data['title']=  $this->title;
		$this->load->view('km4/cetak',$data);		
    }
	
	function cetak_kt()
    {   //st heading
		$nip    =  $this->session->userdata('nip');
		$id_st  =  $this->uri->segment(3);
		$query  =  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.ttd,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Ketua Tim'
					 AND Peg.nip=$nip
					";
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		
		//data km4
		$id_st  =  $this->uri->segment(3);
		$query  =  "SELECT K.id_km4, K.tujuan_satker, K.tahun, K.id_st, K.dasar_penugasan, K.jenis_penugasan, K.tujuan_pengawasan, K.sasaran, K.start, K.end,
					K.alamat,K.no_kp, K.dalnis, K.ketua_tim, K.status_ketua_tim, K.irban_wil, K.kp,K.jenis_tujuan_sasaran,K.misi_tujuan,K.informasi,K.lhp_terakhir,
					K.lhp_ekstern,K.perundangan,K.perencanaan_penugasan,K.tao_fao,K.program_pengawasan,K.anggaran_waktu,K.perencanaan_pengawasan_selesai,
					ST.id_st, ST.tahun, ST.no_st, ST.jenis, ST.kegiatan,  ST.start, ST.end
					FROM km4 as K, st as ST
					WHERE K.id_st=$id_st AND ST.id_st=K.id_st
					";
        $data['record_km4']=  $this->db->query($query)->result();
		$data['km']         = $this->db->query($query)->row_array();
		
        $data['title']=  $this->title;
		$this->load->view('km4/cetak_kt',$data);		
    }
	
	
}
