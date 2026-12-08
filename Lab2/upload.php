<?php
include 'kljuc.php';
$poruka = '';

if (isset($_POST['posalji']) && isset($_FILES['dokument'])) {
    $datoteka = $_FILES['dokument'];
    $dozvoljeno = ['pdf', 'jpg', 'jpeg', 'png'];
    $nastavak = strtolower(pathinfo($datoteka['name'], PATHINFO_EXTENSION));

    if ($datoteka['error'] !== UPLOAD_ERR_OK) {
        $poruka = 'Greška pri uploadu.';
    } elseif (!in_array($nastavak, $dozvoljeno)) {
        $poruka = 'Dozvoljeni su samo pdf, jpeg i png.';
    } else {
        $sadrzaj = file_get_contents($datoteka['tmp_name']);

        $duljinaIV = openssl_cipher_iv_length($metoda);
        $iv = openssl_random_pseudo_bytes($duljinaIV);

        $kriptirano = openssl_encrypt($sadrzaj, $metoda, $kljuc, OPENSSL_RAW_DATA, $iv);

        $cistoIme = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($datoteka['name']));
        $putanja = $mapaUpload . '/' . time() . '_' . $cistoIme . '.enc';

        file_put_contents($putanja, $iv . $kriptirano);
        $poruka = 'Dokument je kriptiran i spremljen.';
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'><title>Upload</title></head>
<body>
<h2>Upload dokumenta (pdf, jpeg, png)</h2>
<p><?php echo $poruka; ?></p>
<form method='post' enctype='multipart/form-data'>
    <input type='file' name='dokument' required>
    <input type='submit' name='posalji' value='Uploadaj'>
</form>
<p><a href='prikaz.php'>Prikaz dokumenata</a></p>
</body>
</html>