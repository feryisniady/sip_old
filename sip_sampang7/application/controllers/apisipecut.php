<?php
class apisipecut extends CI_Controller
{


  function __construct()
  {
    parent::__construct();
    $this->load->library('datatables');
    $this->load->model('mapisipecut');
  }

  function index()
  {
    $data = $this->mapisipecut->report();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
  }

  function total()
  {
    $data = $this->mapisipecut->report_total();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
  }

  function report_pegawai()
  {
    $id = $this->uri->segment('3');
    $data = $this->mapisipecut->report_pegawai($id);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
  }

  function temuan()
  {
    $id = $this->uri->segment('3');
    $data = $this->mapisipecut->report_temuan($id);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    // echo $this->db->last_query();
    // echo 'asd';
  }

  function all_temuan()
  {
    $id = $this->uri->segment('3');
    $data = $this->mapisipecut->report_all_temuan($id);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    // echo $this->db->last_query();
    // echo 'asd';
  }

  function rekap_kka()
  {
    $id = $this->uri->segment('3');
    $data = $this->mapisipecut->report_kka($id);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    // echo $this->db->last_query();
    // echo 'asd';
  }

  function login()
  {
    // $nip   =  $this->input->post('nip');
    // $password   =  $this->input->post('password');
    $nip = $this->uri->segment('3');
    $password = $this->uri->segment('4');
    $login =  $this->db->get_where('pegawai', array('nip' => $nip, 'password' =>  md5($password), 'status' => "1"));
    if ($login->num_rows() > 0) {
      $r =  $login->row_array();
      $data = array(
        'id_pegawai' => $r['id_pegawai'],
        'id_satker' => $r['level'],
        'nama' => $r['nama'],
        'jabatan_pegawai' => $r['jabatan_pegawai'],
        'gambar' => $r['gambar'],
        'nip' => $nip
      ); 
      // echo json_encode($r);
      echo json_encode($data);
    } else {
      echo json_encode(false) ;
    }
    // echo json_encode($nip);
  }

  function financial()
  {
    $id = $this->uri->segment('3');
    $data = $this->mapisipecut->financial($id);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
  }

  function ceksurat()
  {
    $id = $this->uri->segment('3');
    $data = $this->mapisipecut->ceksurat($id);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
  }
}
