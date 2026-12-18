<?php

$id=$_GET['id'] ?? '';

if(!empty($id)){
	$d1=$db->get("pengumuman",['id'=>$id]);

	if($d1){
		if(!empty($d1['gambar']) && file_exists("../assets/img2/".$d1['gambar'])){
			unlink("../assets/img2/".$d1['gambar']);
		}
		$db->del("pengumuman",['id'=>$id]);
	}
	echo"<script>window.location.assign('./?page=pengumuman');</script>";
}

?>