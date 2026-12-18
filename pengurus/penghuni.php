<script>
function konfirmasi(id) {
  if(confirm("Hapus penghuni ini? Semua pengajuan izin, like, dan komentarnya juga ikut terhapus.")==true){
    window.location.assign("./?page=hapus-penghuni&id="+id);
  }
}
</script>

<?php
$tcari = trim($_POST['tcari'] ?? '');
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Data Penghuni</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Data Penghuni</li>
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
                    <h3 class="card-title">Daftar Penghuni Asrama</h3>
                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" aria-label="Collapse card">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                    </div>
                  </div>
                  <div class="card-body">
                    <form method="post" action="#">
                    <table>
                      <tr><td><a href="./?page=tambah-penghuni" class="btn btn-success btn-xs">Tambah</a></td>
                        <td><input type="text" name="tcari" class="form-control" placeholder="Nama / NIM / Kamar" value="<?=e($tcari)?>"></td><td>
                          <input type="submit" name="ccari" value="Cari">
                        </td></tr>
                    </table>
                    </form>

                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Nama</th><th>NIM</th><th>Prodi</th><th>Kamar</th><th>No. HP</th><th>Opsi</th></tr>
                    <?php
                    $sql="select u.id, u.user, u.nama, p.nim, p.prodi, p.kamar, p.hp from users u join penghuni p on p.user_id=u.id";
                    if(empty($tcari)){
                      $data=$db->sql($sql." order by p.kamar, u.nama");
                    }else{
                      $like="%$tcari%";
                      $data=$db->sql($sql." where u.nama like ? or p.nim like ? or p.kamar like ? order by p.kamar, u.nama", [$like,$like,$like]);
                    }
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      echo"<tr>
                        <td>$n</td>
                        <td>".e($d['nama'])."</td>
                        <td>".e($d['nim'])."</td>
                        <td>".e($d['prodi'])."</td>
                        <td>".e($d['kamar'])."</td>
                        <td>".e($d['hp'])."</td>
                       
                        <td>
                          <a href='./?page=edit-penghuni&id=$d[id]' class='btn btn-warning'>Edit</a>
                          <a href='javascript:konfirmasi($d[id])' class='btn btn-danger'>Hapus</a>
                        </td>
                      </tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='8' align='center'>Data penghuni tidak ditemukan.</td></tr>";
                    }else{
                      echo "<tr><td colspan='8' align='center'> Ditampilkan <font color='green'>$n</font> data.</td></tr>";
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
