<?php
declare(strict_types=1);

require __DIR__ . "/data.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/functions.php";

// ---------- 1. Ambil kode dari URL ----------
$kode = (string) filter_input(INPUT_GET, "kode");

// ---------- 2. Baca SATU produk dari database ----------
$produk = ambilProdukByKode($pdo, $kode);

// ---------- 3. Tidak ditemukan: kirim status 404 ----------
if ($produk === null) {
    http_response_code(404);
}

// Coba Ubah: mengambil maksimal 3 produk lain dalam kategori yang sama
$produkLain = [];

if ($produk !== null) {
    $sqlLain = "SELECT p.kode, p.nama, p.harga
                FROM produk AS p
                JOIN kategori AS k ON k.id = p.id_kategori
                WHERE k.nama = :kategori
                AND p.kode != :kode
                LIMIT 3";

    $stmtLain = $pdo->prepare($sqlLain);
    $stmtLain->execute([
        "kategori" => $produk["kategori"],
        "kode" => $produk["kode"],
    ]);

    $produkLain = $stmtLain->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $produk ? e($produk["nama"]) : "Produk tidak ditemukan" ?> · <?= e($namaToko) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="kepala">
    <h1><?= e($namaToko) ?></h1>
    <nav class="menu">
        <a href="index.php">Katalog</a>
        <a href="pesan.php">Pesan</a>
        <a href="daftar-pesanan.php">Daftar Pesanan</a>
    </nav>
</header>

<main class="wadah sempit">
    <?php if ($produk === null): ?>
        <h2>Produk tidak ditemukan</h2>
        <p class="kosong">Kode produk "<?= e($kode) ?>" tidak ada di katalog.</p>
        <a class="tombol" href="index.php">Kembali ke katalog</a>
    <?php else: ?>
        <?php $status = statusStok($produk["stok"]); ?>
        <article class="kartu detail">
            <span class="<?= kelasBadge($status) ?>"><?= $status ?></span>
            <h2><?= e($produk["nama"]) ?></h2>
            <p class="kategori"><?= e($produk["kategori"]) ?> · <?= e($produk["kode"]) ?></p>
            <p class="harga"><?= formatRupiah($produk["harga"]) ?></p>
            <p><?= nl2br(e($produk["deskripsi"] ?? "")) ?></p>
            <p class="info">Stok tersedia: <?= $produk["stok"] ?></p>
    <?php if ($produk["berat_gram"] !== null): ?>
            <p class="info">Berat: <?= $produk["berat_gram"] ?> gram</p>
    <?php endif; ?>
            <?php if ($produk["stok"] > 0): ?>
                <a class="tombol" href="pesan.php?produk=<?= urlencode($produk["kode"]) ?>">Pesan Sekarang</a>
            <?php endif; ?>
            <a href="index.php">← Kembali ke katalog</a>
        </article>
    <?php if (count($produkLain) > 0): ?>
    <section class="kartu">
        <h2>Produk lain di kategori ini</h2>

        <ul>
            <?php foreach ($produkLain as $item): ?>
                <li>
                    <a href="produk.php?kode=<?= urlencode($item["kode"]) ?>">
                        <?= e($item["nama"]) ?>
                    </a>
                    - <?= formatRupiah($item["harga"]) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
    <?php endif; ?>
    <?php endif; ?>
</main>

<footer class="kaki">
    <p>&copy; <?= date("Y") ?> Pemrograman Web · Informatika TSU</p>
</footer>
</body>
</html>
