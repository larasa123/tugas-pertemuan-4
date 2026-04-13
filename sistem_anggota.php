<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>

<?php
require_once 'functions_anggota.php';

$anggota_list = [
    ["id"=>"AGT-001","nama"=>"Budi Santoso","email"=>"budi@email.com","telepon"=>"081234567890","alamat"=>"Jakarta","tanggal_daftar"=>"2024-01-15","status"=>"Aktif","total_pinjaman"=>5],
    ["id"=>"AGT-002","nama"=>"riri","email"=>"ririi@email.com","telepon"=>"082345678901","alamat"=>"Bandung","tanggal_daftar"=>"2024-02-10","status"=>"Aktif","total_pinjaman"=>7],
    ["id"=>"AGT-003","nama"=>"ida","email"=>"ida@email.com","telepon"=>"083456789012","alamat"=>"Pekalongan","tanggal_daftar"=>"2024-03-05","status"=>"Non-Aktif","total_pinjaman"=>2],
    ["id"=>"AGT-004","nama"=>"dian","email"=>"dian@email.com","telepon"=>"084567890123","alamat"=>"Yogyakarta","tanggal_daftar"=>"2024-01-25","status"=>"Aktif","total_pinjaman"=>9],
    ["id"=>"AGT-005","nama"=>"Rizky","email"=>"rizky@email.com","telepon"=>"085678901234","alamat"=>"Medan","tanggal_daftar"=>"2024-02-20","status"=>"Non-Aktif","total_pinjaman"=>1]
];

$cari = $_GET['cari'] ?? "";

$data = $anggota_list;

if ($cari != "") {
    $data = cari_nama($data, $cari);
}

$data = urutkan_nama($data);

$total = hitung_total_anggota($anggota_list);
$aktif = hitung_anggota_aktif($anggota_list);
$rata = hitung_rata_rata_pinjaman($anggota_list);
$teraktif = cari_anggota_teraktif($anggota_list);

$anggota_aktif = filter_by_status($anggota_list, "Aktif");
$anggota_nonaktif = filter_by_status($anggota_list, "Non-Aktif");

$persen_aktif = ($aktif / $total) * 100;
$persen_nonaktif = 100 - $persen_aktif;
?>

<div class="container mt-5">
    <h1 class="mb-4"><i class="bi bi-people"></i> Sistem Anggota Perpustakaan</h1>

    <form method="GET" class="mb-3">
        <input type="text" name="cari" placeholder="Cari nama..." class="form-control w-25">
        <button class="btn btn-primary mt-2">Cari</button>
    </form>

    <div class="row mb-4">
        <div class="col-md-3"><div class="card p-3">Jumlah: <?= $total ?></div></div>
        <div class="col-md-3"><div class="card p-3">Aktif: <?= number_format($persen_aktif,1) ?>%</div></div>
        <div class="col-md-3"><div class="card p-3">Non-Aktif: <?= number_format($persen_nonaktif,1) ?>%</div></div>
        <div class="col-md-3"><div class="card p-3">Rata-rata: <?= number_format($rata,1) ?></div></div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Daftar Anggota</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
                <?php foreach ($data as $a) { ?>
                <tr>
                    <td><?= $a["id"] ?></td>
                    <td><?= $a["nama"] ?></td>
                    <td><?= $a["status"] ?></td>
                    <td><?= format_tanggal_indo($a["tanggal_daftar"]) ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Anggota Teraktif</h5>
        </div>
        <div class="card-body">
            <?= $teraktif["nama"] ?> (<?= $teraktif["total_pinjaman"] ?> buku)
        </div>
    </div>

    <h5>Anggota Aktif</h5>
    <ul>
        <?php foreach ($anggota_aktif as $a) { ?>
            <li><?= $a["nama"] ?></li>
        <?php } ?>
    </ul>

    <h5>Anggota Non-Aktif</h5>
    <ul>
        <?php foreach ($anggota_nonaktif as $a) { ?>
            <li><?= $a["nama"] ?></li>
        <?php } ?>
    </ul>

</div>

</body>
</html>