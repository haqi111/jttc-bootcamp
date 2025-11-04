<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/view.php';
require_once __DIR__ . '/../lib/url.php';

class UlasanController
{
  public function store(array $data)
  {
    $destinasi   = trim($data['destinasi_id'] ?? '');
    $nama_pengguna   = trim($data['nama_pengguna'] ?? '');
    $rating = trim($data['rating'] ?? '');
    $komentar = trim($data['komentar'] ?? '');
    $tanggal = trim($data['tanggal'] ?? '');
    $errors = [];

    if ($nama_pengguna === '') {
      $errors['nama_pengguna'] = 'Nama pengguna wajib diisi';
    }

    if ($destinasi === '') {
      $errors['destinasi'] = 'Destinasi tidak valid';
    }

    if ($rating === '' || !is_numeric($rating) || $rating < 1 || $rating > 5) {
      $errors['rating'] = 'Rating wajib diisi antara 1 sampai 5';
    }

    if ($errors) {
      render('destinasi/show', [
        'title'   => 'Detail Destinasi',
        'errors'  => $errors,
        'old'     => ['nama_pengguna' => $nama_pengguna, 'rating' => $rating, 'komentar' => $komentar, 'tanggal' => $tanggal],
      ]);
    }

    header('Location: ' . app_url('/destinasi'));
    exit;
  }
}
