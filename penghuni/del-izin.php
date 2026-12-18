<?php

$id=$_GET['id'] ?? '';

if(!empty($id)){
	// hanya izin milik sendiri yang masih menunggu yang bisa dibatalkan
	$d1=$db->get("perizinan",['id'=>$id,'user_id'=>$_SESSION['id'],'status'=>'menunggu']);

	if($d1){
		if(!empty($d1['lampiran']) && file_exists("../assets/lampiran/".$d1['lampiran'])){
			unlink("../assets/lampiran/".$d1['lampiran']);
		}
		$db->del("perizinan",['id'=>$id]);
	}
	echo"<script>window.location.assign('./?page=perizinan');</script>";
}

?>