<?php
class no_pka_audit extends CI_Controller{
    
    var $folder =   "no_pka_audit";
    var $tables =   "no_pka_audit";
    var $pk     =   "id_no_pka_audit";
    var $title  =   "Nomor PKA Audit";
    function __construct() {
        parent::__construct();
    }
    
    function index()
    {
		$query  =  "SELECT * FROM st WHERE YEAR (start) like '$start'  ORDER BY id_st ";
	
        $data['record']=  $this->db->query($query)->result();
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/view',$data);   

    }
	function data()
    {	
		//st heading
		$nip    =  $this->session->userdata('nip');
		$id_st  =  $this->uri->segment(3);
		$query  =  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.kegiatan,S.ttd,S.nama_unit_kerja,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Ketua Tim'
					 AND Peg.nip=$nip
					";
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
       
		$id_st     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM no_pka_audit WHERE id_st=$id_st ";
        $data['record']=  $this->db->query($query)->result();
		
		
	
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/view',$data);   

    }
	
	function post()
    {
        if(isset($_POST['submit']))
        {
            $tahun 				=   $this->input->post('tahun');
            $id_st 				=   $this->input->post('id_st');
            $tujuan_satker 		=   $this->input->post('tujuan_satker');
            $no_pka_audit		=   $this->input->post('no_pka_audit');
          
            $data   				=   array('tahun'=>$tahun,'id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker,'no_pka_audit'=>$no_pka_audit,
										'post_time'=> date('Y-m-d'),'inputer'=> $this->session->userdata('nip') );
           
            $this->db->insert($this->tables,$data);
            redirect('no_pka_audit/data/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {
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
            $no_pka_audit  				=   $this->input->post('no_pka_audit');
		
            $id 	 				= 	$this->input->post('id');
            $data  					=   array('id_st'=>$id_st, 'tujuan_satker'=>$tujuan_satker,'tahun'=>$tahun, 'no_pka_audit'=>$no_pka_audit,
											  'inputer'=> $this->session->userdata('nip'),'post_time'=> date('Y-m-d'));
					
            $this->mcrud->update($this->tables,$data, $this->pk,$id);
            redirect (base_url().''.$this->uri->segment(1).'/data/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
        }
        else
        {		
            $data['title']	=  $this->title;
            $id 	 		=  $this->uri->segment(3);
           
            $data['r']  	 =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();
            $this->template->load('template', $this->folder.'/edit',$data);
        }
    }
	
	function delete()
    {
        $id     =  $this->uri->segment(3);
        $id_st     =  $this->uri->segment(4);
        $tujuan_satker     =  $this->uri->segment(5);
        $tahun     =  $this->uri->segment(6);
        $chekid = $this->db->get_where($this->tables,array($this->pk=>$id));
        if($chekid->num_rows()>0)
        {
            $this->mcrud->delete($this->tables,  $this->pk,  $this->uri->segment(3));
        }
		redirect (base_url().''.$this->uri->segment(1).'/data/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);
    }
   
   function dalnis()
    {	
		//st heading
		$nip    =  $this->session->userdata('nip');
		$id_st  =  $this->uri->segment(3);
		$query  =  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.kegiatan,S.ttd,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Pengendali Teknis'
					 AND Peg.nip=$nip
					";
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
       
		$id_st     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM no_pka_audit WHERE id_st=$id_st ";
        $data['record']=  $this->db->query($query)->result();
		
		
	
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/dalnis',$data);   

    }
	
	
	function anggota()
    {	
		//st heading
		$nip    =  $this->session->userdata('nip');
		$id_st  =  $this->uri->segment(3);
		$query  =  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.ttd,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Anggota'
					 AND Peg.nip=$nip
					";
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
       
		$id_st     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM no_pka_audit WHERE id_st=$id_st ";
        $data['record']=  $this->db->query($query)->result();
		
		
	
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/anggota',$data);   

    }
	
	function ketua()
    {	
		//st heading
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
       
		$id_st     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM no_pka_audit WHERE id_st=$id_st ";
        $data['record']=  $this->db->query($query)->result();
		
		
	
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/ketua',$data);   

    }
	
	function notisi_ketua()
    {	
		//st heading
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
       
		$id_st     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM no_pka_audit WHERE id_st=$id_st ";
        $data['record']=  $this->db->query($query)->result();
		
		
	
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/notisi_ketua',$data);   
	
    }
	
	
	function berita_acara()
    {	
		//st heading
		$nip    =  $this->session->userdata('nip');
		$id_st  =  $this->uri->segment(3);
		$query  =  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.ttd,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Ketua Tim'
					 AND Peg.nip=$nip
					";
        $data['record']	   =  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
       
		$id_st     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM no_pka_audit WHERE id_st=$id_st ";
        $data['record']=  $this->db->query($query)->result();
		
		
	
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/berita_acara',$data);   
	
    }
	
	
   
}
