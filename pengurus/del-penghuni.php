<?php

$id=$_GET['id'] ?? '';

if(!empty($id)){
	// hanya akun berperan penghuni yang boleh dihapus lewat halaman ini
	// (data penghuni, izin, like, komentar ikut terhapus lewat ON DELETE CASCADE)
	// hapus file lampiran izin milik penghuni ini
	foreach($db->sql("select lampiran from perizinan where user_id=? and lampiran is not null", [$id]) as $l){
		if(file_exists("../assets/lampiran/".$l['lampiran'])){
			unlink("../assets/lampiran/".$l['lampiran']);
		}
	}
	$db->del("users",['id'=>$id,'role'=>'penghuni']);
	echo"<script>window.location.assign('./?page=penghuni');</script>";
}

?>