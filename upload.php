<link rel="stylesheet" type="text/css" href="sw/dist/sweetalert.css">
<script type="text/javascript" src="sw/dist/sweetalert.min.js"></script>

<?php
include "koneksi/koneksi.php";
date_default_timezone_set('Asia/Jakarta');

$tgl = date("Y-m-d");
$jam = date("H:i:s");

$nama     = htmlspecialchars($_POST['nama'] ?? '');
$alamat   = htmlspecialchars($_POST['alamat'] ?? '');
$telp     = htmlspecialchars($_POST['telp'] ?? '');
$instansi = htmlspecialchars($_POST['instansi'] ?? '');
$jk       = $_POST['jk'] ?? '';
$pegawai  = $_POST['pegawai'] ?? '';
$perlu    = $_POST['perlu'] ?? '';
$img      = $_POST['image'] ?? '';

if (empty($nama) || empty($telp) || empty($instansi) || empty($jk) || empty($pegawai) || empty($perlu) || empty($alamat)) {
    echo "<script>alert('Semua field wajib diisi!');window.history.back();</script>";
    exit;
}

$fileName = "";
if (!empty($img)) {
    $image_parts = explode(";base64,", $img);
    if (count($image_parts) == 2) {
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = uniqid() . ".jpg";
        $folder = "upload/";
        if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
        }
        $filePath = $folder . $fileName;
        file_put_contents($filePath, $image_base64);
    }
}

// ambil data pegawai
$q = $koneksi->query("SELECT * FROM tb_pegawai2 WHERE nip = '$pegawai'");
$data_peg = $q->fetch_assoc();

$temu       = $data_peg['nama_peg'] ?? '';
$no_hp      = $data_peg['telpon'] ?? '';
$unit_kerja = $data_peg['id_u_kerja'] ?? '';

// simpan ke tabel tamu
$sql = $koneksi->query("INSERT INTO tb_tamu 
    (nama, alamat, telp, jk, keperluan, tanggal, jam, ketemu, foto, instansi, no_hp, id_unit_kerja)
    VALUES 
    ('$nama', '$alamat', '$telp', '$jk', '$perlu', '$tgl', '$jam', '$temu', '$fileName', '$instansi', '$no_hp', '$unit_kerja')");

if ($sql) {
    echo "<script>
    setTimeout(function() {
        swal({
            title: 'Register Tamu Berhasil!',
            text: 'Data berhasil disimpan',
            type: 'success'
            }, function() {
                window.location ='index.php';
                });
                }, 300);
                </script>";
            } else {
                echo "<script>alert('Gagal menyimpan data!');</script>";
            }
            ?>
