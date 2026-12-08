<?php
$host = 'localhost';
$korisnik = 'root';
$lozinka = '';
$baza = 'naziv_baze';   // <-- PROMIJENI u ime svoje baze

$veza = mysqli_connect($host, $korisnik, $lozinka, $baza);
if (!$veza) {
    die('Greška pri spajanju: ' . mysqli_connect_error());
}
mysqli_set_charset($veza, 'utf8');

$sadrzaj = '';

// 1) popis svih tablica u bazi
$tablice = mysqli_query($veza, 'SHOW TABLES');
while ($redTablice = mysqli_fetch_row($tablice)) {
    $tablica = $redTablice[0];

    // 2) svi retci te tablice
    $rezultat = mysqli_query($veza, 'SELECT * FROM `' . $tablica . '`');

    // 3) nazivi atributa (stupaca)
    $atributi = [];
    foreach (mysqli_fetch_fields($rezultat) as $polje) {
        $atributi[] = $polje->name;
    }
    $popisAtributa = implode(', ', $atributi);

    // 4) za svaki redak jedna INSERT naredba
    while ($zapis = mysqli_fetch_row($rezultat)) {
        $vrijednosti = [];
        foreach ($zapis as $v) {
            if ($v === null) {
                $vrijednosti[] = 'NULL';
            } else {
                $vrijednosti[] = "'" . mysqli_real_escape_string($veza, $v) . "'";
            }
        }
        $sadrzaj .= 'INSERT INTO ' . $tablica . ' (' . $popisAtributa . ') VALUES ('
                  . implode(', ', $vrijednosti) . ');' . PHP_EOL;
    }
}

// 5) spremanje u .txt
$imeDatoteke = 'backup_' . date('Y-m-d_H-i-s') . '.txt';
file_put_contents($imeDatoteke, $sadrzaj);

// 6) sažimanje (gzip) u .txt.gz
file_put_contents($imeDatoteke . '.gz', gzencode($sadrzaj, 9));

echo 'Backup spremljen: ' . $imeDatoteke . ' i sažet u ' . $imeDatoteke . '.gz';
mysqli_close($veza);