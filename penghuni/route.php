<?php
$p=$_GET['page'] ?? '';

switch ($p) {
	case 'pengumuman': require_once 'pengumuman.php'; break;

	case 'perizinan': require_once 'perizinan.php'; break;
	case 'ajukan-izin': require_once 'form-izin.php'; break;
	case 'batal-izin': require_once 'del-izin.php'; break;

	default:
		require_once 'dashboard.php';
		break;
}
