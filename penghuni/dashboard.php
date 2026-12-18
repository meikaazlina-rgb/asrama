<?php
$uid = $_SESSION['id'];
$profil = $db->get("penghuni", ['user_id'=>$uid]);

$hitung=[];
foreach($db->sql("select status, count(*) as n from perizinan where user_id=? group by status", [$uid]) as $h){
  $hitung[$h['status']]=$h['n'];
}
$terbaru = $db->sql("select * from pengumuman order by waktu desc limit 3");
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
                  <div class="col-md-4 col-12">
                    <div class="small-box text-bg-warning">
                      <div class="inner"><h3><?=$hitung['menunggu'] ?? 0?></h3><p>Izin Menunggu</p></div>
                      <a href="./?page=perizinan" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">Lihat <i class="bi bi-link-45deg"></i></a>
                    </div>
                  </div>
                  <div class="col-md-4 col-6">
                    <div class="small-box text-bg-success">
                      <div class="inner"><h3><?=$hitung['disetujui'] ?? 0?></h3><p>Izin Disetujui</p></div>
                      <a href="./?page=perizinan" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">Lihat <i class="bi bi-link-45deg"></i></a>
                    </div>
                  </div>
                  <div class="col-md-4 col-6">
                    <div class="small-box text-bg-danger">
                      <div class="inner"><h3><?=$hitung['ditolak'] ?? 0?></h3><p>Izin Ditolak</p></div>
                      <a href="./?page=perizinan" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">Lihat <i class="bi bi-link-45deg"></i></a>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-8">
                    <div class="card">
                      <div class="card-header"><h3 class="card-title">Pengumuman Terbaru</h3></div>
                      <div class="card-body">
                        <?php
                        foreach ($terbaru as $d) {
                          $ringkas = mb_strimwidth($d['isipengumuman'], 0, 150, "...");
                          echo "<div class='mb-3'>
                            <b>".e($d['judul'])."</b><br>
                            <small class='text-muted'>".e($d['waktu'])."</small>
                            <p class='mb-0'>".e($ringkas)."</p>
                          </div>";
                        }
                        if(count($terbaru)==0){
                          echo "<p class='text-muted'>Belum ada pengumuman.</p>";
                        }
                        ?>
                        <a href="./?page=pengumuman" class="btn btn-primary btn-sm">Semua Pengumuman</a>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="card">
                      <div class="card-header"><h3 class="card-title">Data Saya</h3></div>
                      <div class="card-body">
                        <table class="table table-sm table-borderless mb-3">
                          <tr><td>Nama</td><td>: <?=e($_SESSION['nama'])?></td></tr>
                          <tr><td>NIM</td><td>: <?=e($profil['nim'] ?? '-')?></td></tr>
                          <tr><td>Prodi</td><td>: <?=e($profil['prodi'] ?? '-')?></td></tr>
                          <tr><td>Kamar</td><td>: <?=e($profil['kamar'] ?? '-')?></td></tr>
                        </table>
                        <a href="./?page=ajukan-izin" class="btn btn-success btn-sm">Ajukan Izin</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--end::App Content-->
      </main>
