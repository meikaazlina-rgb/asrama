<?php
$status = $_GET['status'] ?? '';
if(!in_array($status, ['menunggu','disetujui','ditolak'])){ $status=''; }
$error="";

// Proses persetujuan / penolakan
if(isset($_POST['csetuju']) || isset($_POST['ctolak'])){
  $id_izin=$_POST['id_izin'];
  $tcatatan=trim($_POST['tcatatan']);
  $baru = isset($_POST['csetuju']) ? 'disetujui' : 'ditolak';

  if($baru=='ditolak' && $tcatatan==""){
    $error="Isi catatan terlebih dahulu jika menolak pengajuan.";
  }else{
    // hanya pengajuan berstatus menunggu yang bisa diproses
    $db->save("perizinan",[
      'status'=>$baru,
      'catatan'=>$tcatatan
    ],['id'=>$id_izin,'status'=>'menunggu']);
    echo "<script>window.location.assign('./?page=perizinan&status=$status');</script>";
  }
}

$hitung=[];
foreach($db->sql("select status, count(*) as n from perizinan group by status") as $h){
  $hitung[$h['status']]=$h['n'];
}
$jml_semua=array_sum($hitung);
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Perizinan Penghuni</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Perizinan</li>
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
                    <h3 class="card-title">Daftar Pengajuan Izin</h3>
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

                    <ul class="nav nav-pills mb-3">
                      <li class="nav-item"><a class="nav-link <?=$status==''?'active':''?>" href="./?page=perizinan">Semua (<?=$jml_semua?>)</a></li>
                      <li class="nav-item"><a class="nav-link <?=$status=='menunggu'?'active':''?>" href="./?page=perizinan&status=menunggu">Menunggu (<?=$hitung['menunggu'] ?? 0?>)</a></li>
                      <li class="nav-item"><a class="nav-link <?=$status=='disetujui'?'active':''?>" href="./?page=perizinan&status=disetujui">Disetujui (<?=$hitung['disetujui'] ?? 0?>)</a></li>
                      <li class="nav-item"><a class="nav-link <?=$status=='ditolak'?'active':''?>" href="./?page=perizinan&status=ditolak">Ditolak (<?=$hitung['ditolak'] ?? 0?>)</a></li>
                    </ul>

                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Penghuni</th><th>Keperluan</th><th>Waktu Izin</th><th>Tujuan / Alasan</th><th>Lampiran</th><th>Status</th><th>Tindakan</th></tr>
                    <?php
                    $sql="select z.*, u.nama, p.nim, p.kamar from perizinan z join users u on u.id=z.user_id left join penghuni p on p.user_id=u.id";
                    if($status==''){
                      $data=$db->sql($sql." order by z.status='menunggu' desc, z.waktu desc");
                    }else{
                      $data=$db->sql($sql." where z.status=? order by z.waktu desc", [$status]);
                    }
                    $warna=['menunggu'=>'warning','disetujui'=>'success','ditolak'=>'danger'];
                    $n=0;
                    foreach ($data as $z) {
                      $n++;
                      $jenis = e($z['jenis']);
                      // Lampiran: gambar tampil sebagai thumbnail, file lain berupa tombol
                      $lamp = "-";
                      if(!empty($z['lampiran'])){
                        $ext = strtolower(pathinfo($z['lampiran'], PATHINFO_EXTENSION));
                        $url = "../assets/lampiran/".e($z['lampiran']);
                        if(in_array($ext, ['jpg','jpeg','png','webp'])){
                          $lamp = "<a href='$url' target='_blank'><img src='$url' width='70' class='rounded'></a>";
                        }else{
                          $lamp = "<a href='$url' target='_blank' class='btn btn-sm btn-outline-secondary'>Lihat file</a>";
                        }
                      }
                      $badge = "<span class='badge bg-".$warna[$z['status']]."'>".ucfirst($z['status'])."</span>";

                      if($z['status']=='menunggu'){
                        $aksi="<form method='post' action=''>
                          <input type='hidden' name='id_izin' value='$z[id]'>
                          <input type='text' name='tcatatan' class='form-control form-control-sm mb-1' placeholder='Catatan (wajib jika menolak)'>
                          <button type='submit' name='csetuju' class='btn btn-sm btn-success'>Setujui</button>
                          <button type='submit' name='ctolak' class='btn btn-sm btn-danger'>Tolak</button>
                        </form>";
                      }else{
                        $aksi="<small>Catatan: ".(empty($z['catatan']) ? "-" : e($z['catatan']))."</small>";
                      }

                      echo"<tr>
                        <td>$n</td>
                        <td><b>".e($z['nama'])."</b><br><small class='text-muted'>".e($z['nim'])." | Kamar ".e($z['kamar'])."</small></td>
                        <td>$jenis</td>
                        <td>".date('d/m/Y H:i', strtotime($z['tgl_keluar']))."<br>s/d ".date('d/m/Y H:i', strtotime($z['tgl_kembali']))."</td>
                        <td><b>".e($z['tujuan'])."</b><br><small>".e($z['alasan'])."</small></td>
                        <td>$lamp</td>
                        <td>$badge</td>
                        <td>$aksi</td>
                      </tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='8' align='center'>Belum ada pengajuan izin.</td></tr>";
                    }
                    ?>
                  </table>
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