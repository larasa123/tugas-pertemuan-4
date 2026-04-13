<?php
$anggota_list = [
    [
        "id" => "AGT-001",
        "nama" => "Budi Santoso",
        "email" => "budi@email.com",
        "telepon" => "081234567890",
        "alamat" => "Jakarta",
        "tanggal_daftar" => "2024-01-15",
        "status" => "Aktif",
        "total_pinjaman" => 5
    ],
    [
        "id" => "AGT-002",
        "nama" => "riri",
        "email" => "ririi@email.com",
        "telepon" => "082345678901",
        "alamat" => "Bandung",
        "tanggal_daftar" => "2024-02-10",
        "status" => "Aktif",
        "total_pinjaman" => 7
    ],
    [
        "id" => "AGT-003",
        "nama" => "ida",
        "email" => "ida@email.com",
        "telepon" => "083456789012",
        "alamat" => "Pekalongana",
        "tanggal_daftar" => "2024-03-05",
        "status" => "Non-Aktif",
        "total_pinjaman" => 2
    ],
    [
        "id" => "AGT-004",
        "nama" => "dian",
        "email" => "dian@email.com",
        "telepon" => "084567890123",
        "alamat" => "Yogyakarta",
        "tanggal_daftar" => "2024-01-25",
        "status" => "Aktif",
        "total_pinjaman" => 9
    ],
    [
        "id" => "AGT-005",
        "nama" => "Rizky",
        "email" => "rizky@email.com",
        "telepon" => "085678901234",
        "alamat" => "Medan",
        "tanggal_daftar" => "2024-02-20",
        "status" => "Non-Aktif",
        "total_pinjaman" => 1
    ]
];

$total = count($anggota_list);

$aktif = 0;
$nonaktif = 0;
$total_pinjam = 0;

$teraktif = $anggota_list[0];

$status_filter = $_GET['status'] ?? "";

$data = [];

foreach ($anggota_list as $a) {
    if ($a["status"] == "Aktif") {
        $aktif++;
    } else {
        $nonaktif++;
    }

    $total_pinjam += $a["total_pinjaman"];

    if ($a["total_pinjaman"] > $teraktif["total_pinjaman"]) {
        $teraktif = $a;
    }

    if ($status_filter == "" || $a["status"] == $status_filter) {
        $data[] = $a;
    }
}

$rata = $total_pinjam / $total;
$persen_aktif = ($aktif / $total) * 100;
$persen_nonaktif = ($nonaktif / $total) * 100;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h3>Data Anggota Perpustakaan</h3>

    <form method="GET" class="mb-3">
        <select name="status" class="form-select w-25">
            <option value="">Semua</option>
            <option value="Aktif">Aktif</option>
            <option value="Non-Aktif">Non-Aktif</option>
        </select>
        <button type="submit" class="btn btn-primary mt-2">Filter</button>
    </form>

    <div class="row mb-3">
        <div class="col-md-3">
            <div class="card p-2">
                Jumlah: <b><?= $total ?></b>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-2">
                Aktif: <b><?= number_format($persen_aktif,1) ?>%</b>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-2">
                Non-Aktif: <b><?= number_format($persen_nonaktif,1) ?>%</b>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-2">
                Rata-rata: <b><?= number_format($rata,1) ?></b>
            </div>
        </div>
    </div>

    <p><b>Anggota Teraktif:</b> <?= $teraktif["nama"] ?> (<?= $teraktif["total_pinjaman"] ?> buku)</p>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Status</th>
            <th>Total Pinjaman</th>
        </tr>

        <?php foreach ($data as $a) { ?>
        <tr>
            <td><?= $a["id"] ?></td>
            <td><?= $a["nama"] ?></td>
            <td><?= $a["status"] ?></td>
            <td><?= $a["total_pinjaman"] ?></td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>