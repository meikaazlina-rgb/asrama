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

if (isset($_POST['cdaftar'])) {
  $tnama = trim($_POST['tnama']);
  $tnim = trim($_POST['tnim']);
  $tprodi = trim($_POST['tprodi']);
  $tkamar = trim($_POST['tkamar']);
  $thp = trim($_POST['thp']);
  $tuser = trim($_POST['tuser']);
  $tpass = $_POST['tpass'];
  $tkonf = $_POST['tkonf'];

  if ($tnama == "" || $tnim == "") {
    $pesan = "Nama dan NIM wajib diisi.";
  } elseif (!preg_match('/^[A-Za-z0-9_]{4,20}$/', $tuser)) {
    $pesan = "Username 4-20 karakter: huruf, angka, atau garis bawah (_).";
  } elseif (strlen($tpass) < 6) {
    $pesan = "Password minimal 6 karakter.";
  } elseif ($tpass !== $tkonf) {
    $pesan = "Konfirmasi password tidak sama.";
  } elseif (count($db->sql("select id from users where user=?", [$tuser])) > 0) {
    $pesan = "Username sudah dipakai, pilih yang lain.";
  } elseif (count($db->sql("select id from penghuni where nim=?", [$tnim])) > 0) {
    $pesan = "NIM sudah terdaftar. Jika lupa password, gunakan menu Lupa Password.";
  } else {
    // pendaftaran lewat halaman ini selalu berperan penghuni
    $ok = $db->insert("users", [
      'user' => $tuser,
      'pass' => password_hash($tpass, PASSWORD_DEFAULT),
      'nama' => $tnama,
      'role' => 'penghuni'
    ]);

    if ($ok) {
      $uid = $db->lastId();
      $ok = $db->insert("penghuni", [
        'user_id' => $uid,
        'nim' => $tnim,
        'prodi' => $tprodi,
        'kamar' => $tkamar,
        'hp' => $thp
      ]);
      if (!$ok) {
        $db->del("users", ['id' => $uid]);   // batalkan jika data penghuni gagal
      }
    }

    if ($ok) {
      $_SESSION['pesan_sukses'] = "Pendaftaran berhasil. Silakan masuk dengan username dan password Anda.";
      header("location: ./");
      exit;
    } else {
      $pesan = "Pendaftaran gagal, silakan coba lagi.";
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
    <title>Asrama Putri Kampus 2 - Daftar</title>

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
  <body class="register-page tema-asrama">
    <!-- latar: foto asrama dikaburkan + lapisan hijau -->
    <div class="tema-bg" style="background-image: url('assets/tema/<?= $bg ?>');"></div>
    <div class="tema-overlay"></div>
    <main class="register-box">
      <h1 class="login-logo">
        <a href="./" class="fw-bold">Asrama Putri</a>
        <small>Mahasiswi Kampus 2</small>
      </h1>
      <div class="card">
        <div class="card-body register-card-body">
          <p class="login-box-msg">Daftar Akun Penghuni Baru</p>

          <?php if ($pesan != "") { ?>
            <div class="alert alert-danger py-2"><?= e($pesan) ?></div>
          <?php } ?>

          <form action="#" method="post">
            <div class="input-group mb-3">
                <input name="tnama" type="text" class="form-control" placeholder="Nama Lengkap" value="<?= e($_POST['tnama'] ?? '') ?>" required maxlength="100" />
                <div class="input-group-text"><span class="bi bi-person"></span></div>
              </div>
            <div class="input-group mb-3">
                <input name="tnim" type="text" class="form-control" placeholder="NIM" value="<?= e($_POST['tnim'] ?? '') ?>" required maxlength="20" />
                <div class="input-group-text"><span class="bi bi-card-text"></span></div>
              </div>
            <div class="input-group mb-3">
                <input name="tprodi" type="text" class="form-control" placeholder="Program Studi" value="<?= e($_POST['tprodi'] ?? '') ?>" maxlength="100" />
                <div class="input-group-text"><span class="bi bi-mortarboard"></span></div>
              </div>
            <div class="row">
            <div class="col-6">
              <div class="input-group mb-3">
                <input name="tkamar" type="text" class="form-control" placeholder="No. Kamar" value="<?= e($_POST['tkamar'] ?? '') ?>" maxlength="10" />
                <div class="input-group-text"><span class="bi bi-door-open"></span></div>
              </div>
            </div>
            <div class="col-6">
              <div class="input-group mb-3">
                <input name="thp" type="text" class="form-control" placeholder="No. HP" value="<?= e($_POST['thp'] ?? '') ?>" maxlength="20" />
                <div class="input-group-text"><span class="bi bi-telephone"></span></div>
              </div>
            </div>
            </div>
            <div class="input-group mb-3">
                <input name="tuser" type="text" class="form-control" placeholder="Username" value="<?= e($_POST['tuser'] ?? '') ?>" required maxlength="20" />
                <div class="input-group-text"><span class="bi bi-people"></span></div>
              </div>
            <div class="input-group mb-3">
                <input name="tpass" type="password" class="form-control" placeholder="Password (min. 6 karakter)" required />
                <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
              </div>
            <div class="input-group mb-3">
                <input name="tkonf" type="password" class="form-control" placeholder="Ulangi Password" required />
                <div class="input-group-text"><span class="bi bi-lock"></span></div>
              </div>
            <div class="d-grid gap-2">
              <input type="submit" class="btn btn-primary" value="Daftar" name="cdaftar">
            </div>
          </form>

          <p class="mb-0 mt-3">
            <a href="./" class="text-center">Sudah punya akun? Masuk</a>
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