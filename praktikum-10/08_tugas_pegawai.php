<?php
// Parent class
class Pegawai {
    private $nip;
    private $nama;

    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    // Getter dan setter
    final public function getNip() {
        return $this->nip;
    }

    public function setNip($nip) {
        $this->nip = $nip;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    // Method yang akan di-override oleh class turunan
    public function hitungGaji() {
        return 0;
    }
}

// Child class PegawaiTetap
class PegawaiTetap extends Pegawai {
    private $gajiPokok;
    private $tunjangan;

    public function __construct($nip, $nama, $gajiPokok, $tunjangan) {
        parent::__construct($nip, $nama);
        $this->gajiPokok = $gajiPokok;
        $this->tunjangan = $tunjangan;
    }

    public function hitungGaji() {
        return $this->gajiPokok + $this->tunjangan;
    }
}

// Child class PegawaiKontrak
class PegawaiKontrak extends Pegawai {
    private $upahHarian;
    private $jumlahHari;

    public function __construct($nip, $nama, $upahHarian, $jumlahHari) {
        parent::__construct($nip, $nama);
        $this->upahHarian = $upahHarian;
        $this->jumlahHari = $jumlahHari;
    }

    public function hitungGaji() {
        return $this->upahHarian * $this->jumlahHari;
    }
}

// Final class untuk menampilkan laporan pegawai
final class LaporanPegawai {
    public function tampilkan(Pegawai $pegawai) {
        echo "NIP : " . $pegawai->getNip() . "<br>";
        echo "Nama : " . $pegawai->getNama() . "<br>";
        echo "Gaji : Rp " . number_format(
            $pegawai->hitungGaji(), 0, ',', '.'
        );
        echo "<hr>";
    }
}

// Menyimpan objek pegawai ke dalam array
$dataPegawai = [
    new PegawaiTetap("001", "Andi", 5000000, 1000000),
    new PegawaiKontrak("002", "Siti", 150000, 22),
    new PegawaiTetap("003", "Budi", 4500000, 750000),
    new PegawaiKontrak("004", "Rina", 125000, 20)
];

// Menampilkan laporan menggunakan polymorphism
$laporan = new LaporanPegawai();

foreach ($dataPegawai as $pegawai) {
    $laporan->tampilkan($pegawai);
}
?>
