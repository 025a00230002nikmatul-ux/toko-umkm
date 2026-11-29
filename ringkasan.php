<?php
declare(strict_types=1);

require __DIR__ . "/data.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/functions.php";

$sql = "SELECT
            k.nama AS kategori,
            COUNT(p.kode) AS jumlah_produk,
            COALESCE(SUM(p.harga * p.stok), 0) AS total_nilai_stok
        FROM kategori AS k
        LEFT JOIN produk AS p ON p.id_kategori = k.id
        GROUP BY k.id, k.nama
        ORDER BY k.nama";

$ringkasan = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ringkasan Produk · <?= e($namaToko) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="kepala">
    <h1><?= e($namaToko) ?></h1>
    <nav class="menu">
        <a href="index.php">Katalog</a>
        <a href="pesan.php">Pesan</a>
        <a href="ringkasan.php">Ringkasan</a>
    </nav>
</header>

<main class="wadah">
    <section class="kartu">
        <h2>Ringkasan Produk per Kategori</h2>

        <table>
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Jumlah Produk</th>
                    <th>Total Nilai Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ringkasan as $item): ?>
                    <tr>
                        <td><?= e($item["kategori"]) ?></td>
                        <td><?= $item["jumlah_produk"] ?></td>
                        <td><?= formatRupiah((int) $item["total_nilai_stok"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>

<footer class="kaki">
    <p>&copy; <?= date("Y") ?> Pemrograman Web · Informatika TSU</p>
</footer>

</body>
</html>