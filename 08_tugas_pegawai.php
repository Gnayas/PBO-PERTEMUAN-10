<?php
class Pegawai {
    private $nip;
    private $nama;
    protected $gajiPokok = 5000000;
    public function __construct($nip, $nama) {
        $this->nip = $nip;
        $this->nama = $nama;
    }
    final public function getNip() { return $this->nip; }
    public function getNama() { return $this->nama; }
    public function setNama($nama) { $this->nama = $nama; }
    public function jenis() { return "Pegawai"; }
    public function hitungGaji() { return $this->gajiPokok; }
}
class PegawaiTetap extends Pegawai {
    public function jenis() { return "Tetap"; }
    public function hitungGaji() { return $this->gajiPokok + 1000000; }
}
class PegawaiKontrak extends Pegawai {
    public function jenis() { return "Kontrak"; }
    public function hitungGaji() { return $this->gajiPokok * 0.8; }
}
final class LaporanPegawai {
    public function tampilkan(Pegawai $p) {
        echo "<tr>";
        echo "<td>" . $p->getNip() . "</td>";
        echo "<td>" . $p->getNama() . "</td>";
        echo "<td>" . $p->jenis() . "</td>";
        echo "<td>Rp " . number_format($p->hitungGaji(), 0, ',', '.') . "</td>";
        echo "</tr>";
    }
}
$data = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];
$laporan = new LaporanPegawai();
echo "<table border='1' cellpadding='6' cellspacing='0'>";
echo "<tr><th>NIP</th><th>Nama</th><th>Jenis</th><th>Gaji</th></tr>";
foreach ($data as $p) {
    $laporan->tampilkan($p);
}
echo "</table>";
