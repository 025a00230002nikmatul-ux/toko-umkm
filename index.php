<?php
declare(strict_types=1);

require __DIR__ . "/data.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/functions.php";

// ---------- 1. Tangkap parameter GET ----------
$kataKunci = trim((string) filter_input(INPUT_GET, "q"));
$kategoriDipilih = (string) filter_input(INPUT_GET, "kategori");
$urut = (string) filter_input(INPUT_GET, "urut");

// ---------- 2. Daftar kategori dari database ----------
$daftarKategori = array_merge(
    ["Semua"],
    array_column(ambilSemuaKategori($pdo), "nama")
);

// Menghitung jumlah produk pada setiap kategori
$sqlJumlah = "SELECT k.nama, COUNT(p.kode) AS jumlah
              FROM kategori AS k
              LEFT JOIN produk AS p ON p.id_kategori = k.id
              GROUP BY k.id, k.nama";

$jumlahKategori = $pdo->query($sqlJumlah)->fetchAll(PDO::FETCH_KEY_PAIR);

if (!in_array($kategoriDipilih, $daftarKategori, true)) {
    $kategoriDipilih = "Semua";
}

// ---------- 3. Pencarian, filter, dan pengurutan ----------
$daftarUrutan = ["termurah", "termahal", "nama"];

if (!in_array($urut, $daftarUrutan, true)) {
    $urut = "termurah";
}

$produkTampil = ambilProduk($pdo, $kataKunci, $kategoriDipilih, $urut);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog · <?= e($namaToko) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="kepala">
    <h1><?= e($namaToko) ?></h1>
    <nav class="menu">
        <a href="index.php" class="aktif">Katalog</a>
        <a href="pesan.php">Pesan</a>
        <a href="daftar-pesanan.php">Daftar Pesanan</a>
        <a href="ringkasan.php">Ringkasan</a>
    </nav>
</header>

<main class="wadah">
    <form action="index.php" method="get" class="cari">
        <input type="search" name="q" placeholder="Cari produk..." value="<?= e($kataKunci) ?>">

        <select name="kategori">
            <?php foreach ($daftarKategori as $kategori): ?>
                <option value="<?= e($kategori) ?>" <?= $kategori === $kategoriDipilih ? "selected" : "" ?>>
                    <?= e($kategori) ?>
                    <?= $kategori !== "Semua" ? "(" . ($jumlahKategori[$kategori] ?? 0) . ")" : "" ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="urut">
            <option value="termurah" <?= $urut === "termurah" ? "selected" : "" ?>>Termurah</option>
            <option value="termahal" <?= $urut === "termahal" ? "selected" : "" ?>>Termahal</option>
            <option value="nama" <?= $urut === "nama" ? "selected" : "" ?>>Nama A-Z</option>
        </select>

        <button type="submit">Cari</button>
    </form>

    <p class="info"><?= count($produkTampil) ?> produk ditemukan.</p>

    <section class="grid">
        <?php if (count($produkTampil) === 0): ?>
            <p class="kosong">Produk tidak ditemukan.</p>
        <?php endif; ?>

        <?php foreach ($produkTampil as $produk): ?>
            <?php $status = statusStok($produk["stok"]); ?>
            <article class="kartu">
                <span class="<?= kelasBadge($status) ?>"><?= $status ?></span>
                <h2>
                    <a href="produk.php?kode=<?= urlencode($produk["kode"]) ?>">
                        <?= e($produk["nama"]) ?>
                    </a>
                </h2>
                <p class="kategori"><?= e($produk["kategori"]) ?> · <?= e($produk["kode"]) ?></p>
                <p class="harga"><?= formatRupiah($produk["harga"]) ?></p>

                <?php if ($produk["stok"] > 0): ?>
                    <a class="tombol" href="pesan.php?produk=<?= urlencode($produk["kode"]) ?>">Pesan</a>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
</main>

<footer class="kaki">
    <p>&copy; <?= date("Y") ?> Pemrograman Web · Informatika TSU</p>
</footer>
</body>
</html>
