<?php
require_once __DIR__ . '/DiplomskiRadovi.php';

function fetchHTML($url)
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; FERIT-LV1/1.0)'
    ]);
    $html = curl_exec($ch);
    $error = curl_error($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($html === false) {
        throw new RuntimeException("cURL greška: $error");
    }
    if ($status >= 400) {
        throw new RuntimeException("HTTP status $status pri dohvaćanju $url");
    }
    return $html;
}

function absoluteURL($url)
{
    $url = trim(html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

    if ($url === '') return '';
    if (strpos($url, '//') === 0) return 'https:' . $url;
    if (preg_match('~^https?://~i', $url)) return $url;
    if (strpos($url, '/') === 0) return 'https://stup.ferit.hr' . $url;

    return 'https://stup.ferit.hr/' . ltrim($url, '/');
}

function normalizeWorkURL($url)
{
    $url = absoluteURL($url);
    $parts = parse_url($url);
    if (!$parts || empty($parts['host'])) return $url;

    $scheme = isset($parts['scheme']) ? strtolower($parts['scheme']) : 'https';
    $host = strtolower($parts['host']);
    $path = $parts['path'] ?? '/';
    $path = '/' . trim($path, '/') . '/';

    // Query stringovi i fragmenti ne predstavljaju zasebne objave.
    return $scheme . '://' . $host . $path;
}

function parseHTML($html)
{
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
    libxml_clear_errors();
    return new DOMXPath($dom);
}

function nodeText($xpath, $query, $context = null)
{
    $nodes = $xpath->query($query, $context);
    return ($nodes && $nodes->length) ? trim($nodes->item(0)->textContent) : '';
}

function getOIB($article, $xpath)
{
    // Prema izvornom rješenju, OIB se traži u URL-u slike; provjeravaju se i alt/title.
    foreach ($xpath->query('.//img', $article) as $img) {
        foreach (['src', 'alt', 'title'] as $attribute) {
            $value = $img->getAttribute($attribute);
            if (preg_match('/(?<!\d)\d{11}(?!\d)/', $value, $match)) {
                return $match[0];
            }
        }
    }
    if (preg_match('/(?<!\d)\d{11}(?!\d)/', $article->textContent, $match)) {
        return $match[0];
    }
    return '';
}

function getFullWorkText($url)
{
    $workXPath = parseHTML(fetchHTML($url));
    // Avada/WordPress stranica rada: pokušaj glavni sadržaj, zatim članak.
    foreach ([
        "//*[contains(concat(' ', normalize-space(@class), ' '), ' post-content ')]",
        "//*[contains(concat(' ', normalize-space(@class), ' '), ' entry-content ')]",
        '//article'
    ] as $query) {
        $text = nodeText($workXPath, $query);
        if ($text !== '') return $text;
    }
    return '';
}

?><!doctype html>
<html lang="hr">
<head><meta charset="UTF-8"><title>Zadatak 1 – Diplomski radovi</title></head>
<body>
<h1>Zadatak 1 – dohvat radova sa STUP-a</h1>
<?php
$obradeniLinkovi = [];

for ($page = 2; $page <= 6; $page++) {
    $url = "https://stup.ferit.hr/index.php/zavrsni-radovi/page/$page/";
    echo '<h2>Stranica ' . $page . '</h2>';

    try {
        $xpath = parseHTML(fetchHTML($url));
        $articles = $xpath->query("//article[contains(@class, 'fusion-post-medium')]");
        if (!$articles || $articles->length === 0) {
            echo '<p>Nisu pronađeni članci. Provjerite je li se HTML struktura STUP-a promijenila.</p>';
            continue;
        }

        foreach ($articles as $article) {
            $titleNodes = $xpath->query(".//h2[contains(@class, 'blog-shortcode-post-title')]//a", $article);
            if (!$titleNodes || $titleNodes->length === 0) continue;
            $titleNode = $titleNodes->item(0);
            $naziv_rada = trim($titleNode->textContent);
            $link_rada = normalizeWorkURL($titleNode->getAttribute('href'));
            if ($link_rada === '' || isset($obradeniLinkovi[$link_rada])) continue;
            $obradeniLinkovi[$link_rada] = true;

            $rad = new DiplomskiRadovi([
                'naziv_rada' => $naziv_rada,
                'tekst_rada' => getFullWorkText($link_rada),
                'link_rada' => $link_rada,
                'oib_tvrtke' => getOIB($article, $xpath)
            ]);
            $podaci = $rad->save();

            echo '<section><h3>' . htmlspecialchars($podaci['naziv_rada'], ENT_QUOTES, 'UTF-8') . '</h3>';
            echo '<p><strong>OIB tvrtke:</strong> ' . htmlspecialchars($podaci['oib_tvrtke'], ENT_QUOTES, 'UTF-8') . '</p>';
            echo '<p><strong>Tekst rada:</strong> ' . htmlspecialchars($podaci['tekst_rada'], ENT_QUOTES, 'UTF-8') . '</p>';
            echo '<p><a href="' . htmlspecialchars($podaci['link_rada'], ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener">Otvori rad</a></p><hr></section>';
        }
    } catch (Throwable $e) {
        echo '<p>Greška na stranici ' . $page . ': ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
    }
}
?>
</body></html>
