<?php

$this->load->library('pdf');

  



$pdf=new FPDF('P','mm', array(216, 330));

$pdf->setTopMargin(15);

$pdf->setLeftMargin(12);







//$pdf = new FPDF('p','mm','A4');

        // membuat halaman baru

        $pdf->AddPage();

        $pdf->SetTitle('Cetak - '.$y['no_st']);

        $pdf->SetMargins(10, 10 , 10, 10);

        $pdf->SetFont('Times','B',14);

        

        $pdf->Image('template/assets/img/kop_surat.png',17,5,180);

		

		$pdf->ln(35);

		$pdf->SetFont('Times','BU',16);

        $pdf->Cell(200,6,'SURAT PERINTAH',0,1,'C');

        

		$pdf->SetFont('Times','',11);

        $pdf->Cell(200,5,'NOMOR :'.$y['no_st'],0,0,'C');

   

		//dasar penugasan

		$pdf->ln(10);

        $pdf->setX(24);

      

		$start_awal=$pdf->GetX(); 

		$get_xxx = $pdf->GetX();

		$get_yyy = $pdf->GetY();



		$width_cell = 150;  

		$height_cell = 6;    



		$pdf->SetFont('Times','',11);


		$pdf->Ln();

		$get_xxx=$start_awal;                      

		$get_yyy+=$height_cell;                  



		$pdf->SetXY($get_xxx, $get_yyy);



		$pdf->Cell(18,6,'Dasar       :',0,0,'L');
		$pdf->MultiCell($width_cell,$height_cell,$y['dasar_penugasan'],0);

		$get_xxx+=$width_cell;

		$pdf->SetXY($get_xxx, $get_yyy);

		

		$pdf->SetMargins(10, 10 , 10, 10);

        $pdf->SetFont('Times','B',14);

        

		

		

		$pdf->ln(20);

		$pdf->SetFont('Times','B',13);

        $pdf->Cell(200,6,'MEMERINTAHKAN',0,1,'C');

		

		$pdf->SetFont('Times','',11);

		$pdf->Cell(50,6,'K e p a d a 	:',0,0,'C');

		

        

		

		//tabel	

		$pdf->ln(7);

		$pdf->setX(25);

        

		$pdf->SetFont('Times','B',10);

        $pdf->Cell(10,6,'No',1,0,'C');

        $pdf->Cell(60,6,'NAMA',1,0,'C');

        $pdf->Cell(45,6,'NIP',1,0,'C');

        $pdf->Cell(50,6,'JABATAN DALAM TIM',1,1,'C');

 

        $pdf->SetFont('Arial','',10);

        $no=0;

        foreach ($p as $data){

			$pdf->setX(25);

            $no++;

            $pdf->Cell(10,6,$no,1,0, 'C');

            $pdf->Cell(60,6,pegawai($data->nip),1,0);

            $pdf->Cell(45,6,$data->nip,1,0,'C');

            $pdf->Cell(50,6,$data->jabatan_st,1,1,'C');


        }

        

      

	   

	   //perihal

		$pdf->ln(2);

        $pdf->setX(24);

      

		$start_awal=$pdf->GetX(); 

		$get_xxx = $pdf->GetX();

		$get_yyy = $pdf->GetY();



		$width_cell = 150;  

		$height_cell = 6;    



		$pdf->SetFont('Times','',11);



		$pdf->Ln();

		$get_xxx=$start_awal;                      

		$get_yyy+=$height_cell;                  



		$pdf->SetXY($get_xxx, $get_yyy);



		$pdf->Cell(18,6,'Untuk       :',0,0,'L');

		$pdf->SetFont('Times','BI');

		$pdf->MultiCell($width_cell,$height_cell,$y['kegiatan'],0);

		$get_xxx+=$width_cell;

		$pdf->SetXY($get_xxx, $get_yyy);

		

		$pdf->SetMargins(50, 10 , 10, 10);

        $pdf->SetFont('Times','B',14);

		

		

		//waktu

		$pdf->ln(13);

        $pdf->setX(24);

      

		$start_awal=$pdf->GetX(); 

		$get_xxx = $pdf->GetX();

		$get_yyy = $pdf->GetY();



		$width_cell = 130;  

		$height_cell = 6;    



		$pdf->SetFont('Times','',11);



		$pdf->Ln();

		$get_xxx=$start_awal;                      

		$get_yyy+=$height_cell;                  



		$pdf->SetXY($get_xxx, $get_yyy);



		$pdf->Cell(18,6,'Waktu      :',0,0,'L');

		$pdf->SetFont('Times','BI');

	

		$pdf->MultiCell($width_cell,$height_cell,"Tanggal ".tgl_indo($y['start'])." s.d ".tgl_indo($y['end'])." ",0);

		

		$get_xxx+=$width_cell;

		$pdf->SetXY($get_xxx, $get_yyy);

		

		$pdf->SetMargins(10, 10 , 10, 10);

        $pdf->SetFont('Times','',12);

	   

        $pdf->ln(10);

        $pdf->setX(40);

        

	   

		$pdf->SetMargins(25,40,15);

		$pdf->SetFont('Times','',12); 

		$pdf->setX(40);

		$pdf->write(7,'Kepada pihak-pihak yang bersangkutan diminta kesediannya untuk memberikan bantuan dan keterangan yang diperlukan demi kelancaran pelaksanaan tugas dimaksud.'); 	

		

		

		$pdf->ln(10);

        $pdf->setX(40);		

		$pdf->SetMargins(25,40,10);

		$pdf->SetFont('Times','',12); 

		$pdf->setX(40);

		$pdf->write(7,'Seluruh biaya kegiatan dibebankan pada DPA Inspektorat Daerah Kabupaten Sampang Tahun Anggaran '.($y['tahun']).".",0,0,'L'); 	

	   

	   

	 

	

		$pdf->ln();

        $pdf->setY(230);

        $pdf->setX(105);

		$pdf->SetFont('Times','B',12);

        $pdf->Cell(40,5,"DITETAPKAN DI   : ",0,0,'L');

        $pdf->Cell(10,5,"Sampang",0,0,'L');



        $pdf->ln();

        $pdf->setY(235);

        $pdf->setX(105);

		$pdf->SetFont('Times','Bu',12);

        $pdf->Cell(45,5,'PADA TANGGAL   :  '.tgl_indo($y['tgl_st']),0,0,'L');

		

		

		

		$pdf->ln();

        $pdf->setY(240);

        $pdf->setX(133);

		$pdf->SetFont('Times','B',12);

        $pdf->Cell(10,5,"a.n BUPATI SAMPANG",0,0,'C');

		

		$pdf->setY(245);

		$pdf->setX(133);

		$pdf->SetFont('Times','B',12);

        $pdf->Cell(10,5,"Plt. INSPEKTUR DAERAH KABUPATEN SAMPANG",0,0,'C');

        $pdf->SetFont('Times','BU',12);

		$pdf->setY(265);

		$pdf->setX(133);

		$pdf->Cell(10,5,''.strtoupper(pegawai($y['ttd'])),0,0,'C');

		

		

		

		$pdf->SetFont('Times','',10);

		$pdf->setY(270);

		$pdf->setX(130);

		$pdf->SetFont('Times','',12);

		$pdf->Cell(20,5,'NIP. '.$y['ttd'],0,0,'C');







        $pdf->ln();

        $pdf->setY(270);

        $pdf->setX(20);

        $pdf->Cell(20,5,"TEMBUSAN:",0,0,'L');



        $pdf->ln();

        $pdf->setY(275);

        $pdf->setX(23);

        $pdf->Cell(15,5,"Yth. Bupati Sampang di Sampang",0,0,'L');



        $pdf->ln();

        $pdf->setY(280);

        $pdf->setX(23);

        $pdf->Cell(15,5,"(sebagai Laporan)",0,0,'L');



	    $pdf->SetLineWidth(1);

		$pdf->Line(23,293,130,293);

		

		

		

		$pdf->setY(294);

        $pdf->setX(23);

		$pdf->SetFont('Times','BI',12);

		$pdf->Cell(15,5,"PEMBERI DAN PENERIMA SUAP SAMA-SAMA KENA SANKSI PIDANA",0,0,'L');

		

		$pdf->setY(298);

        $pdf->setX(23);

		$pdf->SetFont('Times','',10);

		$pdf->Cell(15,5,"Pasal 12 UU No. 20 Tahun 2001 tentang Pemberantasan Tindak Pidana Korupsi",0,0,'L');



	   

	   

	   

	   

        $pdf->Output();



?>