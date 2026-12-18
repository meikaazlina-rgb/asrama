<script>
function konfirmasi(id) {
  if(confirm("Apakah data akan dihapus?")==true){
    window.location.assign("./?page=hapus-pengumuman&id="+id);
  }
}
</script>

<?php
$user_id = $_SESSION['id'];

// Proses pengurus membalas komentar
if (isset($_POST['ckomen_pengurus'])) {
  $id_p = $_POST['id_p'];
  $tkomen = trim($_POST['tkomen']);
  if (!empty($tkomen)) {
    $db->insert("pengumuman_komentar", [
      'pengumuman_id' => $id_p,
      'user_id' => $user_id,
      'komentar' => $tkomen,
      'waktu' => date("Y-m-d H:i:s")
    ]);
  }
  echo "<script>window.location.assign('./?page=pengumuman');</script>";
}

$tcari = trim($_POST['tcari'] ?? '');
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Pengaturan Pengumuman</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pengumuman</li>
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
                    <h3 class="card-title">Daftar Pengumuman</h3>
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
                      <tr><td><a href="./?page=tambah-pengumuman" class="btn btn-success btn-xs">Tambah</a></td>
                        <td><input type="text" name="tcari" class="form-control" value="<?=e($tcari)?>"></td><td>
                          <input type="submit" name="ccari" value="Cari">
                        </td></tr>
                    </table>
                    </form>

                    <table class='table table-striped table-hover'>
                    <tr><th>No</th><th>Judul</th><th>Gambar</th><th>Respon Penghuni</th><th>Opsi</th></tr>
                    <?php
                    if(empty($tcari)){
                      $data=$db->sql("select * from pengumuman order by waktu desc");
                    }else{
                      $data=$db->sql("select * from pengumuman where judul like ? order by waktu desc", ["%$tcari%"]);
                    }
                    $n=0;
                    foreach ($data as $d) {
                      $n++;
                      $id_p = $d['id'];

                      // Cek gambar
                      $tampil_gambar = !empty($d['gambar'])
                        ? "<img src='../assets/img2/".e($d['gambar'])."' width='100'>"
                        : "<small class='text-muted'>Tidak ada gambar</small>";

                      // Hitung jumlah like
                      $jml_like = $db->sql("select count(*) as n from pengumuman_like where pengumuman_id=?", [$id_p])[0]['n'];

                      // Ambil daftar komentar
                      $komen = $db->sql("select k.komentar, k.waktu, u.nama, u.role from pengumuman_komentar k join users u on u.id=k.user_id where k.pengumuman_id=? order by k.waktu", [$id_p]);

                      $list_komen = "";
                      foreach ($komen as $k) {
                        $tag = ($k['role']=='pengurus') ? " <span class='badge bg-primary'>Pengurus</span>" : "";
                        $list_komen .= "<small class='d-block'>- <b>".e($k['nama'])."</b>$tag: ".e($k['komentar'])." (".e($k['waktu']).")</small>";
                      }
                      if ($list_komen == "") {
                        $list_komen = "<small class='text-muted d-block'>Belum ada komentar.</small>";
                      }

                      echo"<tr>
                        <td>$n</td>
                        <td><b>".e($d['judul'])."</b><br><small class='text-muted'>".e($d['waktu'])."</small></td>
                        <td>$tampil_gambar</td>
                        <td>
                          <span class='badge bg-danger mb-1'>&hearts; $jml_like Like</span>
                          $list_komen
                          <form method='post' action='' class='mt-1 d-flex gap-1'>
                            <input type='hidden' name='id_p' value='$id_p'>
                            <input type='text' name='tkomen' class='form-control form-control-sm' placeholder='Balas komentar...'>
                            <button type='submit' name='ckomen_pengurus' class='btn btn-sm btn-primary'>Balas</button>
                          </form>
                        </td>
                        <td>
                          <a href='./?page=edit-pengumuman&id=$d[id]' class='btn btn-warning'>Edit</a>
                          <a href='javascript:konfirmasi($d[id])' class='btn btn-danger'>Hapus</a>
                        </td>
                      </tr>";
                    }
                    if($n==0){
                      echo "<tr><td colspan='5' align='center'>Tidak ditemukan data berdasarkan kata kunci <font color='red'>".e($tcari)."</font></td></tr>";
                    }else{
                      if(!empty($tcari)){
                      echo "<tr><td colspan='5' align='center'> Ditemukan <font color='green'>$n</font> data berdasarkan kata kunci <font color='green'>".e($tcari)."</font></td></tr>";
                      }else{
                        echo "<tr><td colspan='5' align='center'> Ditampilkan <font color='green'>$n</font> data.</td></tr>";
                      }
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
