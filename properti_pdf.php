<?php
require __DIR__ . '/includes/init.php';
require_login();
require __DIR__ . '/vendor/autoload.php';

// FPDF memakai encoding Latin-1, jadi teks UTF-8 dikonversi dulu
function t($s)
{
    $r = function_exists('iconv') ? @iconv('UTF-8', 'windows-1252//TRANSLIT', (string) $s) : false;
    return $r !== false ? $r : preg_replace('/[^\x20-\x7E]/', '?', (string) $s);
}

// potong teks panjang supaya tidak keluar dari kolom (dipanggil setelah t())
function pot($s, $n)
{
    return strlen($s) > $n ? substr($s, 0, $n - 3) . '...' : $s;
}

$status = $_GET['status'] ?? '';
if (!in_array($status, ['aktif', 'nonaktif'], true)) {
    $status = '';
}
$rows = data_properti(user_id(), $status);

class Laporan extends FPDF
{
    public $pemilik = '';
    public $subjudul = '';

    function Header()
    {
        $this->SetFont('Helvetica', 'B', 16);
        $this->SetTextColor(37, 99, 235);
        $this->Cell(0, 9, 'Singgah', 0, 1);
        $this->SetFont('Helvetica', 'B', 12);
        $this->SetTextColor(15, 23, 42);
        $this->Cell(0, 7, 'Laporan Properti', 0, 1);
        $this->SetFont('Helvetica', '', 9);
        $this->SetTextColor(100, 116, 139);
        $this->Cell(0, 5, t('Pemilik: ' . $this->pemilik . '   |   ' . $this->subjudul . '   |   Dicetak: ' . date('d/m/Y H:i')), 0, 1);
        $this->Ln(4);
    }

    function Footer()
    {
        $this->SetY(-12);
        $this->SetFont('Helvetica', 'I', 8);
        $this->SetTextColor(100, 116, 139);
        $this->Cell(0, 6, 'Halaman ' . $this->PageNo() . ' dari {nb}', 0, 0, 'C');
    }
}

$pdf = new Laporan('L', 'mm', 'A4');
$pdf->pemilik = $_SESSION['user']['nama'];
$pdf->subjudul = $status ? 'Status: ' . ucfirst($status) : 'Semua status';
$pdf->AliasNbPages();
$pdf->SetMargins(10, 10, 10);
$pdf->SetAutoPageBreak(false);
$pdf->SetDrawColor(226, 232, 240);
$pdf->AddPage();

// nama kolom, lebar (mm), rata teks
$kol = [
    ['No', 10, 'C'], ['Properti', 78, 'L'], ['Kota', 34, 'L'], ['Tipe', 24, 'L'],
    ['Harga / malam', 34, 'R'], ['Kap.', 16, 'C'], ['Status', 22, 'C'],
    ['Pesanan', 20, 'C'], ['Pendapatan', 38, 'R'],
];

$kepala = function () use ($pdf, $kol) {
    $pdf->SetFont('Helvetica', 'B', 9);
    $pdf->SetFillColor(37, 99, 235);
    $pdf->SetTextColor(255, 255, 255);
    foreach ($kol as $k) {
        $pdf->Cell($k[1], 8, t($k[0]), 0, 0, $k[2], true);
    }
    $pdf->Ln();
    $pdf->SetFont('Helvetica', '', 9);
    $pdf->SetTextColor(15, 23, 42);
};

$kepala();
$no = 0;
$tot_pesanan = 0;
$tot_pendapatan = 0;

foreach ($rows as $r) {
    if ($pdf->GetY() + 8 > 190) { // halaman penuh: pindah halaman, ulangi judul kolom
        $pdf->AddPage();
        $kepala();
    }
    $no++;
    $tot_pesanan += (int) $r['jml_pesanan'];
    $tot_pendapatan += (int) $r['pendapatan'];

    $sel = [
        $no, pot(t($r['nama']), 44), pot(t($r['kota']), 18), t(ucfirst($r['tipe'])),
        rupiah($r['harga_malam']), (int) $r['kapasitas'], ucfirst($r['status']),
        (int) $r['jml_pesanan'], rupiah($r['pendapatan']),
    ];
    $pdf->SetFillColor(248, 250, 252);
    foreach ($kol as $i => $k) {
        $pdf->Cell($k[1], 8, $sel[$i], 'B', 0, $k[2], $no % 2 === 0);
    }
    $pdf->Ln();
}

if (!$rows) {
    $pdf->SetTextColor(100, 116, 139);
    $pdf->Cell(0, 12, 'Belum ada data properti.', 0, 1, 'C');
} else {
    $pdf->SetFont('Helvetica', 'B', 9);
    $pdf->SetTextColor(15, 23, 42);
    $pdf->Cell(218, 9, 'Total ' . count($rows) . ' properti', 0, 0, 'R');
    $pdf->Cell(20, 9, $tot_pesanan, 0, 0, 'C');
    $pdf->Cell(38, 9, rupiah($tot_pendapatan), 0, 1, 'R');
}

$pdf->Output('I', 'laporan-properti-' . date('Ymd') . '.pdf');