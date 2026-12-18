<?php
$uid = $_SESSION['id'];
$error="";

if(isset($_POST['csimpan'])){
  $tjenis=trim($_POST['tjenis']);
  $tkeluar=strtotime($_POST['tkeluar']);
  $tkembali=strtotime($_POST['tkembali']);
  $ttujuan=trim($_POST['ttujuan']);
  $talasan=trim($_POST['talasan']);
  $tfile=$_FILES['tfile'];
  $ext="";

  if($tjenis==""){
    $error="Keperluan izin wajib diisi.";
  }elseif(!$tkeluar || !$tkembali){
    $error="Tanggal dan jam wajib diisi.";
  }elseif($tkembali <= $tkeluar){
    $error="Waktu kembali harus setelah waktu keluar.";
  }

  // Validasi lampiran (opsional): gambar, PDF, atau dokumen Word, maksimal 2 MB
  if($error=="" && $tfile['error']==UPLOAD_ERR_INI_SIZE){
    $error="Ukuran lampiran terlalu besar (maksimal 2 MB).";
  }elseif($error=="" && $tfile['name']!="" && $tfile['error']==0){
    $ext=strtolower(pathinfo($tfile['name'], PATHINFO_EXTENSION));
    $ok=in_array($ext, ['jpg','jpeg','png','webp','pdf','doc','docx']);
    $ok=$ok && $tfile['size'] <= 2*1024*1024;
    if($ok && in_array($ext, ['jpg','jpeg','png','webp'])){
      $ok = @getimagesize($tfile['tmp_name']) !== false;
    }
    if($ok && $ext=='pdf'){
      $ok = file_get_contents($tfile['tmp_name'], false, null, 0, 4) === '%PDF';
    }
    if(!$ok){
      $error="Lampiran harus berupa gambar (jpg, png, webp), PDF, atau Word (doc, docx) maksimal 2 MB.";
    }
  }

  if($error==""){
    $namafile=null;
    if($tfile['name']!="" && $tfile['error']==0){
      $folder="../assets/lampiran/";
      if(!is_dir($folder)){
        @mkdir($folder, 0777, true);
      }
      $namafile=uniqid("izin_").".".$ext;
      if(!move_uploaded_file($tfile['tmp_name'], $folder.$namafile)){
        $error="Lampiran gagal disimpan. Pastikan folder assets/lampiran ada dan dapat ditulis.";
      }
    }
  }

  if($error==""){
    $db->insert("perizinan",[
      'user_id'=>$uid,
      'jenis'=>$tjenis,
      'tgl_keluar'=>date("Y-m-d H:i:s", $tkeluar),
      'tgl_kembali'=>date("Y-m-d H:i:s", $tkembali),
      'tujuan'=>$ttujuan,
      'alasan'=>$talasan,
      'lampiran'=>$namafile,
      'status'=>'menunggu',
      'waktu'=>date("Y-m-d H:i:s")
    ]);
    echo "<script>window.location.assign('./?page=perizinan');</script>";
  }
}
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Ajukan Izin</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ajukan Izin</li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <div class="container-fluid">
            <div class="row">
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Form Pengajuan Izin</h3>
                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" aria-label="Collapse card">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                    </div>
                  </div>
                  <div class="card-body">
                    <?php if($error!=""){ ?>
                      <div class="alert alert-danger"><?=e($error)?></div>
                    <?php } ?>
                    <form method="post" action="#" enctype="multipart/form-data">
                      <table>
                        <tr><td>Jenis / Keperluan Izin</td><td>
                          <input type="text" name="tjenis" class="form-control" required placeholder="Contoh: Pulang telat, Pulang ke rumah, Menginap di luar, dll." value="<?=e($_POST['tjenis'] ?? '')?>">
                        </td></tr>
                        <tr><td>Waktu Keluar</td><td>
                          <input type="datetime-local" name="tkeluar" class="form-control" required value="<?=e($_POST['tkeluar'] ?? '')?>">
                        </td></tr>
                        <tr><td>Waktu Kembali</td><td>
                          <input type="datetime-local" name="tkembali" class="form-control" required value="<?=e($_POST['tkembali'] ?? '')?>">
                        </td></tr>
                        <tr><td>Tujuan</td><td>
                          <input type="text" name="ttujuan" class="form-control" required placeholder="Contoh: Rumah orang tua, Purwokerto" value="<?=e($_POST['ttujuan'] ?? '')?>">
                        </td></tr>
                        <tr><td>Alasan</td><td>
                          <textarea name="talasan" class="form-control" rows="4" required><?=e($_POST['talasan'] ?? '')?></textarea>
                        </td></tr>
                        <tr><td>Lampiran</td><td>
                          <input type="file" name="tfile" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx">
                          <small class="text-muted">Opsional, misalnya surat dispensasi atau surat dokter. Format: gambar, PDF, atau Word (maks. 2 MB).</small>
                        </td></tr>
                        <tr><td></td><td>
                          <input type="submit" name="csimpan" value="Ajukan" class="btn btn-success">
                          <a href="./?page=perizinan" class="btn btn-secondary">Batal</a>
                        </td></tr>
                      </table>
                    </form>
                  </div>
                  <div class="card-footer"></div>
                </div>
                <!--end::Card-->
              </div>
            </div>
          </div>
        </div>
        <!--end::App Content-->
      </main>