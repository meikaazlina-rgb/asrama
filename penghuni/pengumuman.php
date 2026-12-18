<?php
$uid = $_SESSION['id'];

// Proses simpan like (klik sekali = like, klik lagi = batal like)
if (isset($_POST['clike'])) {
  $id_p = (int)$_POST['id_p'];
  $cek = $db->countWhere("pengumuman_like", ['pengumuman_id'=>$id_p, 'user_id'=>$uid]);
  if ($cek > 0) {
    $db->del("pengumuman_like", ['pengumuman_id'=>$id_p, 'user_id'=>$uid]);
  } else {
    $db->insert("pengumuman_like", [
      'pengumuman_id' => $id_p,
      'user_id' => $uid,
      'waktu' => date("Y-m-d H:i:s")
    ]);
  }
  echo "<script>window.location.assign('./?page=pengumuman');</script>";
}

// Proses simpan komentar
if (isset($_POST['ckomen'])) {
  $id_p = (int)$_POST['id_p'];
  $tkomen = trim($_POST['tkomen']);
  if (!empty($tkomen)) {
    $db->insert("pengumuman_komentar", [
      'pengumuman_id' => $id_p,
      'user_id' => $uid,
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
                <h1 class="mb-0 fs-3">Pengumuman Asrama</h1>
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
                  <tr>
                    <td>
                      <input type="text" name="tcari" class="form-control" value="<?= e($tcari) ?>" placeholder="Cari pengumuman">
                    </td>
                    <td>
                      <input type="submit" name="ccari" value="Cari" class="btn btn-primary">
                    </td>
                  </tr>
                </table>
              </form>

              <table class="table table-striped table-hover">
                <tr>
                  <th>No</th>
                  <th>Judul</th>
                  <th>Isi Pengumuman</th>
                  <th>Waktu</th>
                </tr>

                <?php
                if (empty($tcari)) {
                  $data = $db->sql("select * from pengumuman order by waktu desc");
                } else {
                  $data = $db->sql("select * from pengumuman where judul like ? order by waktu desc", ["%$tcari%"]);
                }

                $n = 0;

                foreach ($data as $d) {
                  $n++;
                  $id_p = $d['id'];

                  // Hitung jumlah like & cek apakah user sudah like
                  $jml_like = $db->sql("select count(*) as n from pengumuman_like where pengumuman_id=?", [$id_p])[0]['n'];
                  $sudah_like = $db->countWhere("pengumuman_like", ['pengumuman_id'=>$id_p, 'user_id'=>$uid]) > 0;
                  $warna_tombol = $sudah_like ? 'btn-danger' : 'btn-outline-danger';

                  // Ambil data komentar
                  $komen = $db->sql("select k.komentar, k.waktu, u.nama, u.role from pengumuman_komentar k join users u on u.id=k.user_id where k.pengumuman_id=? order by k.waktu", [$id_p]);

                  echo "<tr>
                    <td>$n</td>
                    <td>" . e($d['judul']) . "</td>
                    <td>" . nl2br(e($d['isipengumuman']));

                  // Tampilkan gambar jika ada
                  if (!empty($d['gambar'])) {
                    echo "<br><img src='../assets/img2/" . e($d['gambar']) . "' width='200' class='mt-2'>";
                  }

                  // Tombol Like (merah penuh jika sudah di-like)
                  echo "<form method='post' action='' class='mt-2'>
                      <input type='hidden' name='id_p' value='$id_p'>
                      <button type='submit' name='clike' class='btn btn-sm $warna_tombol'>
                        &hearts; Like ($jml_like)
                      </button>
                    </form>";

                  // Daftar Komentar
                  echo "<div class='mt-2'>";
                  foreach ($komen as $k) {
                    $tag = ($k['role']=='pengurus') ? " <span class='badge bg-primary'>Pengurus</span>" : "";
                    echo "<small class='d-block'>- <b>" . e($k['nama']) . "</b>$tag: " . e($k['komentar']) . " (" . e($k['waktu']) . ")</small>";
                  }
                  if (count($komen) == 0) {
                    echo "<small class='text-muted d-block'>Belum ada komentar.</small>";
                  }
                  echo "</div>";

                  // Form Input Komentar
                  echo "<form method='post' action='' class='mt-1 d-flex gap-1'>
                      <input type='hidden' name='id_p' value='$id_p'>
                      <input type='text' name='tkomen' class='form-control form-control-sm' placeholder='Tulis komentar...' required>
                      <button type='submit' name='ckomen' class='btn btn-sm btn-secondary'>Kirim</button>
                    </form>";

                  echo "</td>
                    <td>" . e($d['waktu']) . "</td>
                  </tr>";
                }

                if ($n == 0) {
                  echo '<tr>
                    <td colspan="4" align="center">
                      Tidak ditemukan pengumuman berdasarkan kata kunci
                      ' . e($tcari) . '
                    </td>
                  </tr>';
                } else {
                  if (!empty($tcari)) {
                    echo '<tr><td colspan="4" align="center">Ditemukan ' . $n . ' pengumuman.</td></tr>';
                  } else {
                    echo '<tr><td colspan="4" align="center">Ditampilkan ' . $n . ' pengumuman.</td></tr>';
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
