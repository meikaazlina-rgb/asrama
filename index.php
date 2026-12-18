
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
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
$sukses = $_SESSION['pesan_sukses'] ?? "";
unset($_SESSION['pesan_sukses']);
$ingat = $_COOKIE['asrama_ingat_user'] ?? "";

if (isset($_POST['clogin'])) {
  $user = trim($_POST['tuser']);
  $pass = $_POST['tpass'];

  $data = $db->get("users", ['user' => $user]);

  if ($data && password_verify($pass, $data['pass'])) {
    // Ingat saya: menyimpan username saja (bukan password) selama 30 hari
    if (isset($_POST['tingat'])) {
      setcookie('asrama_ingat_user', $user, time() + 60 * 60 * 24 * 30, '/', '', false, true);
    } else {
      setcookie('asrama_ingat_user', '', time() - 3600, '/');
    }

    session_regenerate_id(true);
    $_SESSION['login'] = true;
    $_SESSION['id'] = $data['id'];
    $_SESSION['user'] = $data['user'];
    $_SESSION['nama'] = $data['nama'];

    if ($data['role'] == "pengurus") {
      $_SESSION['pengurus'] = true;
      header("location: ./pengurus");
      exit;
    } elseif ($data['role'] == "penghuni") {
      $_SESSION['penghuni'] = true;
      header("location: ./penghuni");
      exit;
    }
  } else {
    $pesan = "Username atau password salah.";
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
    <title>Asrama Putri Kampus 2 - Login</title>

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
          <p class="login-box-msg">Selamat Datang<br><small class="text-muted fw-normal">Masuk dengan username dan password Anda</small></p>

          <?php if ($sukses != "") { ?>
            <div class="alert alert-success py-2"><?= e($sukses) ?></div>
          <?php } ?>
          <?php if ($pesan != "") { ?>
            <div class="alert alert-danger py-2"><?= e($pesan) ?></div>
          <?php } ?>

          <form action="#" method="post">
            <label class="visually-hidden" for="loginEmail">Username</label>
            <div class="input-group mb-3">
              <input id="loginEmail" name="tuser" type="text" class="form-control" placeholder="Username" required value="<?= e($_POST['tuser'] ?? $ingat) ?>" />
              <div class="input-group-text">
                <span class="bi bi-people"></span>
              </div>
            </div>
            <label class="visually-hidden" for="loginPassword">Password</label>
            <div class="input-group mb-3">
              <input name="tpass" id="loginPassword" type="password" class="form-control" placeholder="Password" required />
              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
            </div>
            <!--begin::Row-->
            <div class="row">
              <div class="col-8">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="tingat" value="1" id="flexCheckDefault" <?= $ingat != "" ? "checked" : "" ?> />
                  <label class="form-check-label" for="flexCheckDefault"> Ingat saya</label>
                </div>
              </div>
              <div class="col-4">
                <div class="d-grid gap-2">
                  <input type="submit" class="btn btn-primary" value="Masuk" name="clogin">
                </div>
              </div>
            </div>
            <!--end::Row-->
          </form>

          <div class="tema-links mt-3 pt-3">
            <a href="lupa-password.php"><i class="bi bi-key"></i> Lupa Password</a>
            <a href="register.php"><i class="bi bi-person-plus"></i> Mendaftar baru</a>
          </div>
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