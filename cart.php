<?php
session_start();
$produk = [
  1 => ['nama' => 'Buku', 'harga' => 25000],
  2 => ['nama' => 'Pulpen', 'harga' => 5000],
  3 => ['nama' => 'Tas', 'harga' => 85000],
];
$_SESSION['cart'] = $_SESSION['cart'] ?? [];
if (isset($_GET['reset'])) {
    $_SESSION['cart'] = [];
    header('Location: cart.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['hapus'])) {
        unset($_SESSION['cart'][(int)$_POST['hapus']]);
    } elseif (isset($_POST['produk_id'])) {
        $id = (int)$_POST['produk_id'];
        $qty = max(1, (int)($_POST['jumlah'] ?? 1));
        if (isset($produk[$id])) {
            $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
        }
    }
    header('Location: cart.php'); exit;
}
$total = 0;
?>
<!doctype html><html lang="id"><meta charset="utf-8"><h2>Keranjang Belanja</h2>
<form method="post">
<select name="produk_id">
<?php foreach ($produk as $id=>$p): ?>
<option value="<?= $id ?>"><?= htmlspecialchars($p['nama']) ?> - Rp<?= number_format($p['harga'],0,',','.') ?></option>
<?php endforeach; ?>
</select>
<input type="number" name="jumlah" min="1" value="1">
<button>Tambah</button></form>
<table border="1" cellpadding="8"><tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th><th>Aksi</th></tr>
<?php foreach ($_SESSION['cart'] as $id=>$qty):
 if (!isset($produk[$id])) continue;
 $sub = $produk[$id]['harga'] * $qty; $total += $sub; ?>
<tr><td><?= htmlspecialchars($produk[$id]['nama']) ?></td><td><?= (int)$qty ?></td>
<td>Rp<?= number_format($sub,0,',','.') ?></td><td>
<form method="post"><button name="hapus" value="<?= (int)$id ?>">Hapus</button></form></td></tr>
<?php endforeach; ?>
</table><p><b>Total: Rp<?= number_format($total,0,',','.') ?></b></p>
<a href="cart.php?reset=1" onclick="return confirm('Kosongkan keranjang?')">Kosongkan keranjang</a>
<p><a href="../index.php">Menu</a></p></html>
