<?php
class rekomendasi extends CI_Controller{
    
    var $folder =   "rekomendasi";
    var $tables =   "rekomendasi";
    var $pk     =   "id_rekomendasi";
    var $title  =   "Kertas Kerja Audit Simpulan Rekomendasi";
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
			
            $id_kka_simpulan 	=   $this->input->post('id_kka_simpulan');
            $id_kka_ikhtisar 	=   $this->input->post('id_kka_ikhtisar');
            $id_st 			=   $this->input->post('id_st');
            $tujuan_satker 	=   $this->input->post('tujuan_satker');
			$tahun 			=   $this->input->post('tahun');
			$id_no_pka_audit 	=   $this->input->post('id_no_pka_audit');
			$anggota 				=   $this->input->post('anggota');
            $rekomendasi			=   $this->input->post('rekomendasi');
            $kode_rekomendasi 		=   $this->input->post('kode_rekomendasi');
            $rekomendasi_financial 		=   $this->input->post('rekomendasi_financial');
           
            $data   		=   array('id_kka_simpulan'=>$id_kka_simpulan,'id_kka_ikhtisar'=>$id_kka_ikhtisar, 
										'id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun,'id_no_pka_audit'=>$id_no_pka_audit,'anggota'=>$anggota,'rekomendasi'=>$rekomendasi,'kode_rekomendasi'=>$kode_rekomendasi, 'rekomendasi_financial'=>$rekomendasi_financial, 'inputer'=> $this->session->userdata('nip'),
										'post_time'=> date('Y-m-d')	);
            $this->db->insert($this->tables,$data);
			
			redirect('kka_ikhtisar/reviu/'.$anggota.'/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {
			
		//SIMPULAN KKA Audit
		$nip    =  $this->session->userdata('nip');
		$id_kka_simpulan  =  $this->uri->segment(3);
		$id_kka_ikhtisar  =  $this->uri->segment(4);
		$id_no_pka_audit  =  $this->uri->segment(6);
		$id_st  =  $this->uri->segment(7);
		
	
		
		
		$simpulan = " SELECT * FROM kka_simpulan WHERE id_kka_simpulan=$id_kka_simpulan";
		
        $data['record2']=  $this->db->query($simpulan)->result();
		$data['p']         = $this->db->query($simpulan)->row_array();
		
		//Kode Rekomendasi
		$query = "SELECT kode,ket FROM kode_rekomen";
		$data['record_kode_rekomendasi']=  $this->db->query($query)->result_array();
			
			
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
			$id_st 					=   $this->input->post('id_st');
            $tujuan_satker 			=   $this->input->post('tujuan_satker');
			$tahun 					=   $this->input->post('tahun');
			$id_no_pka_audit 		=   $this->input->post('id_no_pka_audit');
			$anggota 				=   $this->input->post('anggota');
            $rekomendasi			=   $this->input->post('rekomendasi');
            $kode_rekomendasi		=   $this->input->post('kode_rekomendasi');
            $rekomendasi_financial 	=   $this->input->post('rekomendasi_financial');
           
			$data   		=   array('id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun, 
										'id_no_pka_audit'=>$id_no_pka_audit, 'anggota'=>$anggota,'rekomendasi'=>$rekomendasi,'kode_rekomendasi'=>$kode_rekomendasi,'rekomendasi_financial'=>$rekomendasi_financial, 'inputer'=> $this->session->userdata('nip'),
										'post_time'=> date('Y-m-d')	);
					
            $this->mcrud->update($this->tables,$data, $this->pk,$id);
            redirect('kka_ikhtisar/reviu/'.$anggota.'/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {		
            $data['title']	=  $this->title;
            $id 	 		=  $this->uri->segment(3);
			
			//Kode Rekomendasi
			$query = "SELECT kode,ket FROM kode_rekomen";
			$data['record_kode_rekomendasi']=  $this->db->query($query)->result_array();
           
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
		$this->load->view('rekomendasi/cetak',$data);
	
    }
	
	function send()
    {
        if(isset($_POST['submit']))
        {
			$id_st = $this->input->post('id_st');
            $tujuan_satker = $this->input->post('tujuan_satker');
            $tahun = $this->input->post('tahun');
            $status = $this->input->post('status');
            $status_rekomendasi = $this->input->post('status_rekomendasi');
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
					"status_rekomendasi"  			=> $_POST['status_rekomendasi'],
					"id_kka_simpulan"  			=> $_POST['id_kka_simpulan'][$key],
					"id_kka_ikhtisar"  			=> $_POST['id_kka_ikhtisar'][$key],
					"anggota"  					=> $_POST['anggota'][$key],
					"id_rekomendasi"  			=> $_POST['id_rekomendasi'][$key],
					"id_no_pka_audit"  			=> $_POST['id_no_pka_audit'][$key],
					"rekomendasi"  				=> $_POST['rekomendasi'][$key],
					"kode_rekomendasi"  		=> $_POST['kode_rekomendasi'][$key],
					"rekomendasi_financial"  	=> $_POST['rekomendasi_financial'][$key],
					'inputer'					=> $this->session->userdata('nip'),
					'post_time'					=> date('Y-m-d')
						
				);
			}    
           
			$test= $this->db->insert_batch('rekomendasi_fix', $result); // fungsi  untuk menyimpan multi array ke database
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
		
		//rekomendasi
		$nip    =  $this->session->userdata('nip');
		$id_no_pka_audit  =  $this->uri->segment(3);
		$id_st  =  $this->uri->segment(4);
		
		$rekomendasi = " SELECT REK.id_rekomendasi, REK.id_kka_simpulan, REK.id_kka_ikhtisar, REK.id_st, REK.tujuan_satker, REK.tahun,
								REK.id_no_pka_audit, REK.anggota, REK.rekomendasi, REK.kode_rekomendasi, REK.rekomendasi_financial,
								SIM.id_kka_simpulan, SIM.id_kka_ikhtisar,
								IK.id_kka_ikhtisar
						FROM rekomendasi as REK , kka_simpulan as SIM, kka_ikhtisar as IK	
						WHERE REK.id_kka_simpulan=SIM.id_kka_simpulan AND REK.id_kka_ikhtisar=IK.id_kka_ikhtisar AND
						REK.id_st=$id_st AND REK.anggota=$nip AND REK.id_no_pka_audit=$id_no_pka_audit 
					";
					
        $data['record_rek']=  $this->db->query($rekomendasi)->result();
		$data['S']         = $this->db->query($rekomendasi)->row_array();
		
		$data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/send',$data);   
        }
    }
		
	
}


