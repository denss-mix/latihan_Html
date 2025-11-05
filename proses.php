<?php
// ===================== CLASS INDUK =====================
class BangunRuang {
    public $hasil;

    // Fungsi umum menampilkan hasil
    public function tampilkanHasil($nama, $hasil) {
        echo "<h2>Hasil Perhitungan Volume ($nama)</h2>";
        echo "<p>Volume: <strong>" . $hasil . "</strong></p>";
    }
}

// ===================== CLASS BALOK =====================
class Balok extends BangunRuang {
    public $panjang;
    public $lebar;
    public $tinggi;

    public function __construct($data) {
        $this->panjang = filter_var($data['panjang'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $this->lebar   = filter_var($data['lebar'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        $this->tinggi  = filter_var($data['tinggi'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }

    public function hitungVolume() {
        $this->hasil = $this->panjang * $this->lebar * $this->tinggi;
        return $this->hasil;
    }
}

// ===================== CLASS KUBUS =====================
class Kubus extends BangunRuang {
    public $sisi;

    public function __construct($data) {
        $this->sisi = filter_var($data['sisi'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }

    public function hitungVolume() {
        $this->hasil = pow($this->sisi, 3);
        return $this->hasil;
    }
}

// ===================== PROSES DATA =====================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jenis = $_POST['jenis'];

    echo "<!DOCTYPE html><html lang='id'><head><meta charset='UTF-8'><title>Hasil Perhitungan</title>";
    echo "<style>body{font-family:Arial;background:#eef5ff;padding:20px;}a{display:inline-block;margin-top:15px;text-decoration:none;color:#fff;background:#3366cc;padding:8px 15px;border-radius:5px;}a:hover{background:#224488;}</style></head><body>";

    if ($jenis == "balok") {
        $bangun = new Balok($_POST);
        $hasil = $bangun->hitungVolume();
        $bangun->tampilkanHasil("Balok", $hasil);
    } elseif ($jenis == "kubus") {
        $bangun = new Kubus($_POST);
        $hasil = $bangun->hitungVolume();
        $bangun->tampilkanHasil("Kubus", $hasil);
    } else {
        echo "<p>Jenis bangun tidak dikenali.</p>";
    }

    echo '<a href="index.html">← Kembali ke Form</a>';
    echo "</body></html>";
}
?>
