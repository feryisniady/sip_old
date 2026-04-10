<?php

class rekomendasi_fix extends CI_Controller{

    

    var $folder =   "rekomendasi_fix";

    var $tables =   "rekomendasi_fix";

    var $pk     =   "id_rekomendasi_fix";

    var $title  =   "Kertas Kerja Audit Simpulan Rekomendasi";

    function __construct() {

        parent::__construct();

    }

  

	



	function post()

    {

        if(isset($_POST['submit']))

        {

			

            $id_kka_simpulan 	=   $this->input->post('id_kka_simpulan');

           

            $id_st 			=   $this->input->post('id_st');

            $tujuan_satker 	=   $this->input->post('tujuan_satker');

			$tahun 			=   $this->input->post('tahun');

			$id_no_pka_audit 	=   $this->input->post('id_no_pka_audit');

			

            $rekomendasi			=   $this->input->post('rekomendasi');

            $kode_rekomendasi 		=   $this->input->post('kode_rekomendasi');

            $rekomendasi_financial 		=   $this->input->post('rekomendasi_financial');

           

            $data   		=   array('id_kka_simpulan'=>$id_kka_simpulan,

										'id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun,'id_no_pka_audit'=>$id_no_pka_audit,'rekomendasi'=>$rekomendasi,'kode_rekomendasi'=>$kode_rekomendasi, 'rekomendasi_financial'=>$rekomendasi_financial,'status'=>1,'anggota'=> $this->session->userdata('nip'),'inputer'=> $this->session->userdata('nip'),

										'post_time'=> date('Y-m-d')	);

            $this->db->insert($this->tables,$data);

			

			redirect('kka_ikhtisar/reviu_ketua/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);

        }

        else

        {

			

		//SIMPULAN KKA Audit

		$nip    =  $this->session->userdata('nip');

		$id_kka_simpulan_fix  =  $this->uri->segment(3);

		$id_kka_ikhtisar  =  $this->uri->segment(4);

		$id_no_pka_audit  =  $this->uri->segment(6);

		$id_st  =  $this->uri->segment(7);

		

	

		

		

		$simpulan = " SELECT * FROM kka_simpulan_fix WHERE id_kka_simpulan_fix=$id_kka_simpulan_fix";

		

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

	

	function post_notisi()

    {

        if(isset($_POST['submit']))

        {

			

            $id_kka_simpulan 	=   $this->input->post('id_kka_simpulan');

           

            $id_st 			=   $this->input->post('id_st');

            $tujuan_satker 	=   $this->input->post('tujuan_satker');

			$tahun 			=   $this->input->post('tahun');

			$id_no_pka_audit 	=   $this->input->post('id_no_pka_audit');

			

            $rekomendasi			=   $this->input->post('rekomendasi');

            $kode_rekomendasi 		=   $this->input->post('kode_rekomendasi');

            $rekomendasi_financial 		=   $this->input->post('rekomendasi_financial');

           

            $data   		=   array('id_kka_simpulan'=>$id_kka_simpulan,

										'id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun,'id_no_pka_audit'=>$id_no_pka_audit,'rekomendasi'=>$rekomendasi,'kode_rekomendasi'=>$kode_rekomendasi, 'rekomendasi_financial'=>$rekomendasi_financial,'status'=>1,'anggota'=> $this->session->userdata('nip'),'inputer'=> $this->session->userdata('nip'),

										'post_time'=> date('Y-m-d')	);

            $this->db->insert($this->tables,$data);

			

			redirect('kka_ikhtisar/notisi/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);

        }

        else

        {

			

		//SIMPULAN KKA Audit

		$nip    =  $this->session->userdata('nip');

		$id_kka_simpulan_fix  =  $this->uri->segment(3);

		$id_kka_ikhtisar  =  $this->uri->segment(4);

		$id_no_pka_audit  =  $this->uri->segment(6);

		$id_st  =  $this->uri->segment(7);

		

	

		

		

		$simpulan = " SELECT * FROM kka_simpulan_fix WHERE id_kka_simpulan_fix=$id_kka_simpulan_fix";

		

        $data['record2']=  $this->db->query($simpulan)->result();

		$data['p']         = $this->db->query($simpulan)->row_array();

		

		//Kode Rekomendasi

		$query = "SELECT kode,ket FROM kode_rekomen";

		$data['record_kode_rekomendasi']=  $this->db->query($query)->result_array();

			

			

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

			$id_st 					=   $this->input->post('id_st');

            $tujuan_satker 			=   $this->input->post('tujuan_satker');

			$tahun 					=   $this->input->post('tahun');

			$id_no_pka_audit 		=   $this->input->post('id_no_pka_audit');

			

            $rekomendasi			=   $this->input->post('rekomendasi');

            $kode_rekomendasi		=   $this->input->post('kode_rekomendasi');

            $rekomendasi_financial 	=   $this->input->post('rekomendasi_financial');

           

			$data   		=   array('id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun, 

										'id_no_pka_audit'=>$id_no_pka_audit,'rekomendasi'=>$rekomendasi,'kode_rekomendasi'=>$kode_rekomendasi,'rekomendasi_financial'=>$rekomendasi_financial, 'inputer'=> $this->session->userdata('nip'),

										'post_time'=> date('Y-m-d')	);

					

            $this->mcrud->update($this->tables,$data, $this->pk,$id);

             redirect('kka_ikhtisar/reviu_ketua/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);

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

	

	function edit_notisi()

    {

        if(isset($_POST['submit']))

        {

			$id 	 				= 	$this->input->post('id');

			$id_st 					=   $this->input->post('id_st');

            $tujuan_satker 			=   $this->input->post('tujuan_satker');

			$tahun 					=   $this->input->post('tahun');

			$id_no_pka_audit 		=   $this->input->post('id_no_pka_audit');

			

            $rekomendasi			=   $this->input->post('rekomendasi');

            $kode_rekomendasi		=   $this->input->post('kode_rekomendasi');

            $rekomendasi_financial 	=   $this->input->post('rekomendasi_financial');

           

			$data   		=   array('id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun, 

										'id_no_pka_audit'=>$id_no_pka_audit,'rekomendasi'=>$rekomendasi,'kode_rekomendasi'=>$kode_rekomendasi,'rekomendasi_financial'=>$rekomendasi_financial, 'inputer'=> $this->session->userdata('nip'),

										'post_time'=> date('Y-m-d')	);

					

            $this->mcrud->update($this->tables,$data, $this->pk,$id);

             redirect('kka_ikhtisar/notisi/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);

        }

        else

        {		

            $data['title']	=  $this->title;

            $id 	 		=  $this->uri->segment(3);

			

			//Kode Rekomendasi

			$query = "SELECT kode,ket FROM kode_rekomen";

			$data['record_kode_rekomendasi']=  $this->db->query($query)->result_array();

           

            $data['r']  	 =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();

            $this->template->load('template', $this->folder.'/edit_notisi',$data);

        }

    }

	

	function status()

    {

        if(isset($_POST['submit']))

        {

			$id 	 				= 	$this->input->post('id');

			$id_st 					=   $this->input->post('id_st');

            $tujuan_satker 			=   $this->input->post('tujuan_satker');

			$tahun 					=   $this->input->post('tahun');

			$id_no_pka_audit 		=   $this->input->post('id_no_pka_audit');

			$status 		=   $this->input->post('status');

			

            $rekomendasi			=   $this->input->post('rekomendasi');

            $kode_rekomendasi		=   $this->input->post('kode_rekomendasi');

            $rekomendasi_financial 	=   $this->input->post('rekomendasi_financial');

           

			$data   		=   array('id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun, 

										'id_no_pka_audit'=>$id_no_pka_audit,'status'=>$status, 'inputer'=> $this->session->userdata('nip'),

										'post_time'=> date('Y-m-d')	);

					

            $this->mcrud->update($this->tables,$data, $this->pk,$id);

             redirect('kka_ikhtisar/notisi/'.$id_no_pka_audit.'/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);

        }

        else

        {		

            $data['title']	=  $this->title;

            $id 	 		=  $this->uri->segment(3);

			

			//Status Rekomendasi

			$query = "SELECT id_status_pka,status FROM status_pka";

			$data['record_status']=  $this->db->query($query)->result_array();

           

            $data['r']  	 =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();

            $this->template->load('template', $this->folder.'/status',$data);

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

		$this->load->view('rekomendasi_fix/cetak',$data);

	

    }

	

	function cetak_notisi()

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

		

		//no_st

		$id_st  =  $this->uri->segment(4);

		$query2  =  "SELECT * FROM st WHERE id_st=$id_st ";

		$data['ST']         = $this->db->query($query2)->row_array();

		$data['r']=  $this->db->query($query2)->result();

		

		//ttd Pengendali Mutu

		$id_st  =  $this->uri->segment(4);

		$query5  =  "SELECT * FROM st_pegawai WHERE id_st=$id_st AND jabatan_st='Pengendali Mutu'";

		$data['ttd_daltu']         = $this->db->query($query5)->row_array();

		$data['r']=  $this->db->query($query5)->result();

		

		

        $data['title']=  $this->title;

		$this->load->view('rekomendasi_fix/cetak_notisi',$data);

	

    }

	

	function cetak_ba()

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

		

		//no_st

		$id_st  =  $this->uri->segment(4);

		$query2  =  "SELECT * FROM st WHERE id_st=$id_st ";

		$data['ST']         = $this->db->query($query2)->row_array();

		$data['r']=  $this->db->query($query2)->result();

		

		//ttd Pengendali Mutu

		$id_st  =  $this->uri->segment(4);

		$query5  =  "SELECT * FROM st_pegawai WHERE id_st=$id_st AND jabatan_st='Pengendali Mutu'";

		$data['ttd_daltu']         = $this->db->query($query5)->row_array();

		$data['r']=  $this->db->query($query5)->result();

		

		$id_st  =  $this->uri->segment(4);

		$query  =  "SELECT * FROM st WHERE id_st='$id_st' ";			

        $data['record']=  $this->db->query($query)->result();

		$data['y']         = $this->db->query($query)->row_array();

		

		$query2  =  "SELECT * FROM st_pegawai WHERE id_st='$id_st'  ORDER BY id_st_pegawai ";

        $data['ai']=  $this->db->query($query2)->result();

		

		

		

        $data['title']=  $this->title;

		$this->load->view('rekomendasi_fix/cetak_ba',$data);

	

    }

	

	

function tindak_lanjut()

    {

        if(isset($_POST['submit']))

        {

			$id 	 				= 	$this->input->post('id');

			$id_st 					=   $this->input->post('id_st');

            $tujuan_satker 			=   $this->input->post('tujuan_satker');

			$tahun 					=   $this->input->post('tahun');

			

			$tl 				=   $this->input->post('tl');

            $tl_financial			=   $this->input->post('tl_financial');

            $status_rekomendasi		=   $this->input->post('status_rekomendasi');

           

           

			$data   		=   array('id_st'=>$id_st,'tujuan_satker'=>$tujuan_satker, 'tahun'=>$tahun, 

										'tl'=>$tl,'status_rekomendasi'=>$status_rekomendasi,

										'post_time'=> date('Y-m-d')	);

					

            $this->mcrud->update($this->tables,$data, $this->pk,$id);

            redirect('tl/matriks_tl/'.$id_st.'/'.$tujuan_satker.'/'.$tahun);

        }

        else

        {		

            $data['title']	=  $this->title;

            $id 	 		=  $this->uri->segment(3);

			

			//status Rekomendasi

			$query = "SELECT kode,keterangan FROM mst_status_rekomendasi";

			$data['status_rekomendasi']=  $this->db->query($query)->result_array();

           

            $data['r']  	 =  $this->mcrud->getByID($this->tables,  $this->pk,$id)->row_array();

            $this->template->load('template', $this->folder.'/tindak_lanjut',$data);

        }

    }

	

	

}





