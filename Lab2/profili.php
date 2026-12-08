<?php
$xml = simplexml_load_file('LV2.xml');
if ($xml === false) {
    die('Ne mogu učitati LV2.xml');
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset='UTF-8'>
<title>Profili</title>
<style>
  body { font-family: Arial, sans-serif; background: #f2f2f2; }
  .profil { background: #fff; border: 1px solid #ccc; border-radius: 6px;
            margin: 10px auto; padding: 10px; width: 600px; overflow: hidden; }
  .profil img { float: left; margin-right: 15px; }
  .profil h3 { margin: 0 0 5px 0; }
</style>
</head>
<body>
<h2>Popis osoba (<?php echo count($xml->record); ?>)</h2>
<?php
foreach ($xml->record as $osoba) {
    echo "<div class='profil'>";
    echo "<img src='" . htmlspecialchars((string)$osoba->slika) . "' width='50' height='50' alt='slika'>";
    echo '<h3>' . htmlspecialchars((string)$osoba->ime) . ' ' . htmlspecialchars((string)$osoba->prezime) . '</h3>';
    echo '<p><b>Email:</b> ' . htmlspecialchars((string)$osoba->email) . '</p>';
    echo '<p><b>Životopis:</b> ' . htmlspecialchars((string)$osoba->zivotopis) . '</p>';
    echo '</div>';
}
?>
</body>
</html>