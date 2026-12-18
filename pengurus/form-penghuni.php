<?php
$id=$_GET['id'] ?? '';
$data=[];
if(!empty($id)){
  $data=$db->sql("select u.id, u.user, u.nama, p.nim, p.prodi, p.kamar, p.hp from users u join penghuni p on p.user_id=u.id where u.id=?", [$id])[0] ?? [];
}
$error="";

if(isset($_POST['csimpan'])){
  $tnama=trim($_POST['tnama']);
  $tnim=trim($_POST['tnim']);
  $tuser=trim($_POST['tuser']);
  $tpass=$_POST['tpass'];
  $tprodi=trim($_POST['tprodi']);
  $tkamar=trim($_POST['tkamar']);
  $thp=trim($_POST['thp']);

  // cek username dan NIM tidak boleh kembar
  $idcek = empty($id) ? 0 : (int)$id;
  $cek_user=$db->sql("select id from users where user=? and id<>?", [$tuser,$idcek]);
  $cek_nim=$db->sql("select id from penghuni where nim=? and user_id<>?", [$tnim,$idcek]);

  if(count($cek_user)>0){
    $error="Username sudah dipakai.";
  }elseif(count($cek_nim)>0){
    $error="NIM sudah terdaftar.";
  }elseif(empty($id) && $tpass==""){
    $error="Password wajib diisi untuk penghuni baru.";
  }

  if($error==""){
    if(empty($id)){
      $db->insert("users",[
        'user'=>$tuser,
        'pass'=>password_hash($tpass, PASSWORD_DEFAULT),
        'nama'=>$tnama,
        'role'=>'penghuni'
      ]);
      $uid=$db->lastId();
      $db->insert("penghuni",[
        'user_id'=>$uid,
        'nim'=>$tnim,
        'prodi'=>$tprodi,
        'kamar'=>$tkamar,
        'hp'=>$thp
      ]);
    }else{
      $set=['user'=>$tuser,'nama'=>$tnama];
      if($tpass!=""){
        $set['pass']=password_hash($tpass, PASSWORD_DEFAULT);
      }
      $db->save("users",$set,['id'=>$id]);
      $db->save("penghuni",[
        'nim'=>$tnim,
        'prodi'=>$tprodi,
        'kamar'=>$tkamar,
        'hp'=>$thp
      ],['user_id'=>$id]);
    }
    echo "<script>window.location.assign('./?page=penghuni');</script>";
  }
}
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3"><?=empty($id) ? 'Tambah' : 'Edit'?> Penghuni</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?=empty($id) ? 'Tambah' : 'Edit'?> Penghuni</li>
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
                    <h3 class="card-title">Form Penghuni</h3>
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
                    <form method="post" action="#">
                      <table>
                        <tr><td>Nama Lengkap</td><td>
                          <input type="text" name="tnama" class="form-control" required value="<?=e($_POST['tnama'] ?? $data['nama'] ?? '')?>">
                        </td></tr>
                        <tr><td>NIM</td><td>
                          <input type="text" name="tnim" class="form-control" required value="<?=e($_POST['tnim'] ?? $data['nim'] ?? '')?>">
                        </td></tr>
                        <tr><td>Program Studi</td><td>
                          <input type="text" name="tprodi" class="form-control" value="<?=e($_POST['tprodi'] ?? $data['prodi'] ?? '')?>">
                        </td></tr>
                        <tr><td>No. Kamar</td><td>
                          <input type="text" name="tkamar" class="form-control" value="<?=e($_POST['tkamar'] ?? $data['kamar'] ?? '')?>">
                        </td></tr>
                        <tr><td>No. HP</td><td>
                          <input type="text" name="thp" class="form-control" value="<?=e($_POST['thp'] ?? $data['hp'] ?? '')?>">
                        </td></tr>
                        
                        <tr><td></td><td>
                          <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                          <a href="./?page=penghuni" class="btn btn-secondary">Batal</a>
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
