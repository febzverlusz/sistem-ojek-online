<?php
class User {
    protected $nama;
    protected $noHp;

    function __construct($nama, $noHp)
    {
        $this->nama = $nama;
        $this->noHp = $noHp;
    }

    function getNama()
    {
        return $this->nama;
    }
}   

class Pelanggan extends User {
    private $poin = 0;

    function tambahPoin($nilai)
    {
        // Poin bertambah 1 setiap kelipatan Rp 10.000 dari total bayar
        $this->poin += floor($nilai / 10000);
    }

    function getPoin()
    {
        return $this->poin;
    }
}

class Layanan {
    private $namaLayanan;
    private $harga;

    function __construct($layanan)
    {
        if ($layanan == "Goride Reguler") {
            $this->harga = 2500;
        } elseif ($layanan == "Goride Prioritas") {
            $this->harga = 3000;
        } elseif ($layanan == "Gocar") {
            $this->harga = 4500;
        } elseif ($layanan == "Gocar XL") {
            $this->harga = 6000;
        } else {
            $this->harga = 2000; // Default tarif untuk GoFood atau lainnya
        }

        $this->namaLayanan = $layanan;
    }

    function getHarga()
    {
        return $this->harga;
    }
}

class Voucher {
    private $diskon = 0;

    function __construct($kode)
    {
        switch ($kode) {
            case "HEMAT10":
                $this->diskon = 10;
                break; 

            case "HEMAT20":
                $this->diskon = 20;
                break;

            case "HEMAT30":
                $this->diskon = 30;
                break;

            default:
                $this->diskon = 0;
        }
    }

    function hitungDiskon($subtotal)
    {
        return ($subtotal * $this->diskon) / 100;
    }
}

$hasil = null;
$errorNoHp = null; 

// Menyimpan nilai inputan agar form tidak reset saat disubmit
$namaInput = "";
$hpInput = "";
$jarakInput = "";
$layananDipilih = "";
$voucherDipilih = "";
$pembayaranDipilih = "";

if (isset($_POST['hitung'])) {

    $namaInput = $_POST['nama'];
    $hpInput = $_POST['nohp'];
    $jarakInput = (int)$_POST['jarak'];
    $layananDipilih = $_POST['layanan'];
    $voucherDipilih = $_POST['voucher'];
    $pembayaranDipilih = $_POST['pembayaran'];

    // Memeriksa nomor HP (Harus tepat 10 digit sesuai logika awal Anda)
    if (strlen($hpInput) !== 10) {
        $errorNoHp = "Nomor Handphone harus tepat 10 digit.";
    } else {
        $pelanggan = new Pelanggan($namaInput, $hpInput);
        $layanan = new Layanan($layananDipilih);
        $voucher = new Voucher($voucherDipilih);

        $subtotal = $layanan->getHarga() * $jarakInput;
        $diskon = $voucher->hitungDiskon($subtotal); 
        $total = $subtotal - $diskon;

        $pelanggan->tambahPoin($total);
        
        $hasil = [
            'nama' => $pelanggan->getNama(),
            'noHp' => $hpInput, 
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total' => $total,
            'point' => $pelanggan->getPoin()
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Ojek Online</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Sistem Ojek Online</h1>

<?php if ($errorNoHp): ?>
    <p class="error-message" style="color: red; font-weight: bold;"><?= htmlspecialchars($errorNoHp) ?></p>
<?php endif; ?>

<form method="POST">

    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" placeholder="Masukkan nama" value="<?= htmlspecialchars($namaInput) ?>" required>
    <br><br>

    <label for="nohp">No Handphone</label>
    <input type="tel" id="nohp" name="nohp" pattern="[0-9]{10}" title="Harus 10 digit angka" placeholder="Contoh: 0812345678" value="<?= htmlspecialchars($hpInput) ?>" required>
    <br><br>

    <label for="jarak">Jarak (KM)</label>
    <input type="number" id="jarak" name="jarak" min="1" placeholder="Masukkan jarak" value="<?= htmlspecialchars($jarakInput) ?>" required>
    <br><br>

    <label for="layanan">Layanan</label>
    <select id="layanan" class="layanan" name="layanan">
        <option value="Goride Reguler" <?= $layananDipilih == "Goride Reguler" ? "selected" : "" ?>>Goride Reguler</option>
        <option value="Goride Prioritas" <?= $layananDipilih == "Goride Prioritas" ? "selected" : "" ?>>Goride Prioritas</option>
        <option value="Gocar" <?= $layananDipilih == "Gocar" ? "selected" : "" ?>>Gocar</option>
        <option value="Gocar XL" <?= $layananDipilih == "Gocar XL" ? "selected" : "" ?>>Gocar XL</option>
        <option value="GoFood" <?= $layananDipilih == "GoFood" ? "selected" : "" ?>>GoFood</option>
    </select>
    <br><br>

    <label for="voucher">Voucher</label>
    <select id="voucher" class="voucher" name="voucher">
        <option value="" <?= $voucherDipilih == "" ? "selected" : "" ?>>Tanpa Voucher</option>
        <option value="HEMAT10" <?= $voucherDipilih == "HEMAT10" ? "selected" : "" ?>>HEMAT(10) </option>
        <option value="HEMAT20" <?= $voucherDipilih == "HEMAT20" ? "selected" : "" ?>>HEMAT(20) </option>
        <option value="HEMAT30" <?= $voucherDipilih == "HEMAT30" ? "selected" : "" ?>>HEMAT(30) </option>
    </select>
    <br><br>

    <label for="pembayaran">Metode Pembayaran</label>
    <select id="pembayaran" class="pembayaran" name="pembayaran">
        <option value="E-Wallet" <?= $pembayaranDipilih == "E-Wallet" ? "selected" : "" ?>>E-Wallet</option>
        <option value="Transfer Bank" <?= $pembayaranDipilih == "Transfer Bank" ? "selected" : "" ?>>Transfer Bank</option>
        <option value="Cash" <?= $pembayaranDipilih == "Cash" ? "selected" : "" ?>>Cash</option>
    </select>
    <br><br>

    <button class="submit" type="submit" name="hitung">
        Hitung
    </button>

</form>

<?php if ($hasil): ?>
    <hr>
    <h3>Hasil Transaksi</h3>
    <p>Nama : <?= htmlspecialchars($hasil['nama']) ?></p>
    <p>No HP : <?= htmlspecialchars($hasil['noHp']) ?></p> 
    <p>Subtotal : Rp <?= number_format($hasil['subtotal'], 0, ',', '.') ?></p>
    <p>Diskon : Rp <?= number_format($hasil['diskon'], 0, ',', '.') ?></p>
    <p>Total : Rp <?= number_format($hasil['total'], 0, ',', '.') ?></p>
    <p>Poin : <?= htmlspecialchars($hasil['point']) ?> Poin</p>
<?php endif; ?>

</body>
</html>