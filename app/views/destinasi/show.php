<?php
require_once __DIR__ . '/../../lib/url.php';
$ulasanAction = app_url('/destinasi/ulasan');

/** @var array $dest */
/** @var array $atraksi */

function e($v)
{
  return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$kota   = e($dest['kota']   ?? '-');
$alamat = e($dest['alamat'] ?? '-');
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="/destinasi" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-white">
    <strong>Detail Destinasi</strong>
  </div>
  <div class="card-body">
    <dl class="row mb-0">
      <dt class="col-sm-3">Kota</dt>
      <dd class="col-sm-9"><?= $kota ?></dd>

      <dt class="col-sm-3">Alamat</dt>
      <dd class="col-sm-9"><?= $alamat ?></dd>
    </dl>
  </div>

  <div class="card-body border-top">
    <h6 class="mb-3">Atraksi</h6>
    <ul class="list-group list-group-flush">
      <?php
      $ada = false;
      if (!empty($atraksi) && is_array($atraksi)) {
        foreach ($atraksi as $r) {
          if (!empty($r['nama_atraksi'])) {
            $ada = true;
            echo '<li class="list-group-item">' . e($r['nama_atraksi']) . '</li>';
          }
        }
      }
      if (!$ada) {
        echo '<li class="list-group-item text-muted fst-italic">Belum ada atraksi</li>';
      }
      ?>
    </ul>
  </div>
  <h3><?= $destinasi['nama'] ?></h3>
  <p><?= $destinasi['deskripsi'] ?></p>

  <h4>Berikan Ulasan Anda</h4>
  <form method="POST" action="index.php?page=ulasan&action=store">
    <input type="hidden" name="destinasi_id" value="<?= $dest['id'] ?>">
    <label>Nama:</label><input type="text" name="nama_pengguna" required><br>
    <label>Rating:</label>
    <select name="rating">
      <option value="5">⭐⭐⭐⭐⭐</option>
      <option value="4">⭐⭐⭐⭐</option>
      <option value="3">⭐⭐⭐</option>
      <option value="2">⭐⭐</option>
      <option value="1">⭐</option>
    </select><br>
    <label>Komentar:</label><textarea name="komentar" required></textarea><br>
    <button type="submit">Kirim</button>
  </form>

  <div class="card-footer bg-white text-end">
    <a href="/destinasi" class="btn btn-primary">
      Lihat Daftar Destinasi
    </a>
  </div>
</div>