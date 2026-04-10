<?php
class pka_audit extends CI_Controller{
    
    var $folder =   "pka_audit";
    var $tables =   "pka_audit";
    var $pk     =   "id_pka_audit";
    var $title  =   "Program Kerja";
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
		
		$nip    =  $this->session->userdata('nip');
		$id_st  =  $this->uri->segment(4);
		
		//Prosedur PKA Audit
		$nip    =  $this->session->userdata('nip');
		$id_no_pka_audit  =  $this->uri->segment(3);
		$id_st  =  $this->uri->segment(4);
		$prosedur  =  "SELECT PK.id_pka_audit, PK.id_no_pka_audit, PK.id_st,PK.tujuan_satker,PK.rencana_anggota, PK.rencana_waktu, PK.prosedur,
					ST.id_st, ST.tahun, ST.no_st, ST.jenis, ST.kegiatan,  ST.start, ST.end

					FROM pka_audit as PK, st as ST
					WHERE PK.id_st=$id_st AND PK.id_no_pka_audit=$id_no_pka_audit AND ST.id_st=PK.id_st 
					";
        $data['record2']=  $this->db->query($prosedur)->result();
		$data['p']         = $this->db->query($prosedur)->row_array();
	
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/data',$data);   
   
    }
	
	function post()
    {
        if(isset($_POST['submit']))
        {
          
            $id_no_pka_audit 	=   $this->input->post('id_no_pka_audit');
            $id_st 			=   $this->input->post('id_st');
            $nip 			=   $this->input->post('nip');
            $tujuan_satker 	=   $this->input->post('tujuan_satker');
            $prosedur			=   $this->input->post('prosedur');
            $rencana_anggota 		=   $this->input->post('rencana_anggota');
            $rencana_waktu 		=   $this->input->post('rencana_waktu');
            $tahun 			=   $this->input->post('tahun');
          
            $data   		=   array('id_no_pka_audit'=>$id_no_pka_audit, 'id_st'=>$id_st,'nip'=>$nip,'tujuan_satker'=>$tujuan_satker, 
												'prosedur'=>$prosedur, 'rencana_anggota'=>$rencana_anggota,'rencana_waktu'=>$rencana_waktu,	'tahun'=>$tahun,
												'post_time'=> date('Y-m-d')	);
            $this->db->insert($this->tables,$data);
			//redirect (base_url().''.$this->uri->segment(1).'/data/'.$id_st);
			redirect('pka_audit/data/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {
			$nip    =  $this->session->userdata('nip');
			$id_st  =  $this->uri->segment(4);
            $query  =  "SELECT STT.id_st, STT,no_st, STT.tahun,
								STP.id_st, STP.nip
								FROM st as STT, st_pegawai as STP
								WHERE STT.id_st=STP.id_st AND STP.nip=$nip AND STP.jabatan_st='Ketua Tim' ";
			
			//Prosedur PKA Audit
			$nip    =  $this->session->userdata('nip');
			$id_st  =  $this->uri->segment(4);
			$prosedur  =  "SELECT PK.id_pka_audit, PK.id_st,PK.tujuan_satker,PK.rencana_anggota, PK.rencana_waktu, PK.prosedur,
						ST.id_st, ST.tahun, ST.no_st, ST.jenis, ST.kegiatan,  ST.start, ST.end

						FROM pka_audit as PK, st as ST
						WHERE PK.id_st=$id_st AND ST.id_st=PK.id_st 
						";
			$data['record2']=  $this->db->query($prosedur)->result();
			$data['p']         = $this->db->query($prosedur)->row_array();
			
			//anggota tim
			$id_st  =  $this->uri->segment(4);
			$query = "SELECT nip,jabatan_st FROM st_pegawai where id_st = $id_st AND jabatan_st ='Anggota'";
			$data['record3']=  $this->db->query($query)->result_array();
			
			//jam pengawasan
			$jp = "SELECT * FROM mst_jp";
			$data['jam_pengawasan']=  $this->db->query($jp)->result_array();
			
			$id_st  =  $this->uri->segment(3);
            $data['title']=  $this->title;
            $data['desc']="";
            $this->template->load('template', $this->folder.'/post',$data);
        }
    }
	
	
	 function edit()
    {
        if(isset($_POST['submit']))
        {
            $id_pka_audit  		=   $this->input->post('id_pka_audit');
			$id_no_pka_audit  		=   $this->input->post('id_no_pka_audit');
            $id_st  			=   $this->input->post('id_st');
            $tujuan_satker  	=   $this->input->post('tujuan_satker');
            $tahun  			=   $this->input->post('tahun');
            $prosedur  			=   $this->input->post('prosedur');
            $rencana_anggota  	=   $this->input->post('rencana_anggota');
            $rencana_waktu    	=   $this->input->post('rencana_waktu');
          
            $data   =   array('id_no_pka_audit'=>$id_no_pka_audit,'id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker,'tahun'=>$tahun,'prosedur'=>$prosedur,'rencana_anggota'=>$rencana_anggota,
								'rencana_waktu'=>$rencana_waktu,'post_time'=> date('Y-m-d')	);
								
            $this->mcrud->update($this->tables,$data, $this->pk,$id_pka_audit);
			redirect('pka_audit/data/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {
            $data['title']	=  $this->title;
            $id 	 		=  $this->uri->segment(3);
            $id_no_pka_audit =  $this->uri->segment(4);
            $id_st          =  $this->uri->segment(5);
            $tujuan_satker  =  $this->uri->segment(6);
            $tahun          =  $this->uri->segment(7);
			
			//anggota tim
			$query = "SELECT nip,jabatan_st FROM st_pegawai where id_st = $id_st AND jabatan_st ='Anggota'";
			$data['record3']=  $this->db->query($query)->result_array();
			
			//jam pengawasan
			$jp = "SELECT * FROM mst_jp";
			$data['jam_pengawasan']=  $this->db->query($jp)->result_array();
			
            $data['r']  	 =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();
            $this->template->load('template', $this->folder.'/edit',$data);
        }
    }
	function delete()
    {	
        $id     =  $this->uri->segment(3);
        $id_no_pka_audit     =  $this->uri->segment(4);
        $id_st     =  $this->uri->segment(5);
        $tujuan_satker     =  $this->uri->segment(6);
        $tahun     =  $this->uri->segment(7);
        $chekid = $this->db->get_where($this->tables,array($this->pk=>$id));
        if($chekid->num_rows()>0)
        {
            $this->mcrud->delete($this->tables,  $this->pk,  $this->uri->segment(3));
        }
		redirect('pka_audit/data/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
    }
	
	
	function sent()
    {
        if(isset($_POST['submit']))
        {
			
            $id_st = $this->input->post('id_st');
            $tujuan_satker = $this->input->post('tujuan_satker');
            $tahun = $this->input->post('tahun');
			
            $nm = $this->input->post('no_pka');
			$result = array();
			foreach($nm AS $key => $val)
			{
			$result[] = array
				(
					"id_pka_audit"  	=> $_POST['id_pka_audit'][$key],
					"id_no_pka_audit"  	=> $_POST['id_no_pka_audit'][$key],
					"id_st"  			=> $_POST['id_st'],
					"tujuan_satker"  	=> $_POST['tujuan_satker'],
					"tahun"  			=> $_POST['tahun'],
					"nip"  				=> $_POST['nip'][$key],
					"prosedur"  		=> $_POST['prosedur'][$key],
					"rencana_anggota"  	=> $_POST['rencana_anggota'][$key],
					"rencana_waktu"  	=> $_POST['rencana_waktu'][$key],
					"no_pka"  			=> $_POST['no_pka'][$key],
					'post_time'			=> date('Y-m-d')
				);
			}    
           
			$test= $this->db->insert_batch('pka_audit_dalnis', $result); // fungsi  untuk menyimpan multi array ke database
			redirect('no_pka_audit/data/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {
			//Prosedur PKA Audit
			$nip    =  $this->session->userdata('nip');
			$id_no_pka_audit  =  $this->uri->segment(3);
			$id_st  =  $this->uri->segment(4);
			$tujuan_satker  =  $this->uri->segment(5);
			$tahun  =  $this->uri->segment(6);
			$prosedur  =  "SELECT PK.id_pka_audit, PK.id_no_pka_audit, PK.id_st,PK.tujuan_satker,PK.rencana_anggota, PK.rencana_waktu, PK.prosedur,
						ST.id_st, ST.tahun, ST.no_st
						
						FROM pka_audit as PK, st as ST
						WHERE  PK.id_st=$id_st AND PK.id_no_pka_audit=$id_no_pka_audit AND ST.id_st=PK.id_st 
						";
			$data['record']=  $this->db->query($prosedur)->result();
			$data['p']         = $this->db->query($prosedur)->row_array();		
			
			//no_pka
			$id_no_pka_audit  =  $this->uri->segment(3);
			$id_st  =  $this->uri->segment(4);
			$query  =  "SELECT NO.id_no_pka_audit, NO.no_pka_audit, NO.id_st, NO.tujuan_satker, NO.tahun,
						ST.id_st, ST.tahun, ST.no_st, ST.jenis, ST.kegiatan,  ST.start, ST.end
						FROM no_pka_audit as NO, st as ST
						WHERE NO.id_st=$id_st AND NO.id_no_pka_audit=$id_no_pka_audit AND ST.id_st=NO.id_st
						";
			$data['record_3']=  $this->db->query($query)->result();
			$data['NO']         = $this->db->query($query)->row_array();
		
		
		

        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/sent',$data);  
        }
    }	
	
	function cetak()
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
		
		//no_st
		$id_st  =  $this->uri->segment(3);
		$query2  =  "SELECT * FROM st WHERE id_st=$id_st ";
		$data['ST']         = $this->db->query($query2)->row_array();
		$data['r']=  $this->db->query($query2)->result();
		
		//no_pka
		$id_st  =  $this->uri->segment(4);
		$query  =  "SELECT NO.id_no_pka_audit, NO.no_pka_audit, NO.id_st, NO.tujuan_satker, NO.tahun,
					ST.id_st, ST.tahun, ST.no_st, ST.jenis, ST.kegiatan,  ST.start, ST.end
					FROM no_pka_audit as NO, st as ST
					WHERE NO.id_st=$id_st AND ST.id_st=NO.id_st
					";
        $data['record_3']=  $this->db->query($query)->result();
		$data['NO']         = $this->db->query($query)->row_array();
		
		//Prosedur PKA Audit
		$nip    =  $this->session->userdata('nip');
		$id_no_pka_audit  =  $this->uri->segment(3);
		$id_st  =  $this->uri->segment(4);
		$prosedur  =  "SELECT PK.id_pka_audit, PK.id_no_pka_audit, PK.id_st,PK.tujuan_satker,PK.rencana_anggota, PK.rencana_waktu, PK.prosedur,
					ST.id_st, ST.tahun, ST.no_st, ST.jenis, ST.kegiatan,  ST.start, ST.end

					FROM pka_audit as PK, st as ST
					WHERE PK.id_st=$id_st AND PK.id_no_pka_audit=$id_no_pka_audit AND ST.id_st=PK.id_st 
					";
        $data['record2']=  $this->db->query($prosedur)->result();
		$data['p']         = $this->db->query($prosedur)->row_array();
		
		
		//ttd dalnis
		$id_st  =  $this->uri->segment(4);
		$query3  =  "SELECT * FROM st_pegawai WHERE id_st=$id_st AND jabatan_st='Pengendali Teknis'";
		$data['ttd_dalnis']         = $this->db->query($query3)->row_array();
		$data['r']=  $this->db->query($query3)->result();
		
		//ttd Ketua Tim
		$id_st  =  $this->uri->segment(4);
		$query4  =  "SELECT * FROM st_pegawai WHERE id_st=$id_st AND jabatan_st='Ketua Tim'";
		$data['ttd_ketua']         = $this->db->query($query4)->row_array();
		$data['r']=  $this->db->query($query4)->result();
		
	
        $data['title']=  $this->title;
		$this->load->view('pka_audit/cetak',$data);
   
    }
	
}


