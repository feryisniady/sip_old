<?php
class Mapisipecut extends CI_Model{
    function report()
	{
        
		$query = $this->db->query("SELECT d.id_st,d.no_st,d.tahun,b.id_satker,b.nama_satker,a.kondisi,a.sebab,a.akibat,a.kriteria,c.rekomendasi FROM `kka_simpulan_fix` a left join satker b on a.tujuan_satker=b.id_satker left join rekomendasi_fix c on c.id_kka_simpulan = a.id_kka_simpulan left join st d on a.id_st=d.id_st order by nama_satker asc;");
        
        $datas = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $data){
                $hasil[] = $data;
            }
            $datas['data'] = $hasil;
            return $datas;
            // return $query->result();
        }else{
            return 'gagal';
        }
    }
    function report_total()
	{
        
		$query = $this->db->query("SELECT d.id_st,d.no_st,d.tahun,b.id_satker,b.nama_satker,a.kondisi,a.sebab,a.akibat,a.kriteria,c.rekomendasi FROM `kka_simpulan_fix` a left join satker b on a.tujuan_satker=b.id_satker left join rekomendasi_fix c on c.id_kka_simpulan = a.id_kka_simpulan left join st d on a.id_st=d.id_st group by no_st order by tahun asc,no_st asc;");
        
        $datas = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $data){
                $hasil[] = $data;
            }
            $datas['data'] = $hasil;
            // return $datas;
            return $query->result();
        }else{
            return 'gagal';
        }
    }
    function report_pegawai($nip)
	{
        
		$query = $this->db->query("SELECT d.id_st,d.no_st,d.tahun,b.id_satker,b.nama_satker,a.kondisi,a.sebab,a.akibat,a.kriteria,c.rekomendasi,e.nip FROM `kka_simpulan_fix` a left join satker b on a.tujuan_satker=b.id_satker left join rekomendasi_fix c on c.id_kka_simpulan = a.id_kka_simpulan left join st d on a.id_st=d.id_st right join st_pegawai e on e.id_st=d.id_st   WHERE nip = ".$nip." and d.id_st is not null GROUP by no_st
        ORDER BY `d`.`id_st`  DESC;");
        
        $datas = array();
        if($query->num_rows() > 0){
            foreach($query->result() as $data){
                $hasil[] = $data;
            }
            $datas['data'] = $hasil;
            // return $datas;
            return $query->result();
        }else{
            return 'gagal';
        }
    }
    function report_temuan($id)
	{
		$query = $this->db->query("SELECT d.id_st,d.no_st,d.tahun,b.nama_satker,a.kondisi,a.sebab,a.akibat,a.kriteria,c.rekomendasi FROM `kka_simpulan_fix` a left join satker b on a.tujuan_satker=b.id_satker left join rekomendasi_fix c on c.id_kka_simpulan = a.id_kka_simpulan left join st d on a.id_st=d.id_st WHERE d.id_st=".$id);
        return $query->num_rows();
    }
    
    function report_all_temuan($id)
	{
		$query = $this->db->query("SELECT a.id_kka_simpulan_fix,d.id_st,d.no_st,d.tahun,b.nama_satker,a.kondisi,a.sebab,a.akibat,a.kriteria,c.rekomendasi,d.start,d.end,e.jabatan_st,e.nip,f.nama FROM `kka_simpulan_fix` a left join satker b on a.tujuan_satker=b.id_satker left join rekomendasi_fix c on c.id_kka_simpulan = a.id_kka_simpulan left join st d on a.id_st=d.id_st left join st_pegawai e on e.id_st = d.id_st left join pegawai f on f.nip=e.nip WHERE e.jabatan_st = 'Ketua Tim' and d.id_st=".$id);
        return $query->result();
    }
    function report_kka($id)
	{
		$query = $this->db->query("SELECT a.id_kka_simpulan_fix,d.id_st,d.no_st,d.tahun,d.kegiatan,b.nama_satker,a.kondisi,a.sebab,a.akibat,a.kriteria,c.rekomendasi,c.rekomendasi_financial FROM `kka_simpulan_fix` a left join satker b on a.tujuan_satker=b.id_satker left join rekomendasi_fix c on c.id_kka_simpulan = a.id_kka_simpulan left join st d on a.id_st=d.id_st WHERE a.id_kka_simpulan_fix=".$id);
        return $query->row();
    }
    
    function financial($id)
	{
		$query = $this->db->query("SELECT sum(c.rekomendasi_financial) as total FROM `kka_simpulan_fix` a left join satker b on a.tujuan_satker=b.id_satker left join rekomendasi_fix c on c.id_kka_simpulan = a.id_kka_simpulan left join st d on a.id_st=d.id_st WHERE d.id_st=".$id)->row();
        return $query->total;
    }
    
    function ceksurat($id)
	{
		$query = $this->db->query("SELECT st.id_st, st.no_st, satker.id_satker, satker.nama_satker, pegawai.no_telp  FROM `st` left join satker on satker.id_satker=st.tujuan left join st_pegawai on st.id_st=st_pegawai.id_st left join pegawai on pegawai.nip = st_pegawai.nip WHERE jabatan_st = 'Pengendali Teknis' and st.id_st =".$id);
        return $query->row();
    }
}