<?php

class rekap_temuan extends CI_Controller{

    

    var $folder =   "rekap";

    var $tables =   "st";

    var $pk     =   "id_st";

    var $title  =   "Rekapitulasi";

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

		

		$query  =  "SELECT * FROM st WHERE jenis='1' AND tahun like '$start'

					";

		

        $data['record']=  $this->db->query($query)->result();

        $data['title']=  $this->title;

        $this->template->load('template', $this->folder.'/view',$data);   

    }

	

	function cetak_rekap_temuan()

		{   

			

			$tahun 	 =  $this->uri->segment(3);

			$query  =  "SELECT * FROM st WHERE jenis='1' AND tahun like '$tahun' ";

					

        $data['record']=  $this->db->query($query)->result();

		$this->load->view('rekap/cetak_rekap_temuan',$data);

       

		}	

	



		

	function kode_temuan()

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

    

		$query_101  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.01%' ";

		$data['rec_101']=  $this->db->query($query_101)->num_rows();

		

		$query_102  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.02%' ";

		$data['rec_102']=  $this->db->query($query_102)->num_rows();

		

		

		$query_103  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.03%' ";

		$data['rec_103']=  $this->db->query($query_103)->num_rows();

		

		

		$query_104  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.04%' ";

		$data['rec_104']=  $this->db->query($query_104)->num_rows();

		

	

		$query_105  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.05%' ";

		$data['rec_105']=  $this->db->query($query_105)->num_rows();

		

		

	

		$query_T10  = "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.0%' ";

		$data['rec_T10']=  $this->db->query($query_T10)->num_rows();

		

		

	

		$query_201  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.01%' ";

		$data['rec_201']=  $this->db->query($query_201)->num_rows();

		

	

		

		$query_202  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.02%' ";

		$data['rec_202']=  $this->db->query($query_202)->num_rows();

		

	

		$query_203  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.03%' ";

		$data['rec_203']=  $this->db->query($query_203)->num_rows();

		

	

		$query_T20  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.0%' ";

		$data['rec_T20']=  $this->db->query($query_T20)->num_rows();

		

	

		$query_301  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.01%' ";

		$data['rec_301']=  $this->db->query($query_301)->num_rows();

		

		

		$query_302  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.02%' ";

		$data['rec_302']=  $this->db->query($query_302)->num_rows();

		

		

		$query_303  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.03%' ";

		$data['rec_303']=  $this->db->query($query_303)->num_rows();

		



		$query_T30  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.0%' ";

		$data['rec_T30']=  $this->db->query($query_T30)->num_rows();

		

		

		$query_total  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' ";

		$data['rec_total']=  $this->db->query($query_total)->num_rows();

		

		

		

		

		//nilai 

		$query_N101  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.01%' ";

		$data['N101']=  $this->db->query($query_N101)->row_array();

		

		$query_N102  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.02%' ";

		$data['N102']=  $this->db->query($query_N102)->row_array();

		



		$query_N103  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.03%' ";

		$data['N103']=  $this->db->query($query_N103)->row_array();

		

	

		$query_N104  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.04%' ";

		$data['N104']=  $this->db->query($query_N104)->row_array();

		

		

		$query_N105  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.05%' ";

		$data['N105']=  $this->db->query($query_N105)->row_array();

		

		

		$query_R10  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.0%' ";

		$data['T1']=  $this->db->query($query_R10)->row_array();

		

		

		$query_N201  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.01%' ";

		$data['N201']=  $this->db->query($query_N201)->row_array();

		

		

		$query_N202  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.02%' ";

		$data['N202']=  $this->db->query($query_N202)->row_array();

		

	

		$query_N203  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.03%' ";

		$data['N203']=  $this->db->query($query_N203)->row_array();

		



		$query_T20  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.0%' ";

		$data['T20']=  $this->db->query($query_T20)->row_array();

		

		

		

		$query_N301  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.01%' ";

		$data['N301']=  $this->db->query($query_N301)->row_array();

		

		

		$query_N302  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.02%' ";

		$data['N302']=  $this->db->query($query_N302)->row_array();

	

		

		$query_N303  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.03%' ";

		$data['N303']=  $this->db->query($query_N303)->row_array();

		

	

		$query_N30  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.0%' ";

		$data['T30']=  $this->db->query($query_N30)->row_array();

		

	

		$query_TFIN  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' ";

		$data['TF']=  $this->db->query($query_TFIN)->row_array();

		

		

		$data['title']=  $this->title;

        $this->template->load('template', $this->folder.'/kode_temuan',$data);   

		

    }

	function cetak_rekap_kode_temuan()

    {

       

		$start 	 =  $this->uri->segment(3);

    

		$query_101  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.01%' ";

		$data['rec_101']=  $this->db->query($query_101)->num_rows();

		

		$query_102  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.02%' ";

		$data['rec_102']=  $this->db->query($query_102)->num_rows();

		

		

		$query_103  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.03%' ";

		$data['rec_103']=  $this->db->query($query_103)->num_rows();

		

		

		$query_104  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.04%' ";

		$data['rec_104']=  $this->db->query($query_104)->num_rows();

		

	

		$query_105  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.05%' ";

		$data['rec_105']=  $this->db->query($query_105)->num_rows();

		

		

	

		$query_T10  = "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.0%' ";

		$data['rec_T10']=  $this->db->query($query_T10)->num_rows();

		

		

	

		$query_201  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.01%' ";

		$data['rec_201']=  $this->db->query($query_201)->num_rows();

		

	

		

		$query_202  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.02%' ";

		$data['rec_202']=  $this->db->query($query_202)->num_rows();

		

	

		$query_203  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.03%' ";

		$data['rec_203']=  $this->db->query($query_203)->num_rows();

		

	

		$query_T20  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.0%' ";

		$data['rec_T20']=  $this->db->query($query_T20)->num_rows();

		

	

		$query_301  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.01%' ";

		$data['rec_301']=  $this->db->query($query_301)->num_rows();

		

		

		$query_302  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.02%' ";

		$data['rec_302']=  $this->db->query($query_302)->num_rows();

		

		

		$query_303  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.03%' ";

		$data['rec_303']=  $this->db->query($query_303)->num_rows();

		



		$query_T30  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.0%' ";

		$data['rec_T30']=  $this->db->query($query_T30)->num_rows();

		

		

		$query_total  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, C.id_st, C.tujuan, C.tahun

					FROM kka_simpulan_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' ";

		$data['rec_total']=  $this->db->query($query_total)->num_rows();

		

		

		

		

		//nilai 

		$query_N101  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.01%' ";

		$data['N101']=  $this->db->query($query_N101)->row_array();

		

		$query_N102  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.02%' ";

		$data['N102']=  $this->db->query($query_N102)->row_array();

		



		$query_N103  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.03%' ";

		$data['N103']=  $this->db->query($query_N103)->row_array();

		

	

		$query_N104  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.04%' ";

		$data['N104']=  $this->db->query($query_N104)->row_array();

		

		

		$query_N105  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.05%' ";

		$data['N105']=  $this->db->query($query_N105)->row_array();

		

		

		$query_R10  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '1.0%' ";

		$data['T1']=  $this->db->query($query_R10)->row_array();

		

		

		$query_N201  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.01%' ";

		$data['N201']=  $this->db->query($query_N201)->row_array();

		

		

		$query_N202  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.02%' ";

		$data['N202']=  $this->db->query($query_N202)->row_array();

		

	

		$query_N203  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.03%' ";

		$data['N203']=  $this->db->query($query_N203)->row_array();

		



		$query_T20  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '2.0%' ";

		$data['T20']=  $this->db->query($query_T20)->row_array();

		

		

		

		$query_N301  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.01%' ";

		$data['N301']=  $this->db->query($query_N301)->row_array();

		

		

		$query_N302  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.02%' ";

		$data['N302']=  $this->db->query($query_N302)->row_array();

	

		

		$query_N303  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.03%' ";

		$data['N303']=  $this->db->query($query_N303)->row_array();

		

	

		$query_N30  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.kode_temuan LIKE '3.0%' ";

		$data['T30']=  $this->db->query($query_N30)->row_array();

		

	

		$query_TFIN  =  "SELECT S.id_kka_simpulan_fix, S.id_st, S.tujuan_satker, S.kode_temuan, SUM(S.financial) as jml_nilai,

						C.ID, C.tujuan, C.start

						FROM kka_simpulan_fix as S, st as C

						WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' ";

		$data['TF']=  $this->db->query($query_TFIN)->row_array();

		

		

		$data['title']=  $this->title;

        $this->load->view('rekap/cetak_rekap_kode_temuan',$data);

		

    }

	

	function kode_rekomendasi()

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

    

		$query1  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '01' AND R.status='2' ";

		$data['rec_1']=  $this->db->query($query1)->num_rows();

		

		

		$query2  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '02' AND R.status='2'";

		$data['rec_2']=  $this->db->query($query2)->num_rows();

		

		

		$query3  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '03' AND R.status='2'";

		$data['rec_3']=  $this->db->query($query3)->num_rows();

				

		$query4  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '04' AND R.status='2'";

		$data['rec_4']=  $this->db->query($query4)->num_rows();

		

	

		$query5  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '05' AND R.status='2'";

		$data['rec_5']=  $this->db->query($query5)->num_rows();

		

		

		$query6  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '06' AND R.status='2'";

		$data['rec_6']=  $this->db->query($query6)->num_rows();

		

		$query7  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '07' AND R.status='2'";

		$data['rec_7']=  $this->db->query($query7)->num_rows();

		

		$query8  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '08' AND R.status='2'";

		$data['rec_8']=  $this->db->query($query8)->num_rows();

		

		$query9  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '09' AND R.status='2'";

		$data['rec_9']=  $this->db->query($query9)->num_rows();

		

		$query10  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '10' AND R.status='2'";

		$data['rec_10']=  $this->db->query($query10)->num_rows();

		

		$query11  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '11' AND R.status='2'";

		$data['rec_11']=  $this->db->query($query11)->num_rows();

		

		$query12  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '12' AND R.status='2'";

		$data['rec_12']=  $this->db->query($query12)->num_rows();

		

		$query13  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '13' AND R.status='2'";

		$data['rec_13']=  $this->db->query($query13)->num_rows();

		

		$query14  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '14' AND R.status='2'";

		$data['rec_14']=  $this->db->query($query14)->num_rows();

		

		$query_tot  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.status='2'";

		$data['total_rek']=  $this->db->query($query_tot)->num_rows();

		

		$data['title']=  $this->title;

        $this->template->load('template', $this->folder.'/kode_rekomendasi',$data);   		

    }

	

	function cetak_rekap_kode_rekomendasi()

    {

		$start 	 =  $this->uri->segment(3);

    

		$query1  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '01' AND R.status='2'";

		$data['rec_1']=  $this->db->query($query1)->num_rows();

		

		

		$query2  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '02' AND R.status='2'";

		$data['rec_2']=  $this->db->query($query2)->num_rows();

		

		

		$query3  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '03' AND R.status='2'";

		$data['rec_3']=  $this->db->query($query3)->num_rows();

				

		$query4  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '04' AND R.status='2'";

		$data['rec_4']=  $this->db->query($query4)->num_rows();

		

	

		$query5  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '05' AND R.status='2'";

		$data['rec_5']=  $this->db->query($query5)->num_rows();

		

		

		$query6  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '06' AND R.status='2'";

		$data['rec_6']=  $this->db->query($query6)->num_rows();

		

		$query7  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '07' AND R.status='2'";

		$data['rec_7']=  $this->db->query($query7)->num_rows();

		

		$query8  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '08' AND R.status='2'";

		$data['rec_8']=  $this->db->query($query8)->num_rows();

		

		$query9  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '09' AND R.status='2'";

		$data['rec_9']=  $this->db->query($query9)->num_rows();

		

		$query10  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '10' AND R.status='2'";

		$data['rec_10']=  $this->db->query($query10)->num_rows();

		

		$query11  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '11' AND R.status='2'";

		$data['rec_11']=  $this->db->query($query11)->num_rows();

		

		$query12  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '12' AND R.status='2'";

		$data['rec_12']=  $this->db->query($query12)->num_rows();

		

		$query13  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '13' AND R.status='2'";

		$data['rec_13']=  $this->db->query($query13)->num_rows();

		

		$query14  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.kode_rekomendasi LIKE '14' AND R.status='2'";

		$data['rec_14']=  $this->db->query($query14)->num_rows();

		

		$query_tot  =  "SELECT R.id_rekomendasi_fix, R.id_st, R.tujuan_satker, R.kode_rekomendasi, R.status, C.id_st, C.tujuan, C.tahun

							FROM rekomendasi_fix as R, st as C

					 WHERE R.id_st=C.id_st AND R.tujuan_satker=C.tujuan AND C.tahun like '$start' AND R.status='2'" ;

		$data['total_rek']=  $this->db->query($query_tot)->num_rows();

		

		$data['title']=  $this->title;

        $this->load->view('rekap/cetak_rekap_kode_rekomendasi',$data); 		

    }

	

	

	function financial()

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

       



        $query 		  =  "SELECT REK.*,

								 CA.id_st,

								 SIMPK.id_kka_simpulan,

								 SIMPK.kondisi,

								 SIMPK.kode_temuan

								

								FROM rekomendasi_fix as REK, st as CA, kka_simpulan_fix as SIMPK

								WHERE CA.tahun like '$start' AND REK.status='2' AND

								REK.id_st=CA.id_st AND 

								REK.tujuan_satker=CA.tujuan AND

								SIMPK.id_kka_simpulan=REK.id_kka_simpulan AND 

								REK.rekomendasi_financial >'0'

								";

							

        $data['record']=  $this->db->query($query)->result();

		

		//Financial  dari rekomendasi

		$query_total_rekomendasi  =  "SELECT S.id_rekomendasi_fix, S.id_st, S.tujuan_satker, S.status,SUM(S.rekomendasi_financial) as jml_nilai_rek,

						  C.id_st, C.tujuan, C.tahun 

						  FROM rekomendasi_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.status='2' ";

		$data['Total_rek']=  $this->db->query($query_total_rekomendasi)->row_array();

		

		//TL Financial  dari rekomendasi

		$query_total_rekomendasi  =  "SELECT S.id_rekomendasi_fix, S.id_st, S.tujuan_satker, S.status, SUM(S.tl_financial) as TL_FIN,

									  C.id_st, C.tujuan, C.tahun 

									  FROM rekomendasi_fix as S, st as C

									  WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.status='2'";

		$data['Total_TL']=  $this->db->query($query_total_rekomendasi)->row_array();

		

		// saldo

		$query_total_saldo  =  "SELECT S.id_rekomendasi_fix, S.id_st, S.tujuan_satker, S.status, SUM(S.rekomendasi_financial) as jml_nilai_rek, SUM(S.tl_financial) as TL_FIN,

							  C.id_st, C.tujuan, C.tahun 

							  FROM rekomendasi_fix as S, st as C

							  WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.status='2' ";

		$data['Total_saldo']=  $this->db->query($query_total_saldo)->row_array();

		

		$data['desc']="";

        $data['title']=  $this->title;

        $this->template->load('template', $this->folder.'/financial',$data);   



    }

	

	

	function cetak_rekap_financial()

    {

		$start 	 =  $this->uri->segment(3);

        $query 		  =  "SELECT REK.*,

								 CA.id_st,

								 SIMPK.id_kka_simpulan,

								 SIMPK.kondisi,

								 SIMPK.kode_temuan

								

								FROM rekomendasi_fix as REK, st as CA, kka_simpulan_fix as SIMPK

								WHERE CA.tahun like '$start' AND

								REK.id_st=CA.id_st AND REK.status AND

								REK.tujuan_satker=CA.tujuan AND

								SIMPK.id_kka_simpulan=REK.id_kka_simpulan AND 

								REK.rekomendasi_financial >'0'

								";

							

        $data['record']=  $this->db->query($query)->result();

		

		//Financial  dari rekomendasi

		$query_total_rekomendasi  =  "SELECT S.id_rekomendasi_fix, S.id_st, S.tujuan_satker, S.status, SUM(S.rekomendasi_financial) as jml_nilai_rek,

						  C.id_st, C.tujuan, C.tahun 

						  FROM rekomendasi_fix as S, st as C

					 WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.status='2'";

		$data['Total_rek']=  $this->db->query($query_total_rekomendasi)->row_array();

		

		//Financial  dari rekomendasi

		$query_total_rekomendasi  =  "SELECT S.id_rekomendasi_fix, S.id_st, S.tujuan_satker, S.status, SUM(S.tl_financial) as TL_FIN,

									  C.id_st, C.tujuan, C.tahun 

									  FROM rekomendasi_fix as S, st as C

									  WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.status='2'";

		$data['Total_TL']=  $this->db->query($query_total_rekomendasi)->row_array();

		

		// saldo

		$query_total_saldo  =  "SELECT S.id_rekomendasi_fix, S.id_st, S.tujuan_satker, S.status, SUM(S.rekomendasi_financial) as jml_nilai_rek, SUM(S.tl_financial) as TL_FIN,

							  C.id_st, C.tujuan, C.tahun 

							  FROM rekomendasi_fix as S, st as C

							  WHERE S.id_st=C.id_st AND S.tujuan_satker=C.tujuan AND C.tahun like '$start' AND S.status='2' ";

		$data['Total_saldo']=  $this->db->query($query_total_saldo)->row_array();

		

		$data['desc']="";

        $data['title']=  $this->title;

        $this->load->view('rekap/cetak_rekap_financial',$data); 		   



    }

		

		

	

}

