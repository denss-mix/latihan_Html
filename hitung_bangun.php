<?php
// Class induk untuk bangun datar
class BangunDatar {
    public $hasil;

    public function tampilkanHasil($namaBangun, $hasil) {
        echo "<h2>Hasil Perhitungan Luas ($namaBangun)</h2>";
        echo "<p>Luas: " . $hasil . "</p>";
    }
}

// Class turunan untuk persegi panjang
class PersegiPanjang extends BangunDatar {
    public $panjang;
    public $lebar;

    public function __construct($data) {
        $this->panjang = filter_var($data['panjang'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $this->lebar   = filter_var($data['lebar'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }

    public function hitungLuas() {
        $this->hasil = $this->panjang * $this->lebar;
        return $this->hasil;
    }
}

// Class turunan untuk segitiga
class Segitiga extends BangunDatar {
    public $alas;
    public $tinggi;

    public function __construct($data) {
        $this->alas   = filter_var($data['alas'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $this->tinggi = filter_var($data['tinggi'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }

    public function hitungLuas() {
        $this->hasil = 0.5 * $this->alas * $this->tinggi;
        return $this->hasil;
    }
}

// Proses form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jenis = $_POST['jenis'];

    if ($jenis == "persegi_panjang") {
        $bangun = new PersegiPanjang($_POST);
        $hasil = $bangun->hitungLuas();
        $bangun->tampilkanHasil("Persegi Panjang", $hasil);
    } elseif ($jenis == "segitiga") {
        $bangun = new Segitiga($_POST);
        $hasil = $bangun->hitungLuas();
        $bangun->tampilkanHasil("Segitiga", $hasil);
    } else {
        echo "<p>Jenis bangun tidak dikenali.</p>";
    }
} else {
    echo "<p>Tidak ada data yang dikirim.</p>";
}
?>
