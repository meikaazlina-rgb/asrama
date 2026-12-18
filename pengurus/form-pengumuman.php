<?php
$id=$_GET['id'] ?? '';
$data=[];
if(!empty($id)){
  $data=$db->get("pengumuman",['id'=>$id]);
}
$error="";

if(isset($_POST['csimpan'])){
  $tjudul=trim($_POST['tjudul']);
  $tisi=trim($_POST['tisi']);
  $tfile=$_FILES['tfile'];
  $namafile=$data['gambar'] ?? '';   // default: pakai gambar lama

  if($tfile['name']!="" && $tfile['error']==0){
    $ext=strtolower(pathinfo($tfile['name'], PATHINFO_EXTENSION));
    $ok=in_array($ext, ['jpg','jpeg','png','gif','webp']);
    $ok=$ok && $tfile['size'] <= 2*1024*1024;
    $ok=$ok && @getimagesize($tfile['tmp_name']) !== false;

    if(!$ok){
      $error="File harus berupa gambar (jpg, png, gif, webp) maksimal 2 MB.";
    }else{
      $baru=uniqid("img_").".".$ext;
      move_uploaded_file($tfile['tmp_name'], "../assets/img2/".$baru);
      // hapus gambar lama jika ada
      if(!empty($namafile) && file_exists("../assets/img2/$namafile")){
        unlink("../assets/img2/$namafile");
      }
      $namafile=$baru;
    }
  }

  if($error==""){
    $waktu=date("Y-m-d H:i:s");

    if(empty($id)){
      $db->insert("pengumuman",[
        'judul'=>$tjudul,
        'isipengumuman'=>$tisi,
        'waktu'=>$waktu,
        'gambar'=>$namafile ?: null
      ]);
    }else{
      $db->save("pengumuman",[
        'judul'=>$tjudul,
        'isipengumuman'=>$tisi,
        'waktu'=>$waktu,
        'gambar'=>$namafile
      ],['id'=>$id]);
    }

    echo "<script>window.location.assign('./?page=pengumuman');</script>";
  }
}
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3"><?=empty($id) ? 'Tambah' : 'Edit'?> Pengumuman</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?=empty($id) ? 'Tambah' : 'Edit'?> Pengumuman</li>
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
                    <h3 class="card-title">Form Pengumuman</h3>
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
                        <tr><td>Judul Pengumuman</td><td>
                          <input type="text" name="tjudul" class="form-control" required value="<?=e($_POST['tjudul'] ?? $data['judul'] ?? '')?>">
                        </td></tr>
                        <tr><td>Isi Pengumuman</td><td>
                          <textarea class="form-control" name="tisi" rows="6" required><?=e($_POST['tisi'] ?? $data['isipengumuman'] ?? '')?></textarea>
                        </td></tr>
                        <tr><td>Lampiran</td><td>
                          <input type="file" name="tfile" class="form-control" accept="image/*">
                          <?php if(!empty($data['gambar'])){ ?>
                            <small class="text-muted">Gambar saat ini: <?=e($data['gambar'])?> (kosongkan jika tidak diganti)</small>
                          <?php } ?>
                        </td></tr>
                        <tr><td></td><td>
                          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                          <a href="./?page=pengumuman" class="btn btn-secondary">Batal</a>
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
