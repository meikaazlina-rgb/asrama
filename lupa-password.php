<?php
session_start();
require_once 'config.php';

if (isset($_SESSION['login'])) {
  if (isset($_SESSION['pengurus'])) {
    header("location: ./pengurus");
    exit;
  } elseif (isset($_SESSION['penghuni'])) {
    header("location: ./penghuni");
    exit;
  }
}

$db = new Database();
$pesan = "";

// menyeragamkan nomor HP: 0812..., +62812..., 62812... dianggap sama
function norm_hp($hp)
{
  $hp = preg_replace('/\D/', '', (string)$hp);
  if (substr($hp, 0, 2) == "62") {
    $hp = "0" . substr($hp, 2);
  }
  return $hp;
}

if (isset($_POST['creset'])) {
  $_SESSION['coba_reset'] = ($_SESSION['coba_reset'] ?? 0) + 1;

  $tuser = trim($_POST['tuser']);
  $tnim = trim($_POST['tnim']);
  $thp = norm_hp($_POST['thp']);
  $tpass = $_POST['tpass'];
  $tkonf = $_POST['tkonf'];

  if ($_SESSION['coba_reset'] > 5) {
    $pesan = "Terlalu banyak percobaan. Silakan hubungi pengurus asrama untuk reset password.";
  } elseif (strlen($tpass) < 6) {
    $pesan = "Password baru minimal 6 karakter.";
  } elseif ($tpass !== $tkonf) {
    $pesan = "Konfirmasi password tidak sama.";
  } else {
    // identitas dicocokkan: username + NIM + No. HP yang terdaftar
    $data = $db->sql("select u.id, p.hp from users u join penghuni p on p.user_id=u.id where u.user=? and p.nim=? and u.role='penghuni'", [$tuser, $tnim]);
    $cocok = false;
    if (count($data) > 0) {
      $hp_db = norm_hp($data[0]['hp']);
      $cocok = ($hp_db != "" && $hp_db === $thp);
    }

    if (!$cocok) {
      $pesan = "Data tidak cocok dengan data yang terdaftar.";
    } else {
      $db->save("users", ['pass' => password_hash($tpass, PASSWORD_DEFAULT)], ['id' => $data[0]['id']]);
      unset($_SESSION['coba_reset']);
      $_SESSION['pesan_sukses'] = "Password berhasil diubah. Silakan masuk dengan password baru.";
      header("location: ./");
      exit;
    }
  }
}

// latar halaman: ilustrasi asrama bawaan, atau foto sendiri jika ada
// (simpan foto sebagai assets/tema/foto-asrama.jpg / .png / .webp)
$bg = 'asrama.svg';
foreach (['jpg', 'jpeg', 'png', 'webp'] as $x) {
  if (file_exists(__DIR__ . "/assets/tema/foto-asrama.$x")) {
    $bg = "foto-asrama.$x";
    break;
  }
}
?>

<!doctype html>
<html lang="id">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Asrama Putri Kampus 2 - Lupa Password</title>

    <script>
      (() => {
        'use strict';
        const root = document.documentElement;
        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }
        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
        }
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="assets/css/adminlte.css" as="style" />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="assets/css/adminlte.css" />
    <link rel="stylesheet" href="assets/tema/tema.css" />
  </head>
  <body class="login-page tema-asrama">
    <!-- latar: foto asrama dikaburkan + lapisan hijau -->
    <div class="tema-bg" style="background-image: url('assets/tema/<?= $bg ?>');"></div>
    <div class="tema-overlay"></div>
    <main class="login-box">
      <h1 class="login-logo">
        <a href="./" class="fw-bold">Asrama Putri</a>
        <small>Mahasiswi Kampus 2</small>
      </h1>
      <div class="card">
        <div class="card-body login-card-body">
          <p class="login-box-msg">Lupa Password<br><small class="text-muted">Isi data yang Anda daftarkan untuk membuat password baru</small></p>

          <?php if ($pesan != "") { ?>
            <div class="alert alert-danger py-2"><?= e($pesan) ?></div>
          <?php } ?>

          <form action="#" method="post">
            <div class="input-group mb-3">
                <input name="tuser" type="text" class="form-control" placeholder="Username" value="<?= e($_POST['tuser'] ?? '') ?>" required />
                <div class="input-group-text"><span class="bi bi-people"></span></div>
              </div>
            <div class="input-group mb-3">
                <input name="tnim" type="text" class="form-control" placeholder="NIM" value="<?= e($_POST['tnim'] ?? '') ?>" required />
                <div class="input-group-text"><span class="bi bi-card-text"></span></div>
              </div>
            <div class="input-group mb-3">
                <input name="thp" type="text" class="form-control" placeholder="No. HP yang terdaftar" value="<?= e($_POST['thp'] ?? '') ?>" required />
                <div class="input-group-text"><span class="bi bi-telephone"></span></div>
              </div>
            <div class="input-group mb-3">
                <input name="tpass" type="password" class="form-control" placeholder="Password baru (min. 6 karakter)" required />
                <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
              </div>
            <div class="input-group mb-3">
                <input name="tkonf" type="password" class="form-control" placeholder="Ulangi password baru" required />
                <div class="input-group-text"><span class="bi bi-lock"></span></div>
              </div>
            <div class="d-grid gap-2">
              <input type="submit" class="btn btn-primary" value="Ubah Password" name="creset">
            </div>
          </form>

          <p class="mb-1 mt-3">
            <small class="text-muted">Akun pengurus atau data tidak cocok? Hubungi pengurus asrama.</small>
          </p>
          <p class="mb-0">
            <a href="./" class="text-center">Kembali ke halaman masuk</a>
          </p>
        </div>
      </div>
    </main>

    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <script src="assets/js/adminlte.js"></script>
  </body>
</html>