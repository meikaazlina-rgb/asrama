<?php
$jml_pengumuman = $db->sql("select count(*) as n from pengumuman")[0]['n'];
$jml_penghuni   = $db->sql("select count(*) as n from penghuni")[0]['n'];
$jml_menunggu   = $db->sql("select count(*) as n from perizinan where status='menunggu'")[0]['n'];
$jml_disetujui  = $db->sql("select count(*) as n from perizinan where status='disetujui'")[0]['n'];
$izin_baru = $db->sql("select z.*, u.nama, p.kamar from perizinan z join users u on u.id=z.user_id left join penghuni p on p.user_id=u.id where z.status='menunggu' order by z.waktu desc limit 5");
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Selamat Datang, <?=e($_SESSION['nama'])?></h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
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
                <div class="row">
                  <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-primary">
                      <div class="inner"><h3><?=$jml_pengumuman?></h3><p>Pengumuman</p></div>
                      <a href="./?page=pengumuman" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">Lihat <i class="bi bi-link-45deg"></i></a>
                    </div>
                  </div>
                  <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-success">
                      <div class="inner"><h3><?=$jml_penghuni?></h3><p>Penghuni</p></div>
                      <a href="./?page=penghuni" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">Lihat <i class="bi bi-link-45deg"></i></a>
                    </div>
                  </div>
                  <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-warning">
                      <div class="inner"><h3><?=$jml_menunggu?></h3><p>Izin Menunggu</p></div>
                      <a href="./?page=perizinan&status=menunggu" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">Proses <i class="bi bi-link-45deg"></i></a>
                    </div>
                  </div>
                  <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-info">
                      <div class="inner"><h3><?=$jml_disetujui?></h3><p>Izin Disetujui</p></div>
                      <a href="./?page=perizinan&status=disetujui" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">Lihat <i class="bi bi-link-45deg"></i></a>
                    </div>
                  </div>
                </div>
                <div class="card">
                  <div class="card-header"><h3 class="card-title">Pengajuan Izin Terbaru (Menunggu)</h3></div>
                  <div class="card-body">
                    <table class="table table-striped table-hover">
                      <tr><th>No</th><th>Penghuni</th><th>Keperluan</th><th>Keluar</th><th>Kembali</th><th>Tujuan</th></tr>
                      <?php
                      $n=0;
                      foreach ($izin_baru as $z) {
                        $n++;
                        echo "<tr>
                          <td>$n</td>
                          <td>".e($z['nama'])." <small class='text-muted'>(".e($z['kamar']).")</small></td>
                          <td>".e($z['jenis'])."</td>
                          <td>".date('d/m/Y H:i', strtotime($z['tgl_keluar']))."</td>
                          <td>".date('d/m/Y H:i', strtotime($z['tgl_kembali']))."</td>
                          <td>".e($z['tujuan'])."</td>
                        </tr>";
                      }
                      if($n==0){
                        echo "<tr><td colspan='6' align='center'>Tidak ada pengajuan yang menunggu.</td></tr>";
                      }
                      ?>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--end::App Content-->
      </main>
