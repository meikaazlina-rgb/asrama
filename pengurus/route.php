<?php
$p=$_GET['page'] ?? '';

// jumlah izin menunggu, ditampilkan sebagai penanda di sidebar (dibaca oleh assets/tema/dashboard.js)
$jml_izin_menunggu=$db->sql("select count(*) as n from perizinan where status='menunggu'")[0]['n'];
echo "<script>window.IZIN_MENUNGGU=".(int)$jml_izin_menunggu.";</script>";

switch ($p) {
	case 'pengumuman': require_once 'pengumuman.php'; break;
	case 'tambah-pengumuman': require_once 'form-pengumuman.php'; break;
	case 'edit-pengumuman': require_once 'form-pengumuman.php'; break;
	case 'hapus-pengumuman': require_once 'del-pengumuman.php'; break;

	case 'perizinan': require_once 'perizinan.php'; break;

	case 'penghuni': require_once 'penghuni.php'; break;
	case 'tambah-penghuni': require_once 'form-penghuni.php'; break;
	case 'edit-penghuni': require_once 'form-penghuni.php'; break;
	case 'hapus-penghuni': require_once 'del-penghuni.php'; break;

	default:
		require_once 'dashboard.php';
		break;
}