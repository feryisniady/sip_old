<?php
class kma_dalnis extends CI_Controller{
    
    var $folder =   "kma_dalnis";
    var $tables =   "st";
    var $pk     =   "id_st";
    var $title  =   "Kendali Mutu Audit Pengendali Teknis";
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
		$nip    =  $this->session->userdata('nip');
		$id_st  =  $this->uri->segment(3);
		$query  =  "SELECT SP.id_st_pegawai, SP.id_st, SP.nip, SP.jabatan_st, 
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.kegiatan,S.ttd,S.nama_unit_kerja,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.id_st=$id_st AND S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip AND SP.jabatan_st='Pengendali Teknis'
					 AND Peg.nip=$nip
					";
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		
	
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/data',$data);   
    }
	

}
