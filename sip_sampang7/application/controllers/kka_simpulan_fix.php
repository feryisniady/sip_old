<?php
class kka_simpulan_fix extends CI_Controller{
    
    var $folder =   "kka_simpulan_fix";
    var $tables =   "kka_simpulan_fix";
    var $pk     =   "id_kka_simpulan_fix";
    var $title  =   "Kertas Kerja Audit Simpulan";
    function __construct() {
        parent::__construct();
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
			
            $kondisi			=   $this->input->post('kondisi');
            $kriteria			=   $this->input->post('kriteria');
            $sebab			=   $this->input->post('sebab');
            $akibat			=   $this->input->post('akibat');
            $kode_temuan 		=   $this->input->post('kode_temuan');
            $financial 		=   $this->input->post('financial'); 
           
            $data   		=   array('id_kka_simpulan'=> microtime('true'),'id_kka_ikhtisar'=>$id_kka_ikhtisar, 'id_pka_audit_dalnis_fix'=>$id_pka_audit_dalnis_fix,
										'id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun, 
										'id_no_pka_audit'=>$id_no_pka_audit, 'anggota'=>$anggota,'kondisi'=>$kondisi,'kriteria'=>$kriteria,'sebab'=>$sebab,'akibat'=>$akibat,'kode_temuan'=>$kode_temuan, 'financial'=>$financial,'status'=>1,'status_temuan'=>B,'anggota'=> $this->session->userdata('nip'),'inputer'=> $this->session->userdata('nip'),
										'post_time'=> date('Y-m-d')	);
            $this->db->insert($this->tables,$data);
			
			redirect('kka_ikhtisar/reviu_ketua/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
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
	function post_notisi()
    {
        if(isset($_POST['submit']))
        {
			
            $id_kka_ikhtisar 	=   $this->input->post('id_kka_ikhtisar');
            $id_pka_audit_dalnis_fix 	=   $this->input->post('id_pka_audit_dalnis_fix');
            $id_st 			=   $this->input->post('id_st');
            $tujuan_satker 	=   $this->input->post('tujuan_satker');
			$tahun 			=   $this->input->post('tahun');
			$id_no_pka_audit 	=   $this->input->post('id_no_pka_audit');
			
            $kondisi			=   $this->input->post('kondisi');
            $kriteria			=   $this->input->post('kriteria');
            $sebab			=   $this->input->post('sebab');
            $akibat			=   $this->input->post('akibat');
            $kode_temuan 		=   $this->input->post('kode_temuan');
            $financial 		=   $this->input->post('financial'); 
           
            $data   		=   array('id_kka_simpulan'=> microtime('true'),'id_kka_ikhtisar'=>$id_kka_ikhtisar, 'id_pka_audit_dalnis_fix'=>$id_pka_audit_dalnis_fix,
										'id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun, 
										'id_no_pka_audit'=>$id_no_pka_audit, 'anggota'=>$anggota,'kondisi'=>$kondisi,'kriteria'=>$kriteria,'sebab'=>$sebab,'akibat'=>$akibat,'kode_temuan'=>$kode_temuan, 'financial'=>$financial,'status'=>1,'status_temuan'=>B,'anggota'=> $this->session->userdata('nip'),'inputer'=> $this->session->userdata('nip'),
										'post_time'=> date('Y-m-d')	);
            $this->db->insert($this->tables,$data);
			
			redirect('kka_ikhtisar/notisi/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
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
            $this->template->load('template', $this->folder.'/post_notisi',$data);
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
		
            $kondisi			=   $this->input->post('kondisi');
            $sebab			=   $this->input->post('sebab');
            $akibat			=   $this->input->post('akibat');
            $kode_temuan 		=   $this->input->post('kode_temuan');
            $financial 		=   $this->input->post('financial');
           
			$data   		=   array('id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun, 
										'id_no_pka_audit'=>$id_no_pka_audit,'kondisi'=>$kondisi,'sebab'=>$sebab,'akibat'=>$akibat,'kode_temuan'=>$kode_temuan, 'financial'=>$financial, 'anggota'=> $this->session->userdata('nip'),'inputer'=> $this->session->userdata('nip'),
										'post_time'=> date('Y-m-d')	);
					
            $this->mcrud->update($this->tables,$data, $this->pk,$id);
            redirect('kka_ikhtisar/reviu_ketua/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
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
	function edit_notisi()
    {
        if(isset($_POST['submit']))
        {
			$id 	 		= 	$this->input->post('id');
			$id_st 			=   $this->input->post('id_st');
            $tujuan_satker 	=   $this->input->post('tujuan_satker');
			$tahun 			=   $this->input->post('tahun');
			$id_no_pka_audit 	=   $this->input->post('id_no_pka_audit');
		
            $kondisi			=   $this->input->post('kondisi');
            $kriteria			=   $this->input->post('kriteria');
            $sebab			=   $this->input->post('sebab');
            $akibat			=   $this->input->post('akibat');
            $kode_temuan 		=   $this->input->post('kode_temuan');
            $financial 		=   $this->input->post('financial');
           
			$data   		=   array('id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun, 
										'id_no_pka_audit'=>$id_no_pka_audit,'kondisi'=>$kondisi,'kriteria'=>$kriteria,'sebab'=>$sebab,'akibat'=>$akibat,'kode_temuan'=>$kode_temuan, 'financial'=>$financial, 'anggota'=> $this->session->userdata('nip'),'inputer'=> $this->session->userdata('nip'),
										'post_time'=> date('Y-m-d')	);
					
            $this->mcrud->update($this->tables,$data, $this->pk,$id);
            redirect('kka_ikhtisar/notisi/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {		
            $data['title']	=  $this->title;
            $id 	 		=  $this->uri->segment(3);
			
			//Kode Temuan
			$query = "SELECT kode,ket FROM kode_temuan";
			$data['record_kode_temuan']=  $this->db->query($query)->result_array();
           
            $data['r']  	 =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();
            $this->template->load('template', $this->folder.'/edit_notisi',$data);
        }
    }
	
	function tanggapan()
    {
        if(isset($_POST['submit']))
        {
			$id 	 				= 	$this->input->post('id');
			$id_st 			=   $this->input->post('id_st');
            $tujuan_satker 	=   $this->input->post('tujuan_satker');
			$tahun 			=   $this->input->post('tahun');
			$id_no_pka_audit 	=   $this->input->post('id_no_pka_audit');
		
            $tanggapan		=   $this->input->post('tanggapan');
           
			$data   		=   array('id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun, 
										'id_no_pka_audit'=>$id_no_pka_audit,'tanggapan'=>$tanggapan,'inputer'=> $this->session->userdata('nip'),'post_time'=> date('Y-m-d')	);
					
            $this->mcrud->update($this->tables,$data, $this->pk,$id);
            redirect('kka_ikhtisar/notisi/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {		
            $data['title']	=  $this->title;
            $id 	 		=  $this->uri->segment(3);
			
			//Kode Temuan
			$query = "SELECT kode,ket FROM kode_temuan";
			$data['record_kode_temuan']=  $this->db->query($query)->result_array();
           
            $data['r']  	 =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();
            $this->template->load('template', $this->folder.'/tanggapan',$data);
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
		 redirect('kka_ikhtisar/reviu_ketua/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
    }
	
	function delete_notisi()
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
		 redirect('kka_ikhtisar/notisi/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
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
	
	function tl_status_temuan()
    {
        if(isset($_POST['submit']))
        {
			$id 	 		= 	$this->input->post('id');
			$id_st 			=   $this->input->post('id_st');
            $tujuan_satker 	=   $this->input->post('tujuan_satker');
			$tahun 			=   $this->input->post('tahun');
			
		
            $status_temuan	=   $this->input->post('status_temuan');
           
			$data   		=   array('id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun, 'status_temuan'=>$status_temuan,);
					
            $this->mcrud->update($this->tables,$data, $this->pk,$id);
            redirect('tl/matriks_tl/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {		
            $data['title']	=  $this->title;
            $id 	 		=  $this->uri->segment(3);
			
			//Status Temuan
			$query = "SELECT kode,keterangan FROM mst_status_temuan";
			$data['record_status']=  $this->db->query($query)->result_array();
           
            $data['r']  	 =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();
            $this->template->load('template', $this->folder.'/tl_status_temuan',$data);
        }
    }

}


