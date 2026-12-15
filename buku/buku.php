<?php
class Buku
{
    public static int $jumlahDibuat = 0;   // static property: milik class
    private bool $dipinjam = false;        // data milik tiap objek

    private function __construct(private string $judul) {}

    // Static method: membuat objek dan menaikkan jumlah.
    public static function buat(string $judul): self
    {
        self::$jumlahDibuat++;
        return new self($judul);
    }

    public static function judulValid(string $judul): bool
    {
        return trim($judul) !== '';
    }

    public static function getJumlahDibuat(): int
    {
        return self::$jumlahDibuat;
    }

    public static function pinjam(self $buku): void
    {
        $buku->dipinjam = true;
    }

    public static function isDipinjam(self $buku): bool
    {
        return $buku->dipinjam;
    }
}

class Tampilan
{
    public static function teksBool(bool $nilai): string
    {
        return $nilai ? 'true' : 'false';
    }

    public static function baris(string $skenario, string $tindakan, string $hasil, bool $lulus): void
    {
        $status = $lulus ? 'LULUS' : 'GAGAL';
        echo "<p><b>$skenario</b><br>" . htmlspecialchars($tindakan) . "<br>Hasil: $hasil ($status)</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Pengujian Buku</title>
</head>
<body>
<?php
$h = Buku::judulValid("OOP PHP");
Tampilan::baris('Validasi judul benar', 'Buku::judulValid("OOP PHP")', Tampilan::teksBool($h), $h === true);

$h = Buku::judulValid("   ");
Tampilan::baris('Validasi judul kosong', 'Buku::judulValid("   ")', Tampilan::teksBool($h), $h === false);

$buku1 = Buku::buat("OOP PHP");
$buku2 = Buku::buat("Basis Data");

$h = Buku::getJumlahDibuat();
Tampilan::baris('Jumlah objek', 'Buku::getJumlahDibuat()', (string) $h, $h === 2);

$h = Buku::$jumlahDibuat;
Tampilan::baris('Akses static property', 'Buku::$jumlahDibuat', (string) $h, $h === 2);

Buku::pinjam($buku1);
$a = Buku::isDipinjam($buku1);
$b = Buku::isDipinjam($buku2);
Tampilan::baris('State instance', 'Buku::pinjam($buku1), lalu Buku::isDipinjam() pada kedua objek', 'buku1 dipinjam=' . Tampilan::teksBool($a) . ', buku2 dipinjam=' . Tampilan::teksBool($b), $a && !$b);
?>
</body>
</html>