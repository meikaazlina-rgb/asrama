<script>
function konfirmasi(id) {
  if(confirm("Batalkan pengajuan izin ini?")==true){
    window.location.assign("./?page=batal-izin&id="+id);
  }
}
</script>

<?php
$uid = $_SESSION['id'];
$data = $db->sql("select * from perizinan where user_id=? order by waktu desc", [$uid]);
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Perizinan Saya</h1>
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
                    <h3 class="card-title">Riwayat Pengajuan Izin</h3>
                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" aria-label="Collapse card">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                    </div>
                  </div>
                  <div class="card-body">
                    <a href="./?page=ajukan-izin" class="btn btn-success btn-xs mb-3">Ajukan Izin</a>

                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Keperluan</th><th>Waktu Izin</th><th>Tujuan / Alasan</th><th>Lampiran</th><th>Status</th><th>Catatan Pengurus</th><th>Opsi</th></tr>
                    <?php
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
                      $opsi = ($z['status']=='menunggu')
                        ? "<a href='javascript:konfirmasi($z[id])' class='btn btn-sm btn-danger'>Batalkan</a>"
                        : "-";

                      echo"<tr>
                        <td>$n</td>
                        <td>$jenis</td>
                        <td>".date('d/m/Y H:i', strtotime($z['tgl_keluar']))."<br>s/d ".date('d/m/Y H:i', strtotime($z['tgl_kembali']))."</td>
                        <td><b>".e($z['tujuan'])."</b><br><small>".e($z['alasan'])."</small></td>
                        <td>$lamp</td>
                        <td>$badge</td>
                        <td>".(empty($z['catatan']) ? "-" : e($z['catatan']))."</td>
                        <td>$opsi</td>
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
