<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Calendar extends CI_Controller
{
	var $folder =   "calendar";
    var $tables =   "calendar_events";
    var $pk     =   "ID";
    var $title  =   "PKPT";
     public function __construct() {
        Parent::__construct();
        $this->load->model("calendar_model");
    }

     public function index()
     {
		$data['title']=  $this->title;
		$data['record']=  $this->db->get($this->tables)->result();
		$this->template->load('template', $this->folder.'/view',$data, array());
     }
	 
	 
	 public function cetak()
     {
		$data['title']=  $this->title;
		$data['record']=  $this->db->get($this->tables)->result();
		
		$this->load->view('calendar/cetak',$data);
		//$this->template->load('template', $this->folder.'/cetak',$data, array());
     }
	 
	  public function dash()
     {
		$data['title']=  $this->title;
		$data['record']=  $this->db->get($this->tables)->result();
		$this->template->load('template', $this->folder.'/dashboard',$data, array());
        
     }
	  
	 public function get_events()
	{
     // Our Start and End Dates
     $start = $this->input->get("start");
     $end = $this->input->get("end");

     $startdt = new DateTime('now'); // setup a local datetime
     $startdt->setTimestamp($start); // Set the date based on timestamp
     $start_format = $startdt->format('Y-m-d H:i:s');

     $enddt = new DateTime('now'); // setup a local datetime
     $enddt->setTimestamp($end); // Set the date based on timestamp
     $end_format = $enddt->format('Y-m-d H:i:s');

     $events = $this->calendar_model->get_events($start_format, $end_format);

     $data_events = array();

     foreach($events->result() as $r) {

         $data_events[] = array(
             "id" => $r->ID,
             "title" => $r->title,
             "sasaran" => $r->sasaran,
             "end" => $r->end,
             "start" => $r->start,
             "jenis" => $r->jenis,
             "color" => $r->color
             //"tujuan" => $r->tujuan
         );
     }

     echo json_encode(array("events" => $data_events));
     exit();
 }
 
 
 public function add_event() 
{
    /* Our calendar data */
    $name = $this->input->post("name", TRUE);
    $desc = $this->input->post("description", TRUE);
    $start_date = $this->input->post("start_date", TRUE);
    $end_date = $this->input->post("end_date", TRUE);
    $color = $this->input->post("color", TRUE);
    $tujuan = $this->input->post("tujuan", TRUE);
    $jenis = $this->input->post("jenis", TRUE);
    $nilai = $this->input->post("nilai", TRUE);
    $r_nilai = $this->input->post("r_nilai", TRUE);

  
    $this->calendar_model->add_event(array(
       "title" => $name,
       "description" => $desc,
       "start" => $start_date,
       "end" => $end_date,
       "jenis" => $jenis,
       "nilai" => $nilai,
       "r_nilai" => $r_nilai,
       "color" => $color,
       "tujuan" => $tujuan
	   
       )
    );

    redirect(site_url("calendar"));
}

/* Edit calendar data */
 public function edit_event() 
    {
        $eventid = intval($this->input->post("eventid"));
        $event = $this->calendar_model->get_event($eventid);
        if($event->num_rows() == 0) {
            echo"Invalid Event";
            exit();
        }

        $event->row();

        /* Our calendar data */
        $name = $this->input->post("name", TRUE);
		$desc = $this->input->post("description", TRUE);
		$start_date = $this->input->post("start_date", TRUE);
		$end_date = $this->input->post("end_date", TRUE);
		$jenis = $this->input->post("jenis", TRUE);
		$nilai = $this->input->post("nilai", TRUE);
		$r_nilai = $this->input->post("r_nilai", TRUE);
		$color = $this->input->post("color", TRUE);
		$tujuan = $this->input->post("tujuan", TRUE);
        $delete = intval($this->input->post("delete"));

        if(!$delete) {

            if(!empty($start_date)) {
                $sd = DateTime::createFromFormat("Y/m/d H:i", $start_date);
                $start_date = $sd->format('Y-m-d H:i:s');
                $start_date_timestamp = $sd->getTimestamp();
            } else {
                $start_date = date("Y-m-d H:i:s", time());
                $start_date_timestamp = time();
            }

            if(!empty($end_date)) {
                $ed = DateTime::createFromFormat("Y/m/d H:i", $end_date);
                $end_date = $ed->format('Y-m-d H:i:s');
                $end_date_timestamp = $ed->getTimestamp();
            } else {
                $end_date = date("Y-m-d H:i:s", time());
                $end_date_timestamp = time();
            }

            $this->calendar_model->update_event($eventid, array(
                "title" => $name,
                "description" => $desc,
                "start" => $start_date,
                "end" => $end_date,
                "jenis" => $jenis,
                "nilai" => $nilai,
                "r_nilai" => $r_nilai,
                "color" => $color,
                "tujuan" => $tujuan
                )
            );
            
        } else {
            $this->calendar_model->delete_event($eventid);
        }
        redirect(site_url("calendar"));
    }
}

?>

 
 
 
 
 
 
 
 