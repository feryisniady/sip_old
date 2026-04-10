<?php

class tl extends CI_Controller{

    

    var $folder =   "tl";

    var $tables =   "st";

    var $pk     =   "id_st";

    var $title  =   "Tindak Lanjut";

	public function __construct(){

		parent::__construct();

		$this->load->model('rekomendasi_fix_model');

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

		

		$query  =  "SELECT * FROM st WHERE jenis='1' AND tahun like '$start'

					";

		

        $data['record']=  $this->db->query($query)->result();

        $data['title']=  $this->title;

        $this->template->load('template', $this->folder.'/view',$data);   

    }

	

	function matriks_tl()

    {   

	

		//no_st

		$id_st  	 =  $this->uri->segment(3);

		$tujuan  	 =  $this->uri->segment(4);

		$tahun  	 =  $this->uri->segment(5);

		

		$query2  	 =  "SELECT * FROM st WHERE id_st=$id_st AND tujuan=$tujuan AND tahun=$tahun";

		$data['ST']  = $this->db->query($query2)->row_array();

		$data['r']	 =  $this->db->query($query2)->result();

	

		//IKHTISAR KKA Audit

		$id_st  	 =  $this->uri->segment(3);

		$tujuan  	 =  $this->uri->segment(4);

		$tahun  	 =  $this->uri->segment(5);

		

		$ikhtisar = " SELECT IK.id_kka_ikhtisar_fix, IK.id_kka_ikhtisar, IK.id_st, IK.tujuan_satker, IK.tahun, IK.id_pka_audit_dalnis_fix,

							IK.id_no_pka_audit, IK.anggota, IK.rencana_waktu, IK.observasi, 

							 PK.id_pka_audit_dalnis_fix,PK.prosedur, PK.id_no_pka_audit

						FROM kka_ikhtisar_fix as IK , pka_audit_dalnis_fix as PK	

						WHERE IK.id_st=$id_st AND 

							 IK.id_no_pka_audit=PK.id_no_pka_audit AND

						IK.id_pka_audit_dalnis_fix=PK.id_pka_audit_dalnis_fix 

					";

		

        $data['record2']=  $this->db->query($ikhtisar)->result();

		$data['p']         = $this->db->query($ikhtisar)->row_array();

	

		//Simpulan KKA Audit tanpa rowspan

		

		$id_st  	 =  $this->uri->segment(3);

		$tujuan  	 =  $this->uri->segment(4);

		$tahun  	 =  $this->uri->segment(5);

		

		$simpulan = " SELECT SIM.id_kka_simpulan_fix, SIM.id_kka_ikhtisar, SIM.id_no_pka_audit,

							SIM.id_st, SIM.tujuan_satker, SIM.tahun, SIM.anggota, SIM.kondisi, SIM.sebab, SIM.akibat, SIM.kode_temuan, SIM.financial,SIM.id_pka_audit_dalnis_fix,SIM.kriteria,

							IK.id_kka_ikhtisar, IK.id_no_pka_audit, IK.anggota, IK.observasi, IK.id_no_pka_audit

						FROM kka_simpulan_fix as SIM , kka_ikhtisar_fix as IK	

						WHERE SIM.id_kka_ikhtisar=IK.id_kka_ikhtisar AND SIM.id_st=$id_st AND SIM.id_no_pka_audit=IK.id_no_pka_audit 

					";

		

        $data['record_S']=  $this->db->query($simpulan)->result();

		$data['S']         = $this->db->query($simpulan)->row_array();

	

		//simpulan ketua tim

		$id_st  	 =  $this->uri->segment(3);

		$tujuan  	 =  $this->uri->segment(4);

		$tahun  	 =  $this->uri->segment(5);

		

		$simpulan = " SELECT * FROM kka_simpulan_fix WHERE id_st=$id_st AND tujuan_satker=$tujuan AND tahun=$tahun ";

		

		

        $data['record_j']=  $this->db->query($simpulan)->result();

		$data['S']         = $this->db->query($simpulan)->row_array();

		

	

        $data['title']=  $this->title;

        $this->template->load('template', $this->folder.'/matriks_tl',$data);   

   

    }

	







function matriks_tl_cetak()

    {   

	

		//no_st

		$id_st  	 =  $this->uri->segment(3);

		$tujuan  	 =  $this->uri->segment(4);

		$tahun  	 =  $this->uri->segment(5);

		

		$query2  	 =  "SELECT * FROM st WHERE id_st=$id_st AND tujuan=$tujuan AND tahun=$tahun";

		$data['ST']  = $this->db->query($query2)->row_array();

		$data['r']	 =  $this->db->query($query2)->result();

	

		//IKHTISAR KKA Audit

		$id_st  	 =  $this->uri->segment(3);

		$tujuan  	 =  $this->uri->segment(4);

		$tahun  	 =  $this->uri->segment(5);

		

		$ikhtisar = " SELECT IK.id_kka_ikhtisar_fix, IK.id_kka_ikhtisar, IK.id_st, IK.tujuan_satker, IK.tahun, IK.id_pka_audit_dalnis_fix,

							IK.id_no_pka_audit, IK.anggota, IK.rencana_waktu, IK.observasi, 

							 PK.id_pka_audit_dalnis_fix,PK.prosedur, PK.id_no_pka_audit

						FROM kka_ikhtisar_fix as IK , pka_audit_dalnis_fix as PK	

						WHERE IK.id_st=$id_st AND 

							 IK.id_no_pka_audit=PK.id_no_pka_audit AND

						IK.id_pka_audit_dalnis_fix=PK.id_pka_audit_dalnis_fix 

					";

		

        $data['record2']=  $this->db->query($ikhtisar)->result();

		$data['p']         = $this->db->query($ikhtisar)->row_array();

	

		//Simpulan KKA Audit tanpa rowspan

		

		$id_st  	 =  $this->uri->segment(3);

		$tujuan  	 =  $this->uri->segment(4);

		$tahun  	 =  $this->uri->segment(5);

		

		$simpulan = " SELECT SIM.id_kka_simpulan_fix, SIM.id_kka_ikhtisar, SIM.id_no_pka_audit,

							SIM.id_st, SIM.tujuan_satker, SIM.tahun, SIM.anggota, SIM.kondisi, SIM.sebab, SIM.akibat, SIM.kode_temuan, SIM.financial,SIM.id_pka_audit_dalnis_fix,SIM.kriteria,

							IK.id_kka_ikhtisar, IK.id_no_pka_audit, IK.anggota, IK.observasi, IK.id_no_pka_audit

						FROM kka_simpulan_fix as SIM , kka_ikhtisar_fix as IK	

						WHERE SIM.id_kka_ikhtisar=IK.id_kka_ikhtisar AND SIM.id_st=$id_st AND SIM.id_no_pka_audit=IK.id_no_pka_audit 

					";

		

        $data['record_S']=  $this->db->query($simpulan)->result();

		$data['S']         = $this->db->query($simpulan)->row_array();

	

		//simpulan ketua tim

		$id_st  	 =  $this->uri->segment(3);

		$tujuan  	 =  $this->uri->segment(4);

		$tahun  	 =  $this->uri->segment(5);

		

		$simpulan = " SELECT * FROM kka_simpulan_fix WHERE id_st=$id_st AND tujuan_satker=$tujuan AND tahun=$tahun ";

		

		

        $data['record_j']=  $this->db->query($simpulan)->result();

		$data['S']         = $this->db->query($simpulan)->row_array();

		

	

        $data['title']=  $this->title;

        

		$this->load->view('tl/matriks_tl_cetak',$data);

   

    }

	



	

	

	

	

}

