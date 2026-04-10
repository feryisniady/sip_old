<?php
class penugasan extends CI_Controller{
    
    var $folder =   "penugasan";
    var $tables =   "pkpt_pegawai";
    var $pk     =   "id_pkpt_pegawai";
    var $title  =   "Tabel Penugasan";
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
					S.id_st, S.tahun, S.no_st, S.tujuan, S.jenis, S.kegiatan,S.start,S.end,S.kegiatan,S.ttd,S.nama_unit_kerja,
					Peg.nip, Peg.nama
					
					FROM st as S, st_pegawai as SP, pegawai as Peg
					WHERE S.jenis='1' AND SP.id_st=S.id_st  AND SP.nip=Peg.nip 
					AND S.tahun like '$start' AND Peg.nip=$nip
					";
		
        $data['record']=  $this->db->query($query)->result();
        $data['title']=  $this->title;
        $this->template->load('template', $this->folder.'/view',$data);   
    }
	
	function detail()
		{
		$id     =  $this->uri->segment(3);
		$query  =  "SELECT * FROM st WHERE id_st='$id' ";
					
        $data['record']=  $this->db->query($query)->result();
		$data['y']         = $this->db->query($query)->row_array();
		
		$query2  =  "SELECT * FROM st_pegawai WHERE id_st='$id'  ORDER BY id_st_pegawai ";
        $data['ai']=  $this->db->query($query2)->result();
		
		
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
		
		
	
}
