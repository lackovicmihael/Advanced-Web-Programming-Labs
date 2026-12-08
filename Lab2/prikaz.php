<?php
include 'kljuc.php';
?>
<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'><title>Dokumenti</title></head>
<body>
<h2>Dekriptirani dokumenti</h2>
<ul>
<?php
$kriptirane = glob($mapaUpload . '/*.enc');

foreach ($kriptirane as $putanja) {
    $podaci = file_get_contents($putanja);

    $duljinaIV = openssl_cipher_iv_length($metoda);
    $iv = substr($podaci, 0, $duljinaIV);   // prvih 16 bajtova
    $sifrat = substr($podaci, $duljinaIV);  // ostalo

    $original = openssl_decrypt($sifrat, $metoda, $kljuc, OPENSSL_RAW_DATA, $iv);
    if ($original === false) { continue; }

    // ime: vrijeme_original.ext.enc  ->  original.ext
    $naziv = basename($putanja, '.enc');
    $imeOriginala = substr($naziv, strpos($naziv, '_') + 1);

    $izlaz = $mapaDekript . '/' . $imeOriginala;
    file_put_contents($izlaz, $original);

    echo "<li><a href='" . $izlaz . "' download>" . htmlspecialchars($imeOriginala) . "</a></li>";
}
?>
</ul>
<p><a href='upload.php'>Natrag na upload</a></p>
</body>
</html>