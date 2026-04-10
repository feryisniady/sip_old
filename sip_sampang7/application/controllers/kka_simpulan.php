<?php
class kka_simpulan extends CI_Controller{
    
    var $folder =   "kka_simpulan";
    var $tables =   "kka_simpulan";
    var $pk     =   "id_kka_simpulan";
    var $title  =   "Kertas Kerja Audit Simpulan";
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

	function post()
    {
        if(isset($_POST['submit']))
        {
			
            $id_kka_ikhtisar 	=   $this->input->post('id_kka_ikhtisar');
            $id_pka_audit_dalnis_fix 	=   $this->input->post('id_pka_audit_dalnis_fix');
            $id_st 			=   $this->input->post('id_st');
            $tujuan_satker 	=   $this->input->post('tujuan_satker');
			$tahun 			=   $this->input->post('tahun');
			$id_no_pka_audit 	=   $this->input->post('id_no_pka_audit');
			$anggota 				=   $this->input->post('anggota');
            $kondisi			=   $this->input->post('kondisi');
            $sebab			=   $this->input->post('sebab');
            $akibat			=   $this->input->post('akibat');
            $kriteria			=   $this->input->post('kriteria');
            $kode_temuan 		=   $this->input->post('kode_temuan');
            $financial 		=   $this->input->post('financial');
           
            $data   		=   array('id_kka_ikhtisar'=>$id_kka_ikhtisar, 'id_pka_audit_dalnis_fix'=>$id_pka_audit_dalnis_fix,
										'id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun, 
										'id_no_pka_audit'=>$id_no_pka_audit, 'anggota'=>$anggota,'kondisi'=>$kondisi,'sebab'=>$sebab,'akibat'=>$akibat,'kriteria'=>$kriteria,'kode_temuan'=>$kode_temuan, 'financial'=>$financial, 'inputer'=> $this->session->userdata('nip'),
										'post_time'=> date('Y-m-d')	);
            $this->db->insert($this->tables,$data);
			
			redirect('kka_ikhtisar/reviu/'.$anggota.'/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {
			
		//IKHTISAR KKA Audit
		$nip    =  $this->session->userdata('nip');
		$id_kka_ikhtisar  =  $this->uri->segment(3);
		$id_no_pka_audit  =  $this->uri->segment(5);
		$id_st  =  $this->uri->segment(6);
		

		$ikhtisar = " SELECT IK.id_kka_ikhtisar, IK.id_st, IK.tujuan_satker, IK.tahun, IK.id_pka_audit_dalnis_fix,
							IK.id_no_pka_audit, IK.anggota, IK.rencana_waktu, IK.observasi, 
							 PK.id_pka_audit_dalnis_fix,PK.prosedur
						FROM kka_ikhtisar as IK , pka_audit_dalnis_fix as PK	
						WHERE IK.id_st=$id_st AND IK.anggota=$nip AND IK.id_no_pka_audit=$id_no_pka_audit AND IK.id_kka_ikhtisar=$id_kka_ikhtisar
						AND IK.id_pka_audit_dalnis_fix=PK.id_pka_audit_dalnis_fix 
					";
        $data['record2']=  $this->db->query($ikhtisar)->result();
		$data['p']         = $this->db->query($ikhtisar)->row_array();
		
		//Kode Temuan
		$query = "SELECT kode,ket FROM kode_temuan";
		$data['record_kode_temuan']=  $this->db->query($query)->result_array();
			
			
            $data['title']=  $this->title;
            $data['desc']="";
            $this->template->load('template', $this->folder.'/post',$data);
        }
    }
	
	function edit()
    {
        if(isset($_POST['submit']))
        {
			$id 	 				= 	$this->input->post('id');
			$id_st 			=   $this->input->post('id_st');
            $tujuan_satker 	=   $this->input->post('tujuan_satker');
			$tahun 			=   $this->input->post('tahun');
			$id_no_pka_audit 	=   $this->input->post('id_no_pka_audit');
			$anggota 				=   $this->input->post('anggota');
            $kondisi			=   $this->input->post('kondisi');
            $sebab			=   $this->input->post('sebab');
            $akibat			=   $this->input->post('akibat');
			$kriteria			=   $this->input->post('kriteria');
            $kode_temuan 		=   $this->input->post('kode_temuan');
            $financial 		=   $this->input->post('financial');
           
			$data   		=   array('id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun, 
										'id_no_pka_audit'=>$id_no_pka_audit, 'anggota'=>$anggota,'kondisi'=>$kondisi,'sebab'=>$sebab,'akibat'=>$akibat,'kriteria'=>$kriteria,'kode_temuan'=>$kode_temuan, 'financial'=>$financial, 'inputer'=> $this->session->userdata('nip'),
										'post_time'=> date('Y-m-d')	);
					
            $this->mcrud->update($this->tables,$data, $this->pk,$id);
            redirect('kka_ikhtisar/reviu/'.$anggota.'/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {		
            $data['title']	=  $this->title;
            $id 	 		=  $this->uri->segment(3);
			
			//Kode Temuan
			$query = "SELECT kode,ket FROM kode_temuan";
			$data['record_kode_temuan']=  $this->db->query($query)->result_array();
           
            $data['r']  	 =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();
            $this->template->load('template', $this->folder.'/edit',$data);
        }
    }
	
	function delete()
    {	
        $id     =  $this->uri->segment(3);
        $anggota     =  $this->uri->segment(4);
        $id_no_pka_audit     =  $this->uri->segment(5);
        $id_st     =  $this->uri->segment(6);
        $tujuan_satker     =  $this->uri->segment(7);
        $tahun     =  $this->uri->segment(8);
        $chekid = $this->db->get_where($this->tables,array($this->pk=>$id));
        if($chekid->num_rows()>0)
        {
            $this->mcrud->delete($this->tables,  $this->pk,  $this->uri->segment(3));
        }
		 redirect('kka_ikhtisar/reviu/'.$anggota.'/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
    }
	
	
	function cetak()
    {       
		
		//kartu_penugasan
		$nip    =  $this->session->userdata('nip');
		$id_no_pka_audit  =  $this->uri->segment(4);
		$id_st  =  $this->uri->segment(5);
		$query  =  "SELECT KP.id_kartu_penugasan, KP.id_st, KP.tujuan_satker, KP.tahun, KP.no_kp, KP.kegiatan, KP.nip, KP.alamat, 
					KP.no_pkpt, KP.program, KP.sasaran, KP.tujuan, KP.dalnis,
					ST.id_st, ST.tahun, ST.no_st, ST.jenis, ST.kegiatan,  ST.start, ST.end
					FROM kartu_penugasan as KP, st as ST
					WHERE KP.id_st=$id_st AND ST.id_st=KP.id_st
					";
        $data['record_kp']	=  $this->db->query($query)->result();
		$data['kp']         = $this->db->query($query)->row_array();
		
		//ttd Pengendali Mutu
		$id_st  =  $this->uri->segment(5);
		$query5  =  "SELECT * FROM st_pegawai WHERE id_st=$id_st AND jabatan_st='Pengendali Mutu'";
		$data['ttd_daltu']         = $this->db->query($query5)->row_array();
		$data['r']=  $this->db->query($query5)->result();
		
		
        $data['title']=  $this->title;
		$this->load->view('kka_simpulan/cetak',$data);
	
    }
	
	function send()
    {
        if(isset($_POST['submit']))
        {
			$id_st = $this->input->post('id_st');
            $tujuan_satker = $this->input->post('tujuan_satker');
            $tahun = $this->input->post('tahun');
            $status = $this->input->post('status');
            $status_temuan = $this->input->post('status_temuan');
            $nm = $this->input->post('anggota');
			$result = array();
			foreach($nm AS $key => $val)
			{
			$result[] = array
				(
					"id_st"  					=> $_POST['id_st'],
					"tujuan_satker"  			=> $_POST['tujuan_satker'],
					"tahun"  					=> $_POST['tahun'],
					"status"  					=> $_POST['status'],
					"status_temuan"  			=> $_POST['status_temuan'],
					"id_kka_simpulan"  			=> $_POST['id_kka_simpulan'][$key],
					"id_kka_ikhtisar"  			=> $_POST['id_kka_ikhtisar'][$key],
					"anggota"  					=> $_POST['anggota'][$key],
					"id_no_pka_audit"  			=> $_POST['id_no_pka_audit'][$key],
					"id_pka_audit_dalnis_fix"  	=> $_POST['id_pka_audit_dalnis_fix'][$key],
					"kondisi"  					=> $_POST['kondisi'][$key],
					"kriteria"  				=> $_POST['kriteria'][$key],
					"sebab"  					=> $_POST['sebab'][$key],
					"akibat"  					=> $_POST['akibat'][$key],
					"kode_temuan"  				=> $_POST['kode_temuan'][$key],
					"financial"  				=> $_POST['financial'][$key],
					'inputer'					=> $this->session->userdata('nip'),
					'post_time'					=> date('Y-m-d')
						
				);
			}    
           
			$test= $this->db->insert_batch('kka_simpulan_fix', $result); // fungsi  untuk menyimpan multi array ke database
            redirect('no_pka_audit/anggota/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);	
        }
        else
        {
			//kartu_penugasan
		$nip    =  $this->session->userdata('nip');
		$id_no_pka_audit  =  $this->uri->segment(3);
		$id_st  =  $this->uri->segment(4);
		$query  =  "SELECT KP.id_kartu_penugasan, KP.id_st, KP.tujuan_satker, KP.tahun, KP.no_kp, KP.kegiatan, KP.nip, KP.alamat, 
					KP.no_pkpt, KP.program, KP.sasaran, KP.tujuan, 
					ST.id_st, ST.tahun, ST.no_st, ST.jenis, ST.kegiatan,  ST.start, ST.end
					FROM kartu_penugasan as KP, st as ST
					WHERE KP.id_st=$id_st AND ST.id_st=KP.id_st
					";
        $data['record']=  $this->db->query($query)->result();
		$data['kp']         = $this->db->query($query)->row_array();
		
		//no_pka
		$id_st  =  $this->uri->segment(4);
		$query  =  "SELECT NO.id_no_pka_audit, NO.no_pka_audit, NO.id_st, NO.tujuan_satker, NO.tahun,
					ST.id_st, ST.tahun, ST.no_st, ST.jenis, ST.kegiatan,  ST.start, ST.end
					FROM no_pka_audit as NO, st as ST
					WHERE NO.id_st=$id_st AND ST.id_st=NO.id_st
					";
        $data['record_3']=  $this->db->query($query)->result();
		$data['NO']         = $this->db->query($query)->row_array();
		
		//Simpulan KKA Audit
		$nip    =  $this->session->userdata('nip');
		$id_no_pka_audit  =  $this->uri->segment(3);
		$id_st  =  $this->uri->segment(4);
		
		$simpulan = " SELECT SIM.id_kka_simpulan, SIM.id_kka_ikhtisar, SIM.id_no_pka_audit,
							SIM.id_st, SIM.tujuan_satker, SIM.tahun, SIM.anggota, SIM.kondisi, SIM.sebab, SIM.akibat, SIM.kode_temuan, SIM.financial,SIM.id_pka_audit_dalnis_fix,SIM.kriteria,
							IK.id_kka_ikhtisar, IK.id_no_pka_audit, IK.anggota, IK.observasi
						FROM kka_simpulan as SIM , kka_ikhtisar as IK	
						WHERE SIM.id_kka_ikhtisar=IK.id_kka_ikhtisar AND SIM.id_st=$id_st AND SIM.anggota=$nip AND SIM.id_no_pka_audit=$id_no_pka_audit 
					";
		
        $data['record_S']=  $this->db->query($simpulan)->result();
		$data['S']         = $this->db->query($simpulan)->row_array();
		
		$data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/send',$data);   
        }
    }
	
	function cetak_ketua()
    {       
		
		//kartu_penugasan
		
		$id_no_pka_audit  =  $this->uri->segment(3);
		$id_st  =  $this->uri->segment(4);
		$query  =  "SELECT KP.id_kartu_penugasan, KP.id_st, KP.tujuan_satker, KP.tahun, KP.no_kp, KP.kegiatan, KP.nip, KP.alamat, 
					KP.no_pkpt, KP.program, KP.sasaran, KP.tujuan, KP.dalnis,
					ST.id_st, ST.tahun, ST.no_st, ST.jenis, ST.kegiatan,  ST.start, ST.end
					FROM kartu_penugasan as KP, st as ST
					WHERE KP.id_st=$id_st AND ST.id_st=KP.id_st
					";
        $data['record_kp']	=  $this->db->query($query)->result();
		$data['kp']         = $this->db->query($query)->row_array();
		
		//ttd Pengendali Mutu
		$id_st  =  $this->uri->segment(4);
		$query5  =  "SELECT * FROM st_pegawai WHERE id_st=$id_st AND jabatan_st='Pengendali Mutu'";
		$data['ttd_daltu']         = $this->db->query($query5)->row_array();
		$data['r']=  $this->db->query($query5)->result();
		
		
        $data['title']=  $this->title;
		$this->load->view('kka_simpulan/cetak_ketua',$data);
	
    }
		
	
}


